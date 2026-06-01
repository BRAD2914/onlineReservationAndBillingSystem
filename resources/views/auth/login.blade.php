<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Casa Rafael</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/Casa.jpg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('img/Casa.jpg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a5c38 0%, #2d7a4f 50%, #3d9a63 100%);
            min-height: 100vh;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 40px 20px;
            overflow-y: auto;
        }

        body::before {
            content: '';
            position: fixed;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveBackground 20s linear infinite;
            pointer-events: none;
        }

        @keyframes moveBackground {
            0% { transform: translate(0,0); }
            100% { transform: translate(50px,50px); }
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 460px;
            animation: slideUp 0.5s ease-out;
            margin: auto;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .login-card {
            background: #fff;
            border-radius: 24px;
            padding: 44px 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        }

        .logo-section {
            text-align: center;
            margin-bottom: 32px;
        }

        .logo-section img {
            max-width: 160px;
            height: auto;
            margin-bottom: 16px;
            border-radius: 12px;
        }

        .logo-section h1 {
            font-size: 26px;
            font-weight: 700;
            color: #1a5c38;
            margin-bottom: 6px;
        }

        .logo-section p {
            color: #67748e;
            font-size: 14px;
        }

        /* Role tabs */
        .role-tabs {
            display: flex;
            background: #f1f5f2;
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 28px;
            gap: 4px;
        }

        .role-tab {
            flex: 1;
            padding: 10px 8px;
            border: none;
            background: transparent;
            border-radius: 9px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 500;
            color: #67748e;
            cursor: pointer;
            transition: all 0.2s;
        }

        .role-tab.active {
            background: #fff;
            color: #1a5c38;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .role-tab i { margin-right: 5px; }

        .form-group { margin-bottom: 20px; }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #344767;
            font-size: 13px;
            font-weight: 600;
        }

        .input-wrapper { position: relative; }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #aab0bc;
            font-size: 16px;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px 14px 46px;
            border: 2px solid #e9ecef;
            border-radius: 11px;
            font-size: 14px;
            color: #344767;
            background: #f8f9fa;
            transition: all 0.25s;
            font-family: 'Poppins', sans-serif;
        }

        .form-control:focus {
            outline: none;
            border-color: #2d7a4f;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(45,122,79,0.12);
        }

        .form-control.is-invalid { border-color: #dc3545; background: #fff8f8; }
        .form-control.is-valid   { border-color: #2d7a4f; background: #f8fff9; }

        .field-error {
            display: block;
            color: #dc3545;
            font-size: 11px;
            margin-top: 5px;
            min-height: 14px;
        }

        .toggle-pw {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #aab0bc;
            cursor: pointer;
            font-size: 15px;
            transition: color 0.2s;
        }

        .toggle-pw:hover { color: #2d7a4f; }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #2d7a4f, #1a5c38);
            color: #fff;
            border: none;
            border-radius: 11px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
            box-shadow: 0 4px 14px rgba(45,122,79,0.3);
            font-family: 'Poppins', sans-serif;
            margin-top: 4px;
        }

        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(45,122,79,0.4); }
        .btn-login:active { transform: translateY(0); }

        .btn-login.loading { position: relative; color: transparent; pointer-events: none; }
        .btn-login.loading::after {
            content: '';
            position: absolute;
            width: 18px; height: 18px;
            top: 50%; left: 50%;
            margin: -9px 0 0 -9px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .divider {
            display: flex;
            align-items: center;
            margin: 24px 0;
            color: #aab0bc;
            font-size: 13px;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e9ecef;
        }

        .divider span { padding: 0 14px; }

        .link-btn {
            display: block;
            text-align: center;
            padding: 13px;
            background: #f8f9fa;
            border-radius: 11px;
            color: #344767;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.25s;
            border: 2px solid transparent;
        }

        .link-btn:hover {
            background: #fff;
            border-color: #2d7a4f;
            color: #2d7a4f;
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        .alert {
            padding: 13px 16px;
            border-radius: 11px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-danger {
            background: #fff0f0;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .alert-success {
            background: #f0fff4;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .footer-text {
            text-align: center;
            margin-top: 24px;
            color: rgba(255,255,255,0.8);
            font-size: 13px;
        }

        @media (max-width: 480px) {
            .login-card { padding: 32px 24px; }
            .logo-section h1 { font-size: 22px; }
            body { padding: 24px 16px; }
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <div class="logo-section">
            <img src="{{ asset('img/Casa.jpg') }}" alt="Casa Rafael" onerror="this.style.display='none'">
            <h1>Casa Rafael</h1>
            <p>Business Inn &amp; Events Place</p>
        </div>

        <!-- Role Tabs -->
        <div class="role-tabs" style="display:none;">
            <button class="role-tab active" id="tabGuest" onclick="switchTab('guest')">
                <i class="fas fa-user"></i> Guest
            </button>
            <button class="role-tab" id="tabStaff" onclick="switchTab('staff')">
                <i class="fas fa-user-shield"></i> Staff
            </button>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-success">
                <i class="fas fa-info-circle"></i>
                {{ session('info') }}
            </div>
        @endif

        <!-- Single Login Form for all roles -->
        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf
            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrapper">
                    <input type="email" name="email" id="loginEmail" class="form-control"
                        placeholder="your@email.com" value="{{ old('email') }}" required autofocus>
                    <i class="fas fa-envelope input-icon"></i>
                </div>
                <span class="field-error" id="loginEmailError"></span>
            </div>
            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <input type="password" name="password" id="loginPassword" class="form-control"
                        placeholder="Enter your password" required>
                    <i class="fas fa-lock input-icon"></i>
                    <span class="toggle-pw" onclick="togglePw('loginPassword',this)"><i class="fas fa-eye"></i></span>
                </div>
                <span class="field-error" id="loginPasswordError"></span>
            </div>
            <button type="submit" class="btn-login" id="loginBtn">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>
        <div class="divider"><span>or</span></div>
        <a href="{{ route('public.booking.form') }}" class="link-btn">
            <i class="fas fa-calendar-plus"></i> Make a New Booking
        </a>
    </div>

    <div class="footer-text">
        &copy; {{ date('Y') }} Casa Rafael Business Inn and Events Place
    </div>
</div>

<script>
function togglePw(id, el) {
    const input = document.getElementById(id);
    const icon = el.querySelector('i');
    input.type = input.type === 'password' ? 'text' : 'password';
    icon.classList.toggle('fa-eye');
    icon.classList.toggle('fa-eye-slash');
}

document.getElementById('loginForm').addEventListener('submit', function(e) {
    const email = document.getElementById('loginEmail');
    const password = document.getElementById('loginPassword');
    const emailErr = document.getElementById('loginEmailError');
    const passwordErr = document.getElementById('loginPasswordError');
    let valid = true;

    if (!email.value.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
        email.classList.add('is-invalid'); emailErr.textContent = 'Valid email required.'; valid = false;
    } else { email.classList.remove('is-invalid'); emailErr.textContent = ''; }

    if (!password.value || password.value.length < 6) {
        password.classList.add('is-invalid'); passwordErr.textContent = 'Password must be at least 6 characters.'; valid = false;
    } else { password.classList.remove('is-invalid'); passwordErr.textContent = ''; }

    if (!valid) { e.preventDefault(); return; }
    document.getElementById('loginBtn').classList.add('loading');
});
</script>
</body>
</html>
