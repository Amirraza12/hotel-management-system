<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingReportController extends Controller
{
    /**
     * Show the Booking Report page
     */
    public function index()
    {
        // Dropdown data
        $rooms = DB::table('rooms')->orderBy('room_number')->get();
        $roomTypes = DB::table('room_types')->orderBy('name')->get();

        return view('reports.booking_report', compact('rooms', 'roomTypes'));
    }

    /**
     * Return filtered booking report data (AJAX)
     */
    public function getData(Request $request)
    {
        $query = DB::table('bookings')
            ->join('customers', 'bookings.customer_id', '=', 'customers.id')
            ->join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->select(
                'bookings.id',
                'bookings.booking_no',
                'customers.name as guest_name',
                'customers.phone as guest_phone',
                'rooms.room_number',
                'room_types.name as room_type',
                'bookings.check_in_date',
                'bookings.check_out_date',
                'bookings.status',
                'bookings.total_amount',
                'bookings.advance_amount',
                'bookings.created_at'
            );

        // Filter: Guest name / phone / booking no
        if ($request->filled('search_text')) {
            $search = $request->search_text;
            $query->where(function ($q) use ($search) {
                $q->where('customers.name', 'like', "%{$search}%")
                    ->orWhere('customers.phone', 'like', "%{$search}%")
                    ->orWhere('bookings.booking_no', 'like', "%{$search}%");
            });
        }

        // Filter: Room
        if ($request->filled('room_id')) {
            $query->where('bookings.room_id', $request->room_id);
        }

        // Filter: Room Type
        if ($request->filled('room_type_id')) {
            $query->where('rooms.room_type_id', $request->room_type_id);
        }

        // Filter: Status
        if ($request->filled('status')) {
            $query->where('bookings.status', $request->status);
        }

        // Filter: Date range (check-in date)
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('bookings.check_in_date', [$request->from_date, $request->to_date]);
        } elseif ($request->filled('from_date')) {
            $query->whereDate('bookings.check_in_date', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $query->whereDate('bookings.check_in_date', '<=', $request->to_date);
        }

        $bookings = $query->orderByDesc('bookings.id')->get();

        // Summary cards (Query Builder aggregates on same filtered base)
        $summary = [
            'total_bookings'  => $bookings->count(),
            'total_revenue'   => $bookings->sum('total_amount'),
            'total_advance'   => $bookings->sum('advance_amount'),
            'checked_in'      => $bookings->where('status', 'Checked In')->count(),
            'checked_out'     => $bookings->where('status', 'Checked Out')->count(),
            'cancelled'       => $bookings->where('status', 'Cancelled')->count(),
        ];

        return response()->json([
            'data' => $bookings,
            'summary' => $summary,
        ]);
    }
}