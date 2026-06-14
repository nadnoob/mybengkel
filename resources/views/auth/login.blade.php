<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - MyBengkel</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --bg-primary: #111827;
            --bg-card: rgba(17, 24, 39, 0.75);
            --accent-amber: #f59e0b;
            --accent-orange: #d97706;
            --text-light: #f1f5f9;
            --text-gray: #9ca3af;
            --glass-border: rgba(255, 255, 255, 0.08);
            --input-bg: rgba(31, 41, 55, 0.7);
            --input-border: rgba(255, 255, 255, 0.12);
            --glow-amber: rgba(245, 158, 11, 0.35);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-light);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* ===== BACKGROUND GEAR PATTERN ===== */
        .bg-gears {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .bg-gear {
            position: absolute;
            color: rgba(255, 255, 255, 0.025);
            animation: rotateGear 40s linear infinite;
        }

        .bg-gear-1 {
            top: -80px;
            right: -60px;
            font-size: 280px;
        }

        .bg-gear-2 {
            bottom: -100px;
            right: 80px;
            font-size: 200px;
            animation-direction: reverse;
            animation-duration: 50s;
        }

        .bg-gear-3 {
            bottom: -40px;
            left: -60px;
            font-size: 180px;
            animation-duration: 35s;
        }

        .bg-wrench {
            position: absolute;
            bottom: 40px;
            right: 30px;
            font-size: 160px;
            color: rgba(255, 255, 255, 0.02);
            transform: rotate(-30deg);
        }

        /* ===== MAIN LAYOUT ===== */
        .login-page {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-container {
            display: flex;
            align-items: center;
            gap: 3rem;
            max-width: 900px;
            width: 100%;
            animation: fadeIn 0.8s ease-out;
        }

        /* ===== LEFT: WORKSHOP PHOTO ===== */
        .workshop-photo {
            flex: 0 0 380px;
            height: 520px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5);
            position: relative;
        }

        .workshop-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .workshop-photo::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 40%;
            background: linear-gradient(to top, rgba(17, 24, 39, 0.6), transparent);
            pointer-events: none;
        }

        /* ===== RIGHT: FORM SECTION ===== */
        .form-section {
            flex: 1;
            max-width: 420px;
        }

        /* Logo / Brand */
        .brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 2rem;
        }

        .brand-icon {
            font-size: 1.8rem;
            color: var(--accent-amber);
            filter: drop-shadow(0 0 8px rgba(245, 158, 11, 0.4));
        }

        .brand-text {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.8rem;
            letter-spacing: -0.5px;
        }

        .brand-text span {
            color: var(--accent-amber);
        }

        /* Form Card */
        .login-card {
            background: var(--bg-card);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 2.5rem 2rem;
            backdrop-filter: blur(16px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
        }

        .card-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.6rem;
            margin-bottom: 0.35rem;
        }

        .card-subtitle {
            color: var(--text-gray);
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        /* Form Fields */
        .field-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-light);
            margin-bottom: 0.5rem;
        }

        .field-group {
            display: flex;
            align-items: center;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 10px;
            overflow: hidden;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .field-group:focus-within {
            border-color: var(--accent-amber);
            box-shadow: 0 0 0 3px var(--glow-amber);
        }

        .field-group:focus-within .field-icon {
            color: var(--accent-amber);
        }

        .field-icon {
            padding: 0 0 0 1rem;
            color: var(--text-gray);
            font-size: 0.95rem;
            transition: color 0.3s;
        }

        .field-input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: var(--text-light);
            padding: 0.8rem 1rem;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
        }

        .field-input::placeholder {
            color: rgba(156, 163, 175, 0.5);
        }

        /* Links */
        .link-amber {
            color: var(--accent-amber);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .link-amber:hover {
            color: #fbbf24;
            text-decoration: underline;
        }

        /* Remember Me */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .remember-check {
            width: 16px;
            height: 16px;
            accent-color: var(--accent-amber);
            cursor: pointer;
        }

        .remember-label {
            color: var(--text-gray);
            font-size: 0.85rem;
            cursor: pointer;
            user-select: none;
        }

        /* Submit Button */
        .btn-masuk {
            display: block;
            width: 100%;
            padding: 0.85rem;
            background: linear-gradient(135deg, var(--accent-amber), var(--accent-orange));
            color: #000;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.25);
            letter-spacing: 0.3px;
        }

        .btn-masuk:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.45);
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
        }

        .btn-masuk:active {
            transform: translateY(0);
        }

        .register-link {
            text-align: center;
            margin-top: 1.25rem;
        }

        /* Alert Styling */
        .alert-dark {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            border: none;
        }

        .alert-dark.success {
            background: rgba(34, 197, 94, 0.15);
            color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .alert-dark.danger {
            background: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                gap: 2rem;
            }

            .workshop-photo {
                flex: none;
                width: 100%;
                max-width: 360px;
                height: 280px;
            }

            .form-section {
                max-width: 100%;
                width: 100%;
            }

            .login-card {
                padding: 2rem 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .login-page {
                padding: 1.5rem 1rem;
            }

            .workshop-photo {
                height: 220px;
            }

            .brand {
                justify-content: center;
            }

            .card-title, .card-subtitle {
                text-align: center;
            }

            .register-link {
                font-size: 0.85rem;
            }
        }

        /* ===== ANIMATIONS ===== */
        @keyframes rotateGear {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

    <!-- Background decorative gears -->
    <div class="bg-gears">
        <i class="fa-solid fa-gear bg-gear bg-gear-1"></i>
        <i class="fa-solid fa-gear bg-gear bg-gear-2"></i>
        <i class="fa-solid fa-gear bg-gear bg-gear-3"></i>
        <i class="fa-solid fa-wrench bg-wrench"></i>
    </div>

    <div class="login-page">
        <div class="login-container">

            <!-- LEFT: Workshop Photo -->
            <div class="workshop-photo">
                <img src="{{ asset('images/workshop_hero.png') }}" alt="Bengkel Otomotif">
            </div>

            <!-- RIGHT: Brand + Form Card -->
            <div class="form-section">

                <!-- Brand Logo -->
                <div class="brand">
                    <i class="fa-solid fa-screwdriver-wrench brand-icon"></i>
                    <div class="brand-text">My<span>Bengkel</span></div>
                </div>

                <div class="login-card">
                    <h2 class="card-title">Selamat Datang</h2>
                    <p class="card-subtitle">Silakan masuk ke akun Anda</p>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="alert-dark success mb-3">
                            {{ session('status') }}
                        </div>
                    @endif

                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="alert-dark danger mb-3">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="field-label">Email</label>
                            <div class="field-group">
                                <i class="fa-solid fa-envelope field-icon"></i>
                                <input type="email" id="email" class="field-input" name="email" value="{{ old('email') }}" required autofocus placeholder="Email">
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="field-label">Password</label>
                            <div class="field-group">
                                <i class="fa-solid fa-lock field-icon"></i>
                                <input type="password" id="password" class="field-input" name="password" required autocomplete="current-password" placeholder="Password">
                            </div>
                        </div>

                        <!-- Lupa Kata Sandi -->
                        @if (Route::has('password.request'))
                            <div class="text-end mb-3">
                                <a href="{{ route('password.request') }}" class="link-amber">Lupa Kata Sandi?</a>
                            </div>
                        @endif

                        <!-- Remember Me -->
                        <div class="remember-row mb-4">
                            <input type="checkbox" id="remember_me" name="remember" class="remember-check">
                            <label for="remember_me" class="remember-label">Ingat Saya</label>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn-masuk">Masuk</button>

                        <!-- Daftar Akun Baru -->
                        @if (Route::has('register'))
                            <div class="register-link">
                                <a href="{{ route('register') }}" class="link-amber">Daftar Akun Baru</a>
                            </div>
                        @endif
                    </form>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
