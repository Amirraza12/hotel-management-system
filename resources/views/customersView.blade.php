<style>
#CustomerTable th,
#CustomerTable td {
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
                            <h4 class="mb-0">Customer</h4>
                        </div>
                    </div>

                    <!-- Breadcrumb Right -->
                    <div class="col-md-6 text-end">
                        <ul class="breadcrumb justify-content-end mb-0">
                            <li class="breadcrumb-item"><a href="../dashboard/index.html">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Customer</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Customer Management</li>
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
                        <h5 id="formTitle">Guest Management</h5>
                    </div>

                    <div class="card-body">

                        <form id="CustomerForm">

                            <input type="hidden" name="id" id="id">

                            <div class="row g-3">

                                <div class="col-md-3">
                                    <label class="form-label">Guest Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" id="name" name="name" placeholder="Guest Name">
                                    <small class="text-danger error-name"></small>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Phone <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" id="phone" name="phone" placeholder="03XXXXXXXXX">
                                    <small class="text-danger error-phone"></small>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control form-control-sm" id="email" name="email" placeholder="example@gmail.com">
                                    <small class="text-danger error-email"></small>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">CNIC / Passport</label>
                                    <input type="text" class="form-control form-control-sm" id="cnic_passport" name="cnic_passport" placeholder="35202-1234567-1">
                                    <small class="text-danger error-cnic_passport"></small>
                                </div>

                                <div class="col-md-10">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control form-control-sm" id="address" name="address" placeholder="Complete Address">
                                    <small class="text-danger error-address"></small>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label d-block">&nbsp;</label>
                                    <button type="submit" id="btnSave" class="btn btn-primary btn-sm w-100">
                                        <i class="ti ti-device-floppy"></i> Save Guest
                                    </button>
                                </div>

                            </div>

                        </form>

                    </div>

                    <div class="table-responsive card-body mt-3">

                        <table id="customerTable" class="table table-bordered table-hover table-sm" style="width:100%;font-size:13px;">

                            <thead class="table-light">
                                <tr>
                                    <th width="50">#</th>
                                    <th>Guest Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>CNIC / Passport</th>
                                    <th>Address</th>
                                    <th width="140">Action</th>
                                </tr>
                            </thead>

                            <tbody id="showCustomers">
                                <!-- AJAX -->
                            </tbody>

                        </table>

                    </div>

                </div>

            </div>
        </div>
        <div class="modal fade" id="editCustomerModal" tabindex="-1" aria-labelledby="editCustomerModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title text-white" id="editCustomerModalLabel"><i class="ti ti-edit"></i> Edit Guest</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <form id="updateCustomerForm">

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
                        <button type="button" class="btn btn-primary btn-sm" id="btnUpdateCustomer">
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

    <script>
    $(function () {
        const baseUrl = "{{ url('customers') }}";
        let deleteId = null;

        function escapeHtml(str) {
            return $('<div>').text(str ?? '').html();
        }

        function clearErrors() {
            $('.text-danger').text('');
        }

        /* ---------------- Load Table ---------------- */
        function loadCustomers() {
            $.ajax({
                url: baseUrl + '/get-data',
                type: 'GET',
                beforeSend: function () {
                    $('#showCustomers').html('<tr><td colspan="7" class="text-center">Loading...</td></tr>');
                },
                success: function (response) {
                    renderTable(response.data);
                },
                error: function () {
                    $('#showCustomers').html('<tr><td colspan="7" class="text-center text-danger">Failed to load data</td></tr>');
                }
            });
        }

        function renderTable(rows) {
            if ($.fn.DataTable.isDataTable('#customerTable')) {
                $('#customerTable').DataTable().clear().destroy();
            }

            let html = '';
            if (!rows || rows.length === 0) {
                html = '<tr><td colspan="7" class="text-center">No guests found</td></tr>';
            } else {
                $.each(rows, function (i, row) {
                    html += `
                        <tr>
                            <td>${i + 1}</td>
                            <td>${escapeHtml(row.name)}</td>
                            <td>${escapeHtml(row.phone)}</td>
                            <td>${escapeHtml(row.email ?? '-')}</td>
                            <td>${escapeHtml(row.cnic_passport ?? '-')}</td>
                            <td>${escapeHtml(row.address ?? '-')}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-warning btn-edit" data-id="${row.id}"><i class="ti ti-edit"></i></button>
                                <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="${row.id}"><i class="ti ti-trash"></i></button>
                            </td>
                        </tr>`;
                });
            }

            $('#showCustomers').html(html);
            $('#customerTable').DataTable({
                pageLength: 10,
                ordering: true,
                columnDefs: [{ orderable: false, targets: 6 }]
            });
        }

        /* ---------------- Create ---------------- */
        $('#CustomerForm').on('submit', function (e) {
            e.preventDefault();
            clearErrors();
            $('#btnSave').prop('disabled', true);

            $.ajax({
                url: baseUrl + '/store',
                type: 'POST',
                data: {
                    name: $('#name').val(),
                    phone: $('#phone').val(),
                    email: $('#email').val(),
                    cnic_passport: $('#cnic_passport').val(),
                    address: $('#address').val()
                },
                success: function (response) {
                    $('#CustomerForm')[0].reset();
                    loadCustomers();
                    toastMsg(response.message ?? 'Guest saved successfully', 'success');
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
                    $('#edit_id').val(data.id);
                    $('#edit_name').val(data.name);
                    $('#edit_phone').val(data.phone);
                    $('#edit_email').val(data.email);
                    $('#edit_cnic_passport').val(data.cnic_passport);
                    $('#edit_address').val(data.address);
                    $('#editCustomerModal').modal('show');
                },
                error: function () {
                    toastMsg('Unable to fetch guest details', 'error');
                }
            });
        });

        /* ---------------- Update ---------------- */
        $('#btnUpdateCustomer').on('click', function () {
            clearErrors();
            let id = $('#edit_id').val();
            $(this).prop('disabled', true);

            $.ajax({
                url: baseUrl + '/' + id,
                type: 'PUT',
                data: {
                    name: $('#edit_name').val(),
                    phone: $('#edit_phone').val(),
                    email: $('#edit_email').val(),
                    cnic_passport: $('#edit_cnic_passport').val(),
                    address: $('#edit_address').val()
                },
                success: function (response) {
                    $('#editCustomerModal').modal('hide');
                    loadCustomers();
                    toastMsg(response.message ?? 'Guest updated successfully', 'success');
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
                    $('#btnUpdateCustomer').prop('disabled', false);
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
                data: {},
                success: function (response) {
                    $('#deleteModal').modal('hide');
                    loadCustomers();
                    toastMsg(response.message ?? 'Guest deleted successfully', 'delete');
                },
                error: function () {
                    toastMsg('Unable to delete guest', 'error');
                },
                complete: function () {
                    deleteId = null;
                    $('#confirmDeleteBtn').prop('disabled', false);
                }
            });
        });

        /* ---------------- Init ---------------- */
        loadCustomers();
    });
    </script>

    @include('partials.footer')
</body>
<!-- [Body] end -->

</html>