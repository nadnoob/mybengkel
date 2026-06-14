<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - MyBengkel</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6.5.2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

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

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-light);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            position: relative;
        }

        /* ── Decorative Background Gears ── */
        .bg-decorations {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .bg-decorations i {
            position: absolute;
            color: rgba(255, 255, 255, 0.02);
            font-size: 6rem;
        }

        .bg-decorations .gear-1 {
            top: 8%;
            left: 5%;
            font-size: 8rem;
            animation: spinGear 18s linear infinite;
        }

        .bg-decorations .gear-2 {
            top: 60%;
            right: 8%;
            font-size: 10rem;
            animation: spinGear 25s linear infinite reverse;
        }

        .bg-decorations .gear-3 {
            bottom: 10%;
            left: 15%;
            font-size: 5rem;
            animation: spinGear 14s linear infinite;
        }

        .bg-decorations .gear-4 {
            top: 25%;
            right: 20%;
            font-size: 4rem;
            animation: spinGear 20s linear infinite reverse;
        }

        .bg-decorations .wrench-1 {
            top: 40%;
            left: 3%;
            font-size: 4rem;
            transform: rotate(-30deg);
            color: rgba(255, 255, 255, 0.015);
        }

        .bg-decorations .wrench-2 {
            bottom: 25%;
            right: 5%;
            font-size: 5rem;
            transform: rotate(25deg);
            color: rgba(255, 255, 255, 0.015);
        }

        @keyframes spinGear {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ── Main Container ── */
        .auth-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 460px;
            padding: 2rem 1rem;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── Brand Logo ── */
        .brand-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-logo h1 {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.75rem;
            color: var(--text-light);
            letter-spacing: -0.5px;
        }

        .brand-logo h1 span {
            color: var(--accent-amber);
        }

        /* ── Glassmorphism Card ── */
        .auth-card {
            background: var(--bg-card);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 2.5rem 2rem;
        }

        /* ── Card Header ── */
        .card-header-section {
            text-align: center;
            margin-bottom: 2rem;
        }

        .card-header-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-amber), var(--accent-orange));
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .card-header-icon i {
            font-size: 1.4rem;
            color: #000;
        }

        .card-header-section h2 {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 1.5rem;
            color: var(--text-light);
            margin-bottom: 0.4rem;
        }

        .card-header-section p {
            font-size: 0.9rem;
            color: var(--text-gray);
            margin: 0;
        }

        /* ── Alerts ── */
        .alert-dark {
            border-radius: 12px;
            padding: 0.85rem 1rem;
            font-size: 0.85rem;
            border: 1px solid;
            margin-bottom: 1.5rem;
        }

        .alert-dark.success {
            background: rgba(16, 185, 129, 0.1);
            border-color: rgba(16, 185, 129, 0.25);
            color: #6ee7b7;
        }

        .alert-dark.danger {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.25);
            color: #fca5a5;
        }

        /* ── Field Group ── */
        .field-group {
            position: relative;
            display: flex;
            align-items: center;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 12px;
            margin-bottom: 0.35rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .field-group:focus-within {
            border-color: var(--accent-amber);
            box-shadow: 0 0 0 3px var(--glow-amber);
        }

        .field-icon {
            padding: 0 0 0 1rem;
            color: var(--text-gray);
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            transition: color 0.3s ease;
        }

        .field-group:focus-within .field-icon {
            color: var(--accent-amber);
        }

        .field-input {
            width: 100%;
            background: transparent;
            border: none;
            outline: none;
            padding: 0.85rem 1rem;
            color: var(--text-light);
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
        }

        .field-input::placeholder {
            color: var(--text-gray);
            opacity: 0.7;
        }

        .field-input:-webkit-autofill,
        .field-input:-webkit-autofill:hover,
        .field-input:-webkit-autofill:focus {
            -webkit-text-fill-color: var(--text-light);
            -webkit-box-shadow: 0 0 0 1000px rgba(31, 41, 55, 0.95) inset;
            transition: background-color 5000s ease-in-out 0s;
        }

        .field-error {
            color: #fca5a5;
            font-size: 0.8rem;
            margin-top: 0.35rem;
        }

        .field-wrapper {
            margin-bottom: 1.25rem;
        }

        /* ── Submit Button ── */
        .btn-amber {
            width: 100%;
            padding: 0.85rem;
            background: linear-gradient(135deg, var(--accent-amber), var(--accent-orange));
            border: none;
            border-radius: 12px;
            color: #000;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            margin-top: 0.5rem;
        }

        .btn-amber:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--glow-amber);
        }

        .btn-amber:active {
            transform: translateY(0);
        }

        /* ── Links ── */
        .link-amber {
            color: var(--accent-amber);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.2s ease;
        }

        .link-amber:hover {
            color: var(--accent-orange);
            text-decoration: underline;
        }

        .card-footer-section {
            text-align: center;
            margin-top: 1.75rem;
        }

        /* ── Responsive ── */
        @media (max-width: 576px) {
            .auth-container {
                padding: 1.5rem 0.75rem;
            }

            .auth-card {
                padding: 2rem 1.25rem;
            }

            .card-header-section h2 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>

    <!-- Decorative Background -->
    <div class="bg-decorations">
        <i class="fa-solid fa-gear gear-1"></i>
        <i class="fa-solid fa-gear gear-2"></i>
        <i class="fa-solid fa-gear gear-3"></i>
        <i class="fa-solid fa-gear gear-4"></i>
        <i class="fa-solid fa-wrench wrench-1"></i>
        <i class="fa-solid fa-wrench wrench-2"></i>
    </div>

    <!-- Main Container -->
    <div class="auth-container">

        <!-- Brand Logo -->
        <div class="brand-logo">
            <h1>My<span>Bengkel</span></h1>
        </div>

        <!-- Card -->
        <div class="auth-card">

            <!-- Card Header -->
            <div class="card-header-section">
                <div class="card-header-icon">
                    <i class="fa-solid fa-rotate"></i>
                </div>
                <h2>Reset Kata Sandi</h2>
                <p>Masukkan password baru untuk akun Anda</p>
            </div>

            <!-- Session Status / Alerts -->
            @if (session('status'))
                <div class="alert-dark success">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('password.store') }}">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email -->
                <div class="field-wrapper">
                    <div class="field-group">
                        <span class="field-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input
                            type="email"
                            name="email"
                            class="field-input"
                            placeholder="Email"
                            value="{{ old('email', $request->email) }}"
                            required
                            autofocus
                            autocomplete="username"
                        >
                    </div>
                    @if ($errors->has('email'))
                        <div class="field-error">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <!-- Password Baru -->
                <div class="field-wrapper">
                    <div class="field-group">
                        <span class="field-icon">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input
                            type="password"
                            name="password"
                            class="field-input"
                            placeholder="Password baru"
                            required
                            autocomplete="new-password"
                        >
                    </div>
                    @if ($errors->has('password'))
                        <div class="field-error">{{ $errors->first('password') }}</div>
                    @endif
                </div>

                <!-- Konfirmasi Password -->
                <div class="field-wrapper">
                    <div class="field-group">
                        <span class="field-icon">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="field-input"
                            placeholder="Ulangi password baru"
                            required
                            autocomplete="new-password"
                        >
                    </div>
                    @if ($errors->has('password_confirmation'))
                        <div class="field-error">{{ $errors->first('password_confirmation') }}</div>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-amber">
                    Reset Password
                </button>
            </form>

            <!-- Footer Link -->
            <div class="card-footer-section">
                <a href="{{ route('login') }}" class="link-amber">
                    <i class="fa-solid fa-arrow-left" style="margin-right: 0.35rem;"></i>Kembali ke halaman login
                </a>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
