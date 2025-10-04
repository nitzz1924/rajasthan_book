<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>
        Registration & Login | Satta Genius
    </title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Press+Start+2P&display=swap"
        rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.7/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-dark: #0b0f12;
            --panel: rgba(17, 20, 24, 0.8);
            --neon-1: #F3B00C;
            --neon-2: #CC1705;
            --accent: linear-gradient(135deg, var(--neon-1), var(--neon-2));
            --glass-border: rgba(255, 255, 255, 0.03);
        }


        body {
            height: 100vh;
            margin: 0;
            background: url('http://192.168.1.79:8000/assets/img/hero/result.jpg') no-repeat center center fixed;
            background-size: cover;
            position: relative;
            background-color: #050607;
            color: #e6eef8;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px;
        }


        /* dim overlay to emphasize form */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.65));
            pointer-events: none;
        }

        .main-container {
            width: 900px;
            max-width: 95vw;
            min-height: 600px;
            display: flex;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.7), 0 0 32px rgba(179, 0, 255, 0.06);
            backdrop-filter: blur(6px) saturate(120%);
            border: 1px solid var(--glass-border);
        }

        /* LEFT - big game visual */
        .image-side {
            flex: 1.05;
            position: relative;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.25));
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .image-side .hero {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            filter: contrast(1.05) saturate(1.05);
        }

        .image-side .overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(11, 15, 18, 0.35), rgba(11, 15, 18, 0.12));
        }

        .image-side .logo-badge {
            display: flex;
            gap: 12px;
            align-items: center;
            z-index: 5;
            width: 100%;
            justify-content: center;
        }

        .logo-badge img {
            max-width: 90%;
            max-height: auto;
            border-radius: 8px;
            /* box-shadow: 0 6px 18px rgba(0, 0, 0, 0.5); */
            /* border: 1px solid rgba(255, 255, 255, 0.06); */
        }

        .hero-title {
            position: absolute;
            bottom: 32px;
            left: 28px;
            z-index: 5;
            color: #fff;
            font-family: 'Press Start 2P', cursive;
            font-size: 18px;
            letter-spacing: 1px;
            text-shadow: 0 4px 28px rgba(179, 0, 255, 0.12);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .hero-title .pill {
            background: rgba(0, 0, 0, 0.35);
            padding: 8px 12px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.03);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.45);
            color: var(--neon-1);
            font-weight: 700;
            font-size: 11px;
        }

        /* RIGHT - form panel */
        .form-container {
            width: 410px;
            background: linear-gradient(180deg, rgba(17, 19, 22, 0.6), rgba(17, 19, 22, 0.55));
            padding: 28px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: stretch;
        }

        .tabs-row {
            display: flex;
            gap: 8px;
            margin-bottom: 8px;
        }

        .nav-tabs .nav-link {
            color: #9aa7b9;
            background: transparent;
            border: 0;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            transition: all .18s ease;
        }

        .nav-tabs .nav-link.active {
            color: #ffffff;
            background: linear-gradient(90deg, rgba(0, 230, 255, 0.06), rgba(179, 0, 255, 0.06));
            box-shadow: 0 6px 20px rgba(179, 0, 255, 0.06), inset 0 -3px 18px rgba(0, 230, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.04);
        }

        .form-container h2 {
            font-family: 'Press Start 2P', cursive;
            font-size: 14px;
            margin: 6px 0 12px 0;
            color: var(--neon-2);
            text-shadow: 0 6px 28px rgba(179, 0, 255, 0.08);
        }

        .form-label {
            color: #9aa7b9 !important;
            font-size: 12px;
            font-weight: 600;
        }

        .form-control {
            background: rgba(0, 0, 0, 0.45);
            border: 1px solid var(--neon-1);

            color: #ffffff;
            padding: 12px 12px;
            border-radius: 8px;
            transition: box-shadow .15s, border-color .15s;
        }

        .form-control:focus {
            outline: none;
            color: #ffffff;
            border-color: var(--neon-1);
            box-shadow: 0 0px 10px 1px var(--neon-2);
            background: rgba(0, 0, 0, 0.55);
        }

        .btn-neon {
            background: linear-gradient(90deg, var(--neon-1), var(--neon-2));
            color: #030506;
            font-weight: 700;
            border-radius: 10px;
            padding: 12px 14px;
            border: 0;
            box-shadow: 0 8px 28px rgba(179, 0, 255, 0.12);
            transition: transform .12s ease, box-shadow .12s ease;
            font-size: 14px;
            letter-spacing: 1px;
        }

        .btn-neon:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 48px rgba(179, 0, 255, 0.18);
        }

        .message {
            font-size: 13px;
            min-height: 20px;
        }

        .error {
            color: #ff6b6b;
        }

        .success {
            color: #8affc1;
        }

        /* tab animation */
        .tab-content>.tab-pane {
            display: block;
            height: 0;
            overflow: hidden;
            opacity: 0;
            transition: opacity .35s, height .35s;
        }

        .tab-content>.active {
            height: auto;
            opacity: 1;
            overflow: visible;
        }

        @media (max-width:860px) {
            .main-container {
                flex-direction: column;
                height: auto;
                max-height: none;
                width: 96vw;
            }

            .image-side {
                height: 220px;
            }

            .image-side .hero {
                height: 220px;
                width: 100%;
                object-fit: cover;
            }

            .form-container {
                width: 100%;
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="main-container" role="main" aria-label="Auth container">
        <div class="image-side">
            <div class="logo-badge">
                <img src="http://192.168.1.79:8000/assets/img/logo/logo.png" alt="logo">
            </div>
        </div>

        <div class="form-container">
            <!-- Nav tabs -->
            <ul class="nav nav-tabs mb-2" id="authTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link @if(!isset($user) || !$user) active @endif" id="login-tab"
                        data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab" aria-controls="login"
                        aria-selected="true">
                        <h2>LOGIN</h2>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link @if(isset($user) && $user) active @endif" id="register-tab"
                        data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab"
                        aria-controls="register" aria-selected="false">
                        <h2>REGISTER</h2>
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="authTabContent">
                <!-- LOGIN -->
                <div class="tab-pane fade @if(!isset($user) || !$user) show active @endif" id="login" role="tabpanel"
                    aria-labelledby="login-tab">
                    <div id="login-message" class="message"></div>
                    <form id="loginForm" action="{{ route('login') }}" method="POST" autocomplete="off" novalidate>
                        @csrf
                        <div class="mb-2">
                            <label for="login_email" class="form-label">Email</label>
                            <input type="email" id="login_email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="login_password" class="form-label">Password</label>
                            <input type="password" id="login_password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-neon w-100">Sign In</button>
                    </form>
                </div>

                <!-- REGISTER -->
                <div class="tab-pane fade @if(isset($user) && $user) show active @endif" id="register" role="tabpanel"
                    aria-labelledby="register-tab">
                    <div id="message" class="message"></div>

                    <form id="registrationForm"
                        action="@if(isset($user) && $user) {{ route('verify.otp') }} @else {{ route('register') }} @endif"
                        method="POST" autocomplete="off" novalidate>
                        @csrf

                        <div class="mb-2">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="name" value="{{ old('name', $user->name ?? '') }}"
                                class="form-control text-capitalize" required>
                        </div>

                        <div class="mb-2">
                            <label for="mobile" class="form-label">Mobile Number</label>
                            <input type="text" id="mobile" name="number"
                                value="{{ old('number', $user->number ?? '') }}" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}"
                                class="form-control" required>
                        </div>

                        {{-- Password Fields: Hide if OTP mode --}}
                        <div class="mb-2 @if(isset($user) && $user) d-none @endif">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password"
                                class="form-control  @if(isset($user) && $user) d-none @endif" required>
                        </div>

                        <div class="mb-3 @if(isset($user) && $user) d-none @endif">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" id="confirm_password" name="password_confirmation"
                                class="form-control" required>
                        </div>

                        {{-- OTP Field: Show only if OTP mode --}}
                        @if(isset($user) && $user)
                            <div class="mb-3">
                                <label for="otp" class="form-label">OTP number</label>
                                <input type="text" id="otp" name="otp" class="form-control" required>
                                <div class="otp-message"></div>

                            </div>
                        @endif

                        <button type="submit" class="btn btn-neon w-100">
                            @if(isset($user) && $user)
                                Verify OTP
                            @else
                                Create Account
                            @endif
                        </button>
                    </form>
                </div>
            </div>

            <div style="margin-top:10px; font-size:12px; color:#86a6bf; text-align:center;">
                By continuing you agree to our Terms & Conditions.
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.7/dist/sweetalert2.all.min.js"></script>

    <script>
        // animated tab activation (keeps height transition)
        document.querySelectorAll('#authTab button[data-bs-toggle="tab"]').forEach(function (tabBtn) {
            tabBtn.addEventListener('show.bs.tab', function (e) {
                const target = document.querySelector(e.target.getAttribute('data-bs-target'));
                // remove active from other panes (Bootstrap will handle classes, but keep height transition)
                document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
                // brief delay to allow CSS transition
                setTimeout(() => target.classList.add('active'), 10);
            });
        });

        // registration validation + sweetalert
        document.getElementById('registrationForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const username = document.getElementById('username').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('mobile').value.trim();
            const password = document.getElementById('password');
            const confirm = document.getElementById('confirm_password').value;
            const value = document.getElementById('otp') ? document.getElementById('otp').value.trim() : '123456';
            const msg = document.getElementById('message');
            msg.textContent = ''; msg.className = 'message';

            const errors = [];
            if (username.length < 3) errors.push('Username at least 3 chars');
            if (!/^[0-9]{10}$/.test(phone)) {
                errors.push(`Enter a valid 10-digit mobile number`);
            }
            if (!/^[^@]+@[^@]+\.[^@]+$/.test(email)) errors.push('Invalid email');
            if ((password.value).length < 6 && !(password.classList.contains('d-none'))) errors.push('Password at least 6 chars');
            if (password.value !== confirm && !(password.classList.contains('d-none'))) errors.push('Passwords do not match');
            if (!/^[0-9]{6}$/.test(value)) errors.push(`OTP must be 6 digits`);
            if (errors.length) {
                msg.innerHTML = '<div class="error">' + errors.join(' • ') + '</div>';
                return;
            }

            // success popup

            // reset form (optional)

            e.target.submit();

        });

        // login validation (demo)
        document.getElementById('loginForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const email = document.getElementById('login_email').value.trim();
            const password = document.getElementById('login_password').value;
            const msg = document.getElementById('login-message');
            msg.textContent = ''; msg.className = 'message';

            if (!/^[^@]+@[^@]+\.[^@]+$/.test(email)) {
                msg.innerHTML = '<div class="error">Enter valid email</div>'; return;
            }
            if (password.length < 6) {
                msg.innerHTML = '<div class="error">Password too short</div>'; return;
            }

            e.target.submit();
        });

        //otp validation

    </script>
    {{-- SweetAlert OTP notification --}}
    @if(isset($user) && $user)
        <script>
            Swal.fire({
                icon: 'success',
                title: 'OTP sent to your email',
                showConfirmButton: false,
                timer: 3000
            });
        </script>
    @endif

    {{-- SweetAlert Error notification --}}
  @error('emaillogin')
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: '{{ $message }}',
                showConfirmButton: true
            });
        </script>
    @enderror


      @error('password')
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: '{{ $message }}',
                showConfirmButton: true
            });
        </script>
    @enderror
  

    </body>
</html>