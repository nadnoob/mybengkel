<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - MyBengkel</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6.5.2 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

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
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }

        .bg-decorations i {
            position: absolute;
            color: rgba(255, 255, 255, 0.02);
            animation: rotateSlow 40s linear infinite;
        }

        .bg-decorations .gear-1 {
            font-size: 18rem;
            top: -6rem;
            left: -6rem;
            animation-duration: 50s;
        }

        .bg-decorations .gear-2 {
            font-size: 14rem;
            bottom: -4rem;
            right: -4rem;
            animation-duration: 60s;
            animation-direction: reverse;
        }

        .bg-decorations .gear-3 {
            font-size: 10rem;
            top: 20%;
            right: 10%;
            animation-duration: 45s;
        }

        .bg-decorations .wrench-1 {
            font-size: 8rem;
            bottom: 15%;
            left: 8%;
            animation-duration: 55s;
            animation-direction: reverse;
        }

        @keyframes rotateSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ── Animation ── */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── Page Container ── */
        .register-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 460px;
            padding: 2rem 1rem;
            animation: fadeIn 0.7s ease-out both;
        }

        /* ── Brand ── */
        .brand {
            text-align: center;
            margin-bottom: 1.75rem;
        }

        .brand-logo {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.85rem;
            color: var(--text-light);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
        }

        .brand-logo .logo-icon {
            background: linear-gradient(135deg, var(--accent-amber), var(--accent-orange));
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            color: #000;
        }

        .brand-logo span {
            background: linear-gradient(135deg, var(--accent-amber), var(--accent-orange));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── Glass Card ── */
        .auth-card {
            background: var(--bg-card);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 2.25rem 2rem;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35);
        }

        /* ── Card Header ── */
        .card-header-section {
            text-align: center;
            margin-bottom: 1.75rem;
        }

        .card-header-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--accent-amber), var(--accent-orange));
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.85rem;
            font-size: 1.25rem;
            color: #000;
        }

        .card-header-section h1 {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--text-light);
            margin-bottom: 0.3rem;
        }

        .card-header-section p {
            color: var(--text-gray);
            font-size: 0.9rem;
            margin: 0;
        }

        /* ── Alert Styles ── */
        .alert-dark {
            border-radius: 12px;
            padding: 0.85rem 1rem;
            font-size: 0.85rem;
            border: 1px solid;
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

        .alert-dark ul {
            list-style: disc;
        }

        .alert-dark ul li {
            margin-bottom: 0.15rem;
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
        }

        .field-group:focus-within {
            border-color: var(--accent-amber);
            box-shadow: 0 0 0 3px var(--glow-amber);
        }

        .field-icon {
            padding: 0 0.5rem 0 1rem;
            color: var(--text-gray);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            transition: color 0.3s ease;
        }

        .field-group:focus-within .field-icon {
            color: var(--accent-amber);
        }

        .field-input {
            background: transparent;
            border: none;
            outline: none;
            color: var(--text-light);
            font-family: 'Inter', sans-serif;
            font-size: 0.92rem;
            padding: 0.8rem 1rem 0.8rem 0.5rem;
            width: 100%;
        }

        .field-input::placeholder {
            color: var(--text-gray);
            opacity: 0.7;
        }

        .field-input:-webkit-autofill,
        .field-input:-webkit-autofill:hover,
        .field-input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px rgba(31, 41, 55, 1) inset !important;
            -webkit-text-fill-color: var(--text-light) !important;
            caret-color: var(--text-light);
            transition: background-color 5000s ease-in-out 0s;
        }

        .field-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-gray);
            margin-bottom: 0.45rem;
        }

        .field-error {
            color: #fca5a5;
            font-size: 0.8rem;
            margin-top: 0.35rem;
        }

        .form-group {
            margin-bottom: 1.15rem;
        }

        /* ── Button ── */
        .btn-amber {
            display: block;
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(135deg, var(--accent-amber), var(--accent-orange));
            color: #000;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            letter-spacing: 0.02em;
        }

        .btn-amber:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px var(--glow-amber);
        }

        .btn-amber:active {
            transform: translateY(0);
        }

        /* ── Links ── */
        .link-amber {
            color: var(--accent-amber);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease, text-shadow 0.2s ease;
        }

        .link-amber:hover {
            color: var(--accent-orange);
            text-shadow: 0 0 8px var(--glow-amber);
        }

        /* ── Footer ── */
        .card-footer-text {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.88rem;
            color: var(--text-gray);
        }

        /* ── Responsive ── */
        @media (max-width: 576px) {
            .register-container {
                padding: 1.25rem 0.75rem;
            }

            .auth-card {
                padding: 1.75rem 1.25rem;
                border-radius: 16px;
            }

            .card-header-section h1 {
                font-size: 1.3rem;
            }

            .brand-logo {
                font-size: 1.6rem;
            }

            .brand-logo .logo-icon {
                width: 38px;
                height: 38px;
                font-size: 1rem;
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
        <i class="fa-solid fa-wrench wrench-1"></i>
    </div>

    <!-- Register Container -->
    <div class="register-container">

        <!-- Brand -->
        <div class="brand">
            <a href="/" class="brand-logo">
                <div class="logo-icon">
                    <i class="fa-solid fa-wrench"></i>
                </div>
                <span>MyBengkel</span>
            </a>
        </div>

        <!-- Card -->
        <div class="auth-card">

            <!-- Card Header -->
            <div class="card-header-section">
                <div class="card-header-icon">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <h1>Buat Akun Baru</h1>
                <p>Isi data diri Anda untuk mendaftar</p>
            </div>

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

            <!-- Register Form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Nama Lengkap -->
                <div class="form-group">
                    <label for="name" class="field-label">Nama Lengkap</label>
                    <div class="field-group">
                        <span class="field-icon"><i class="fa-solid fa-user"></i></span>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            class="field-input"
                            placeholder="Nama lengkap Anda"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                        >
                    </div>
                    @if ($errors->has('name'))
                        <div class="field-error">{{ $errors->first('name') }}</div>
                    @endif
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="field-label">Email</label>
                    <div class="field-group">
                        <span class="field-icon"><i class="fa-solid fa-envelope"></i></span>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            class="field-input"
                            placeholder="Email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="username"
                        >
                    </div>
                    @if ($errors->has('email'))
                        <div class="field-error">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="field-label">Password</label>
                    <div class="field-group">
                        <span class="field-icon"><i class="fa-solid fa-lock"></i></span>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="field-input"
                            placeholder="Password"
                            required
                            autocomplete="new-password"
                        >
                    </div>
                    @if ($errors->has('password'))
                        <div class="field-error">{{ $errors->first('password') }}</div>
                    @endif
                </div>

                <!-- Konfirmasi Password -->
                <div class="form-group">
                    <label for="password_confirmation" class="field-label">Konfirmasi Password</label>
                    <div class="field-group">
                        <span class="field-icon"><i class="fa-solid fa-lock"></i></span>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="field-input"
                            placeholder="Ulangi password"
                            required
                            autocomplete="new-password"
                        >
                    </div>
                    @if ($errors->has('password_confirmation'))
                        <div class="field-error">{{ $errors->first('password_confirmation') }}</div>
                    @endif
                </div>

                <!-- Submit -->
                <div style="margin-top: 1.5rem;">
                    <button type="submit" class="btn-amber">Daftar</button>
                </div>
            </form>

            <!-- Footer Link -->
            <div class="card-footer-text">
                Sudah punya akun? <a href="{{ route('login') }}" class="link-amber">Masuk</a>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
