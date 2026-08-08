<style>
    #bookingTable th,
    #bookingTable td {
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
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h4 class="mb-0">Booking</h4>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <ul class="breadcrumb justify-content-end mb-0">
                                <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0)">Booking</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Booking Management</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            <div class="row">
                <div class="col-md-12">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 id="formTitle">Room Booking</h5>
                        </div>

                        <div class="card-body">

                            <form id="BookingForm">

                                <div class="row g-3">

                                    <div class="col-md-3">
                                        <label class="form-label">Guest <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-sm" id="customer_id" name="customer_id">
                                            <option value="">Select Guest</option>
                                        </select>
                                        <small class="text-danger error-customer_id"></small>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Room <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-sm" id="room_id" name="room_id">
                                            <option value="">Select Room</option>
                                        </select>
                                        <small class="text-danger error-room_id"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Check In <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control form-control-sm" id="check_in_date" name="check_in_date">
                                        <small class="text-danger error-check_in_date"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Check Out <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control form-control-sm" id="check_out_date" name="check_out_date">
                                        <small class="text-danger error-check_out_date"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Total Amount</label>
                                        <input type="number" class="form-control form-control-sm" id="total_amount" name="total_amount">
                                        <small class="text-danger error-total_amount"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Advance</label>
                                        <input type="number" class="form-control form-control-sm" id="advance_amount" name="advance_amount" placeholder="0">
                                        <small class="text-danger error-advance_amount"></small>
                                    </div>

                                    <div class="col-md-8">
                                        <label class="form-label">Notes</label>
                                        <input type="text" class="form-control form-control-sm" id="notes" name="notes" placeholder="Booking Notes">
                                        <small class="text-danger error-notes"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label d-block">&nbsp;</label>
                                        <button type="submit" id="btnSave" class="btn btn-primary btn-sm w-100">
                                            <i class="ti ti-device-floppy"></i> Save Booking
                                        </button>
                                    </div>

                                </div>

                            </form>

                        </div>

                        <div class="table-responsive card-body mt-3">

                            <table class="table table-bordered table-hover table-sm" id="bookingTable" style="width:100%;font-size:13px;">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Guest</th>
                                        <th>Room</th>
                                        <th>Check In</th>
                                        <th>Check Out</th>
                                        <th>Amount</th>
                                        <th>Advance</th>
                                        <th>Status</th>
                                        <th width="130">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="showBookings">
                                </tbody>
                            </table>

                        </div>

                    </div>
                </div>
            </div>

            <!-- Edit Modal -->
            <div class="modal fade" id="editBookingModal" tabindex="-1" aria-labelledby="editBookingModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">

                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title text-white" id="editBookingModalLabel"><i class="ti ti-edit"></i> Edit Booking</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <form id="updateBookingForm">

                                <input type="hidden" name="id" id="edit_id">

                                <div class="row g-3">

                                    <div class="col-md-3">
                                        <label class="form-label">Guest <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-sm" id="edit_customer_id" name="customer_id">
                                            <option value="">Select Guest</option>
                                        </select>
                                        <small class="text-danger error-edit_customer_id"></small>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Room <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-sm" id="edit_room_id" name="room_id">
                                            <option value="">Select Room</option>
                                        </select>
                                        <small class="text-danger error-edit_room_id"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Check In</label>
                                        <input type="date" class="form-control form-control-sm" id="edit_check_in_date" name="check_in_date">
                                        <small class="text-danger error-edit_check_in_date"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Check Out</label>
                                        <input type="date" class="form-control form-control-sm" id="edit_check_out_date" name="check_out_date">
                                        <small class="text-danger error-edit_check_out_date"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Total Amount</label>
                                        <input type="number" class="form-control form-control-sm" id="edit_total_amount" name="total_amount">
                                        <small class="text-danger error-edit_total_amount"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Advance</label>
                                        <input type="number" class="form-control form-control-sm" id="edit_advance_amount" name="advance_amount" placeholder="0">
                                        <small class="text-danger error-edit_advance_amount"></small>
                                    </div>

                                    <div class="col-md-10">
                                        <label class="form-label">Notes</label>
                                        <input type="text" class="form-control form-control-sm" id="edit_notes" name="notes" placeholder="Booking Notes">
                                        <small class="text-danger error-edit_notes"></small>
                                    </div>

                                </div>

                            </form>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary btn-sm" id="btnUpdateBooking">
                                <i class="ti ti-device-floppy"></i> Update Booking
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

        <!-- jQuery CDN -->
        <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

        <script>
            $(function() {
                const baseUrl = "{{ url('bookings') }}";
                let deleteId = null;
                let roomsCache = []; // holds base_price per room for amount calculation

                $.ajaxSetup({
                    headers: {
                       
                    }
                });

                function escapeHtml(str) {
                    return $('<div>').text(str ?? '').html();
                }

                function clearErrors() {
                    $('.text-danger').text('');
                }

                /* ---------------- Dropdowns ---------------- */
                function loadCustomersDropdown() {
                    $.ajax({
                        url: baseUrl + '/customers-dropdown',
                        type: 'GET',
                        success: function(response) {
                            let options = '<option value="">Select Guest</option>';
                            $.each(response.data, function(i, c) {
                                options += `<option value="${c.id}">${escapeHtml(c.name)} (${escapeHtml(c.phone)})</option>`;
                            });
                            $('#customer_id, #edit_customer_id').html(options);
                        }
                    });
                }

                function loadRoomsDropdown(all = false) {
                    $.ajax({
                        url: baseUrl + '/rooms-dropdown' + (all ? '?all=1' : ''),
                        type: 'GET',
                        success: function(response) {
                            roomsCache = response.data;
                            let options = '<option value="">Select Room</option>';
                            $.each(response.data, function(i, r) {
                                options += `<option value="${r.id}" data-price="${r.base_price ?? 0}">${escapeHtml(r.room_number)} - ${escapeHtml(r.room_type_name)}</option>`;
                            });
                            $('#room_id, #edit_room_id').html(options);
                        }
                    });
                }

                /* ---------------- Auto-calculate total amount (nights x base_price) ---------------- */
                function calcAmount(prefix) {
                    const roomSelect = $('#' + prefix + 'room_id');
                    const price = parseFloat(roomSelect.find(':selected').data('price')) || 0;
                    const checkIn = $('#' + prefix + 'check_in_date').val();
                    const checkOut = $('#' + prefix + 'check_out_date').val();

                    if (!checkIn || !checkOut || !price) return;

                    const d1 = new Date(checkIn);
                    const d2 = new Date(checkOut);
                    const nights = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));

                    if (nights > 0) {
                        $('#' + prefix + 'total_amount').val((nights * price).toFixed(2));
                    }
                }

                $('#room_id, #check_in_date, #check_out_date').on('change', function() {
                    calcAmount('');
                });

                $('#edit_room_id, #edit_check_in_date, #edit_check_out_date').on('change', function() {
                    calcAmount('edit_');
                });

                /* ---------------- Load Bookings Table ---------------- */
                function loadBookings() {
                    $.ajax({
                        url: baseUrl + '/get-data',
                        type: 'GET',
                        beforeSend: function() {
                            $('#showBookings').html('<tr><td colspan="9" class="text-center">Loading...</td></tr>');
                        },
                        success: function(response) {
                            renderTable(response.data);
                        },
                        error: function() {
                            $('#showBookings').html('<tr><td colspan="9" class="text-center text-danger">Failed to load data</td></tr>');
                        }
                    });
                }

                function statusBadge(status) {
                    const value = (status || '').toLowerCase();

                    const map = {
                        confirmed: 'success',
                        cancelled: 'danger',
                        completed: 'secondary',
                        pending: 'warning',
                        check_in: 'info',
                        check_out: 'dark'
                    };

                    // Display text: First letter capital
                    const text = value
                        .replace(/_/g, ' ')
                        .replace(/\b\w/g, c => c.toUpperCase());

                    return `<span class="badge bg-${map[value] ?? 'secondary'}">${text || '-'}</span>`;
                }

                function renderTable(rows) {
                    if ($.fn.DataTable.isDataTable('#bookingTable')) {
                        $('#bookingTable').DataTable().clear().destroy();
                    }

                    let html = '';
                    if (!rows || rows.length === 0) {
                        html = '<tr><td colspan="9" class="text-center">No bookings found</td></tr>';
                    } else {
                        $.each(rows, function(i, row) {
                            html += `
                            <tr>
                                <td>${i + 1}</td>
                                <td>${escapeHtml(row.customer_name)}</td>
                                <td>${escapeHtml(row.room_number)} - ${escapeHtml(row.room_type_name)}</td>
                                <td>${row.check_in_date}</td>
                                <td>${row.check_out_date}</td>
                                <td>${parseFloat(row.total_amount ?? 0).toFixed(2)}</td>
                                <td>${parseFloat(row.advance_amount ?? 0).toFixed(2)}</td>
                                <td>${statusBadge(row.status)}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning btn-edit" data-id="${row.id}"><i class="ti ti-edit"></i></button>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="${row.id}"><i class="ti ti-trash"></i></button>
                                </td>
                            </tr>`;
                        });
                    }

                    $('#showBookings').html(html);
                    $('#bookingTable').DataTable({
                        pageLength: 10,
                        ordering: true,
                        columnDefs: [{
                            orderable: false,
                            targets: 8
                        }]
                    });
                }

                /* ---------------- Create ---------------- */
                $('#BookingForm').on('submit', function(e) {
                    e.preventDefault();
                    clearErrors();
                    $('#btnSave').prop('disabled', true);

                    $.ajax({
                        url: baseUrl + '/store',
                        type: 'POST',
                        data: $(this).serialize(),
                        success: function(response) {
                            $('#BookingForm')[0].reset();
                            loadBookings();
                            loadRoomsDropdown(); // refresh since a room just became Reserved
                            toastMsg(response.message ?? 'Booking created successfully', 'success');
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                $.each(xhr.responseJSON.errors, function(key, value) {
                                    $('.error-' + key).text(value[0]);
                                });
                            } else {
                                toastMsg('Something went wrong', 'error');
                            }
                        },
                        complete: function() {
                            $('#btnSave').prop('disabled', false);
                        }
                    });
                });

                /* ---------------- Edit ---------------- */
                $(document).on('click', '.btn-edit', function() {
                    clearErrors();
                    let id = $(this).data('id');

                    $.ajax({
                        url: baseUrl + '/' + id + '/edit',
                        type: 'GET',
                        success: function(response) {
                            let data = response.data;
                            // load full room list (incl. non-available) so the current room still shows up
                            loadRoomsDropdown(true);

                            $('#edit_id').val(data.id);
                            $('#edit_customer_id').val(data.customer_id);
                            $('#edit_room_id').val(data.room_id);
                            $('#edit_check_in_date').val(data.check_in_date);
                            $('#edit_check_out_date').val(data.check_out_date);
                            $('#edit_total_amount').val(data.total_amount);
                            $('#edit_advance_amount').val(data.advance_amount);
                            $('#edit_notes').val(data.notes);

                            $('#editBookingModal').modal('show');
                        },
                        error: function() {
                            toastMsg('Unable to fetch booking', 'error');
                        }
                    });
                });

                /* ---------------- Update ---------------- */
                $('#btnUpdateBooking').on('click', function() {
                    clearErrors();
                    let id = $('#edit_id').val();
                    $(this).prop('disabled', true);

                    $.ajax({
                        url: baseUrl + '/' + id,
                        type: 'PUT',
                        data: $('#updateBookingForm').serialize(),
                        success: function(response) {
                            $('#editBookingModal').modal('hide');
                            loadBookings();
                            toastMsg(response.message ?? 'Booking updated successfully', 'success');
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                $.each(xhr.responseJSON.errors, function(key, value) {
                                    $('.error-edit_' + key).text(value[0]);
                                });
                            } else {
                                toastMsg('Something went wrong', 'error');
                            }
                        },
                        complete: function() {
                            $('#btnUpdateBooking').prop('disabled', false);
                        }
                    });
                });

                /* ---------------- Delete ---------------- */
                $(document).on('click', '.btn-delete', function() {
                    deleteId = $(this).data('id');
                    $('#deleteModal').modal('show');
                });

                $('#confirmDeleteBtn').on('click', function() {
                    if (!deleteId) return;
                    $(this).prop('disabled', true);

                    $.ajax({
                        url: baseUrl + '/' + deleteId,
                        type: 'DELETE',
                        data: {
                        },
                        success: function(response) {
                            $('#deleteModal').modal('hide');
                            loadBookings();
                            loadRoomsDropdown(); // room becomes Available again
                            toastMsg(response.message ?? 'Booking deleted successfully', 'delete');
                        },
                        error: function() {
                            toastMsg('Unable to delete booking', 'error');
                        },
                        complete: function() {
                            deleteId = null;
                            $('#confirmDeleteBtn').prop('disabled', false);
                        }
                    });
                });

                /* ---------------- Init ---------------- */
                loadCustomersDropdown();
                loadRoomsDropdown();
                loadBookings();
            });
        </script>

        @include('partials.footer')
</body>
<!-- [Body] end -->

</html>