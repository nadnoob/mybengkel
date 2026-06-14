<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Password - MyBengkel</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome 6.5.2 -->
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

        /* ── Decorative Background Gears ── */
        .bg-decorations {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .bg-decorations i {
            position: absolute;
            color: rgba(255, 255, 255, 0.015);
            animation: spinGear 30s linear infinite;
        }

        .bg-decorations .gear-1 {
            font-size: 18rem;
            top: -6rem;
            right: -5rem;
            animation-duration: 50s;
        }

        .bg-decorations .gear-2 {
            font-size: 12rem;
            bottom: -4rem;
            left: -3rem;
            animation-duration: 40s;
            animation-direction: reverse;
        }

        .bg-decorations .gear-3 {
            font-size: 8rem;
            top: 30%;
            left: 8%;
            animation-duration: 35s;
        }

        .bg-decorations .wrench-1 {
            font-size: 6rem;
            bottom: 15%;
            right: 10%;
            animation: spinGear 45s linear infinite reverse;
        }

        .bg-decorations .gear-4 {
            font-size: 5rem;
            top: 12%;
            left: 55%;
            animation-duration: 55s;
            animation-direction: reverse;
        }

        @keyframes spinGear {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ── Fade-in Animation ── */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── Main Container ── */
        .confirm-container {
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

        .brand-logo .logo-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 54px;
            height: 54px;
            background: linear-gradient(135deg, var(--accent-amber), var(--accent-orange));
            border-radius: 14px;
            margin-bottom: 0.75rem;
        }

        .brand-logo .logo-icon i {
            font-size: 1.5rem;
            color: #000;
        }

        .brand-logo h1 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.65rem;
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
            margin-bottom: 1.75rem;
        }

        .card-header-section .header-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: rgba(245, 158, 11, 0.1);
            border: 1px solid rgba(245, 158, 11, 0.2);
            margin-bottom: 1rem;
        }

        .card-header-section .header-icon i {
            font-size: 1.35rem;
            color: var(--accent-amber);
        }

        .card-header-section h2 {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--text-light);
            margin-bottom: 0.5rem;
        }

        .card-header-section p {
            font-size: 0.88rem;
            color: var(--text-gray);
            line-height: 1.6;
            max-width: 340px;
            margin: 0 auto;
        }

        /* ── Alert Styles ── */
        .alert-dark {
            border-radius: 12px;
            padding: 0.85rem 1.1rem;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            border: 1px solid;
        }

        .alert-dark.success {
            background: rgba(16, 185, 129, 0.08);
            border-color: rgba(16, 185, 129, 0.2);
            color: #6ee7b7;
        }

        .alert-dark.danger {
            background: rgba(239, 68, 68, 0.08);
            border-color: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }

        /* ── Field Group ── */
        .field-group {
            margin-bottom: 1.35rem;
        }

        .field-group label {
            display: block;
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--text-gray);
            margin-bottom: 0.45rem;
        }

        .field-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 12px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .field-input-wrapper:focus-within {
            border-color: var(--accent-amber);
            box-shadow: 0 0 0 3px var(--glow-amber);
        }

        .field-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            flex-shrink: 0;
            color: var(--text-gray);
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .field-input-wrapper:focus-within .field-icon {
            color: var(--accent-amber);
        }

        .field-input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            padding: 0.78rem 0.85rem 0.78rem 0;
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .field-input::placeholder {
            color: rgba(156, 163, 175, 0.5);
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

        /* ── Submit Button ── */
        .btn-amber {
            display: block;
            width: 100%;
            padding: 0.8rem 1.5rem;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            color: #000;
            background: linear-gradient(135deg, var(--accent-amber), var(--accent-orange));
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            letter-spacing: 0.3px;
            margin-top: 0.5rem;
        }

        .btn-amber:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(245, 158, 11, 0.3);
        }

        .btn-amber:active {
            transform: translateY(0);
        }

        /* ── Link Amber ── */
        .link-amber {
            color: var(--accent-amber);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .link-amber:hover {
            color: #fbbf24;
            text-decoration: underline;
        }

        /* ── Responsive ── */
        @media (max-width: 576px) {
            .confirm-container {
                padding: 1rem;
            }

            .glass-card {
                padding: 2rem 1.25rem;
                border-radius: 16px;
            }

            .card-header-section h2 {
                font-size: 1.2rem;
            }

            .card-header-section p {
                font-size: 0.82rem;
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
    </div>

    <!-- Main Container -->
    <div class="confirm-container">

        <!-- Brand Logo -->
        <div class="brand-logo">
            <div class="logo-icon">
                <i class="fa-solid fa-gear"></i>
            </div>
            <h1>My<span>Bengkel</span></h1>
        </div>

        <!-- Glass Card -->
        <div class="glass-card">

            <!-- Card Header -->
            <div class="card-header-section">
                <div class="header-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h2>Konfirmasi Password</h2>
                <p>Ini adalah area aman. Silakan konfirmasi password Anda sebelum melanjutkan.</p>
            </div>

            <!-- Status Alert -->
            @if (session('status'))
                <div class="alert-dark success">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <!-- Password -->
                <div class="field-group">
                    <label for="password">Password</label>
                    <div class="field-input-wrapper">
                        <span class="field-icon">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input
                            id="password"
                            class="field-input"
                            type="password"
                            name="password"
                            placeholder="Masukkan password Anda"
                            required
                            autocomplete="current-password"
                        >
                    </div>
                    @if ($errors->has('password'))
                        <div class="field-error">{{ $errors->first('password') }}</div>
                    @endif
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-amber">
                    <i class="fa-solid fa-check" style="margin-right: 0.4rem;"></i>Konfirmasi
                </button>
            </form>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
