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
    {{-- <link rel="stylesheet" href="{{ asset('assets/css/sparkfit.css') }}"> --}}
    <style>
        /* ---------- Bright gym picture ---------- */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            z-index: -1;
            background:
                linear-gradient(rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.05)),
                url('{{ asset('assets/images/gym-hero.svg') }}') center / cover no-repeat;
            filter: saturate(1.6) brightness(1.15);
        }

        .login-wrapper {
            background-color: transparent;
        }

        /* ---------- Frosted glass card ---------- */
        .login-card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 28px;
            padding: 2.75rem 2.5rem;
            box-shadow: 0 30px 70px rgba(30, 11, 54, 0.35);
            animation: cardIn 0.6s ease both;
        }

        .login-card:hover {
            transform: none;
            box-shadow: 0 30px 70px rgba(30, 11, 54, 0.35);
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ---------- Logo badge ---------- */
        .login-brand {
            color: #1E0B36;
            margin-bottom: 1.25rem;
        }

        .login-brand:hover {
            color: #6D28D9;
        }

        .login-brand .brand-logo {
            width: 48px;
            height: 48px;
            padding: 11px;
            border-radius: 15px;
            color: #fff;
            background: linear-gradient(135deg, #6D28D9, #F472B6);
            box-shadow: 0 8px 20px rgba(109, 40, 217, 0.35);
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        .login-brand:hover .brand-logo {
            transform: rotate(-10deg) scale(1.08);
        }

        .login-subtitle {
            color: #6B5F85;
            margin-bottom: 1.75rem;
        }

        /* ---------- Inputs ---------- */
        .login-form-label {
            color: #1E0B36;
        }

        .login-input {
            background: #fff;
            border: 1.5px solid #E6DDF7;
            border-radius: 14px;
        }

        .login-input-group i.input-icon {
            color: #9B86C9;
        }

        .login-input-group:focus-within i.input-icon {
            color: #6D28D9;
        }

        .login-input:focus {
            border-color: #6D28D9;
            box-shadow: 0 0 0 4px rgba(109, 40, 217, 0.15);
        }

        .custom-checkbox-input:checked {
            background-color: #6D28D9;
            border-color: #6D28D9;
        }

        /* ---------- Sign in / Create account button ---------- */
        .btn-login {
            background: linear-gradient(135deg, #6D28D9, #DB2777);
            border-radius: 14px;
            padding: 0.95rem;
            box-shadow: 0 10px 24px rgba(109, 40, 217, 0.35);
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #5B21B6, #BE185D);
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(109, 40, 217, 0.45);
        }

        /* ---------- Links ---------- */
        .login-footer-text a {
            color: #6D28D9;
        }

        .login-footer-text a:hover {
            color: #DB2777;
        }

        @media (max-width: 480px) {
            .login-card { padding: 2rem 1.5rem; }
        }
    </style>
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