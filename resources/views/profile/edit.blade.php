<style>
    .profile-card .card-header h5 {
        margin-bottom: 2px;
    }

    .profile-card .card-header small {
        color: #888;
    }

    .profile-card .card-body {
        padding: 1.5rem;
    }

    .delete-card .card-header {
        background-color: #fdeaea;
    }

    .delete-card .card-header h5 {
        color: #dc3545;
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
                                <h4 class="mb-0">My Profile</h4>
                            </div>
                        </div>

                        <!-- Breadcrumb Right -->
                        <div class="col-md-6 text-end">
                            <ul class="breadcrumb justify-content-end mb-0">
                                <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Profile Settings</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            <!-- Session success message -->
            @if (session('status') === 'profile-updated')
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="ti ti-circle-check"></i> Profile updated successfully.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            </div>
            @endif

            @if (session('status') === 'password-updated')
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="ti ti-circle-check"></i> Password updated successfully.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            </div>
            @endif

            <!-- [ Main Content ] start -->
            <div class="row">

                <!-- Profile Information -->
                <div class="col-md-12">
                    <div class="card profile-card">
                        <div class="card-header">
                            <h5><i class="ti ti-user-circle"></i> Profile Information</h5>
                            <small>Update your account's name and email address.</small>
                        </div>
                        <div class="card-body">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>
                </div>

                <!-- Update Password -->
                <div class="col-md-12">
                    <div class="card profile-card">
                        <div class="card-header">
                            <h5><i class="ti ti-lock"></i> Update Password</h5>
                            <small>Ensure your account is using a long, random password to stay secure.</small>
                        </div>
                        <div class="card-body">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>
                </div>

                <!-- Delete Account -->
                <div class="col-md-12">
                    <div class="card profile-card delete-card">
                        <div class="card-header">
                            <h5><i class="ti ti-alert-triangle"></i> Delete Account</h5>
                            <small>Once your account is deleted, all of its resources and data will be permanently deleted.</small>
                        </div>
                        <div class="card-body">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>

            </div>
            <!-- [ Main Content ] end -->
        </div>
    </div>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    @include('partials.footer')
</body>

</html>