    <!-- [ Main Content ] end -->
    <style>
        html,
        body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .pc-container {
            flex: 1;
        }

        .pc-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #f8f9fa;
            border-top: 1px solid #ddd;
            z-index: 1030;
            padding: 8px 0;
        }

        .pc-container {
            padding-bottom: 60px;
        }
    </style>

    <!-- jQuery CDN (loaded ONCE, before everything that depends on it) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/dashboard-default.js') }}"></script>

    <!-- Required Js -->
    <script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/fonts/custom-font.js') }}"></script>
    <script src="{{ asset('assets/js/pcoded.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Datatable links (loaded ONCE) -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <!-- ---------------- Toast helper (isolated in its own script tag, so it never breaks due to
        an unrelated syntax error elsewhere on the page) ---------------- -->
    <script>
        function showToast(type, message) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            Toast.fire({
                icon: type,
                title: message
            });
        }


        /**
         * Professional icon-based toast (SweetAlert2).
         * type: 'success' | 'error' | 'warning' | 'info' | 'delete'
         */
        function toastMsg(msg, type = 'success') {
            const icon = type === 'delete' ? 'success' : type;
            const title = type === 'delete' ? (msg || 'Deleted successfully!') : msg;

            if (typeof Swal !== 'undefined') {
                Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true,
                    didOpen: (toastEl) => {
                        toastEl.addEventListener('mouseenter', Swal.stopTimer);
                        toastEl.addEventListener('mouseleave', Swal.resumeTimer);
                    }
                }).fire({
                    icon: icon,
                    title: title
                });
            } else {
                alert(title);
            }
        }
    </script>

<script>
$(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    if (!csrfToken) {
        console.error('CSRF Token not found.');
        return;
    }

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrfToken
        }
    });
});
</script>
<script src="{{ asset('assets/js/app.js') }}"></script>