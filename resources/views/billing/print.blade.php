<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #222; margin: 40px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #222; padding-bottom: 16px; margin-bottom: 24px; }
        .header h1 { margin: 0; font-size: 22px; }
        .header .invoice-no { text-align: right; font-size: 14px; color: #555; }
        .section { margin-bottom: 24px; }
        .section h3 { font-size: 13px; text-transform: uppercase; color: #888; margin-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #ddd; padding: 8px 10px; font-size: 13px; text-align: left; }
        th { background: #f5f5f5; }
        .totals { width: 300px; margin-left: auto; margin-top: 16px; }
        .totals table td { border: none; padding: 4px 10px; }
        .totals .grand td { font-weight: bold; border-top: 2px solid #222; }
        .due { color: #b00020; }
        .paid { color: #1a7f37; }
        .print-btn { margin-bottom: 20px; }
        @media print {
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

    <button class="btn print-btn" onclick="window.print()">Print</button>

    <div class="header">
        <div>
            <h1>Hotel Invoice</h1>
            <div>Room {{ $booking->room_number ?? '-' }}</div>
        </div>
        <div class="invoice-no">
            <div><strong>Invoice #:</strong> {{ $invoice->invoice_number }}</div>
            <div><strong>Date:</strong> {{ \Illuminate\Support\Carbon::parse($invoice->generated_at)->format('d M, Y') }}</div>
        </div>
    </div>

    <div class="section">
        <h3>Bill To</h3>
        <div>{{ $booking->guest_name ?? '-' }}</div>
        <div>{{ $booking->guest_phone ?? '-' }}</div>
    </div>

    <div class="section">
        <h3>Stay Details</h3>
        <table>
            <tr>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Room</th>
            </tr>
            <tr>
                <td>{{ $booking->check_in_date ?? '-' }}</td>
                <td>{{ $booking->check_out_date ?? '-' }}</td>
                <td>{{ $booking->room_number ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h3>Payment History</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Type</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $i => $payment)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($payment->created_at)->format('d M, Y') }}</td>
                        <td>{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ $payment->payment_method }}</td>
                        <td>{{ $payment->payment_type }}</td>
                        <td>{{ $payment->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;">No payments recorded yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="totals">
        <table>
            <tr><td>Total Amount</td><td>{{ number_format($invoice->total_amount, 2) }}</td></tr>
            <tr><td class="paid">Paid Amount</td><td class="paid">{{ number_format($invoice->paid_amount, 2) }}</td></tr>
            <tr class="grand"><td class="due">Due Amount</td><td class="due">{{ number_format($invoice->due_amount, 2) }}</td></tr>
        </table>
    </div>

</body>
</html>