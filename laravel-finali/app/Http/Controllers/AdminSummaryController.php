<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use Carbon\Carbon;
use App\Models\Reservation;

class AdminSummaryController extends Controller
{
   public function index()
{
    $totalRooms = Room::count();

    $today = Carbon::today();

    // Get IDs of rooms that have active confirmed reservations today or in the future
    $reservedRoomIds = Reservation::where('status', 'confirmed')
        ->where('check_out', '>=', $today)
        ->pluck('room_id')
        ->unique();

    $reservedRooms = $reservedRoomIds->count();
    $availableRooms = $totalRooms - $reservedRooms;

    return response()->json([
        'totalRooms' => $totalRooms,
        'availableRooms' => $availableRooms,
        'reservedRooms' => $reservedRooms,
    ]);
}
}
