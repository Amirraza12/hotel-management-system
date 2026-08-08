<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * NOTE:
     * Ye controller sirf Hotel Management ke data pe hai (Query Builder
     * se, koi Eloquent Model use nahi hui).
     *
     * Table names neeche "standard" guess kar ke likhe hain:
     *   rooms, bookings, guests, payments
     *
     * Agar apke table/column names alag hain, to bas us specific line
     * mein table/column ka naam badal dein — baqi controller waisa hi
     * rahega.
     */
    public function index(Request $request)
    {
        // ---------------- Rooms ----------------
        $totalRooms     = DB::table('rooms')->count();
        $availableRooms = DB::table('rooms')->where('status', 'available')->count();
        $occupiedRooms  = DB::table('rooms')->where('status', 'occupied')->count();

        // ---------------- Bookings ----------------
        $todayCheckIn   = DB::table('bookings')->whereDate('check_in_date', Carbon::today())->count();
        $todayCheckOut  = DB::table('bookings')->whereDate('check_out_date', Carbon::today())->count();
        $activeBookings = DB::table('bookings')->where('status', 'confirmed')->count();

        // ---------------- Guests ----------------
        $totalCustomers = DB::table('customers')->count();

        // ---------------- Revenue ----------------
        $totalRevenue = DB::table('payments')->sum('amount');

        // ---------------- Recent Bookings (last 10) ----------------
        $bookings = DB::table('bookings')
            ->leftJoin('customers', 'customers.id', '=', 'bookings.customer_id')
            ->leftJoin('rooms', 'rooms.id', '=', 'bookings.room_id')
            ->select(
                'bookings.id',
                'bookings.status',
                'bookings.check_in_date',
                'bookings.check_out_date',
                'bookings.total_amount',
                'customers.name as guest_name',
                'rooms.room_number'
            )
            ->orderByDesc('bookings.check_in_date')
            ->limit(10)
            ->get();

        // ---------------- Payment History (last 10) ----------------
        $payments = DB::table('payments')
            ->leftJoin('bookings', 'bookings.id', '=', 'payments.booking_id')
            ->select(
                'payments.booking_id',
                'payments.created_at',
                'payments.amount',
                'payments.payment_method',
            )
            ->orderByDesc('payments.created_at')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalRooms',
            'availableRooms',
            'occupiedRooms',
            'todayCheckIn',
            'todayCheckOut',
            'activeBookings',
            'totalCustomers',
            'totalRevenue',
            'bookings',
            'payments'
        ));
    }
}