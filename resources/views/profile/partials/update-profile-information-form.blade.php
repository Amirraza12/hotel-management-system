<form method="post" action="{{ route('profile.update') }}">
    @csrf
    @method('patch')

    <div class="row g-3">

        <div class="col-md-6">
            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('name') is-invalid @enderror"
                id="name" name="name" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" class="form-control @error('email') is-invalid @enderror"
                id="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <small class="d-block mt-2">
                Your email address is unverified.
                <button form="send-verification" class="btn btn-link btn-sm p-0 align-baseline">
                    Click here to re-send the verification email.
                </button>
            </small>

            @if (session('status') === 'verification-link-sent')
            <small class="d-block mt-1 text-success">
                A new verification link has been sent to your email address.
            </small>
            @endif
            @endif
        </div>

        <div class="col-md-12">
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="ti ti-device-floppy"></i> Save Changes
            </button>
        </div>

    </div>
</form>

@if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>
@endif