<style>
    #CheckInTable th,
    #CheckInTable td {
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
                                <h4 class="mb-0">Check In</h4>
                            </div>
                        </div>

                        <!-- Breadcrumb Right -->
                        <div class="col-md-6 text-end">
                            <ul class="breadcrumb justify-content-end mb-0">
                                <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0)">Check In</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Check In Management</li>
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

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 id="formTitle">Check In Management</h5>
                        </div>

                        <div class="card-body">

                            <form id="CheckInForm">

                                <div class="row g-3">

                                    <div class="col-md-3">
                                        <label class="form-label">Guest</label>
                                        <select class="form-select form-select-sm" id="customer_id" name="customer_id">
                                            <option value="">Select Guest</option>
                                            @foreach($customers as $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Room</label>
                                        <select class="form-select form-select-sm" id="room_id" name="room_id">
                                            <option value="">Select Room</option>
                                            @foreach($rooms as $room)
                                            <option value="{{ $room->id }}">{{ $room->room_number }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Check In Date</label>
                                        <input type="date" class="form-control form-control-sm" id="check_in_date" name="check_in_date">
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Booking Status</label>
                                        <select class="form-select form-select-sm" id="status" name="status">
                                            <option value="">All</option>
                                            <option value="Confirmed">Confirmed</option>
                                            <option value="Pending">Pending</option>
                                            <option value="Checked In">Checked In</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label d-block">&nbsp;</label>
                                        <button type="button" id="btnSearch" class="btn btn-primary btn-sm w-100">
                                            <i class="ti ti-search"></i> Search
                                        </button>
                                    </div>

                                </div>

                            </form>

                        </div>

                        <div class="table-responsive card-body   mt-3">

                            <table id="CheckInTable" class="table table-bordered table-hover table-sm" style="width:100%;font-size:13px;">

                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Booking #</th>
                                        <th>Guest</th>
                                        <th>Phone</th>
                                        <th>Room</th>
                                        <th>Check In</th>
                                        <th>Check Out</th>
                                        <th>Total</th>
                                        <th>Advance</th>
                                        <th>Status</th>
                                        <th width="150">Action</th>
                                    </tr>
                                </thead>

                                <tbody id="showCheckIn"></tbody>

                            </table>

                        </div>

                    </div>

                </div>
            </div>
            <div class="modal fade" id="editCheckInModal" tabindex="-1" aria-labelledby="editCheckInModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">

                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title text-white" id="editCheckInModalLabel"><i class="ti ti-edit"></i> Edit Guest</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <form id="updateCheckInForm">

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
                            <button type="button" class="btn btn-primary btn-sm" id="btnUpdateCheckIn">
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
            <!-- Generic Confirm Action Modal (Check In) -->
            <div class="modal fade" id="confirmActionModal" tabindex="-1" aria-labelledby="confirmActionModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content border-success">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title text-white" id="confirmActionModalLabel">
                                <i class="ti ti-login-2"></i> Confirm Check In
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center" id="confirmActionModalBody">
                            Are you sure you want to check in this guest?
                        </div>
                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" id="confirmActionBtn" class="btn btn-success">Yes, Check In</button>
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
            $(function() {

                let deleteId = null;

                // ---------------- TOAST HELPER ----------------
                // type: 'success' | 'danger' | 'warning'
                function showToast(message, type = 'success') {
                    const $toast = $('#appToast');
                    $toast.removeClass('text-bg-success text-bg-danger text-bg-warning')
                        .addClass('text-bg-' + type);
                    $('#appToastBody').text(message);
                    const toast = new bootstrap.Toast($toast[0], {
                        delay: 3500
                    });
                    toast.show();
                }

                const statusBadge = (status) => {
                    const map = {
                        'Pending': 'secondary',
                        'Confirmed': 'info',
                        'Checked In': 'success',
                        'Checked Out': 'dark',
                        'Cancelled': 'danger',
                    };
                    const color = map[status] || 'secondary';
                    return `<span class="badge bg-${color}">${status}</span>`;
                };

                // ---------------- LOAD LIST ----------------
                function loadCheckInList() {
                    $.ajax({
                        url: "{{ route('checkin.list') }}",
                        method: 'GET',
                        data: {
                            customer_id: $('#customer_id').val(),
                            room_id: $('#room_id').val(),
                            check_in_date: $('#check_in_date').val(),
                            status: $('#status').val(),
                        },
                        success: function(res) {
                            let rows = '';

                            if (res.data.length === 0) {
                                rows = `<tr><td colspan="11" class="text-center">No records found</td></tr>`;
                            }

                            $.each(res.data, function(i, booking) {
                                const canCheckIn = booking.status !== 'Checked In' && booking.status !== 'Checked Out';

                                rows += `<tr>
                                <td>${i + 1}</td>
                                <td>#${booking.id}</td>
                                <td>${booking.customer_name ?? '-'}</td>
                                <td>${booking.customer_phone ?? '-'}</td>
                                <td>${booking.room_number ?? '-'}</td>
                                <td>${booking.check_in_date ?? '-'}</td>
                                <td>${booking.check_out_date ?? '-'}</td>
                                <td>${booking.total_amount ?? 0}</td>
                                <td>${booking.advance_amount ?? 0}</td>
                                <td>${statusBadge(booking.status)}</td>
                               <td>
                                    ${canCheckIn ? `
                                        <button class="btn btn-success btn-sm btnCheckIn"
                                            data-id="${booking.id}"
                                            title="Check In">
                                            <i class="ti ti-bed"></i>
                                        </button>` : ''}

                                    <button class="btn btn-primary btn-sm btnEdit" data-id="${booking.id}" title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </button>

                                    <button class="btn btn-danger btn-sm btnDelete" data-id="${booking.id}" title="Delete">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </td>
                            </tr>`;
                            });

                            $('#showCheckIn').html(rows);
                        },
                        error: function() {
                            $('#showCheckIn').html(`<tr><td colspan="11" class="text-center text-danger">Unable to load records</td></tr>`);
                        }
                    });
                }

                loadCheckInList();

                // ---------------- SEARCH ----------------
                $('#btnSearch').on('click', function() {
                    loadCheckInList();
                });

                // ---------------- CHECK IN ----------------
                let checkInId = null;

                $(document).on('click', '.btnCheckIn', function() {
                    checkInId = $(this).data('id');
                    $('#confirmActionModalBody').text('Are you sure you want to check in this guest?');
                    $('#confirmActionModal').modal('show');
                });

                $('#confirmActionBtn').on('click', function() {
                    if (!checkInId) return;

                    $('#confirmActionModal').modal('hide');

                    $.ajax({
                        url: "{{ url('checkin') }}/" + checkInId + "/process",
                        method: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            if (res.status) {
                                showToast(res.message, 'success');
                                loadCheckInList();
                            } else {
                                showToast(res.message, 'warning');
                            }
                        },
                        error: function(xhr) {
                            const msg = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr.responseJSON.message :
                                'Check-in failed due to a server error. Please check the console/network tab.';
                            showToast(msg, 'danger');
                            console.error('Check-in error:', xhr.status, xhr.responseText);
                        },
                        complete: function() {
                            checkInId = null;
                        }
                    });
                });

                // ---------------- EDIT ----------------
                $(document).on('click', '.btnEdit', function() {
                    const id = $(this).data('id');

                    $.ajax({
                        url: "{{ url('checkin') }}/" + id + "/edit",
                        method: 'GET',
                        success: function(res) {
                            if (res.status) {
                                $('#edit_id').val(res.data.id);
                                $('#edit_name').val(res.data.name);
                                $('#edit_phone').val(res.data.phone);
                                $('#edit_email').val(res.data.email);
                                $('#edit_cnic_passport').val(res.data.cnic_passport);
                                $('#edit_address').val(res.data.address);
                                $('.error-edit_name, .error-edit_phone, .error-edit_email, .error-edit_cnic_passport, .error-edit_address').text('');

                                $('#editCheckInModal').modal('show');
                            }
                        }
                    });
                });

                // ---------------- UPDATE ----------------
                $('#btnUpdateCheckIn').on('click', function() {
                    $('.error-edit_name, .error-edit_phone, .error-edit_email, .error-edit_cnic_passport, .error-edit_address').text('');

                    $.ajax({
                        url: "{{ route('checkin.update') }}",
                        method: 'POST',
                        data: $('#updateCheckInForm').serialize() + "&_token={{ csrf_token() }}",
                        success: function(res) {
                            if (res.status) {
                                showToast(res.message, 'success');
                                $('#editCheckInModal').modal('hide');
                                loadCheckInList();
                            } else {
                                $.each(res.errors, function(field, messages) {
                                    $('.error-edit_' + field).text(messages[0]);
                                });
                            }
                        },
                        error: function(xhr) {
                            const msg = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr.responseJSON.message :
                                'Update failed. Please try again.';
                            showToast(msg, 'danger');
                        }
                    });
                });

                // ---------------- DELETE ----------------
                $(document).on('click', '.btnDelete', function() {
                    deleteId = $(this).data('id');
                    $('#deleteModal').modal('show');
                });

                $('#confirmDeleteBtn').on('click', function() {
                    if (!deleteId) return;

                    $('#deleteModal').modal('hide');

                    $.ajax({
                        url: "{{ url('checkin') }}/" + deleteId,
                        method: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            showToast(res.message, 'success');
                            deleteId = null;
                            loadCheckInList();
                        },
                        error: function(xhr) {
                            const msg = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr.responseJSON.message :
                                'Delete failed. Please try again.';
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