<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - MyBengkel</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome 6.5.2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        /* ── CSS Variables ── */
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

        /* ── Reset & Base ── */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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

        /* ── Decorative Rotating Gears Background ── */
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

        .bg-gears i {
            position: absolute;
            color: rgba(255, 255, 255, 0.015);
            animation: spinGear linear infinite;
        }

        .bg-gears .gear-1 {
            font-size: 14rem;
            top: -4%;
            left: -5%;
            animation-duration: 30s;
        }

        .bg-gears .gear-2 {
            font-size: 10rem;
            top: 12%;
            right: -3%;
            animation-duration: 25s;
            animation-direction: reverse;
        }

        .bg-gears .gear-3 {
            font-size: 18rem;
            bottom: -8%;
            left: 30%;
            animation-duration: 40s;
        }

        .bg-gears .gear-4 {
            font-size: 8rem;
            bottom: 18%;
            right: 10%;
            animation-duration: 20s;
            animation-direction: reverse;
        }

        .bg-gears .gear-5 {
            font-size: 6rem;
            top: 40%;
            left: 8%;
            animation-duration: 22s;
        }

        .bg-gears .wrench-1 {
            font-size: 7rem;
            top: 6%;
            left: 55%;
            animation: spinWrench 35s linear infinite;
            color: rgba(255, 255, 255, 0.012);
        }

        .bg-gears .wrench-2 {
            font-size: 5rem;
            bottom: 12%;
            left: 10%;
            animation: spinWrench 28s linear infinite reverse;
            color: rgba(255, 255, 255, 0.012);
        }

        @keyframes spinGear {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes spinWrench {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ── Fade-in Animation ── */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── Main Container ── */
        .auth-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 460px;
            padding: 1.5rem;
            animation: fadeIn 0.7s ease-out both;
        }

        /* ── Brand Logo ── */
        .brand-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-logo .brand-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--accent-amber), var(--accent-orange));
            margin-bottom: 0.75rem;
            font-size: 1.5rem;
            color: #000;
        }

        .brand-logo h1 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.75rem;
            color: var(--text-light);
            letter-spacing: -0.5px;
        }

        .brand-logo h1 span {
            color: var(--accent-amber);
        }

        /* ── Glass Card ── */
        .glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 2.5rem 2rem;
        }

        /* ── Card Header ── */
        .card-header-section {
            text-align: center;
            margin-bottom: 2rem;
        }

        .card-header-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: rgba(245, 158, 11, 0.1);
            border: 1px solid rgba(245, 158, 11, 0.2);
            margin-bottom: 1rem;
            font-size: 1.25rem;
            color: var(--accent-amber);
        }

        .card-header-section h2 {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--text-light);
            margin-bottom: 0.5rem;
        }

        .card-header-section p {
            font-size: 0.9rem;
            color: var(--text-gray);
            line-height: 1.5;
            max-width: 340px;
            margin: 0 auto;
        }

        /* ── Alerts ── */
        .alert-dark {
            padding: 0.85rem 1rem;
            border-radius: 10px;
            font-size: 0.85rem;
            line-height: 1.5;
        }

        .alert-dark.success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.25);
            color: #6ee7b7;
        }

        .alert-dark.danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.25);
            color: #fca5a5;
        }

        .mb-3 {
            margin-bottom: 1rem !important;
        }

        /* ── Field Group ── */
        .field-group {
            position: relative;
            display: flex;
            align-items: center;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 12px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 0.25rem;
        }

        .field-group:focus-within {
            border-color: var(--accent-amber);
            box-shadow: 0 0 0 3px var(--glow-amber);
        }

        .field-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            min-width: 48px;
            height: 48px;
            color: var(--text-gray);
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .field-group:focus-within .field-icon {
            color: var(--accent-amber);
        }

        .field-input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            padding: 0.85rem 1rem 0.85rem 0;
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
            -webkit-box-shadow: 0 0 0 1000px rgba(31, 41, 55, 0.9) inset;
            transition: background-color 5000s ease-in-out 0s;
        }

        /* ── Field Error ── */
        .field-error {
            color: #fca5a5;
            font-size: 0.8rem;
            margin-top: 0.35rem;
        }

        /* ── Form Group Spacing ── */
        .form-group {
            margin-bottom: 1.5rem;
        }

        /* ── Submit Button ── */
        .btn-amber {
            display: block;
            width: 100%;
            padding: 0.9rem 1.5rem;
            background: linear-gradient(135deg, var(--accent-amber), var(--accent-orange));
            color: #000;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            letter-spacing: 0.2px;
        }

        .btn-amber:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.35);
        }

        .btn-amber:active {
            transform: translateY(0);
        }

        /* ── Link Amber ── */
        .link-amber {
            color: var(--accent-amber);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: color 0.2s ease, text-decoration 0.2s ease;
        }

        .link-amber:hover {
            color: var(--accent-orange);
            text-decoration: underline;
        }

        /* ── Back Link Section ── */
        .back-link-section {
            text-align: center;
            margin-top: 1.5rem;
        }

        .back-link-section i {
            margin-right: 0.35rem;
            font-size: 0.8rem;
        }

        /* ── Responsive ── */
        @media (max-width: 576px) {
            .auth-container {
                padding: 1rem;
            }

            .glass-card {
                padding: 2rem 1.25rem;
            }

            .brand-logo h1 {
                font-size: 1.5rem;
            }

            .card-header-section h2 {
                font-size: 1.3rem;
            }

            .card-header-section p {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>

    <!-- Decorative Background Gears -->
    <div class="bg-gears">
        <i class="fa-solid fa-gear gear-1"></i>
        <i class="fa-solid fa-gear gear-2"></i>
        <i class="fa-solid fa-gear gear-3"></i>
        <i class="fa-solid fa-gear gear-4"></i>
        <i class="fa-solid fa-gear gear-5"></i>
        <i class="fa-solid fa-wrench wrench-1"></i>
        <i class="fa-solid fa-wrench wrench-2"></i>
    </div>

    <!-- Main Container -->
    <div class="auth-container">

        <!-- Brand Logo -->
        <div class="brand-logo">
            <div class="brand-icon">
                <i class="fa-solid fa-gear"></i>
            </div>
            <h1>My<span>Bengkel</span></h1>
        </div>

        <!-- Glass Card -->
        <div class="glass-card">

            <!-- Card Header -->
            <div class="card-header-section">
                <div class="card-header-icon">
                    <i class="fa-solid fa-key"></i>
                </div>
                <h2>Lupa Kata Sandi?</h2>
                <p>Masukkan email Anda dan kami akan mengirimkan link untuk mereset password.</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="alert-dark success mb-3">{{ session('status') }}</div>
            @endif

            <!-- Forgot Password Form -->
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email Field -->
                <div class="form-group">
                    <div class="field-group">
                        <div class="field-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <input
                            type="email"
                            name="email"
                            class="field-input"
                            placeholder="Email terdaftar"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                    </div>
                    @if ($errors->has('email'))
                        <div class="field-error">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-amber">
                    <i class="fa-solid fa-paper-plane" style="margin-right: 0.5rem;"></i>Kirim Link Reset
                </button>
            </form>

            <!-- Back to Login Link -->
            <div class="back-link-section">
                <a href="{{ route('login') }}" class="link-amber">
                    <i class="fa-solid fa-arrow-left"></i>Kembali ke halaman login
                </a>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
