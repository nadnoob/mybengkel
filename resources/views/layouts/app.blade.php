<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MyBengkel') }} - Admin Dashboard</title>

    <!-- Theme initializer — MUST be in <head> to prevent flash -->
    <script>
        (function(){
            var t = localStorage.getItem('mybengkel-theme') || 'light';
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>

    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.min.css">

    <!-- Custom CSS styles for premium bengkel dashboard -->
    <style>
        /* ============================================
           LIGHT MODE (Default)
           ============================================ */
        :root, [data-theme="light"] {
            --bg-body: #f1f5f9;
            --bg-card: #ffffff;
            --bg-sidebar: #0f172a;
            --bg-sidebar-hover: #1e293b;
            --bg-sidebar-brand-border: #1e293b;
            --bg-navbar: #ffffff;
            --bg-navbar-border: #e2e8f0;
            --bg-input: #ffffff;
            --bg-footer: #ffffff;
            --bg-footer-border: #e2e8f0;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-sidebar: #94a3b8;
            --text-sidebar-header: #475569;
            --border-color: #e2e8f0;
            --table-header-bg: #f8fafc;
            --table-border: #f1f5f9;
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
            --card-header-border: #f1f5f9;
            --dropdown-bg: #ffffff;
            --dropdown-text: #0f172a;
            --dropdown-hover: #f8fafc;
            --input-border: #dee2e6;
            --input-text: #0f172a;
            --badge-light-bg: #f8fafc;
            --badge-light-text: #0f172a;
            --badge-light-border: #e2e8f0;

            /* Bengkel accent */
            --accent: #f59e0b;
            --accent-hover: #d97706;
            --accent-light: #fbbf24;
            --accent-subtle: rgba(245, 158, 11, 0.1);
            --accent-shadow: rgba(245, 158, 11, 0.3);

            --sidebar-width: 260px;
            --border-radius: 12px;
        }

        /* ============================================
           DARK MODE
           ============================================ */
        [data-theme="dark"] {
            --bg-body: #111827;
            --bg-card: #1f2937;
            --bg-sidebar: #0b0f19;
            --bg-sidebar-hover: #1e293b;
            --bg-sidebar-brand-border: rgba(255,255,255,0.06);
            --bg-navbar: #1f2937;
            --bg-navbar-border: rgba(255,255,255,0.06);
            --bg-input: #374151;
            --bg-footer: #1f2937;
            --bg-footer-border: rgba(255,255,255,0.06);
            --text-primary: #f1f5f9;
            --text-secondary: #9ca3af;
            --text-sidebar: #94a3b8;
            --text-sidebar-header: #6b7280;
            --border-color: rgba(255,255,255,0.08);
            --table-header-bg: rgba(31,41,55,0.8);
            --table-border: rgba(255,255,255,0.06);
            --card-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            --card-header-border: rgba(255,255,255,0.06);
            --dropdown-bg: #1f2937;
            --dropdown-text: #f1f5f9;
            --dropdown-hover: #374151;
            --input-border: rgba(255,255,255,0.12);
            --input-text: #f1f5f9;
            --badge-light-bg: #374151;
            --badge-light-text: #f1f5f9;
            --badge-light-border: rgba(255,255,255,0.1);
        }

        /* ============================================
           GLOBAL BASE
           ============================================ */
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-primary);
            overflow-x: hidden;
            transition: background-color 0.3s, color 0.3s;
        }

        h1, h2, h3, h4, h5, h6, .outfit {
            font-family: 'Outfit', sans-serif;
        }

        /* Utility classes */
        .text-theme { color: var(--text-primary) !important; }
        .text-muted-theme { color: var(--text-secondary) !important; }
        .text-accent { color: var(--accent) !important; }
        .bg-card-theme { background-color: var(--bg-card) !important; }

        /* ============================================
           SIDEBAR
           ============================================ */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--bg-sidebar);
            color: #f8fafc;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-brand {
            padding: 24px;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--bg-sidebar-brand-border);
            display: flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #f59e0b, #f97316);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-menu {
            padding: 20px 14px;
            list-style: none;
            margin: 0;
            height: calc(100vh - 120px);
            overflow-y: auto;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background-color: #1e293b;
            border-radius: 4px;
        }

        .menu-header {
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 700;
            color: var(--text-sidebar-header);
            padding: 10px 10px 5px 10px;
            letter-spacing: 1px;
        }

        .menu-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: var(--text-sidebar);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 14px;
            margin-bottom: 4px;
            transition: all 0.2s ease;
        }

        .menu-item a:hover {
            background-color: var(--bg-sidebar-hover);
            color: #f8fafc;
        }

        .menu-item.active a {
            background-color: var(--accent);
            color: #000000;
            box-shadow: 0 4px 12px var(--accent-shadow);
        }

        .menu-item.active a i {
            color: #000000;
        }

        /* ============================================
           TOP NAVBAR
           ============================================ */
        .top-navbar {
            height: 70px;
            background-color: var(--bg-navbar);
            border-bottom: 1px solid var(--bg-navbar-border);
            margin-left: var(--sidebar-width);
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            transition: background-color 0.3s, border-color 0.3s;
        }

        .top-navbar .text-muted {
            color: var(--text-secondary) !important;
        }

        /* ============================================
           MAIN CONTENT
           ============================================ */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: calc(100vh - 70px - 60px);
            transition: all 0.3s ease;
        }

        /* ============================================
           FOOTER
           ============================================ */
        footer {
            margin-left: var(--sidebar-width);
            height: 60px;
            background-color: var(--bg-footer);
            border-top: 1px solid var(--bg-footer-border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: var(--text-secondary);
            transition: background-color 0.3s, border-color 0.3s;
        }

        /* ============================================
           CARDS
           ============================================ */
        .card {
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            background-color: var(--bg-card);
            margin-bottom: 24px;
            transition: background-color 0.3s, border-color 0.3s, box-shadow 0.3s;
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid var(--card-header-border);
            padding: 18px 24px;
            font-weight: 600;
            font-size: 16px;
            color: var(--text-primary);
        }

        .card-body {
            padding: 24px;
        }

        /* ============================================
           BUTTONS — Bengkel Theme
           ============================================ */
        .btn-bengkel {
            background: linear-gradient(135deg, var(--accent), var(--accent-hover));
            color: #000;
            border-radius: 8px;
            padding: 8px 18px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
        }

        .btn-bengkel:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px var(--accent-shadow);
            color: #000;
            background: linear-gradient(135deg, var(--accent-light), var(--accent));
        }

        /* Keep btn-indigo as alias for backward compat */
        .btn-indigo {
            background: linear-gradient(135deg, var(--accent), var(--accent-hover));
            color: #000;
            border-radius: 8px;
            padding: 8px 18px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
        }

        .btn-indigo:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px var(--accent-shadow);
            color: #000;
            background: linear-gradient(135deg, var(--accent-light), var(--accent));
        }

        /* Dark mode: adapt Bootstrap .btn-light */
        [data-theme="dark"] .btn-light {
            background-color: #374151;
            border-color: rgba(255,255,255,0.1);
            color: var(--text-primary);
        }
        [data-theme="dark"] .btn-light:hover {
            background-color: #4b5563;
            color: #fff;
        }

        /* ============================================
           THEME TOGGLE BUTTON
           ============================================ */
        .btn-theme-toggle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid var(--border-color);
            background-color: transparent;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1.1rem;
        }

        .btn-theme-toggle:hover {
            background-color: var(--accent-subtle);
            color: var(--accent);
            border-color: var(--accent);
        }

        /* ============================================
           TABLES (DataTables)
           ============================================ */
        .table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100% !important;
            color: var(--text-primary);
        }

        .table th {
            background-color: var(--table-header-bg);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
            border-bottom: 2px solid var(--table-border);
            padding: 14px 16px;
        }

        .table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--table-border);
            vertical-align: middle;
            font-size: 14px;
            color: var(--text-primary);
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        [data-theme="dark"] .table-hover > tbody > tr:hover > td {
            background-color: rgba(245, 158, 11, 0.05);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--accent) !important;
            color: #000 !important;
            border: none !important;
            border-radius: 6px;
        }

        /* DataTables dark mode overrides */
        [data-theme="dark"] .dataTables_wrapper .dataTables_length select,
        [data-theme="dark"] .dataTables_wrapper .dataTables_filter input {
            background-color: var(--bg-input);
            color: var(--text-primary);
            border-color: var(--input-border);
        }

        [data-theme="dark"] .dataTables_wrapper .dataTables_info,
        [data-theme="dark"] .dataTables_wrapper .dataTables_length label,
        [data-theme="dark"] .dataTables_wrapper .dataTables_filter label {
            color: var(--text-secondary);
        }

        [data-theme="dark"] .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: var(--text-secondary) !important;
        }
        [data-theme="dark"] .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #374151 !important;
            color: #fff !important;
            border-color: transparent !important;
        }

        /* ============================================
           FORMS (global dark/light)
           ============================================ */
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: var(--bg-input);
            color: var(--input-text);
            border-color: var(--input-border);
        }
        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background-color: var(--bg-input);
            color: var(--input-text);
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.25);
        }
        [data-theme="dark"] .form-control::placeholder {
            color: #6b7280;
        }
        [data-theme="dark"] .form-label {
            color: var(--text-primary);
        }
        [data-theme="dark"] .form-check-label {
            color: var(--text-secondary);
        }
        [data-theme="dark"] .input-group-text {
            background-color: var(--bg-input);
            color: var(--text-secondary);
            border-color: var(--input-border);
        }

        /* Light mode input focus: amber glow */
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        /* ============================================
           BADGES
           ============================================ */
        .badge-premium {
            padding: 6px 12px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 11px;
        }
        
        .bg-success-subtle {
            background-color: #d1fae5;
            color: #065f46;
        }
        
        .bg-danger-subtle {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .bg-warning-subtle {
            background-color: #fef3c7;
            color: #92400e;
        }

        .bg-info-subtle {
            background-color: #e0f2fe;
            color: #075985;
        }

        [data-theme="dark"] .bg-success-subtle {
            background-color: rgba(34,197,94,0.15);
            color: #86efac;
        }
        [data-theme="dark"] .bg-danger-subtle {
            background-color: rgba(239,68,68,0.15);
            color: #fca5a5;
        }
        [data-theme="dark"] .bg-warning-subtle {
            background-color: rgba(245,158,11,0.15);
            color: #fcd34d;
        }
        [data-theme="dark"] .bg-info-subtle {
            background-color: rgba(59,130,246,0.15);
            color: #93c5fd;
        }

        /* ============================================
           DROPDOWN (Navbar)
           ============================================ */
        [data-theme="dark"] .dropdown-menu {
            background-color: var(--dropdown-bg);
            border-color: var(--border-color);
        }
        [data-theme="dark"] .dropdown-item {
            color: var(--dropdown-text);
        }
        [data-theme="dark"] .dropdown-item:hover {
            background-color: var(--dropdown-hover);
        }
        [data-theme="dark"] .dropdown-divider {
            border-color: var(--border-color);
        }

        /* ============================================
           MISC DARK OVERRIDES
           ============================================ */
        [data-theme="dark"] .text-dark {
            color: var(--text-primary) !important;
        }
        [data-theme="dark"] .text-muted {
            color: var(--text-secondary) !important;
        }
        [data-theme="dark"] .bg-white {
            background-color: var(--bg-card) !important;
        }
        [data-theme="dark"] .bg-light {
            background-color: #374151 !important;
        }
        [data-theme="dark"] .border {
            border-color: var(--border-color) !important;
        }
        [data-theme="dark"] .shadow-sm {
            box-shadow: 0 4px 12px rgba(0,0,0,0.3) !important;
        }
        [data-theme="dark"] .list-group-item {
            background-color: var(--bg-card);
            color: var(--text-primary);
            border-color: var(--border-color);
        }
        [data-theme="dark"] .modal-content {
            background-color: var(--bg-card);
            color: var(--text-primary);
            border-color: var(--border-color);
        }
        [data-theme="dark"] .modal-header {
            border-color: var(--border-color);
        }
        [data-theme="dark"] .modal-footer {
            border-color: var(--border-color);
        }
        /* Badge overrides for dark */
        [data-theme="dark"] .badge.bg-light {
            background-color: var(--badge-light-bg) !important;
            color: var(--badge-light-text) !important;
            border-color: var(--badge-light-border) !important;
        }
        [data-theme="dark"] .bg-primary-subtle {
            background-color: rgba(245,158,11,0.15) !important;
            color: #fcd34d !important;
        }
        [data-theme="dark"] .text-primary {
            color: var(--accent) !important;
        }
        [data-theme="dark"] .bg-primary {
            background-color: var(--accent) !important;
        }
        /* Card border-start colors should remain colorful */
        [data-theme="dark"] .card .card-body .text-dark,
        [data-theme="dark"] .card .card-body h3,
        [data-theme="dark"] .card .card-body h4 {
            color: var(--text-primary) !important;
        }

        /* Navbar user dropdown arrow color */
        [data-theme="dark"] .dropdown-toggle.text-dark {
            color: var(--text-primary) !important;
        }

        /* Print mode: always light */
        @media print {
            * { color: #000 !important; background: #fff !important; }
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .top-navbar, .main-wrapper, footer {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar Inclusion -->
    @include('layouts.sidebar')

    <!-- Top Navbar Inclusion -->
    @include('layouts.navbar')

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Breadcrumbs / Session Info -->
        @if(session('success'))
            <!-- Will trigger SweetAlert automatically -->
        @endif

        @yield('content')
    </div>

    <!-- Footer Inclusion -->
    @include('layouts.footer')

    <!-- JQuery and Bootstrap 5 JS Bundle -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables Core & Extensions JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.5/dist/sweetalert2.all.min.js"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom general script -->
    <script>
        // === THEME TOGGLE ===
        (function() {
            var toggleBtn = document.getElementById('themeToggle');
            var toggleIcon = document.getElementById('themeIcon');

            function updateIcon(theme) {
                if (toggleIcon) {
                    toggleIcon.className = theme === 'dark'
                        ? 'fa-solid fa-sun'
                        : 'fa-solid fa-moon';
                }
            }

            // Set initial icon
            updateIcon(document.documentElement.getAttribute('data-theme'));

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    var html = document.documentElement;
                    var current = html.getAttribute('data-theme');
                    var next = current === 'dark' ? 'light' : 'dark';
                    html.setAttribute('data-theme', next);
                    localStorage.setItem('mybengkel-theme', next);
                    updateIcon(next);
                });
            }
        })();

        // Sidebar Toggle for Mobile
        $('#sidebarCollapse').on('click', function () {
            $('.sidebar').toggleClass('active');
        });

        // Initialize DataTable globally with premium styling and Indonesian labels
        $(document).ready(function() {
            $('.datatable').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
                },
                responsive: true
            });
        });

        // Global Alert Toast helper
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // Trigger SweetAlert on Laravel flash success
        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        // Trigger SweetAlert on validation errors
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan!',
                html: `@foreach($errors->all() as $error)
                        <div class="text-danger mb-1"><i class="fa fa-exclamation-circle me-1"></i>{{ $error }}</div>
                       @endforeach`,
                confirmButtonColor: '#f59e0b'
            });
        @endif

        // Global Delete confirmation function
        function confirmDelete(id, formId) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fa fa-trash me-1"></i>Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        // Helper: get theme-aware chart colors
        window.getBengkelChartColors = function() {
            var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            return {
                textColor: isDark ? '#9ca3af' : '#64748b',
                gridColor: isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.05)',
                accent: '#f59e0b',
                accentLight: 'rgba(245, 158, 11, 0.15)',
            };
        };
    </script>

    @stack('scripts')
</body>
</html>
