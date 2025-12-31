<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Azzahra Property</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        /* =========================
   RESET & BASE
========================= */
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f8fafc;
        }

        /* =========================
   ADMIN LAYOUT
========================= */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* =========================
   SIDEBAR
========================= */
        .admin-sidebar {
            width: 240px;
            background: #020617;
            color: #e5e7eb;
            padding: 24px 18px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-brand h2 {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 32px;
        }

        .sidebar-brand span {
            color: #f97316;
        }

        .sidebar-menu a {
            display: block;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 10px;
            color: #cbd5f5;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
        }

        .sidebar-menu a:hover {
            background: rgba(255, 255, 255, .08);
            color: #fff;
        }

        .sidebar-menu a.active {
            background: #f97316;
            color: #fff;
        }

        /* =========================
   MAIN CONTENT
========================= */
        .admin-content {
            margin-left: 240px;
            padding: 28px;
            width: 100%;
        }

        /* =========================
   HEADER
========================= */
        .admin-header {
            background: #fff;
            padding: 16px 22px;
            border-radius: 14px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .05);
        }

        .admin-title {
            font-size: 20px;
            font-weight: 700;
        }

        .admin-user {
            font-size: 14px;
            color: #64748b;
        }

        .logout-btn {
            background: none;
            border: none;
            color: #ef4444;
            font-weight: 600;
            cursor: pointer;
        }

        /* =========================
   SIDEBAR TOGGLE (MOBILE)
========================= */
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 16px;
            left: 16px;
            z-index: 1200;
            background: #020617;
            color: #fff;
            border: none;
            font-size: 22px;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
        }

        /* =========================
   MOBILE RESPONSIVE
========================= */
        @media (max-width: 768px) {

            .sidebar-toggle {
                display: block;
            }

            .admin-sidebar {
                transform: translateX(-100%);
                transition: 0.3s ease;
                z-index: 1000;
            }

            .admin-sidebar.active {
                transform: translateX(0);
            }

            .sidebar-overlay.active {
                display: block;
            }

            .admin-content {
                margin-left: 0;
                padding: 90px 16px 20px;
            }

            body.sidebar-open {
                overflow: hidden;
            }
        }

        /* =========================
   SIDEBAR OVERLAY (MOBILE)
========================= */
        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 900;
            display: none;
        }

        /* =========================
   MODAL OVERLAY
========================= */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 2000;
        }

        /* =========================
   MODAL BOX
========================= */
        .modal-box {
            background: #fff;
            width: 900px;
            max-width: 95%;
            border-radius: 18px;
            padding: 24px;
            animation: fadeUp .25s ease;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* =========================
   MODAL HEADER
========================= */
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .modal-header h3 {
            font-size: 20px;
            font-weight: 700;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
            color: #64748b;
        }

        /* =========================
   DETAIL GRID
========================= */
        .modal-box.detail {
            max-height: 85vh;
            overflow-y: auto;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 24px;
        }

        /* =========================
   DETAIL SECTION
========================= */
        .detail-section {
            background: #f8fafc;
            padding: 18px;
            border-radius: 14px;
        }

        .detail-section h4 {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .detail-section p {
            margin-bottom: 12px;
            font-size: 15px;
            font-weight: 500;
        }

        /* =========================
   BADGE
========================= */
        .detail-badge {
            display: inline-block;
            padding: 6px 12px;
            background: #f97316;
            color: #fff;
            font-size: 13px;
            border-radius: 999px;
            font-weight: 600;
        }

        /* =========================
   HIGHLIGHT PRICE
========================= */
        .detail-price {
            font-size: 20px;
            font-weight: 800;
            color: #16a34a;
        }

        /* =========================
   GALLERY
========================= */
        .gallery-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 10px;
        }

        .gallery-preview img {
            width: 100%;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
            transition: .2s;
            cursor: pointer;
        }

        .gallery-preview img:hover {
            transform: scale(1.05);
        }

        /* =========================
   FOOTER BUTTON
========================= */
        .modal-footer {
            margin-top: 24px;
            text-align: right;
        }
    </style>
</head>

<body>

    <div id="sidebarOverlay" class="sidebar-overlay" onclick="closeSidebar()"></div>

    <div class="admin-wrapper">

        @include('admin.sidebar')

        <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>

        <main class="admin-content">

            <div class="admin-header">
                <div class="admin-title">
                    @yield('title', 'Dashboard')
                </div>

                <div class="admin-user">
                    {{ auth()->user()->name }} |
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button class="logout-btn">Logout</button>
                    </form>
                </div>
            </div>

            @yield('content')

        </main>

    </div>

    <script>
        function toggleSidebar() {
            document.querySelector('.admin-sidebar').classList.toggle('active');
            document.getElementById('sidebarOverlay').classList.toggle('active');
            document.body.classList.toggle('sidebar-open');
        }

        function closeSidebar() {
            document.querySelector('.admin-sidebar').classList.remove('active');
            document.getElementById('sidebarOverlay').classList.remove('active');
            document.body.classList.remove('sidebar-open');
        }

        document.querySelectorAll('.sidebar-menu a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            });
        });
    </script>

</body>

</html>
