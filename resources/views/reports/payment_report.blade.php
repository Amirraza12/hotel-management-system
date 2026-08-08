    <style>
    #paymentReportTable th,
    #paymentReportTable td {
        padding: 4px 6px !important;
        font-size: 12px !important;
    }

    .text-error {
        color: red;
    }

    .summary-card {
        border-radius: 8px;
    }

    .summary-card h3 {
        margin-bottom: 0;
        font-weight: 600;
    }

    .summary-card small {
        color: #888;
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
                                <h4 class="mb-0">Payment Report</h4>
                            </div>
                        </div>

                        <!-- Breadcrumb Right -->
                        <div class="col-md-6 text-end">
                            <ul class="breadcrumb justify-content-end mb-0">
                                <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0)">Reports</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Payment Report</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            <!-- [ Summary Cards ] start -->
            <div class="row" id="summaryCards">
                <div class="col-md-3 col-6">
                    <div class="card summary-card">
                        <div class="card-body text-center">
                            <small>Total Payments</small>
                            <h3 class="text-primary" id="sumTotalPayments">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card summary-card">
                        <div class="card-body text-center">
                            <small>Total Paid</small>
                            <h3 class="text-success" id="sumTotalPaid">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card summary-card">
                        <div class="card-body text-center">
                            <small>Total Pending</small>
                            <h3 class="text-warning" id="sumTotalPending">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card summary-card">
                        <div class="card-body text-center">
                            <small>Total Failed</small>
                            <h3 class="text-danger" id="sumTotalFailed">0</h3>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Summary Cards ] end -->

            <!-- [ Main Content ] start -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5>Payment Report</h5>
                            <button type="button" class="btn btn-outline-success btn-sm" id="btnExportPayment">
                                <i class="ti ti-download"></i> Export CSV
                            </button>
                        </div>
                        <div class="card-body">
                            <form id="PaymentReportSearchForm">
                                <div class="row g-3">

                                    <!-- Booking -->
                                    <div class="col-md-3">
                                        <label class="form-label">Booking</label>
                                        <select class="form-select form-select-sm" id="booking_id">
                                            <option value="">All Bookings</option>
                                            @foreach($bookings as $booking)
                                            <option value="{{ $booking->id }}">
                                                {{ $booking->guest_name }} |
                                                Room {{ $booking->room_number }} |
                                                {{ date('d-M-Y', strtotime($booking->check_in_date)) }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Payment Method -->
                                    <div class="col-md-2">
                                        <label class="form-label">Method</label>
                                        <select class="form-select form-select-sm" id="payment_method">
                                            <option value="">All</option>
                                            <option value="cash">Cash</option>
                                            <option value="stripe">Stripe</option>
                                            <option value="jazzcash">JazzCash</option>
                                            <option value="easypaisa">EasyPaisa</option>
                                        </select>
                                    </div>

                                    <!-- Payment Type -->
                                    <div class="col-md-2">
                                        <label class="form-label">Type</label>
                                        <select class="form-select form-select-sm" id="payment_type">
                                            <option value="">All</option>
                                            <option value="advance">Advance</option>
                                            <option value="full">Full</option>
                                            <option value="extra">Extra</option>
                                        </select>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-2">
                                        <label class="form-label">Status</label>
                                        <select class="form-select form-select-sm" id="status">
                                            <option value="">All</option>
                                            <option value="paid">Paid</option>
                                            <option value="pending">Pending</option>
                                            <option value="failed">Failed</option>
                                        </select>
                                    </div>

                                    <!-- From -->
                                    <div class="col-md-2">
                                        <label class="form-label">From Date</label>
                                        <input type="date" class="form-control form-control-sm" id="from_date">
                                    </div>

                                    <!-- To -->
                                    <div class="col-md-2">
                                        <label class="form-label">To Date</label>
                                        <input type="date" class="form-control form-control-sm" id="to_date">
                                    </div>

                                    <!-- Search / Reset -->
                                    <div class="col-md-3 d-flex align-items-end gap-2">
                                        <button type="button" class="btn btn-primary btn-sm w-100" id="btnSearchPayment">
                                            <i class="ti ti-search"></i> Search
                                        </button>
                                        <button type="button" class="btn btn-secondary btn-sm w-100" id="btnResetPayment">
                                            <i class="ti ti-refresh"></i> Reset
                                        </button>
                                    </div>

                                </div>
                            </form>
                        </div>

                        <div class="table-responsive card-body mt-3">
                            <table id="paymentReportTable" class="table table-bordered table-hover table-sm" style="width:100%;font-size:13px;">
                                <thead class="table-light">
                                    <tr>
                                        <th width="40">#</th>
                                        <th>Booking No</th>
                                        <th>Guest</th>
                                        <th>Room</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Type</th>
                                        <th>Transaction ID</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody id="showPaymentReport">
                                    <tr>
                                        <td colspan="10" class="text-center">Loading...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
            <!-- [ Main Content ] end -->
        </div>
    </div>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <script>
        function paymentStatusBadge(status) {
            const map = {
                'paid': 'bg-success',
                'pending': 'bg-warning',
                'failed': 'bg-danger'
            };
            const cls = map[status] || 'bg-secondary';
            return `<span class="badge ${cls}">${status}</span>`;
        }

        function loadPaymentReport() {
            const params = {
                booking_id: $('#booking_id').val(),
                payment_method: $('#payment_method').val(),
                payment_type: $('#payment_type').val(),
                status: $('#status').val(),
                from_date: $('#from_date').val(),
                to_date: $('#to_date').val(),
            };

            $('#showPaymentReport').html('<tr><td colspan="10" class="text-center">Loading...</td></tr>');

            $.ajax({
                url: "{{ route('reports.payment.data') }}",
                method: 'GET',
                data: params,
                success: function(res) {
                    let rows = '';
                    if (res.data.length === 0) {
                        rows = '<tr><td colspan="10" class="text-center">No records found</td></tr>';
                    } else {
                        $.each(res.data, function(i, row) {
                            rows += `<tr>
                                <td>${i + 1}</td>
                                <td>${row.booking_no}</td>
                                <td>${row.guest_name}</td>
                                <td>${row.room_number}</td>
                                <td>${parseFloat(row.amount).toFixed(2)}</td>
                                <td>${row.payment_method}</td>
                                <td>${row.payment_type}</td>
                                <td>${row.transaction_id ?? '-'}</td>
                                <td>${paymentStatusBadge(row.status)}</td>
                                <td>${row.created_at}</td>
                            </tr>`;
                        });
                    }
                    $('#showPaymentReport').html(rows);

                    // Summary cards
                    $('#sumTotalPayments').text(res.summary.total_payments);
                    $('#sumTotalPaid').text(parseFloat(res.summary.total_paid).toFixed(2));
                    $('#sumTotalPending').text(parseFloat(res.summary.total_pending).toFixed(2));
                    $('#sumTotalFailed').text(parseFloat(res.summary.total_failed).toFixed(2));
                },
                error: function() {
                    $('#showPaymentReport').html('<tr><td colspan="10" class="text-center text-error">Failed to load data</td></tr>');
                }
            });
        }

        $(document).ready(function() {
            loadPaymentReport();

            $('#btnSearchPayment').on('click', loadPaymentReport);

            $('#btnResetPayment').on('click', function() {
                $('#PaymentReportSearchForm')[0].reset();
                loadPaymentReport();
            });

            $('#btnExportPayment').on('click', function() {
                const params = new URLSearchParams({
                    booking_id: $('#booking_id').val() || '',
                    payment_method: $('#payment_method').val() || '',
                    payment_type: $('#payment_type').val() || '',
                    status: $('#status').val() || '',
                    from_date: $('#from_date').val() || '',
                    to_date: $('#to_date').val() || '',
                    export: 'csv'
                });
                window.location.href = "{{ route('reports.payment.data') }}?" + params.toString();
            });
        });
    </script>

    @include('partials.footer')
</body>

</html>