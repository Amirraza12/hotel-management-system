<style>
    #roomTable th,
    #roomTable td {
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
                                <h4 class="mb-0">Room</h4>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <ul class="breadcrumb justify-content-end mb-0">
                                <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0)">Room</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Room Management</li>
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
                            <h5 id="formTitle">Room Management</h5>
                        </div>

                        <div class="card-body">

                            <form id="RoomForm" enctype="multipart/form-data">

                                <div class="row g-3">

                                    <!-- Room Type -->
                                    <div class="col-md-3">
                                        <label class="form-label">Room Type <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-sm" id="room_type_id" name="room_type_id">
                                            <option value="">Select Room Type</option>
                                        </select>
                                        <small class="text-danger error-room_type_id"></small>
                                    </div>

                                    <!-- Room Number -->
                                    <div class="col-md-2">
                                        <label class="form-label">Room No <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" id="room_number" name="room_number" placeholder="101">
                                        <small class="text-danger error-room_number"></small>
                                    </div>

                                    <!-- Floor -->
                                    <div class="col-md-2">
                                        <label class="form-label">Floor</label>
                                        <input type="number" class="form-control form-control-sm" id="floor" name="floor" placeholder="1">
                                        <small class="text-danger error-floor"></small>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-2">
                                        <label class="form-label">Status</label>
                                        <select class="form-select form-select-sm" id="status" name="status">
                                            <option value="Available">Available</option>
                                            <option value="Occupied">Occupied</option>
                                            <option value="Reserved">Reserved</option>
                                            <option value="Maintenance">Maintenance</option>
                                        </select>
                                        <small class="text-danger error-status"></small>
                                    </div>

                                    <!-- Image -->
                                    <div class="col-md-3">
                                        <label class="form-label">Room Image</label>
                                        <input type="file" class="form-control form-control-sm" id="image" name="image" accept="image/*">
                                        <small class="text-danger error-image"></small>
                                    </div>

                                    <div class="col-md-1">
                                        <img id="imagePreview" src="" class="img-thumbnail mt-2 d-none" width="80">
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label d-block">&nbsp;</label>
                                        <button type="submit" id="btnSave" class="btn btn-primary btn-sm w-100">
                                            <i class="ti ti-device-floppy"></i> Save Room
                                        </button>
                                    </div>

                                </div>

                            </form>

                        </div>

                        <div class="table-responsive card-body mt-3">
                            <table id="roomTable" class="table table-bordered table-hover table-sm" style="width:100%;font-size:13px;">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">#</th>
                                        <th>Image</th>
                                        <th>Room Type</th>
                                        <th>Room No</th>
                                        <th>Floor</th>
                                        <th>Status</th>
                                        <th width="140">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="showRooms">
                                    <!-- AJAX -->
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Edit Modal -->
            <div class="modal fade" id="editRoomModal" tabindex="-1" aria-labelledby="editRoomModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">

                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title text-white" id="editRoomModalLabel"><i class="zmdi zmdi-edit"></i> Edit Room</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <form id="updateRoomForm" enctype="multipart/form-data">
                                <input type="hidden" name="id" id="Room_id">

                                <div class="row g-3">

                                    <div class="col-md-3">
                                        <label class="form-label">Room Type <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-sm" id="edit_room_type_id" name="room_type_id">
                                            <option value="">Select Room Type</option>
                                        </select>
                                        <small class="text-danger error-edit_room_type_id"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Room No <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-sm" id="edit_room_number" name="room_number" placeholder="101">
                                        <small class="text-danger error-edit_room_number"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Floor</label>
                                        <input type="number" class="form-control form-control-sm" id="edit_floor" name="floor" placeholder="1">
                                        <small class="text-danger error-edit_floor"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Status</label>
                                        <select class="form-select form-select-sm" id="edit_status" name="status">
                                            <option value="Available">Available</option>
                                            <option value="Occupied">Occupied</option>
                                            <option value="Reserved">Reserved</option>
                                            <option value="Maintenance">Maintenance</option>
                                        </select>
                                        <small class="text-danger error-edit_status"></small>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Image (leave empty to keep current)</label>
                                        <input type="file" class="form-control form-control-sm" id="edit_image" name="image" accept="image/*">
                                        <small class="text-danger error-edit_image"></small>
                                    </div>

                                    <div class="col-md-2">
                                        <img id="editImagePreview" src="" class="img-thumbnail mt-2 d-none" width="80">
                                    </div>

                                </div>
                            </form>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary btn-sm" id="btnUpdateRoom">Update Room</button>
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
        $(function () {
            const baseUrl = "{{ url('rooms') }}";
            let deleteId = null;
            /* ---------------- Load Room Types dropdown (both forms) ---------------- */
            function loadRoomTypesDropdown() {
                $.ajax({
                    url: baseUrl + '/room-types',
                    type: 'GET',
                    success: function (response) {
                        let options = '<option value="">Select Room Type</option>';
                        $.each(response.data, function (i, rt) {
                            options += `<option value="${rt.id}">${escapeHtml(rt.name)}</option>`;
                        });
                        $('#room_type_id, #edit_room_type_id').html(options);
                    }
                });
            }

            function escapeHtml(str) {
                return $('<div>').text(str ?? '').html();
            }

            function clearErrors() {
                $('.text-danger').text('');
            }

            /* ---------------- Load Rooms Table ---------------- */
            function loadRooms() {
                $.ajax({
                    url: baseUrl + '/get-data',
                    type: 'GET',
                    beforeSend: function () {
                        $('#showRooms').html('<tr><td colspan="7" class="text-center">Loading...</td></tr>');
                    },
                    success: function (response) {
                        renderTable(response.data);
                    },
                    error: function () {
                        $('#showRooms').html('<tr><td colspan="7" class="text-center text-danger">Failed to load data</td></tr>');
                    }
                });
            }

            function statusBadge(status) {
                const map = {
                    available: 'success',
                    occupied: 'danger',
                    reserved: 'warning',
                    maintenance: 'secondary'
                };
                return `<span class="badge bg-${map[status] ?? 'secondary'}">${status}</span>`;
            }

            function renderTable(rows) {
                if ($.fn.DataTable.isDataTable('#roomTable')) {
                    $('#roomTable').DataTable().clear().destroy();
                }

                let html = '';
                if (!rows || rows.length === 0) {
                    html = '<tr><td colspan="7" class="text-center">No rooms found</td></tr>';
                } else {
                    $.each(rows, function (i, row) {
                        const img = row.image_url
                            ? `<img src="${row.image_url}" width="45" class="rounded">`
                            : '<span class="text-muted">-</span>';

                        html += `
                            <tr>
                                <td>${i + 1}</td>
                                <td>${img}</td>
                                <td>${escapeHtml(row.room_type_name)}</td>
                                <td>${escapeHtml(row.room_number)}</td>
                                <td>${row.floor ?? 0}</td>
                                <td>${statusBadge(row.status)}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning btn-edit" data-id="${row.id}"><i class="ti ti-edit"></i></button>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="${row.id}"><i class="ti ti-trash"></i></button>
                                </td>
                            </tr>`;
                    });
                }

                $('#showRooms').html(html);
                $('#roomTable').DataTable({
                    pageLength: 10,
                    ordering: true,
                    columnDefs: [{ orderable: false, targets: [1, 6] }]
                });
            }

            /* ---------------- Image preview (create form) ---------------- */
            $('#image').on('change', function () {
                const file = this.files[0];
                if (file) {
                    $('#imagePreview').attr('src', URL.createObjectURL(file)).removeClass('d-none');
                } else {
                    $('#imagePreview').addClass('d-none');
                }
            });

            $('#edit_image').on('change', function () {
                const file = this.files[0];
                if (file) {
                    $('#editImagePreview').attr('src', URL.createObjectURL(file)).removeClass('d-none');
                }
            });

            /* ---------------- Create ---------------- */
            $('#RoomForm').on('submit', function (e) {
                e.preventDefault();
                clearErrors();
                $('#btnSave').prop('disabled', true);

                const formData = new FormData(this);

                $.ajax({
                    url: baseUrl + '/store',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        $('#RoomForm')[0].reset();
                        $('#imagePreview').addClass('d-none');
                        loadRooms();
                        toastMsg(response.message ?? 'Room saved successfully', 'success');
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function (key, value) {
                                $('.error-' + key).text(value[0]);
                            });
                        } else {
                            toastMsg('Something went wrong', 'error');
                        }
                    },
                    complete: function () {
                        $('#btnSave').prop('disabled', false);
                    }
                });
            });

            /* ---------------- Edit ---------------- */
            $(document).on('click', '.btn-edit', function () {
                clearErrors();
                let id = $(this).data('id');

                $.ajax({
                    url: baseUrl + '/' + id + '/edit',
                    type: 'GET',
                    success: function (response) {
                        let data = response.data;
                        $('#Room_id').val(data.id);
                        $('#edit_room_type_id').val(data.room_type_id);
                        $('#edit_room_number').val(data.room_number);
                        $('#edit_floor').val(data.floor);
                        $('#edit_status').val(data.status);
                        $('#edit_image').val('');

                        if (data.image_url) {
                            $('#editImagePreview').attr('src', data.image_url).removeClass('d-none');
                        } else {
                            $('#editImagePreview').addClass('d-none');
                        }

                        $('#editRoomModal').modal('show');
                    },
                    error: function () {
                        toastMsg('Unable to fetch room', 'error');
                    }
                });
            });

            /* ---------------- Update ---------------- */
            $('#btnUpdateRoom').on('click', function () {
                clearErrors();
                let id = $('#Room_id').val();
                $(this).prop('disabled', true);

                const formData = new FormData($('#updateRoomForm')[0]);

                $.ajax({
                    url: baseUrl + '/' + id + '/update',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        $('#editRoomModal').modal('hide');
                        loadRooms();
                        toastMsg(response.message ?? 'Room updated successfully', 'success');
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function (key, value) {
                                $('.error-edit_' + key).text(value[0]);
                            });
                        } else {
                            toastMsg('Something went wrong', 'error');
                        }
                    },
                    complete: function () {
                        $('#btnUpdateRoom').prop('disabled', false);
                    }
                });
            });

            /* ---------------- Delete ---------------- */
            $(document).on('click', '.btn-delete', function () {
                deleteId = $(this).data('id');
                $('#deleteModal').modal('show');
            });

            $('#confirmDeleteBtn').on('click', function () {
                if (!deleteId) return;
                $(this).prop('disabled', true);

                $.ajax({
                    url: baseUrl + '/' + deleteId,
                    type: 'DELETE',
                    data: { },
                    success: function (response) {
                        $('#deleteModal').modal('hide');
                        loadRooms();
                        toastMsg(response.message ?? 'Room deleted successfully', 'delete');
                    },
                    error: function () {
                        toastMsg('Unable to delete room', 'error');
                    },
                    complete: function () {
                        deleteId = null;
                        $('#confirmDeleteBtn').prop('disabled', false);
                    }
                });
            });

            /* ---------------- Init ---------------- */
            loadRoomTypesDropdown();
            loadRooms();
        });
        </script>

        @include('partials.footer')
</body>
<!-- [Body] end -->

</html>