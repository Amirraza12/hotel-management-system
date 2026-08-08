<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillingController extends Controller
{
    //
    public function index()
    {
        $bookings = DB::table('bookings as b')
            ->join('customers as c', 'c.id', '=', 'b.customer_id')
            ->join('rooms as r', 'r.id', '=', 'b.room_id')
            ->select(
                'b.id',
                'b.booking_no',
                'c.name as guest_name',
                'r.room_number'
            )
            ->whereIn('b.status', ['Confirmed', 'Checked In'])
            ->orderBy('b.id', 'DESC')
            ->get();

        return view('billing.payment', compact('bookings'));
    }

    public function invoice()
    {
        $bookings = DB::table('bookings as b')
            ->join('customers as c', 'c.id', '=', 'b.customer_id')
            ->join('rooms as r', 'r.id', '=', 'b.room_id')
            ->select(
                'b.id',
                'b.check_in_date',
                'b.check_out_date',
                'c.name as guest_name',
                'r.room_number'
            )
            ->where('b.status', 'Checked Out')
            ->orderBy('b.id', 'DESC')
            ->get();

        return view('billing.invoice', compact('bookings'));
    }
}
