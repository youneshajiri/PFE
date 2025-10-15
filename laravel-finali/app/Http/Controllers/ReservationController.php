<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email|max:255',
            'guest_phone' => 'required|string|max:20',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'adults' => 'required|integer|min:1',
            'children' => 'required|integer|min:0',
            'special_requests' => 'nullable|string|max:1000',
            'payment_method' => 'nullable|string|max:50',
            'payment_id' => 'nullable|string|max:100',
        ]);

        try {
            $room = Room::findOrFail($request->room_id);

            $checkIn = Carbon::parse($request->check_in);
            $checkOut = Carbon::parse($request->check_out);

            // Check if the room is booked in the requested date range
            $isBooked = Reservation::where('room_id', $room->id)
                ->whereIn('status', ['pending', 'confirmed']) // consider these statuses as booked
                ->where(function ($query) use ($checkIn, $checkOut) {
                    $query->whereBetween('check_in', [$checkIn, $checkOut])
                        ->orWhereBetween('check_out', [$checkIn, $checkOut])
                        ->orWhereRaw('? BETWEEN check_in AND check_out', [$checkIn])
                        ->orWhereRaw('? BETWEEN check_in AND check_out', [$checkOut]);
                })->exists();

            if ($isBooked) {
                return response()->json([
                    'message' => 'Room is not available for the selected dates',
                ], 400);
            }

            $totalGuests = $request->adults + $request->children;
            $nights = $checkIn->diffInDays($checkOut);

            // Convert price safely (assumes price is stored as a string with possible symbols)
            $roomPrice = floatval(preg_replace('/[^\d.]/', '', $room->price));
            $totalPrice = $roomPrice * $nights;

            // Use transaction to avoid race conditions
            $reservation = DB::transaction(function () use ($request, $room, $totalGuests, $totalPrice) {
                $reservation = Reservation::create([
                    'user_id' => Auth::id(),
                    'guest_name' => $request->guest_name,
                    'guest_email' => $request->guest_email,
                    'guest_phone' => $request->guest_phone,
                    'room_id' => $request->room_id,
                    'check_in' => $request->check_in,
                    'check_out' => $request->check_out,
                    'guests' => $totalGuests,
                    'adults' => $request->adults,
                    'children' => $request->children,
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                    'payment_method' => $request->payment_method ?? 'cash',
                    'payment_id' => $request->payment_id ?? null,
                    'special_requests' => $request->special_requests ?? '',
                ]);

                // Optional: If you want to mark the room unavailable completely until checkout
                // $room->available = false;
                // $room->save();

                return $reservation;
            });

            return response()->json([
                'message' => 'Reservation created successfully',
                'reservation' => $reservation->load('room')
            ], 201);
        } catch (\Exception $e) {
            Log::error('Reservation creation error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to create reservation.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function adminIndex()
    {
        $reservations = Reservation::with(['room'])->paginate(20);
        return response()->json($reservations);
    }
   public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,confirmed,cancelled,completed',
    ]);

    $reservation = Reservation::findOrFail($id);
    $newStatus = $request->status;
    $oldStatus = $reservation->status;

    $reservation->status = $newStatus;
    $reservation->save();

    $room = $reservation->room;
    if ($room) {
        if ($newStatus === 'confirmed') {
            // Mark room unavailable immediately
            $room->available = false;
            $room->save();
        } elseif (in_array($newStatus, ['cancelled', 'completed'])) {
            // Check if any other confirmed reservations overlap this reservation dates
            $overlapping = Reservation::where('room_id', $room->id)
                ->where('id', '!=', $reservation->id)
                ->where('status', Reservation::STATUS_CONFIRMED)
                ->where(function ($query) use ($reservation) {
                    $query->whereBetween('check_in', [$reservation->check_in, $reservation->check_out])
                        ->orWhereBetween('check_out', [$reservation->check_in, $reservation->check_out])
                        ->orWhere(function ($q) use ($reservation) {
                            $q->where('check_in', '<=', $reservation->check_in)
                              ->where('check_out', '>=', $reservation->check_out);
                        });
                })
                ->exists();

            if (!$overlapping) {
                // No other confirmed reservations overlapping, mark room available
                $room->available = true;
                $room->save();
            }
            // else do nothing, room still booked by other reservation
        }
        // Pending status: do nothing
    }

    return response()->json([
        'message' => 'Status updated successfully',
        'reservation' => $reservation,
    ]);
}



}
