<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RoomController extends Controller
{
    public function index()
    {
        Log::info('Rooms API endpoint called');
        try {
            $rooms = Room::all();
            Log::info('Returning ' . count($rooms) . ' rooms');
            return response()->json($rooms);
        } catch (\Exception $e) {
            Log::error('Error in rooms endpoint: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|string',
            'image' => 'nullable|string',
            'type' => 'required|string',
            'capacity' => 'required|integer',
            'features' => 'nullable|array',
            'available' => 'boolean',
        ]);

        $room = Room::create($validated);
        return response()->json($room, 201);
    }

    public function show($id)
    {
        $room = Room::findOrFail($id);
        return response()->json($room);
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'string|max:255',
            'description' => 'nullable|string',
            'price' => 'string',
            'image' => 'nullable|string',
            'type' => 'string',
            'capacity' => 'integer',
            'features' => 'nullable|array',
            'available' => 'boolean',
        ]);

        $room->update($validated);
        return response()->json($room);
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();
        return response()->json(null, 204);
    }
}