<style>
    #bookingReportTable th,
    #bookingReportTable td {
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
                                <h4 class="mb-0">Booking Report</h4>
                            </div>
                        </div>

                        <!-- Breadcrumb Right -->
                        <div class="col-md-6 text-end">
                            <ul class="breadcrumb justify-content-end mb-0">
                                <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0)">Reports</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Booking Report</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            <!-- [ Summary Cards ] start -->
            <div class="row" id="summaryCards">
                <div class="col-md-2 col-6">
                    <div class="card summary-card">
                        <div class="card-body text-center">
                            <small>Total Bookings</small>
                            <h3 class="text-primary" id="sumTotalBookings">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="card summary-card">
                        <div class="card-body text-center">
                            <small>Total Revenue</small>
                            <h3 class="text-success" id="sumTotalRevenue">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="card summary-card">
                        <div class="card-body text-center">
                            <small>Total Advance</small>
                            <h3 class="text-info" id="sumTotalAdvance">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="card summary-card">
                        <div class="card-body text-center">
                            <small>Checked In</small>
                            <h3 class="text-warning" id="sumCheckedIn">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="card summary-card">
                        <div class="card-body text-center">
                            <small>Checked Out</small>
                            <h3 class="text-secondary" id="sumCheckedOut">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="card summary-card">
                        <div class="card-body text-center">
                            <small>Cancelled</small>
                            <h3 class="text-danger" id="sumCancelled">0</h3>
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
                            <h5>Booking Report</h5>
                            <button type="button" class="btn btn-outline-success btn-sm" id="btnExportBooking">
                                <i class="ti ti-download"></i> Export CSV
                            </button>
                        </div>
                        <div class="card-body">
                            <form id="BookingReportSearchForm">
                                <div class="row g-3">

                                    <!-- Guest / Booking No search -->
                                    <div class="col-md-3">
                                        <label class="form-label">Guest / Phone / Booking No</label>
                                        <input type="text" class="form-control form-control-sm" id="search_text" placeholder="Search...">
                                    </div>

                                    <!-- Room -->
                                    <div class="col-md-2">
                                        <label class="form-label">Room</label>
                                        <select class="form-select form-select-sm" id="room_id">
                                            <option value="">All Rooms</option>
                                            @foreach($rooms as $room)
                                            <option value="{{ $room->id }}">{{ $room->room_number }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Room Type -->
                                    <div class="col-md-2">
                                        <label class="form-label">Room Type</label>
                                        <select class="form-select form-select-sm" id="room_type_id">
                                            <option value="">All Types</option>
                                            @foreach($roomTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-2">
                                        <label class="form-label">Status</label>
                                        <select class="form-select form-select-sm" id="status">
                                            <option value="">All</option>
                                            <option value="Pending">Pending</option>
                                            <option value="Confirmed">Confirmed</option>
                                            <option value="Checked In">Checked In</option>
                                            <option value="Checked Out">Checked Out</option>
                                            <option value="Cancelled">Cancelled</option>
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
                                        <button type="button" class="btn btn-primary btn-sm w-100" id="btnSearchBooking">
                                            <i class="ti ti-search"></i> Search
                                        </button>
                                        <button type="button" class="btn btn-secondary btn-sm w-100" id="btnResetBooking">
                                            <i class="ti ti-refresh"></i> Reset
                                        </button>
                                    </div>

                                </div>
                            </form>
                        </div>

                        <div class="table-responsive card-body mt-3">
                            <table id="bookingReportTable" class="table table-bordered table-hover table-sm" style="width:100%;font-size:13px;">
                                <thead class="table-light">
                                    <tr>
                                        <th width="40">#</th>
                                        <th>Booking No</th>
                                        <th>Guest</th>
                                        <th>Phone</th>
                                        <th>Room</th>
                                        <th>Room Type</th>
                                        <th>Check In</th>
                                        <th>Check Out</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th>Advance</th>
                                    </tr>
                                </thead>
                                <tbody id="showBookingReport">
                                    <tr>
                                        <td colspan="11" class="text-center">Loading...</td>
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
        function statusBadge(status) {
            const map = {
                'Pending': 'bg-warning',
                'Confirmed': 'bg-info',
                'Checked In': 'bg-primary',
                'Checked Out': 'bg-success',
                'Cancelled': 'bg-danger'
            };
            const cls = map[status] || 'bg-secondary';
            return `<span class="badge ${cls}">${status}</span>`;
        }

        function loadBookingReport() {
            const params = {
                search_text: $('#search_text').val(),
                room_id: $('#room_id').val(),
                room_type_id: $('#room_type_id').val(),
                status: $('#status').val(),
                from_date: $('#from_date').val(),
                to_date: $('#to_date').val(),
            };

            $('#showBookingReport').html('<tr><td colspan="11" class="text-center">Loading...</td></tr>');

            $.ajax({
                url: "{{ route('reports.booking.data') }}",
                method: 'GET',
                data: params,
                success: function(res) {
                    let rows = '';
                    if (res.data.length === 0) {
                        rows = '<tr><td colspan="11" class="text-center">No records found</td></tr>';
                    } else {
                        $.each(res.data, function(i, row) {
                            rows += `<tr>
                                <td>${i + 1}</td>
                                <td>${row.booking_no}</td>
                                <td>${row.guest_name}</td>
                                <td>${row.guest_phone}</td>
                                <td>${row.room_number}</td>
                                <td>${row.room_type}</td>
                                <td>${row.check_in_date}</td>
                                <td>${row.check_out_date}</td>
                                <td>${statusBadge(row.status)}</td>
                                <td>${parseFloat(row.total_amount).toFixed(2)}</td>
                                <td>${parseFloat(row.advance_amount).toFixed(2)}</td>
                            </tr>`;
                        });
                    }
                    $('#showBookingReport').html(rows);

                    // Summary cards
                    $('#sumTotalBookings').text(res.summary.total_bookings);
                    $('#sumTotalRevenue').text(parseFloat(res.summary.total_revenue).toFixed(2));
                    $('#sumTotalAdvance').text(parseFloat(res.summary.total_advance).toFixed(2));
                    $('#sumCheckedIn').text(res.summary.checked_in);
                    $('#sumCheckedOut').text(res.summary.checked_out);
                    $('#sumCancelled').text(res.summary.cancelled);
                },
                error: function() {
                    $('#showBookingReport').html('<tr><td colspan="11" class="text-center text-error">Failed to load data</td></tr>');
                }
            });
        }

        $(document).ready(function() {
            loadBookingReport();

            $('#btnSearchBooking').on('click', loadBookingReport);

            $('#btnResetBooking').on('click', function() {
                $('#BookingReportSearchForm')[0].reset();
                loadBookingReport();
            });

            $('#btnExportBooking').on('click', function() {
                const params = new URLSearchParams({
                    search_text: $('#search_text').val() || '',
                    room_id: $('#room_id').val() || '',
                    room_type_id: $('#room_type_id').val() || '',
                    status: $('#status').val() || '',
                    from_date: $('#from_date').val() || '',
                    to_date: $('#to_date').val() || '',
                    export: 'csv'
                });
                window.location.href = "{{ route('reports.booking.data') }}?" + params.toString();
            });
        });
    </script>

    @include('partials.footer')
</body>

</html>