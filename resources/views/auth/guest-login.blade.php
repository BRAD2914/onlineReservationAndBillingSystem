<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Login - Casa Rafael</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #2d7a4f 0%, #3d9a63 50%, #4db87a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveBackground 20s linear infinite;
        }

        @keyframes moveBackground {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 450px;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 24px;
            padding: 48px 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
        }

        .logo-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-section img {
            max-width: 180px;
            height: auto;
            margin-bottom: 20px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
        }

        .logo-section h1 {
            font-size: 28px;
            font-weight: 700;
            color: #2d7a4f;
            margin-bottom: 8px;
        }

        .logo-section p {
            color: #67748e;
            font-size: 15px;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #344767;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #67748e;
            font-size: 18px;
            transition: color 0.3s;
        }

        .form-control {
            width: 100%;
            padding: 16px 18px 16px 52px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 15px;
            color: #344767;
            background: #f8f9fa;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        .form-control:focus {
            outline: none;
            border-color: #2d7a4f;
            background: white;
            box-shadow: 0 0 0 4px rgba(45, 122, 79, 0.1);
        }

        .form-control:focus + .input-icon {
            color: #2d7a4f;
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(45, 122, 79, 0.3);
            letter-spacing: 0.5px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(45, 122, 79, 0.4);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 32px 0;
            color: #67748e;
            font-size: 14px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e9ecef;
        }

        .divider span {
            padding: 0 16px;
        }

        .links-section {
            display: flex;
            gap: 12px;
            flex-direction: column;
        }

        .link-btn {
            display: block;
            text-align: center;
            padding: 14px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            color: #344767;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .link-btn:hover {
            background: white;
            border-color: #2d7a4f;
            color: #2d7a4f;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee 0%, #fdd 100%);
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .footer-text {
            text-align: center;
            margin-top: 32px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
            background: #fff8f8;
        }

        .form-control.is-valid {
            border-color: #2d7a4f;
            background: #f8fff9;
        }

        .field-error {
            display: block;
            color: #dc3545;
            font-size: 12px;
            margin-top: 6px;
            min-height: 16px;
        }

        .toggle-pw {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #67748e;
            cursor: pointer;
            font-size: 16px;
            transition: color 0.2s;
        }

        .toggle-pw:hover { color: #2d7a4f; }

        .btn-login.loading {
            position: relative;
            color: transparent;
            pointer-events: none;
        }

        .btn-login.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 36px 28px;
            }

            .logo-section h1 {
                font-size: 24px;
            }

            .logo-section img {
                max-width: 150px;
            }
        }

        .floating-element {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            width: 60px;
            height: 60px;
            top: 70%;
            right: 10%;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            width: 100px;
            height: 100px;
            bottom: 10%;
            left: 15%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
    </style>
</head>
<body>
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>

    <div class="login-container">
        <div class="login-card">
            <div class="logo-section">
                <img src="{{ asset('img/Casa.jpg') }}" alt="Casa Rafael" onerror="this.style.display='none'">
                <h1>Welcome Guest</h1>
                <p>Access your bookings and reservations</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('guest.login.submit') }}" id="loginForm">
                @csrf
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-wrapper">
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-control" 
                            placeholder="Enter your email"
                            value="{{ old('email') }}"
                            required 
                            autofocus
                        >
                        <i class="fas fa-envelope input-icon"></i>
                    </div>
                    <span class="field-error" id="emailError"></span>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control" 
                            placeholder="Enter your password"
                            required
                        >
                        <i class="fas fa-lock input-icon"></i>
                        <span class="toggle-pw" onclick="togglePassword('password', this)" title="Show/hide password">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <span class="field-error" id="passwordError"></span>
                </div>

                <button type="submit" class="btn-login" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>

            <div class="divider">
                <span>or</span>
            </div>

            <div class="links-section">
                <a href="{{ route('public.booking.form') }}" class="link-btn">
                    <i class="fas fa-calendar-plus"></i> Make a New Booking
                </a>
                <a href="{{ route('login') }}" class="link-btn">
                    <i class="fas fa-user-shield"></i> Staff Login
                </a>
            </div>
        </div>

        <div class="footer-text">
            <p>&copy; {{ date('Y') }} Casa Rafael Hotel. All rights reserved.</p>
        </div>
    </div>

    <script>
        function togglePassword(id, el) {
            const input = document.getElementById(id);
            const icon = el.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        function validateEmail(val) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
        }

        const emailInput    = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const emailError    = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');

        emailInput.addEventListener('blur', function () {
            if (!this.value.trim()) {
                this.classList.add('is-invalid'); this.classList.remove('is-valid');
                emailError.textContent = 'Email address is required.';
            } else if (!validateEmail(this.value.trim())) {
                this.classList.add('is-invalid'); this.classList.remove('is-valid');
                emailError.textContent = 'Please enter a valid email address.';
            } else {
                this.classList.remove('is-invalid'); this.classList.add('is-valid');
                emailError.textContent = '';
            }
        });

        passwordInput.addEventListener('blur', function () {
            if (!this.value) {
                this.classList.add('is-invalid'); this.classList.remove('is-valid');
                passwordError.textContent = 'Password is required.';
            } else if (this.value.length < 6) {
                this.classList.add('is-invalid'); this.classList.remove('is-valid');
                passwordError.textContent = 'Password must be at least 6 characters.';
            } else {
                this.classList.remove('is-invalid'); this.classList.add('is-valid');
                passwordError.textContent = '';
            }
        });

        document.getElementById('loginForm').addEventListener('submit', function (e) {
            let valid = true;

            if (!emailInput.value.trim() || !validateEmail(emailInput.value.trim())) {
                emailInput.classList.add('is-invalid');
                emailError.textContent = emailInput.value.trim() ? 'Please enter a valid email address.' : 'Email address is required.';
                valid = false;
            }

            if (!passwordInput.value || passwordInput.value.length < 6) {
                passwordInput.classList.add('is-invalid');
                passwordError.textContent = passwordInput.value ? 'Password must be at least 6 characters.' : 'Password is required.';
                valid = false;
            }

            if (!valid) { e.preventDefault(); return; }

            const btn = document.getElementById('loginBtn');
            btn.classList.add('loading');
        });

        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>
