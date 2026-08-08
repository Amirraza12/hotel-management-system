<style>
    #roomTypesTable th,
    #roomTypesTable td {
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
                                <h4 class="mb-0">RoomType</h4>
                            </div>
                        </div>

                        <!-- Breadcrumb Right -->
                        <div class="col-md-6 text-end">
                            <ul class="breadcrumb justify-content-end mb-0">
                                <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0)">RoomType</a></li>
                                <li class="breadcrumb-item active" aria-current="page">RoomType Management</li>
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
                            <h5 id="formTitle">Room Type Management</h5>
                        </div>

                        <div class="card-body">

                            <form id="RoomTypeForm">

                                <div class="row g-3">

                                    <!-- Room Type Name -->
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            Room Type <span class="text-danger">*</span>
                                        </label>

                                        <input
                                            type="text"
                                            class="form-control form-control-sm"
                                            id="name"
                                            name="name"
                                            placeholder="Deluxe Room">

                                        <small class="text-danger error-name"></small>
                                    </div>

                                    <!-- Base Price -->
                                    <div class="col-md-3">
                                        <label class="form-label">
                                            Base Price
                                        </label>

                                        <input
                                            type="number"
                                            step="0.01"
                                            class="form-control form-control-sm"
                                            id="base_price"
                                            name="base_price"
                                            placeholder="5000">

                                        <small class="text-danger error-base_price"></small>
                                    </div>

                                    <!-- Capacity -->
                                    <div class="col-md-2">
                                        <label class="form-label">
                                            Capacity
                                        </label>

                                        <input
                                            type="number"
                                            class="form-control form-control-sm"
                                            id="capacity"
                                            name="capacity"
                                            placeholder="2">

                                        <small class="text-danger error-capacity"></small>
                                    </div>

                                    <!-- Description -->
                                    <div class="col-md-4">
                                        <label class="form-label">
                                            Description
                                        </label>

                                        <input
                                            type="text"
                                            class="form-control form-control-sm"
                                            id="description"
                                            name="description"
                                            placeholder="Room Description">

                                        <small class="text-danger error-description"></small>
                                    </div>

                                    <!-- Submit -->
                                    <div class="col-md-2">

                                        <label class="form-label d-block">&nbsp;</label>

                                        <button
                                            type="submit"
                                            id="btnSave"
                                            class="btn btn-primary btn-sm w-100">

                                            <i class="ti ti-device-floppy"></i>

                                            Save Room Type

                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>

                        <!-- Table -->

                        <div class="table-responsive container mt-3">

                            <table
                                id="roomTypesTable"
                                class="table table-bordered table-hover table-sm"
                                style="width:100%;font-size:13px;">

                                <thead class="table-light">

                                    <tr>

                                        <th width="60">#</th>

                                        <th>Room Type</th>

                                        <th>Description</th>

                                        <th>Base Price</th>

                                        <th>Capacity</th>

                                        <th width="120">Action</th>

                                    </tr>

                                </thead>

                                <tbody id="showRoomTypes">

                                    <!-- AJAX DATA -->

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>
            </div>

            <!-- Edit Modal -->
            <div class="modal fade" id="editRoomTypeModal" tabindex="-1" aria-labelledby="editRoomTypeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">

                        <!-- Modal Header -->
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title text-white" id="editRoomTypeModalLabel">
                                <i class="zmdi zmdi-edit"></i> Edit RoomType
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <!-- Modal Body -->
                        <div class="modal-body">
                            <form id="updateRoomTypeForm">
                                <input type="hidden" name="id" id="RoomType_id">

                                <div class="row g-3">

                                    <!-- Room Type Name -->
                                    <div class="col-md-4">
                                        <label for="edit_name" class="form-label">
                                            Room Type <span class="text-danger">*</span>
                                        </label>
                                        <input class="form-control form-control-sm" type="text" name="edit_name" id="edit_name" placeholder="Deluxe Room">
                                        <small class="text-error error-edit_name"></small>
                                    </div>

                                    <!-- Base Price -->
                                    <div class="col-md-4">
                                        <label for="edit_base_price" class="form-label">Base Price</label>
                                        <input class="form-control form-control-sm" type="number" step="0.01" name="edit_base_price" id="edit_base_price" placeholder="5000">
                                        <small class="text-error error-edit_base_price"></small>
                                    </div>

                                    <!-- Capacity -->
                                    <div class="col-md-4">
                                        <label for="edit_capacity" class="form-label">Capacity</label>
                                        <input class="form-control form-control-sm" type="number" name="edit_capacity" id="edit_capacity" placeholder="2">
                                        <small class="text-error error-edit_capacity"></small>
                                    </div>

                                    <!-- Description -->
                                    <div class="col-md-12">
                                        <label for="edit_description" class="form-label">Description</label>
                                        <input class="form-control form-control-sm" type="text" name="edit_description" id="edit_description" placeholder="Room Description">
                                        <small class="text-error error-edit_description"></small>
                                    </div>

                                </div>
                            </form>
                        </div>

                        <!-- Modal Footer -->
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary btn-sm" id="btnUpdateRoomType">Update RoomType</button>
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
        <!-- Note: DataTables JS/CSS is already loaded in partials.footer, no need to re-include here -->

        <script>
        $(function () {

            const baseUrl = "{{ url('room-types') }}";
            let deleteId = null;


            /* ---------------- Load Table (AJAX) ---------------- */
            function loadRoomTypes() {
                $.ajax({
                    url: baseUrl + '/get-data',
                    type: 'GET',
                    beforeSend: function () {
                        $('#showRoomTypes').html(
                            '<tr><td colspan="6" class="text-center">Loading...</td></tr>'
                        );
                    },
                    success: function (response) {
                        renderTable(response.data);
                    },
                    error: function () {
                        $('#showRoomTypes').html(
                            '<tr><td colspan="6" class="text-center text-danger">Failed to load data</td></tr>'
                        );
                    }
                });
            }

            function renderTable(rows) {
                if ($.fn.DataTable.isDataTable('#roomTypesTable')) {
                    $('#roomTypesTable').DataTable().clear().destroy();
                }

                let html = '';

                if (!rows || rows.length === 0) {
                    html = '<tr><td colspan="6" class="text-center">No room types found</td></tr>';
                } else {
                    $.each(rows, function (i, row) {
                        html += `
                            <tr>
                                <td>${i + 1}</td>
                                <td>${escapeHtml(row.name)}</td>
                                <td>${row.description ? escapeHtml(row.description) : '-'}</td>
                                <td>${parseFloat(row.base_price ?? 0).toFixed(2)}</td>
                                <td>${row.capacity ?? 0}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning btn-edit" data-id="${row.id}">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="${row.id}">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </td>
                            </tr>`;
                    });
                }

                $('#showRoomTypes').html(html);

                $('#roomTypesTable').DataTable({
                    pageLength: 10,
                    lengthChange: true,
                    ordering: true,
                    info: true,
                    columnDefs: [{ orderable: false, targets: 5 }]
                });
            }

            function escapeHtml(str) {
                return $('<div>').text(str).html();
            }

            function clearErrors(prefix = '') {
                $('.text-danger, .text-error').text('');
            }

            /* ---------------- Create ---------------- */
            $('#RoomTypeForm').on('submit', function (e) {
                e.preventDefault();
                clearErrors();
                $('#btnSave').prop('disabled', true);

                $.ajax({
                    url: baseUrl + '/store',
                    type: 'POST',
                    data: {
                        name: $('#name').val(),
                        base_price: $('#base_price').val(),
                        capacity: $('#capacity').val(),
                        description: $('#description').val()
                    },
                    success: function (response) {
                        $('#RoomTypeForm')[0].reset();
                        loadRoomTypes();
                        toastMsg(response.message ?? 'Room type saved successfully', 'success');
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, value) {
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

            /* ---------------- Edit (fetch single row) ---------------- */
            $(document).on('click', '.btn-edit', function () {
                clearErrors();
                let id = $(this).data('id');

                $.ajax({
                    url: baseUrl + '/' + id + '/edit',
                    type: 'GET',
                    success: function (response) {
                        let data = response.data;
                        $('#RoomType_id').val(data.id);
                        $('#edit_name').val(data.name);
                        $('#edit_base_price').val(data.base_price);
                        $('#edit_capacity').val(data.capacity);
                        $('#edit_description').val(data.description);
                        $('#editRoomTypeModal').modal('show');
                    },
                    error: function () {
                        toastMsg('Unable to fetch room type', 'error');
                    }
                });
            });

            /* ---------------- Update ---------------- */
            $('#btnUpdateRoomType').on('click', function () {
                clearErrors();
                let id = $('#RoomType_id').val();
                $(this).prop('disabled', true);

                $.ajax({
                    url: baseUrl + '/' + id,
                    type: 'PUT',
                    data: {
                        name: $('#edit_name').val(),
                        base_price: $('#edit_base_price').val(),
                        capacity: $('#edit_capacity').val(),
                        description: $('#edit_description').val()
                    },
                    success: function (response) {
                        $('#editRoomTypeModal').modal('hide');
                        loadRoomTypes();
                        toastMsg(response.message ?? 'Room type updated successfully', 'success');
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, value) {
                                $('.error-edit_' + key).text(value[0]);
                            });
                        } else {
                            toastMsg('Something went wrong', 'error');
                        }
                    },
                    complete: function () {
                        $('#btnUpdateRoomType').prop('disabled', false);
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
                    data: {
                        
                    },
                    success: function (response) {
                        $('#deleteModal').modal('hide');
                        loadRoomTypes();
                        toastMsg(response.message ?? 'Room type deleted successfully', 'delete');
                    },
                    error: function () {
                        toastMsg('Unable to delete room type', 'error');
                    },
                    complete: function () {
                        deleteId = null;
                        $('#confirmDeleteBtn').prop('disabled', false);
                    }
                });
            });
            /* ---------------- Init ---------------- */
            loadRoomTypes();
        });
        </script>

    @include('partials.footer')
</body>
<!-- [Body] end -->

</html>