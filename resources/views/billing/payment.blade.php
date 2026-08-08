<style>
    #paymentTable th,
    #paymentTable td {
        padding: 4px 6px !important;
        font-size: 12px !important;
    }

    .text-error {
        color: red;
    }
</style>

@include('partials.header')

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->
    @include('partials.sidebar')
    <!-- [ Main Content ] start -->
    <div class="pc-container">
        <div class="pc-content">
            <!-- [ breadcrumb ] start -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">

                        <!-- Heading Left -->
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h4 class="mb-0">Payment</h4>
                            </div>
                        </div>

                        <!-- Breadcrumb Right -->
                        <div class="col-md-6 text-end">
                            <ul class="breadcrumb justify-content-end mb-0">
                                <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0)">Payment</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Payment Management</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <!-- [ Main Content ] start -->
            <div class="row">
                <div class="col-md-12">

                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 id="formTitle">Payment Management</h5>
                        </div>

                        <div class="card-body">

                            <form id="PaymentForm">

                                <input type="hidden" id="id" name="id">

                                <div class="row g-3">

                                    <div class="col-md-3">
                                        <label class="form-label">Booking <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-sm" name="booking_id" id="booking_id">

                                            <option value="">Select Booking</option>

                                            @foreach($bookings as $booking)

                                            <option value="{{ $booking->id }}" data-total="{{ $booking->total_amount ?? 0 }}">
                                                #{{ $booking->id }}
                                                - {{ $booking->guest_name ?? 'N/A' }}
                                                (Room {{ $booking->room_number ?? 'N/A' }})
                                            </option>

                                            @endforeach

                                        </select>
                                        <small class="text-danger error-booking_id"></small>
                                        <small class="text-muted" id="bookingTotalHint"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Amount <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" class="form-control form-control-sm" id="amount" name="amount" placeholder="0.00">
                                        <small class="text-danger error-amount"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Method</label>
                                        <select class="form-select form-select-sm" id="payment_method" name="payment_method">
                                            <option value="cash">Cash</option>
                                            <option value="stripe">Card </option>
                                            <option value="jazzcash">JazzCash</option>
                                            <option value="easypaisa">EasyPaisa</option>
                                        </select>
                                        <small class="text-danger error-payment_method"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Payment Type</label>
                                        <select class="form-select form-select-sm" id="payment_type" name="payment_type">
                                            <option value="advance">Advance</option>
                                            <option value="full">Full</option>
                                            <option value="extra">Extra</option>
                                        </select>
                                        <small class="text-danger error-payment_type"></small>
                                    </div>

                                    <div class="col-md-3" id="transactionIdWrap">
                                        <label class="form-label">Transaction ID</label>
                                        <input type="text" class="form-control form-control-sm" id="transaction_id" name="transaction_id" placeholder="Optional">
                                        <small class="text-danger error-transaction_id"></small>
                                    </div>

                                    <div class="col-md-2" id="statusWrap">
                                        <label class="form-label">Status</label>
                                        <select class="form-select form-select-sm" id="status" name="status">
                                            <option value="paid">Paid</option>
                                            <option value="pending">Pending</option>
                                            <option value="failed">Failed</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label d-block">&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-sm w-100" id="btnSavePayment">
                                            <i class="ti ti-device-floppy"></i> Save Payment
                                        </button>
                                        <button type="button" class="btn btn-success btn-sm w-100 d-none" id="btnPayWithCard">
                                            <i class="ti ti-credit-card"></i> Pay with Card
                                        </button>
                                    </div>

                                </div>
                                <small class="text-muted d-none" id="cardHint">Card payments are processed securely by Stripe — you'll be redirected to a hosted payment page, and the record here will appear automatically once payment succeeds.</small>

                            </form>

                        </div>

                        <div class="table-responsive card-body mt-3">

                            <table id="paymentTable" class="table table-bordered table-hover table-sm" style="width:100%;font-size:13px;">

                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Booking</th>
                                        <th>Guest</th>
                                        <th>Room</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Type</th>
                                        <th>Transaction ID</th>
                                        <th>Status</th>
                                        <th width="160">Action</th>
                                    </tr>
                                </thead>

                                <tbody id="showPayments">
                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>
            </div>

            <!-- Edit Payment Modal -->
            <div class="modal fade" id="editPaymentModal" tabindex="-1" aria-labelledby="editPaymentModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">

                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title text-white" id="editPaymentModalLabel"><i class="ti ti-edit"></i> Edit Payment</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <form id="updatePaymentForm">

                                <input type="hidden" name="id" id="edit_id">

                                <div class="row g-3">

                                    <div class="col-md-4">
                                        <label class="form-label">Booking <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-sm" id="edit_booking_id" name="booking_id">
                                            <option value="">Select Booking</option>
                                            @foreach($bookings as $booking)
                                                <option value="{{ $booking->id }}">
                                                    #{{ $booking->id }} - {{ $booking->guest_name ?? 'N/A' }} (Room {{ $booking->room_number ?? 'N/A' }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-danger error-edit_booking_id"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Amount <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" class="form-control form-control-sm" id="edit_amount" name="amount">
                                        <small class="text-danger error-edit_amount"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Method</label>
                                        <select class="form-select form-select-sm" id="edit_payment_method" name="payment_method">
                                            <option value="cash">Cash</option>
                                            <option value="stripe">Card (Stripe)</option>
                                            <option value="jazzcash">JazzCash</option>
                                            <option value="easypaisa">EasyPaisa</option>
                                        </select>
                                        <small class="text-danger error-edit_payment_method"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Payment Type</label>
                                        <select class="form-select form-select-sm" id="edit_payment_type" name="payment_type">
                                            <option value="advance">Advance</option>
                                            <option value="full">Full</option>
                                            <option value="extra">Extra</option>
                                        </select>
                                        <small class="text-danger error-edit_payment_type"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Status</label>
                                        <select class="form-select form-select-sm" id="edit_status" name="status">
                                            <option value="paid">Paid</option>
                                            <option value="pending">Pending</option>
                                            <option value="failed">Failed</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Transaction ID</label>
                                        <input type="text" class="form-control form-control-sm" id="edit_transaction_id" name="transaction_id">
                                        <small class="text-danger error-edit_transaction_id"></small>
                                    </div>

                                </div>

                            </form>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary btn-sm" id="btnUpdatePayment">
                                <i class="ti ti-device-floppy"></i> Update Payment
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Invoice Preview Modal -->
            <div class="modal fade" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title text-white" id="invoiceModalLabel"><i class="ti ti-file-invoice"></i> Invoice</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" id="invoiceModalBody">
                            <div class="text-center text-muted py-4">Loading invoice...</div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                            <a href="#" target="_blank" id="btnPrintInvoice" class="btn btn-primary btn-sm">
                                <i class="ti ti-printer"></i> Print Invoice
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content border-danger">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title text-white" id="deleteModalLabel">
                                <i class="zmdi zmdi-alert-triangle"></i> Confirm Delete
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <p class="mb-0">Are you sure you want to delete this payment? This action cannot be undone.</p>
                        </div>
                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" id="confirmDeleteBtn" class="btn btn-danger">Delete</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Toast Notifications -->
            <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1080;">
                <div id="appToast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body" id="appToastBody"></div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            </div>
        </div>


        <!-- jQuery CDN (latest 3.x version) -->
        <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

        <script>
        $(function () {

            let deleteId = null;

            // ---------------- TOAST HELPER ----------------
            function showToast(message, type = 'success') {
                const $toast = $('#appToast');
                $toast.removeClass('text-bg-success text-bg-danger text-bg-warning')
                      .addClass('text-bg-' + type);
                $('#appToastBody').text(message);
                const toast = new bootstrap.Toast($toast[0], { delay: 3500 });
                toast.show();
            }

            const statusBadge = (status) => {
                const map = {
                    'pending': 'secondary',
                    'paid': 'success',
                    'failed': 'danger',
                };
                const color = map[status] || 'secondary';
                return `<span class="badge bg-${color}">${status ?? '-'}</span>`;
            };

            const formatDate = (value) => {
                if (!value) return '-';
                return value.substring(0, 10);
            };

            // show the selected booking's total amount as a hint
            $('#booking_id').on('change', function () {
                const total = $(this).find(':selected').data('total');
                $('#bookingTotalHint').text(total ? 'Booking total: ' + total : '');
            });

            // toggle between "Save Payment" (manual) and "Pay with Card" (Stripe)
            function toggleCardMode() {
                const isCard = $('#payment_method').val() === 'stripe';
                $('#btnSavePayment').toggleClass('d-none', isCard);
                $('#btnPayWithCard').toggleClass('d-none', !isCard);
                $('#cardHint').toggleClass('d-none', !isCard);
                $('#transactionIdWrap, #statusWrap').toggleClass('d-none', isCard);
            }
            $('#payment_method').on('change', toggleCardMode);
            toggleCardMode();

            // ---------------- LOAD LIST ----------------
            function loadPayments() {
                $.ajax({
                    url: "{{ route('payments.list') }}",
                    method: 'GET',
                    success: function (res) {
                        let rows = '';

                        if (res.data.length === 0) {
                            rows = `<tr><td colspan="11" class="text-center">No payments found</td></tr>`;
                        }

                        $.each(res.data, function (i, payment) {
                            rows += `<tr>
                                <td>${i + 1}</td>
                                <td>#${payment.booking_id}</td>
                                <td>${payment.guest_name ?? '-'}</td>
                                <td>${payment.room_number ?? '-'}</td>
                                <td>${formatDate(payment.created_at)}</td>
                                <td>${payment.amount}</td>
                                <td>${payment.payment_method ?? '-'}</td>
                                <td>${payment.payment_type ?? '-'}</td>
                                <td>${payment.transaction_id ?? '-'}</td>
                                <td>${statusBadge(payment.status)}</td>
                                <td>
                                    <button class="btn btn-dark btn-sm btnViewInvoice" data-booking="${payment.booking_id}" title="View Invoice"><i class="ti ti-file-invoice"></i></button>
                                    <button class="btn btn-primary btn-sm btnEdit" data-id="${payment.id}" title="Edit"><i class="ti ti-edit"></i></button>
                                    <button class="btn btn-danger btn-sm btnDelete" data-id="${payment.id}" title="Delete"><i class="ti ti-trash"></i></button>
                                </td>
                            </tr>`;
                        });

                        $('#showPayments').html(rows);
                    },
                    error: function () {
                        $('#showPayments').html(`<tr><td colspan="11" class="text-center text-danger">Unable to load payments</td></tr>`);
                    }
                });
            }

            loadPayments();

            // ---------------- CREATE PAYMENT (manual: Cash/Bank/JazzCash/EasyPaisa) ----------------
            $('#PaymentForm').on('submit', function (e) {
                e.preventDefault();

                if ($('#payment_method').val() === 'stripe') {
                    return; // handled by btnPayWithCard instead
                }

                $('.text-danger[class*="error-"]').text('');

                $.ajax({
                    url: "{{ route('payments.store') }}",
                    method: 'POST',
                    data: $(this).serialize() + "&_token={{ csrf_token() }}",
                    success: function (res) {
                        if (res.status) {
                            showToast(res.message, 'success');
                            $('#PaymentForm')[0].reset();
                            $('#bookingTotalHint').text('');
                            toggleCardMode();
                            loadPayments();
                        } else {
                            $.each(res.errors, function (field, messages) {
                                $('.error-' + field).text(messages[0]);
                            });
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function (field, messages) {
                                $('.error-' + field).text(messages[0]);
                            });
                            return;
                        }
                        const msg = xhr.responseJSON && xhr.responseJSON.message
                            ? xhr.responseJSON.message
                            : 'Payment could not be saved due to a server error.';
                        showToast(msg, 'danger');
                    }
                });
            });

            // ---------------- PAY WITH CARD (Stripe Checkout) ----------------
            $('#btnPayWithCard').on('click', function () {
                $('.text-danger[class*="error-"]').text('');

                const $btn = $(this).prop('disabled', true);

                $.ajax({
                    url: "{{ route('payments.checkout.start') }}",
                    method: 'POST',
                    data: {
                        booking_id: $('#booking_id').val(),
                        amount: $('#amount').val(),
                        payment_type: $('#payment_type').val(),
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (res) {
                        if (res.status && res.checkout_url) {
                            window.location.href = res.checkout_url; // redirect to Stripe
                        } else {
                            $.each(res.errors || {}, function (field, messages) {
                                $('.error-' + field).text(messages[0]);
                            });
                            $btn.prop('disabled', false);
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function (field, messages) {
                                $('.error-' + field).text(messages[0]);
                            });
                        } else {
                            showToast('Could not start card payment.', 'danger');
                        }
                        $btn.prop('disabled', false);
                    }
                });
            });

            // ---------------- EDIT ----------------
            $(document).on('click', '.btnEdit', function () {
                const id = $(this).data('id');

                $.ajax({
                    url: "{{ url('payments') }}/" + id + "/edit",
                    method: 'GET',
                    success: function (res) {
                        if (res.status) {
                            $('#edit_id').val(res.data.id);
                            $('#edit_booking_id').val(res.data.booking_id);
                            $('#edit_amount').val(res.data.amount);
                            $('#edit_payment_method').val(res.data.payment_method);
                            $('#edit_payment_type').val(res.data.payment_type);
                            $('#edit_transaction_id').val(res.data.transaction_id);
                            $('#edit_status').val(res.data.status);
                            $('.text-danger[class*="error-edit_"]').text('');

                            $('#editPaymentModal').modal('show');
                        }
                    },
                    error: function () {
                        showToast('Unable to load this payment.', 'danger');
                    }
                });
            });

            // ---------------- UPDATE ----------------
            $('#btnUpdatePayment').on('click', function () {
                $('.text-danger[class*="error-edit_"]').text('');

                const id = $('#edit_id').val();

                $.ajax({
                    url: "{{ url('payments') }}/" + id,
                    method: 'PUT',
                    data: $('#updatePaymentForm').serialize() + "&_token={{ csrf_token() }}",
                    success: function (res) {
                        if (res.status) {
                            showToast(res.message, 'success');
                            $('#editPaymentModal').modal('hide');
                            loadPayments();
                        } else {
                            $.each(res.errors, function (field, messages) {
                                $('.error-edit_' + field).text(messages[0]);
                            });
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422 && xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function (field, messages) {
                                $('.error-edit_' + field).text(messages[0]);
                            });
                            return;
                        }
                        const msg = xhr.responseJSON && xhr.responseJSON.message
                            ? xhr.responseJSON.message
                            : 'Update failed. Please try again.';
                        showToast(msg, 'danger');
                    }
                });
            });

            // ---------------- VIEW INVOICE ----------------
            $(document).on('click', '.btnViewInvoice', function () {
                const bookingId = $(this).data('booking');

                $('#invoiceModalBody').html('<div class="text-center text-muted py-4">Loading invoice...</div>');
                $('#btnPrintInvoice').attr('href', "{{ url('invoices') }}/" + bookingId + "/print");
                $('#invoiceModal').modal('show');

                $.ajax({
                    url: "{{ url('invoices') }}/" + bookingId,
                    method: 'GET',
                    success: function (res) {
                        if (!res.status) {
                            $('#invoiceModalBody').html('<div class="text-center text-muted py-4">' + res.message + '</div>');
                            return;
                        }

                        const inv = res.data.invoice;
                        const booking = res.data.booking;
                        let paymentRows = '';

                        $.each(res.data.payments, function (i, p) {
                            paymentRows += `<tr>
                                <td>${i + 1}</td>
                                <td>${formatDate(p.created_at)}</td>
                                <td>${p.amount}</td>
                                <td>${p.payment_method}</td>
                                <td>${p.payment_type}</td>
                                <td>${statusBadge(p.status)}</td>
                            </tr>`;
                        });

                        $('#invoiceModalBody').html(`
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <strong>Invoice #:</strong> ${inv.invoice_number}<br>
                                    <strong>Guest:</strong> ${booking.guest_name ?? '-'}<br>
                                    <strong>Room:</strong> ${booking.room_number ?? '-'}
                                </div>
                                <div class="text-end">
                                    <strong>Total:</strong> ${inv.total_amount}<br>
                                    <strong class="text-success">Paid:</strong> ${inv.paid_amount}<br>
                                    <strong class="text-danger">Due:</strong> ${inv.due_amount}
                                </div>
                            </div>
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th><th>Date</th><th>Amount</th><th>Method</th><th>Type</th><th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>${paymentRows || '<tr><td colspan="6" class="text-center">No payments yet</td></tr>'}</tbody>
                            </table>
                        `);
                    },
                    error: function (xhr) {
                        const msg = xhr.responseJSON && xhr.responseJSON.message
                            ? xhr.responseJSON.message
                            : 'Unable to load invoice.';
                        $('#invoiceModalBody').html('<div class="text-center text-danger py-4">' + msg + '</div>');
                    }
                });
            });

            // ---------------- DELETE ----------------
            $(document).on('click', '.btnDelete', function () {
                deleteId = $(this).data('id');
                $('#deleteModal').modal('show');
            });

            $('#confirmDeleteBtn').on('click', function () {
                if (!deleteId) return;

                $('#deleteModal').modal('hide');

                $.ajax({
                    url: "{{ url('payments') }}/" + deleteId,
                    method: 'DELETE',
                    data: { _token: "{{ csrf_token() }}" },
                    success: function (res) {
                        showToast(res.message, 'success');
                        deleteId = null;
                        loadPayments();
                    },
                    error: function (xhr) {
                        const msg = xhr.responseJSON && xhr.responseJSON.message
                            ? xhr.responseJSON.message
                            : 'Delete failed. Please try again.';
                        showToast(msg, 'danger');
                    }
                });
            });

        });
        </script>

        @include('partials.footer')
</body>
<!-- [Body] end -->

</html>