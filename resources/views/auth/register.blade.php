<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SparkFit</title>
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">

    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sparkfit.css') }}">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-bg-shape login-bg-shape-1"></div>
        <div class="login-bg-shape login-bg-shape-2"></div>

        <div class="login-card">
            <a href="{{ url('/') }}" class="login-brand text-decoration-none">
                <svg class="brand-logo" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6.5 6.5v11M17.5 6.5v11M3.5 9v6M20.5 9v6M6.5 12h11"/>
                </svg>
                <span>SparkFit</span>
            </a>

            <p class="login-subtitle">Create your account and hatch your avatar</p>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="login-form-group">
                    <label for="name" class="login-form-label">Name</label>
                    <div class="login-input-group">
                        <i class="bi bi-person input-icon"></i>
                        <input type="text" id="name" name="name" class="login-input"
                               placeholder="Your name" value="{{ old('name') }}" required>
                    </div>
                    @error('name')
                        <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                    @enderror
                </div>

                <div class="login-form-group">
                    <label for="email" class="login-form-label">Email Address</label>
                    <div class="login-input-group">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" id="email" name="email" class="login-input"
                               placeholder="name@email.com" value="{{ old('email') }}" required>
                    </div>
                    @error('email')
                        <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                    @enderror
                </div>

                <div class="login-form-group">
                    <label for="password" class="login-form-label">Password</label>
                    <div class="login-input-group">
                        <i class="bi bi-shield-lock input-icon"></i>
                        <input type="password" id="password" name="password" class="login-input"
                               placeholder="At least 8 characters" required>
                    </div>
                    @error('password')
                        <div class="form-feedback-custom invalid-custom">{{ $message }}</div>
                    @enderror
                </div>

                <div class="login-form-group">
                    <label for="password_confirmation" class="login-form-label">Confirm Password</label>
                    <div class="login-input-group">
                        <i class="bi bi-shield-check input-icon"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="login-input" placeholder="Type it again" required>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <span>Create Account</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <p class="login-footer-text mt-4">
                Already have an account? <a href="{{ route('login') }}">Sign In</a>
            </p>
        </div>
    </div>

    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>