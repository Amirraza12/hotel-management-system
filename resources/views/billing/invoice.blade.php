<style>
    #InvoiceTable th,
    #InvoiceTable td {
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
                                <h4 class="mb-0">Invoice</h4>
                            </div>
                        </div>

                        <!-- Breadcrumb Right -->
                        <div class="col-md-6 text-end">
                            <ul class="breadcrumb justify-content-end mb-0">
                                <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0)">Invoice</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Invoice Management</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->
            <!-- [ Main Content ] start -->
            <div class="row">
                <div class="col-md-12">

                    <div class="card">
                        <div class="row">
                            <div class="col-md-12">

                                <div class="card">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card">
                                                <div class="card-header d-flex justify-content-between align-items-center">
                                                    <h5>Invoice Management</h5>
                                                </div>
                                                <div class="card-body">
                                                    <form id="InvoiceSearchForm">
                                                        <div class="row g-3">
                                                            <!-- Booking -->
                                                            <div class="col-md-3">
                                                                <label class="form-label">Booking</label>
                                                                <select class="form-select form-select-sm" id="booking_id" name="booking_id">
                                                                    <option value="">All Bookings</option>

                                                                    @foreach($bookings as $booking)
                                                                    <option value="{{ $booking->id }}">
                                                                        {{ $booking->guest_name }} |
                                                                        Room {{ $booking->room_number }} |
                                                                        {{ date('d-M-Y',strtotime($booking->check_in_date)) }}
                                                                    </option>
                                                                    @endforeach

                                                                </select>
                                                            </div>

                                                            <!-- Status -->
                                                            <div class="col-md-2">
                                                                <label class="form-label">Status</label>
                                                                <select class="form-select form-select-sm" id="status">
                                                                    <option value="">All</option>
                                                                    <option value="Paid">Paid</option>
                                                                    <option value="Unpaid">Unpaid</option>
                                                                    <option value="Partial">Partial</option>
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

                                                            <!-- Search -->
                                                            <div class="col-md-3">
                                                                <label class="form-label d-block">&nbsp;</label>
                                                                <button type="button" class="btn btn-primary btn-sm w-100">
                                                                    <i class="ti ti-search"></i> Search
                                                                </button>
                                                            </div>

                                                        </div>

                                                    </form>

                                                </div>

                                                <div class="table-responsive container mt-3">

                                                    <table id="invoiceTable"
                                                        class="table table-bordered table-hover table-sm"
                                                        style="width:100%;font-size:13px;">

                                                        <thead class="table-light">

                                                            <tr>

                                                                <th width="50">#</th>
                                                                <th>Guest</th>
                                                                <th>Room</th>
                                                                <th>Check In</th>
                                                                <th>Check Out</th>
                                                                <th>Total</th>
                                                                <th>Paid</th>
                                                                <th>Due</th>
                                                                <th>Status</th>
                                                                <th width="180">Action</th>

                                                            </tr>

                                                        </thead>

                                                        <tbody id="showInvoices">

                                                        </tbody>

                                                    </table>

                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="editInvoiceModal" tabindex="-1" aria-labelledby="editInvoiceModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">

                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title text-white" id="editInvoiceModalLabel"><i class="ti ti-edit"></i> Edit Guest</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <form id="updateInvoiceForm">

                                <input type="hidden" name="id" id="edit_id">

                                <div class="row g-3">

                                    <div class="col-md-3">
                                        <label class="form-label">Guest Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" id="edit_name" name="name" placeholder="Guest Name">
                                        <small class="text-danger error-edit_name"></small>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Phone <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" id="edit_phone" name="phone" placeholder="03XXXXXXXXX">
                                        <small class="text-danger error-edit_phone"></small>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control form-control-sm" id="edit_email" name="email" placeholder="example@gmail.com">
                                        <small class="text-danger error-edit_email"></small>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">CNIC / Passport</label>
                                        <input type="text" class="form-control form-control-sm" id="edit_cnic_passport" name="cnic_passport" placeholder="35202-1234567-1">
                                        <small class="text-danger error-edit_cnic_passport"></small>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label">Address</label>
                                        <input type="text" class="form-control form-control-sm" id="edit_address" name="address" placeholder="Complete Address">
                                        <small class="text-danger error-edit_address"></small>
                                    </div>

                                </div>

                            </form>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary btn-sm" id="btnUpdateInvoice">
                                <i class="ti ti-device-floppy"></i> Update Guest
                            </button>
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
                            <p class="mb-0">Are you sure you want to delete this item? This action cannot be undone.</p>
                        </div>
                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" id="confirmDeleteBtn" class="btn btn-danger">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- jQuery CDN (latest 3.x version) -->
        <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

        @include('partials.footer')
</body>
<!-- [Body] end -->

</html>