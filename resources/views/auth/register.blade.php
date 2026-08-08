<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
        }
        .auth-card {
            border-radius: 16px;
            overflow: hidden;
        }
        .auth-image {
            background: url('https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=80') center/cover no-repeat;
            min-height: 100%;
            position: relative;
        }
        .auth-image::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(30,60,114,0.15) 0%, rgba(30,60,114,0.75) 100%);
        }
        .auth-image-content {
            position: relative;
            z-index: 1;
            color: #fff;
            padding: 2.5rem;
        }
        .brand-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            background: #2a5298;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.6rem;
        }
        .form-control {
            border-radius: 8px;
            padding: 0.65rem 0.9rem;
        }
        .form-control:focus {
            border-color: #2a5298;
            box-shadow: 0 0 0 0.2rem rgba(42, 82, 152, 0.15);
        }
        .input-group-text {
            background: #f4f6fb;
            border-right: 0;
            color: #2a5298;
        }
        .input-group .form-control {
            border-left: 0;
        }
        .btn-primary {
            background: #2a5298;
            border-color: #2a5298;
            border-radius: 8px;
            padding: 0.65rem;
            font-weight: 500;
        }
        .btn-primary:hover {
            background: #1e3c72;
            border-color: #1e3c72;
        }
        a { color: #2a5298; }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="col-lg-9 col-xl-8">

                <div class="card auth-card shadow-lg border-0">
                    <div class="row g-0">

                        {{-- Left image panel --}}
                        <div class="col-md-5 d-none d-md-block auth-image">
                            <div class="d-flex flex-column h-100 auth-image-content">
                                <div class="mt-auto">
                                    <i class="bi bi-building fs-2 mb-3 d-block"></i>
                                    <h4 class="fw-semibold">Join {{ config('app.name', 'Grand Stay') }}</h4>
                                    <p class="small mb-0 opacity-75">
                                        Create an account for faster checkout, saved preferences, and early access to seasonal rates.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Right form panel --}}
                        <div class="col-md-7">
                            <div class="card-body p-4 p-lg-5">

                                <div class="brand-icon mb-4">
                                    <i class="bi bi-person-plus-fill"></i>
                                </div>

                                <h3 class="fw-semibold mb-1">Create an account</h3>
                                <p class="text-muted small mb-4">Fill in your details to get started.</p>

                                <form method="POST" action="{{ route('register') }}">
                                    @csrf

                                    {{-- Name --}}
                                    <div class="mb-3">
                                        <label for="name" class="form-label small fw-medium">Name</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                                            <input id="name" type="text"
                                                class="form-control @error('name') is-invalid @enderror"
                                                name="name" value="{{ old('name') }}"
                                                placeholder="Full name"
                                                required autofocus autocomplete="name">
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Email Address --}}
                                    <div class="mb-3">
                                        <label for="email" class="form-label small fw-medium">Email</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                            <input id="email" type="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                name="email" value="{{ old('email') }}"
                                                placeholder="you@example.com"
                                                required autocomplete="username">
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Password --}}
                                    <div class="mb-3">
                                        <label for="password" class="form-label small fw-medium">Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                            <input id="password" type="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                name="password" placeholder="••••••••"
                                                required autocomplete="new-password">
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Confirm Password --}}
                                    <div class="mb-4">
                                        <label for="password_confirmation" class="form-label small fw-medium">Confirm Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                            <input id="password_confirmation" type="password"
                                                class="form-control @error('password_confirmation') is-invalid @enderror"
                                                name="password_confirmation" placeholder="••••••••"
                                                required autocomplete="new-password">
                                            @error('password_confirmation')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle me-1"></i> Register
                                        </button>
                                    </div>
                                </form>

                                <p class="text-center small text-muted mt-4 mb-0">
                                    Already registered?
                                    <a href="{{ route('login') }}" class="text-decoration-none fw-medium">Log in</a>
                                </p>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>