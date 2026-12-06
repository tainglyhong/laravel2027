<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Student Management') | StudentHub</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* ==============================
   Global Variables
============================== */

        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #111827;
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --body-bg: #f8fafc;
            --text-color: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --transition: 0.3s ease;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--body-bg);
            color: var(--text-color);
            font-family: Inter, -apple-system, BlinkMacSystemFont,
                "Segoe UI", sans-serif;
            font-size: 14px;
        }

        a {
            text-decoration: none;
        }

        /* ==============================
   Sidebar
============================== */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: white;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 1050;
            transition: transform var(--transition),
                visibility var(--transition);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 28px 22px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 12px;
            background: var(--primary-color);
            display: grid;
            place-items: center;
            font-size: 22px;
        }

        .sidebar-brand h5 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
        }

        .sidebar-brand small {
            color: #94a3b8;
            font-size: 11px;
        }

        .sidebar-nav {
            padding: 20px 16px;
            flex: 1;
        }

        .nav-heading {
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.2px;
            padding-left: 12px;
            margin-bottom: 14px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #9ca3af;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-weight: 500;
            transition: background var(--transition),
                color var(--transition);
        }

        .sidebar-link i {
            font-size: 18px;
        }

        .sidebar-link:hover {
            background: #1f2937;
            color: white;
        }

        .sidebar-link.active {
            background: #293548;
            color: white;
        }

        .sidebar-footer {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px;
            border-top: 1px solid #263244;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #374151;
            display: grid;
            place-items: center;
            font-size: 19px;
        }

        .admin-name {
            font-size: 13px;
            font-weight: 600;
        }

        .sidebar-footer small {
            color: #94a3b8;
            font-size: 11px;
        }

        /* ==============================
   Main Wrapper
============================== */

        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            min-width: 0;
            display: flex;
            flex-direction: column;
            transition: margin-left var(--transition);
        }

        /* ==============================
   Top Navigation
============================== */

        .topbar {
            height: 72px;
            padding: 0 28px;
            background: white;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .menu-toggle {
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-color);
            border-radius: 8px;
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            font-size: 19px;
            cursor: pointer;
        }

        .menu-toggle:hover {
            background: #f1f5f9;
        }

        .breadcrumb-text {
            color: var(--text-muted);
            font-size: 13px;
        }

        .breadcrumb-text i {
            font-size: 10px;
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e0e7ff;
            color: var(--primary-color);
            font-weight: 600;
        }

        /* ==============================
   Main Content
============================== */

        .main-content {
            padding: 32px;
            flex: 1;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.8px;
            margin-bottom: 5px;
        }

        .page-description {
            color: var(--text-muted);
            margin: 0;
        }

        /* ==============================
   Statistics Cards
============================== */

        .stat-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 22px;
            height: 100%;
            transition: transform 0.2s ease,
                box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px #0f172a08;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 21px;
        }

        .icon-purple {
            background: #eef2ff;
            color: #4f46e5;
        }

        .icon-green {
            background: #ecfdf5;
            color: #059669;
        }

        .icon-orange {
            background: #fff7ed;
            color: #ea580c;
        }

        .stat-label {
            color: var(--text-muted);
            font-weight: 500;
            font-size: 13px;
            margin-top: 18px;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 30px;
            font-weight: 700;
            margin: 0;
            letter-spacing: -1px;
        }

        /* ==============================
   Buttons
============================== */

        .btn-primary {
            --bs-btn-bg: var(--primary-color);
            --bs-btn-border-color: var(--primary-color);
            --bs-btn-hover-bg: var(--primary-hover);
            --bs-btn-hover-border-color: var(--primary-hover);
            --bs-btn-active-bg: var(--primary-hover);
            --bs-btn-active-border-color: var(--primary-hover);

            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
        }

        /* ==============================
   Student Table
============================== */

        .dashboard-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            overflow: hidden;
        }

        .dashboard-card-header {
            padding: 22px;
            border-bottom: 1px solid var(--border-color);
        }

        .dashboard-card-header h5 {
            font-size: 17px;
            font-weight: 600;
            margin: 0;
        }

        .student-table {
            margin-bottom: 0;
            white-space: nowrap;
            vertical-align: middle;
        }

        .student-table thead th {
            background: #f8fafc;
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 22px;
            border-bottom: 1px solid var(--border-color);
        }

        .student-table tbody td {
            padding: 17px 22px;
            border-color: #f1f5f9;
        }

        .student-table tbody tr:hover td {
            background: #f8fafc;
        }

        .student-avatar {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            background: #e0e7ff;
            color: #4f46e5;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 15px;
            font-weight: 600;
        }

        .student-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-color);
        }

        .student-email {
            font-size: 12px;
            color: var(--text-muted);
        }

        .major-label {
            padding: 6px 10px;
            border-radius: 6px;
            background: #f1f5f9;
            color: #475569;
            font-size: 12px;
            font-weight: 500;
        }

        /* ==============================
   Search
============================== */

        .search-box {
            position: relative;
            width: 280px;
            max-width: 100%;
        }

        .search-box i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .search-box input {
            padding: 10px 12px 10px 36px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 13px;
            width: 100%;
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px #4f46e512;
        }

        /* ==============================
   Action Buttons
============================== */

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 7px;
            border: 1px solid transparent;
            font-size: 15px;
            transition: background 0.2s ease;
        }

        .action-view {
            color: #4f46e5;
            background: #eef2ff;
        }

        .action-view:hover {
            background: #e0e7ff;
            color: #4338ca;
        }

        .action-edit {
            color: #d97706;
            background: #fffbeb;
        }

        .action-edit:hover {
            background: #fef3c7;
            color: #b45309;
        }

        .action-delete {
            color: #dc2626;
            background: #fef2f2;
        }

        .action-delete:hover {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* ==============================
   Forms
============================== */

        .form-control {
            border-color: var(--border-color);
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px #4f46e512;
        }

        .form-label {
            font-weight: 500;
        }

        .card {
            border-color: var(--border-color);
            border-radius: 14px;
        }

        .card-header {
            padding: 20px;
            background: white;
            border-bottom-color: var(--border-color);
        }

        .card-body {
            padding: 24px;
        }

        /* ==============================
   Footer
============================== */

        .dashboard-footer {
            padding: 20px 30px;
            text-align: center;
            color: var(--text-muted);
            font-size: 12px;
        }

        /* ==============================
   Sidebar Open / Close
============================== */

        body.sidebar-collapsed .sidebar {
            transform: translateX(-100%);
            visibility: hidden;
        }

        body.sidebar-collapsed .main-wrapper {
            margin-left: 0;
        }

        .sidebar-overlay {
            display: none;
        }

        /* ==============================
   Responsive Design
============================== */

        @media (max-width: 991.98px) {

            .sidebar,
            body.sidebar-collapsed .sidebar {
                transform: translateX(-100%);
                visibility: hidden;
            }

            .main-wrapper {
                margin-left: 0;
            }

            body.sidebar-mobile-open .sidebar {
                transform: translateX(0);
                visibility: visible;
            }

            body.sidebar-mobile-open .sidebar-overlay {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.5);
                z-index: 1040;
            }

            body.sidebar-mobile-open {
                overflow: hidden;
            }

            .main-content {
                padding: 24px;
            }

            .topbar {
                padding: 0 20px;
            }
        }

        @media (max-width: 575.98px) {

            .main-content {
                padding: 18px;
            }

            .topbar {
                height: 64px;
                padding: 0 16px;
            }

            .breadcrumb-text {
                display: none;
            }

            .page-title {
                font-size: 24px;
            }

            .search-box {
                width: 100%;
            }

            .dashboard-card-header {
                padding: 18px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .sidebar,
            .main-wrapper,
            .stat-card {
                transition: none;
            }
        }
    </style>

</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">

        <!-- Logo -->
        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <div>
                <h5>StudentHub</h5>
                <small>Management System</small>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="sidebar-nav">

            <p class="nav-heading">WORKSPACE</p>

            <a href="{{ route('students.index') }}" class="sidebar-link
                {{ request()->routeIs('students.index', 'students.edit', 'students.show') ? 'active' : '' }}">

                <i class="bi bi-people"></i>
                <span>Students</span>
            </a>

            <a href="{{ route('students.create') }}" class="sidebar-link
                {{ request()->routeIs('students.create') ? 'active' : '' }}">

                <i class="bi bi-person-plus"></i>
                <span>Add Student</span>
            </a>

        </nav>

        <!-- Sidebar Footer -->
        <div class="sidebar-footer">

            <div class="admin-avatar">
                <i class="bi bi-person"></i>
            </div>

            <div>
                <div class="admin-name">Administrator</div>
                <small>Admin Panel</small>
            </div>

        </div>

    </aside>

    <!-- Mobile Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main Application -->
    <div class="main-wrapper">

        <!-- Top Navigation -->
        <header class="topbar">

            <div class="d-flex align-items-center gap-3">

                <button type="button" class="menu-toggle" id="sidebarToggle" aria-label="Toggle sidebar"
                    aria-controls="sidebar" aria-expanded="true">

                    <i class="bi bi-layout-sidebar-inset"></i>

                </button>

                <div class="breadcrumb-text">
                    Management
                    <i class="bi bi-chevron-right mx-2"></i>
                    @yield('title', 'Students')
                </div>

            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="text-end d-none d-sm-block">
                    <div class="fw-semibold small">Administrator</div>
                    <small class="text-muted">Admin Panel</small>
                </div>

                <div class="profile-avatar">AD</div>

            </div>

        </header>

        <!-- Main Content -->
        <main class="main-content">

            <!-- Success Notification -->
            @if (session('success'))

                <div class="alert alert-success alert-dismissible fade show" role="alert">

                    <i class="bi bi-check-circle me-2"></i>

                    {{ session('success') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert">
                    </button>

                </div>

            @endif

            @yield('content')

        </main>

        <!-- Footer -->
        <footer class="dashboard-footer">
            &copy; {{ date('Y') }} StudentHub.
            Student Management System.
        </footer>

    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <script>
        const sidebarToggle = document.getElementById("sidebarToggle");
        const sidebarOverlay = document.getElementById("sidebarOverlay");

        const mobileScreen = window.matchMedia("(max-width: 991.98px)");

        // Check whether the sidebar is open
        function isSidebarOpen() {
            if (mobileScreen.matches) {
                return document.body.classList.contains("sidebar-mobile-open");
            }

            return !document.body.classList.contains("sidebar-collapsed");
        }

        // Update accessibility attribute
        function updateSidebarState() {
            sidebarToggle.setAttribute(
                "aria-expanded",
                String(isSidebarOpen())
            );
        }

        // Toggle Sidebar
        sidebarToggle.addEventListener("click", function () {

            if (mobileScreen.matches) {

                document.body.classList.toggle("sidebar-mobile-open");

            } else {

                document.body.classList.toggle("sidebar-collapsed");

            }

            updateSidebarState();
        });

        // Close Sidebar on mobile
        function closeMobileSidebar() {

            document.body.classList.remove("sidebar-mobile-open");

            updateSidebarState();

            sidebarToggle.focus();
        }

        // Close when clicking outside
        sidebarOverlay.addEventListener("click", closeMobileSidebar);

        // Close when pressing Escape
        document.addEventListener("keydown", function (event) {

            if (
                event.key === "Escape" &&
                mobileScreen.matches &&
                isSidebarOpen()
            ) {
                closeMobileSidebar();
            }

        });

        // Handle screen resizing
        mobileScreen.addEventListener("change", function () {

            document.body.classList.remove("sidebar-mobile-open");

            updateSidebarState();

        });

        // Initialize state
        updateSidebarState();
    </script>

</body>

</html>