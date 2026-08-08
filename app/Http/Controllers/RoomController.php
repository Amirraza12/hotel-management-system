<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = DB::table('rooms')->orderBy('id', 'DESC')->get();
        return view('rooms.room', compact('rooms'));
    }

    /**
     * AJAX: room list joined with room_types for display.
     */
    public function getData()
    {
        $rooms = DB::table('rooms')
            ->leftJoin('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->select(
                'rooms.id',
                'rooms.room_number',
                'rooms.floor',
                'rooms.status',
                'rooms.image',
                'rooms.room_type_id',
                'room_types.name as room_type_name'
            )
            ->orderBy('rooms.id', 'DESC')
            ->get();

        // build full image URL for the frontend
        $rooms->transform(function ($room) {
            $room->image_url = $room->image ? asset('storage/' . $room->image) : null;
            return $room;
        });

        return response()->json(['status' => true, 'data' => $rooms]);
    }

    /**
     * AJAX: room types for the dropdown.
     */
    public function roomTypesDropdown()
    {
        $roomTypes = DB::table('room_types')->orderBy('name')->get(['id', 'name']);
        return response()->json(['status' => true, 'data' => $roomTypes]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_type_id' => 'required|integer|exists:room_types,id',
            'room_number'  => 'required|string|max:50|unique:rooms,room_number',
            'floor'        => 'nullable|integer',
            'status'       => 'required|in:Available,Occupied,Reserved,Maintenance',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('rooms', 'public');
        }

        DB::table('rooms')->insert([
            'room_type_id' => $request->room_type_id,
            'room_number'  => $request->room_number,
            'floor'        => $request->floor ?: 0,
            'status'       => $request->status,
            'image'        => $imagePath,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return response()->json(['status' => true, 'message' => 'Room added successfully.']);
    }

    public function edit($id)
    {
        $room = DB::table('rooms')->where('id', $id)->first();

        if (!$room) {
            return response()->json(['status' => false, 'message' => 'Room not found.'], 404);
        }

        $room->image_url = $room->image ? asset('storage/' . $room->image) : null;

        return response()->json(['status' => true, 'data' => $room]);
    }

    public function update(Request $request, $id)
    {
        $room = DB::table('rooms')->where('id', $id)->first();

        if (!$room) {
            return response()->json(['status' => false, 'message' => 'Room not found.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'room_type_id' => 'required|integer|exists:room_types,id',
            'room_number'  => [
                'required', 'string', 'max:50',
                Rule::unique('rooms', 'room_number')->ignore($id),
            ],
            'floor'        => 'nullable|integer',
            'status'       => 'required|in:Available,Occupied,Reserved,Maintenance',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $updateData = [
            'room_type_id' => $request->room_type_id,
            'room_number'  => $request->room_number,
            'floor'        => $request->floor ?: 0,
            'status'       => $request->status,
            'updated_at'   => now(),
        ];

        if ($request->hasFile('image')) {
            // delete old image if present
            if ($room->image && Storage::disk('public')->exists($room->image)) {
                Storage::disk('public')->delete($room->image);
            }
            $updateData['image'] = $request->file('image')->store('rooms', 'public');
        }

        DB::table('rooms')->where('id', $id)->update($updateData);

        return response()->json(['status' => true, 'message' => 'Room updated successfully.']);
    }

    public function destroy($id)
    {
        $room = DB::table('rooms')->where('id', $id)->first();

        if (!$room) {
            return response()->json(['status' => false, 'message' => 'Room not found.'], 404);
        }

        if ($room->image && Storage::disk('public')->exists($room->image)) {
            Storage::disk('public')->delete($room->image);
        }

        DB::table('rooms')->where('id', $id)->delete();

        return response()->json(['status' => true, 'message' => 'Room deleted successfully.']);
    }
}