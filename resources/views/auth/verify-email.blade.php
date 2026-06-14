<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - MyBengkel</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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

        /* ── Decorative Background ── */
        .bg-decoration {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .bg-decoration i {
            position: absolute;
            color: rgba(255, 255, 255, 0.015);
            font-size: 6rem;
            animation: rotateGear 30s linear infinite;
        }

        .bg-decoration i:nth-child(1) { top: 8%; left: 5%; font-size: 5rem; animation-duration: 35s; }
        .bg-decoration i:nth-child(2) { top: 15%; right: 10%; font-size: 8rem; animation-duration: 40s; animation-direction: reverse; }
        .bg-decoration i:nth-child(3) { bottom: 20%; left: 12%; font-size: 7rem; animation-duration: 28s; }
        .bg-decoration i:nth-child(4) { bottom: 10%; right: 8%; font-size: 4.5rem; animation-duration: 45s; animation-direction: reverse; }
        .bg-decoration i:nth-child(5) { top: 50%; left: 50%; font-size: 10rem; animation-duration: 50s; transform: translate(-50%, -50%); }
        .bg-decoration i:nth-child(6) { top: 35%; left: 80%; font-size: 3.5rem; animation-duration: 32s; }
        .bg-decoration i:nth-child(7) { bottom: 35%; left: 3%; font-size: 3rem; animation-duration: 38s; animation-direction: reverse; }

        @keyframes rotateGear {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ── Main Container ── */
        .verify-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 520px;
            padding: 2rem 1rem;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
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
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--accent-amber), var(--accent-orange));
            margin-bottom: 0.75rem;
            font-size: 1.5rem;
            color: #000;
        }

        .brand-logo h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.65rem;
            font-weight: 800;
            color: var(--text-light);
            letter-spacing: -0.5px;
        }

        .brand-logo h1 span {
            color: var(--accent-amber);
        }

        /* ── Card ── */
        .verify-card {
            background: var(--bg-card);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 2.5rem 2rem;
        }

        .card-header-section {
            text-align: center;
            margin-bottom: 1.75rem;
        }

        .card-header-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.15), rgba(217, 119, 6, 0.1));
            border: 1px solid rgba(245, 158, 11, 0.2);
            margin-bottom: 1rem;
            color: var(--accent-amber);
            font-size: 1.5rem;
        }

        .card-header-section h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--text-light);
            margin-bottom: 0.75rem;
        }

        .card-header-section p {
            font-size: 0.9rem;
            color: var(--text-gray);
            line-height: 1.65;
            margin: 0;
        }

        /* ── Alert ── */
        .alert-dark {
            padding: 0.85rem 1rem;
            border-radius: 10px;
            font-size: 0.85rem;
            line-height: 1.5;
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

        .mb-3 {
            margin-bottom: 1rem;
        }

        /* ── Button ── */
        .btn-masuk {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: auto;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--accent-amber), var(--accent-orange));
            color: #000;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
            text-decoration: none;
        }

        .btn-masuk:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--glow-amber);
            color: #000;
        }

        .btn-masuk:active {
            transform: translateY(0);
        }

        /* ── Link Amber ── */
        .link-amber {
            color: var(--accent-amber);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.2s ease;
            background: none;
            border: none;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            padding: 0;
        }

        .link-amber:hover {
            color: var(--accent-orange);
            text-decoration: underline;
        }

        /* ── Actions Row ── */
        .actions-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1.5rem;
        }

        /* ── Responsive ── */
        @media (max-width: 576px) {
            .verify-container {
                padding: 1.5rem 1rem;
            }

            .verify-card {
                padding: 2rem 1.25rem;
            }

            .actions-row {
                flex-direction: column;
                gap: 1rem;
            }

            .btn-masuk {
                width: 100%;
                font-size: 0.9rem;
                padding: 0.7rem 1.25rem;
            }
        }
    </style>
</head>
<body>
    <!-- Decorative Background -->
    <div class="bg-decoration">
        <i class="fa-solid fa-gear"></i>
        <i class="fa-solid fa-gear"></i>
        <i class="fa-solid fa-gear"></i>
        <i class="fa-solid fa-gear"></i>
        <i class="fa-solid fa-gear"></i>
        <i class="fa-solid fa-wrench"></i>
        <i class="fa-solid fa-wrench"></i>
    </div>

    <div class="verify-container">
        <!-- Brand Logo -->
        <div class="brand-logo">
            <div class="logo-icon">
                <i class="fa-solid fa-wrench"></i>
            </div>
            <h1>My<span>Bengkel</span></h1>
        </div>

        <!-- Card -->
        <div class="verify-card">
            <div class="card-header-section">
                <div class="card-header-icon">
                    <i class="fa-solid fa-envelope-circle-check"></i>
                </div>
                <h2>Verifikasi Email Anda</h2>
                <p>Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi alamat email Anda dengan mengklik link yang baru saja kami kirimkan. Jika Anda tidak menerima email tersebut, kami akan dengan senang hati mengirimkan yang baru.</p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="alert-dark success mb-3">Link verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.</div>
            @endif

            <div class="actions-row">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn-masuk">
                        <i class="fa-solid fa-paper-plane"></i>
                        Kirim Ulang Email Verifikasi
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="link-amber">Keluar</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
