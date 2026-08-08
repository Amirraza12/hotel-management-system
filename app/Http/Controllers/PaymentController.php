<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Stripe;
use Stripe\Webhook;

/*
|--------------------------------------------------------------------------
| PaymentController
|--------------------------------------------------------------------------
| Tables used:
|  payments : id, booking_id, amount, payment_method, payment_type,
|             transaction_id, status, gateway, gateway_session_id,
|             gateway_payment_intent_id, created_at, updated_at
|  invoices : id, booking_id, invoice_number, total_amount, paid_amount,
|             due_amount, generated_at, created_at, updated_at
|
| Cash / Bank / JazzCash / EasyPaisa -> manual entry (staff records it, as before).
| Card -> real Stripe Checkout flow. Nothing is written to `payments` until
| Stripe confirms the money actually moved (via webhook, with the success
| redirect as a fast-path fallback). Invoice sync runs after every write,
| same as before.
|--------------------------------------------------------------------------
*/
class PaymentController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Payment screen.
     */
    public function index()
    {
        $bookings = DB::table('bookings')
            ->leftJoin('customers', 'bookings.customer_id', '=', 'customers.id')
            ->leftJoin('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->select(
                'bookings.id',
                'bookings.total_amount',
                'customers.name as guest_name',
                'rooms.room_number'
            )
            ->orderByDesc('bookings.id')
            ->get();

        return view('billing.payment', compact('bookings'));
    }

    /**
     * AJAX: payments joined with booking / guest / room for display.
     */
    public function getData()
    {
        $payments = DB::table('payments')
            ->leftJoin('bookings', 'payments.booking_id', '=', 'bookings.id')
            ->leftJoin('customers', 'bookings.customer_id', '=', 'customers.id')
            ->leftJoin('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->select(
                'payments.id',
                'payments.booking_id',
                'payments.amount',
                'payments.payment_method',
                'payments.payment_type',
                'payments.transaction_id',
                'payments.status',
                'payments.gateway',
                'payments.created_at',
                'bookings.total_amount as booking_total',
                'customers.name as guest_name',
                'rooms.room_number'
            )
            ->orderByDesc('payments.id')
            ->get();

        return response()->json(['status' => true, 'data' => $payments]);
    }

    /**
     * Save a new MANUAL payment (Cash / Bank / JazzCash / EasyPaisa) and
     * keep the booking's invoice in sync. Card payments do NOT come through
     * here — see startCardCheckout() / stripeWebhook().
     */
    public function store(Request $request)
    {
        if ($request->payment_method === 'stripe') {
            return response()->json([
                'status' => false,
                'errors' => ['payment_method' => ['Card payments must go through the "Pay with Card" button.']],
            ], 422);
        }

        $validator = $this->validatePayment($request);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $id = DB::table('payments')->insertGetId([
            'booking_id'     => $request->booking_id,
            'amount'         => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_type'   => $request->payment_type,
            'transaction_id' => $request->transaction_id,
            'status'         => $request->status ?: 'paid',
            'gateway'        => null,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        $this->syncInvoiceForBooking($request->booking_id);

        return response()->json(['status' => true, 'message' => 'Payment recorded successfully.', 'id' => $id]);
    }

    /**
     * AJAX: return a single payment (for the edit modal).
     */
    public function edit($id)
    {
        $payment = DB::table('payments')->where('id', $id)->first();

        if (!$payment) {
            return response()->json(['status' => false, 'message' => 'Payment not found.'], 404);
        }

        return response()->json(['status' => true, 'data' => $payment]);
    }

    /**
     * Update an existing payment and re-sync the invoice.
     * (Gateway-sourced payments can still have their type/status edited by
     * staff, e.g. marking a card payment as Refunded after a manual Stripe
     * refund, but the amount/transaction id of a gateway row should not be
     * hand-edited — that would desync it from what Stripe actually recorded.)
     */
    public function update(Request $request, $id)
    {
        $payment = DB::table('payments')->where('id', $id)->first();

        if (!$payment) {
            return response()->json(['status' => false, 'message' => 'Payment not found.'], 404);
        }

        $validator = $this->validatePayment($request);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        if ($payment->gateway && ((float) $request->amount !== (float) $payment->amount)) {
            return response()->json([
                'status' => false,
                'errors' => ['amount' => ['This payment was processed by Stripe — amount cannot be edited manually. Issue a refund in Stripe instead.']],
            ], 422);
        }

        DB::table('payments')->where('id', $id)->update([
            'booking_id'     => $request->booking_id,
            'amount'         => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_type'   => $request->payment_type,
            'transaction_id' => $request->transaction_id,
            'status'         => $request->status ?: 'paid',
            'updated_at'     => now(),
        ]);

        // old booking's invoice (in case booking was changed) and the new one
        $this->syncInvoiceForBooking($payment->booking_id);
        $this->syncInvoiceForBooking($request->booking_id);

        return response()->json(['status' => true, 'message' => 'Payment updated successfully.']);
    }

    /**
     * Delete a payment and re-sync the invoice.
     */
    public function destroy($id)
    {
        $payment = DB::table('payments')->where('id', $id)->first();

        if (!$payment) {
            return response()->json(['status' => false, 'message' => 'Payment not found.'], 404);
        }

        DB::table('payments')->where('id', $id)->delete();

        $this->syncInvoiceForBooking($payment->booking_id);

        return response()->json(['status' => true, 'message' => 'Payment deleted successfully.']);
    }

    /**
     * AJAX: return the invoice summary for a booking (used by the "View Invoice" button).
     */
    public function viewInvoice($bookingId)
    {
        $invoice = DB::table('invoices')->where('booking_id', $bookingId)->first();

        if (!$invoice) {
            return response()->json(['status' => false, 'message' => 'No invoice found for this booking yet.'], 404);
        }

        $booking = DB::table('bookings')
            ->leftJoin('customers', 'bookings.customer_id', '=', 'customers.id')
            ->leftJoin('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->select('bookings.*', 'customers.name as guest_name', 'customers.phone as guest_phone', 'rooms.room_number')
            ->where('bookings.id', $bookingId)
            ->first();

        $payments = DB::table('payments')
            ->where('booking_id', $bookingId)
            ->orderBy('created_at')
            ->get();

        return response()->json([
            'status' => true,
            'data' => [
                'invoice' => $invoice,
                'booking' => $booking,
                'payments' => $payments,
            ],
        ]);
    }

    /**
     * Printable invoice page.
     */
    public function printInvoice($bookingId)
    {
        $invoice = DB::table('invoices')->where('booking_id', $bookingId)->first();

        abort_if(!$invoice, 404, 'Invoice not found for this booking.');

        $booking = DB::table('bookings')
            ->leftJoin('customers', 'bookings.customer_id', '=', 'customers.id')
            ->leftJoin('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->select('bookings.*', 'customers.name as guest_name', 'customers.phone as guest_phone', 'rooms.room_number')
            ->where('bookings.id', $bookingId)
            ->first();

        $payments = DB::table('payments')
            ->where('booking_id', $bookingId)
            ->orderBy('created_at')
            ->get();

        return view('billing.print', compact('invoice', 'booking', 'payments'));
    }

    /* -----------------------------------------------------------------
     |  STRIPE CARD PAYMENTS
     | ----------------------------------------------------------------- */

    /**
     * AJAX: create a Stripe Checkout Session for a booking and return the
     * hosted payment page URL. The front end redirects the browser there.
     * No payment row is created yet — that only happens once Stripe
     * confirms the charge (webhook, with success-redirect as fallback).
     */
    public function startCardCheckout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id'   => 'required|integer|exists:bookings,id',
            'amount'       => 'required|numeric|min:0.01',
            'payment_type' => 'required|string|in:advance,full,extra',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $booking = DB::table('bookings')
            ->leftJoin('customers', 'bookings.customer_id', '=', 'customers.id')
            ->select('bookings.*', 'customers.name as guest_name')
            ->where('bookings.id', $request->booking_id)
            ->first();

        try {
            $session = StripeSession::create([
                'mode' => 'payment',
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => config('services.stripe.currency', 'usd'),
                        'unit_amount' => (int) round($request->amount * 100), // smallest currency unit
                        'product_data' => [
                            'name' => 'Booking #' . $booking->id . ' — ' . ($booking->guest_name ?? 'Guest'),
                            'description' => $request->payment_type . ' payment',
                        ],
                    ],
                    'quantity' => 1,
                ]],
                'metadata' => [
                    'booking_id'   => $booking->id,
                    'payment_type' => $request->payment_type,
                ],
                'success_url' => route('payments.checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'  => route('payments.index'),
            ]);
        } catch (\Exception $e) {
            Log::error('Stripe checkout session creation failed: ' . $e->getMessage());
            return response()->json(['status' => false, 'message' => 'Could not start card payment. Please try again.'], 500);
        }

        return response()->json(['status' => true, 'checkout_url' => $session->url]);
    }

    /**
     * Browser lands here after Stripe Checkout completes. This is a
     * fast-path so the UI can show "paid" immediately — the webhook below
     * is the source of truth and will create the row if this doesn't.
     */
    public function checkoutSuccess(Request $request)
    {
        $sessionId = $request->query('session_id');

        if ($sessionId) {
            try {
                $session = StripeSession::retrieve($sessionId);
                if ($session->payment_status === 'paid') {
                    $this->recordStripePayment($session);
                }
            } catch (\Exception $e) {
                Log::error('Stripe checkout success handling failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('payments.index')->with('status', 'Card payment received. Thank you!');
    }

    /**
     * Stripe webhook endpoint (add this URL in the Stripe Dashboard).
     * This is the authoritative place payment rows get created for Card —
     * it works even if the guest closes the tab before the redirect fires.
     */
    public function stripeWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (SignatureVerificationException $e) {
            Log::warning('Stripe webhook signature verification failed.');
            return response('Invalid signature', 400);
        } catch (\Exception $e) {
            Log::error('Stripe webhook error: ' . $e->getMessage());
            return response('Webhook error', 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            if ($session->payment_status === 'paid') {
                $this->recordStripePayment($session);
            }
        }

        return response('OK', 200);
    }

    /**
     * Idempotently turn a completed Stripe Checkout Session into a
     * `payments` row (keyed on gateway_session_id so the redirect and the
     * webhook can both call this safely without double-recording).
     */
    private function recordStripePayment($session)
    {
        $exists = DB::table('payments')->where('gateway_session_id', $session->id)->exists();
        if ($exists) {
            return;
        }

        $bookingId = $session->metadata->booking_id ?? null;
        if (!$bookingId) {
            Log::error('Stripe session missing booking_id metadata: ' . $session->id);
            return;
        }

        DB::table('payments')->insert([
            'booking_id'                => $bookingId,
            'amount'                    => $session->amount_total / 100,
            'payment_method'            => 'stripe',
            'payment_type'              => $session->metadata->payment_type ?? 'advance',
            'transaction_id'            => $session->payment_intent,
            'status'                    => 'paid',
            'gateway'                   => 'stripe',
            'gateway_session_id'        => $session->id,
            'gateway_payment_intent_id' => $session->payment_intent,
            'created_at'                => now(),
            'updated_at'                => now(),
        ]);

        $this->syncInvoiceForBooking($bookingId);
    }

    /* -----------------------------------------------------------------
     |  SHARED HELPERS
     | ----------------------------------------------------------------- */

    /**
     * Shared validation rules for store() and update() (manual entries).
     */
    private function validatePayment(Request $request)
    {
        return Validator::make($request->all(), [
            'booking_id'     => 'required|integer|exists:bookings,id',
            'amount'         => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|in:cash,stripe,jazzcash,easypaisa',
            'payment_type'   => 'required|string|in:advance,full,extra',
            'transaction_id' => 'nullable|string|max:100',
            'status'         => 'nullable|string|in:paid,pending,failed',
        ]);
    }

    /**
     * Recalculate paid_amount / due_amount for a booking's invoice,
     * creating the invoice row the first time a payment is made.
     */
    private function syncInvoiceForBooking($bookingId)
    {
        $booking = DB::table('bookings')->where('id', $bookingId)->first();

        if (!$booking) {
            return;
        }

        $totalAmount = $booking->total_amount ?? 0;

        $paidAmount = DB::table('payments')
            ->where('booking_id', $bookingId)
            ->where('status', 'paid')
            ->sum('amount');

        $dueAmount = max($totalAmount - $paidAmount, 0);

        $invoice = DB::table('invoices')->where('booking_id', $bookingId)->first();

        if ($invoice) {
            DB::table('invoices')->where('id', $invoice->id)->update([
                'total_amount' => $totalAmount,
                'paid_amount'  => $paidAmount,
                'due_amount'   => $dueAmount,
                'updated_at'   => now(),
            ]);
        } else {
            $invoiceNumber = 'INV-' . now()->format('ymd') . '-' . str_pad($bookingId, 5, '0', STR_PAD_LEFT);

            DB::table('invoices')->insert([
                'booking_id'     => $bookingId,
                'invoice_number' => $invoiceNumber,
                'total_amount'   => $totalAmount,
                'paid_amount'    => $paidAmount,
                'due_amount'     => $dueAmount,
                'generated_at'   => now(),
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }
    }
}