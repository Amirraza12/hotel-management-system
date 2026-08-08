<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="row g-3">

        <div class="col-md-4">
            <label for="update_password_current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
            <input type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                id="update_password_current_password" name="current_password" autocomplete="current-password">
            @error('current_password', 'updatePassword')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label for="update_password_password" class="form-label">New Password <span class="text-danger">*</span></label>
            <input type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                id="update_password_password" name="password" autocomplete="new-password">
            @error('password', 'updatePassword')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4">
            <label for="update_password_password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
            <input type="password" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror"
                id="update_password_password_confirmation" name="password_confirmation" autocomplete="new-password">
            @error('password_confirmation', 'updatePassword')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-12">
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="ti ti-device-floppy"></i> Update Password
            </button>
        </div>

    </div>
</form>