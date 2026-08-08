<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentReportController extends Controller
{
    /**
     * Show the Payment Report page
     */
    public function index()
    {
        // Dropdown data (bookings with guest + room info for the filter select)
        $bookings = DB::table('bookings')
            ->join('customers', 'bookings.customer_id', '=', 'customers.id')
            ->join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->select('bookings.id', 'customers.name as guest_name', 'rooms.room_number', 'bookings.check_in_date')
            ->orderByDesc('bookings.id')
            ->get();

        return view('reports.payment_report', compact('bookings'));
    }

    /**
     * Return filtered payment report data (AJAX)
     */
    public function getData(Request $request)
    {
        $query = DB::table('payments')
            ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
            ->join('customers', 'bookings.customer_id', '=', 'customers.id')
            ->join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->select(
                'payments.id',
                'bookings.booking_no',
                'customers.name as guest_name',
                'rooms.room_number',
                'payments.amount',
                'payments.payment_method',
                'payments.payment_type',
                'payments.transaction_id',
                'payments.status',
                'payments.created_at'
            );

        // Filter: Booking
        if ($request->filled('booking_id')) {
            $query->where('payments.booking_id', $request->booking_id);
        }

        // Filter: Payment Method
        if ($request->filled('payment_method')) {
            $query->where('payments.payment_method', $request->payment_method);
        }

        // Filter: Payment Type
        if ($request->filled('payment_type')) {
            $query->where('payments.payment_type', $request->payment_type);
        }

        // Filter: Status
        if ($request->filled('status')) {
            $query->where('payments.status', $request->status);
        }

        // Filter: Date range
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween(DB::raw('DATE(payments.created_at)'), [$request->from_date, $request->to_date]);
        } elseif ($request->filled('from_date')) {
            $query->whereDate('payments.created_at', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $query->whereDate('payments.created_at', '<=', $request->to_date);
        }

        $payments = $query->orderByDesc('payments.id')->get();

        // Summary cards
        $summary = [
            'total_payments' => $payments->count(),
            'total_paid'     => $payments->where('status', 'paid')->sum('amount'),
            'total_pending'  => $payments->where('status', 'pending')->sum('amount'),
            'total_failed'   => $payments->where('status', 'failed')->sum('amount'),
        ];

        return response()->json([
            'data' => $payments,
            'summary' => $summary,
        ]);
    }
}