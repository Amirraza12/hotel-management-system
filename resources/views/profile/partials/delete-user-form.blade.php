<button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#confirmDeleteAccountModal">
    <i class="ti ti-trash"></i> Delete Account
</button>

<!-- Delete Account Confirmation Modal -->
<div class="modal fade" id="confirmDeleteAccountModal" tabindex="-1" aria-labelledby="confirmDeleteAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-danger">

            <form method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')

                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title text-white" id="confirmDeleteAccountModalLabel">
                        <i class="ti ti-alert-triangle"></i> Confirm Account Deletion
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p>Are you sure you want to delete your account? This action cannot be undone. Please enter your password to confirm.</p>

                    <label for="delete_password" class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                        id="delete_password" name="password" placeholder="Enter your password">
                    @error('password', 'userDeletion')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="ti ti-trash"></i> Delete Account
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@if ($errors->userDeletion->isNotEmpty())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modal = new bootstrap.Modal(document.getElementById('confirmDeleteAccountModal'));
        modal.show();
    });
</script>
@endif