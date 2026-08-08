<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = DB::table('bookings')->orderBy('id', 'DESC')->get();
        return view('bookings.bookingView', compact('bookings'));
    }

    /**
     * AJAX: bookings joined with customers + rooms + room_types for display.
     */
    public function getData()
    {
        $bookings = DB::table('bookings')
            ->leftJoin('customers', 'bookings.customer_id', '=', 'customers.id')
            ->leftJoin('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->leftJoin('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->select(
                'bookings.id',
                'bookings.customer_id',
                'bookings.room_id',
                'bookings.check_in_date',
                'bookings.check_out_date',
                'bookings.total_amount',
                'bookings.advance_amount',
                'bookings.status',
                'bookings.notes',
                'customers.name as customer_name',
                'rooms.room_number',
                'room_types.name as room_type_name'
            )
            ->orderBy('bookings.id', 'DESC')
            ->get();

        return response()->json(['status' => true, 'data' => $bookings]);
    }

    public function customersDropdown()
    {
        $customers = DB::table('customers')->orderBy('name')->get(['id', 'name', 'phone']);
        return response()->json(['status' => true, 'data' => $customers]);
    }

    /**
     * Only rooms that are currently "Available" show up for new bookings.
     * (Pass ?all=1 to get every room, e.g. when editing an existing booking.)
     */
    public function roomsDropdown(Request $request)
    {
        $query = DB::table('rooms')
            ->leftJoin('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->select('rooms.id', 'rooms.room_number', 'rooms.status', 'room_types.name as room_type_name', 'room_types.base_price');

        if (!$request->boolean('all')) {
            $query->where('rooms.status', 'Available');
        }

        $rooms = $query->orderBy('rooms.room_number')->get();

        return response()->json(['status' => true, 'data' => $rooms]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id'     => 'required|integer|exists:customers,id',
            'room_id'         => 'required|integer|exists:rooms,id',
            'check_in_date'   => 'required|date',
            'check_out_date'  => 'required|date|after:check_in_date',
            'total_amount'    => 'nullable|numeric|min:0',
            'advance_amount'  => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        DB::table('bookings')->insert([
            'customer_id'    => $request->customer_id,
            'room_id'        => $request->room_id,
            'check_in_date'  => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'total_amount'   => $request->total_amount ?: 0,
            'advance_amount' => $request->advance_amount ?: 0,
            'status'         => 'Confirmed',
            'notes'          => $request->notes,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        // mark room as reserved
        DB::table('rooms')->where('id', $request->room_id)->update(['status' => 'Reserved']);

        return response()->json(['status' => true, 'message' => 'Booking created successfully.']);
    }

    public function edit($id)
    {
        $booking = DB::table('bookings')->where('id', $id)->first();

        if (!$booking) {
            return response()->json(['status' => false, 'message' => 'Booking not found.'], 404);
        }

        return response()->json(['status' => true, 'data' => $booking]);
    }

    public function update(Request $request, $id)
    {
        $booking = DB::table('bookings')->where('id', $id)->first();

        if (!$booking) {
            return response()->json(['status' => false, 'message' => 'Booking not found.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'customer_id'     => 'required|integer|exists:customers,id',
            'room_id'         => 'required|integer|exists:rooms,id',
            'check_in_date'   => 'required|date',
            'check_out_date'  => 'required|date|after:check_in_date',
            'total_amount'    => 'nullable|numeric|min:0',
            'advance_amount'  => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        DB::table('bookings')->where('id', $id)->update([
            'customer_id'    => $request->customer_id,
            'room_id'        => $request->room_id,
            'check_in_date'  => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'total_amount'   => $request->total_amount ?: 0,
            'advance_amount' => $request->advance_amount ?: 0,
            'notes'          => $request->notes,
            'updated_at'     => now(),
        ]);

        return response()->json(['status' => true, 'message' => 'Booking updated successfully.']);
    }

    public function destroy($id)
    {
        $booking = DB::table('bookings')->where('id', $id)->first();

        if (!$booking) {
            return response()->json(['status' => false, 'message' => 'Booking not found.'], 404);
        }

        DB::table('bookings')->where('id', $id)->delete();

        // free up the room again
        DB::table('rooms')->where('id', $booking->room_id)->update(['status' => 'Available']);

        return response()->json(['status' => true, 'message' => 'Booking deleted successfully.']);
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK IN
    |--------------------------------------------------------------------------
    */

    public function check_in()
    {
        $customers = DB::table('customers')
            ->select('id', 'name')
            ->orderBy('name', 'ASC')
            ->get();

        $rooms = DB::table('rooms')
            ->where('status', 'Available')
            ->select('id', 'room_number')
            ->orderBy('room_number', 'ASC')
            ->get();

        return view('bookings.check_in_view', compact('customers', 'rooms'));
    }

    /**
     * AJAX: bookings eligible for check-in (Pending / Confirmed / already Checked In).
     * Filters: customer_id, room_id, check_in_date, status
     */
    public function checkInList(Request $request)
    {
        $query = DB::table('bookings')
            ->leftJoin('customers', 'bookings.customer_id', '=', 'customers.id')
            ->leftJoin('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->select(
                'bookings.id',
                'bookings.customer_id',
                'bookings.room_id',
                'bookings.check_in_date',
                'bookings.check_out_date',
                'bookings.total_amount',
                'bookings.advance_amount',
                'bookings.status',
                'customers.name as customer_name',
                'customers.phone as customer_phone',
                'rooms.room_number'
            )
            ->whereIn('bookings.status', ['Pending', 'Confirmed', 'Checked In']);

        if ($request->filled('customer_id')) {
            $query->where('bookings.customer_id', $request->customer_id);
        }

        if ($request->filled('room_id')) {
            $query->where('bookings.room_id', $request->room_id);
        }

        if ($request->filled('check_in_date')) {
            $query->whereDate('bookings.check_in_date', $request->check_in_date);
        }

        if ($request->filled('status')) {
            $query->where('bookings.status', $request->status);
        }

        $bookings = $query->orderBy('bookings.id', 'DESC')->get();

        return response()->json(['status' => true, 'data' => $bookings]);
    }

    /**
     * AJAX: mark a booking as Checked In, occupy the room.
     */
    public function processCheckIn($id)
    {
        $booking = DB::table('bookings')->where('id', $id)->first();

        if (!$booking) {
            return response()->json(['status' => false, 'message' => 'Booking not found.'], 404);
        }

        if ($booking->status === 'Checked In') {
            return response()->json(['status' => false, 'message' => 'This guest has already been checked in.']);
        }

        DB::transaction(function () use ($booking) {
            DB::table('bookings')->where('id', $booking->id)->update([
                'status'             => 'Checked In',
                'actual_check_in_at' => now(),
                'updated_at'         => now(),
            ]);

            DB::table('rooms')->where('id', $booking->room_id)->update(['status' => 'Occupied']);
        });

        return response()->json(['status' => true, 'message' => 'Guest checked in successfully.']);
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK OUT
    |--------------------------------------------------------------------------
    */

    public function check_out()
    {
        $customers = DB::table('customers')
            ->select('id', 'name')
            ->orderBy('name', 'ASC')
            ->get();

        $rooms = DB::table('rooms')
            ->select('id', 'room_number')
            ->orderBy('room_number', 'ASC')
            ->get();

        return view('bookings.check_out', compact('customers', 'rooms'));
    }

    /**
     * AJAX: bookings eligible for check-out (currently Checked In).
     * Filters: customer_id, room_id, check_out_date
     */
    public function checkOutList(Request $request)
    {
        $query = DB::table('bookings')
            ->leftJoin('customers', 'bookings.customer_id', '=', 'customers.id')
            ->leftJoin('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->leftJoin('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->select(
                'bookings.id',
                'bookings.customer_id',
                'bookings.room_id',
                'bookings.check_in_date',
                'bookings.check_out_date',
                'bookings.total_amount',
                'bookings.advance_amount',
                'bookings.status',
                'customers.name as customer_name',
                'customers.phone as customer_phone',
                'rooms.room_number',
                'room_types.name as room_type_name'
            )
            ->where('bookings.status', 'Checked In');

        if ($request->filled('customer_id')) {
            $query->where('bookings.customer_id', $request->customer_id);
        }

        if ($request->filled('room_id')) {
            $query->where('bookings.room_id', $request->room_id);
        }

        if ($request->filled('check_out_date')) {
            $query->whereDate('bookings.check_out_date', $request->check_out_date);
        }

        $bookings = $query->orderBy('bookings.id', 'DESC')->get();

        return response()->json(['status' => true, 'data' => $bookings]);
    }

    /**
     * AJAX: mark a booking as Checked Out, free the room.
     */
    public function processCheckOut($id)
    {
        $booking = DB::table('bookings')->where('id', $id)->first();

        if (!$booking) {
            return response()->json(['status' => false, 'message' => 'Booking not found.'], 404);
        }

        if ($booking->status === 'Checked Out') {
            return response()->json(['status' => false, 'message' => 'This guest has already been checked out.']);
        }

        DB::transaction(function () use ($booking) {
            DB::table('bookings')->where('id', $booking->id)->update([
                'status'              => 'Checked Out',
                'actual_check_out_at' => now(),
                'updated_at'          => now(),
            ]);

            DB::table('rooms')->where('id', $booking->room_id)->update(['status' => 'Available']);
        });

        return response()->json(['status' => true, 'message' => 'Guest checked out successfully.']);
    }


    /*
    |--------------------------------------------------------------------------
    | GUEST EDIT (shared by both Check In and Check Out screens)
    |--------------------------------------------------------------------------
    */

    /**
     * AJAX: return guest (customer) details for the edit modal, via booking id.
     */
    public function editGuest($id)
    {
        $booking = DB::table('bookings')->where('id', $id)->first();

        if (!$booking) {
            return response()->json(['status' => false, 'message' => 'Booking not found.'], 404);
        }

        $customer = DB::table('customers')->where('id', $booking->customer_id)->first();

        if (!$customer) {
            return response()->json(['status' => false, 'message' => 'Guest not found.'], 404);
        }

        return response()->json(['status' => true, 'data' => $customer]);
    }

    /**
     * AJAX: update guest (customer) details from the edit modal.
     */
    public function updateGuest(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'             => 'required|integer|exists:customers,id',
            'name'           => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'email'          => 'nullable|email|max:255',
            'cnic_passport'  => 'nullable|string|max:50',
            'address'        => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        DB::table('customers')->where('id', $request->id)->update([
            'name'          => $request->name,
            'phone'         => $request->phone,
            'email'         => $request->email,
            'cnic_passport' => $request->cnic_passport,
            'address'       => $request->address,
            'updated_at'    => now(),
        ]);

        return response()->json(['status' => true, 'message' => 'Guest details updated successfully.']);
    }
}