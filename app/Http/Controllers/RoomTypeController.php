<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RoomTypeController extends Controller
{
    /**
     * Show the Room Type management page.
     */
    public function index()
    {
        $roomTypes = DB::table('room_types')
                        ->orderBy('id', 'DESC')
                        ->get();

        return view('rooms.room_types', compact('roomTypes'));
    }

    /**
     * AJAX: fetch all room types for the DataTable.
     */
    public function getData()
    {
        $roomTypes = DB::table('room_types')
                        ->orderBy('id', 'DESC')
                        ->get();

        return response()->json([
            'status' => true,
            'data'   => $roomTypes,
        ]);
    }

    /**
     * AJAX: store a new room type.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255|unique:room_types,name',
            'base_price'  => 'nullable|numeric|min:0',
            'capacity'    => 'nullable|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $id = DB::table('room_types')->insertGetId([
            'name'        => $request->name,
            'base_price'  => $request->base_price ?: 0,
            'capacity'    => $request->capacity ?: 0,
            'description' => $request->description,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Room type added successfully.',
            'id'      => $id,
        ]);
    }

    /**
     * AJAX: fetch a single room type (to populate the edit modal).
     */
    public function edit($id)
    {
        $roomType = DB::table('room_types')->where('id', $id)->first();

        if (!$roomType) {
            return response()->json([
                'status'  => false,
                'message' => 'Room type not found.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $roomType,
        ]);
    }

    /**
     * AJAX: update an existing room type.
     */
    public function update(Request $request, $id)
    {
        $exists = DB::table('room_types')->where('id', $id)->exists();

        if (!$exists) {
            return response()->json([
                'status'  => false,
                'message' => 'Room type not found.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'        => [
                'required', 'string', 'max:255',
                Rule::unique('room_types', 'name')->ignore($id),
            ],
            'base_price'  => 'nullable|numeric|min:0',
            'capacity'    => 'nullable|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        DB::table('room_types')->where('id', $id)->update([
            'name'        => $request->name,
            'base_price'  => $request->base_price ?: 0,
            'capacity'    => $request->capacity ?: 0,
            'description' => $request->description,
            'updated_at'  => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Room type updated successfully.',
        ]);
    }

    /**
     * AJAX: delete a room type.
     */
    public function destroy($id)
    {
        $exists = DB::table('room_types')->where('id', $id)->exists();

        if (!$exists) {
            return response()->json([
                'status'  => false,
                'message' => 'Room type not found.',
            ], 404);
        }

        DB::table('room_types')->where('id', $id)->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Room type deleted successfully.',
        ]);
    }
}