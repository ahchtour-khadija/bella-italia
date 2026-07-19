<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Bella Italia')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- ===== FAVICON ===== -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍝</text></svg>">

    <link rel="stylesheet" href="{{asset('css/admin/layouts/app.css')}}">
    <link rel="stylesheet" href="{{asset('css/admin/dishes/edit.css')}}">
    <link rel="stylesheet" href="{{asset('css/admin/dishes/create.css')}}">
    <link rel="stylesheet" href="{{asset('css/admin/dashboard/dashboard.css')}}">
    <link rel="stylesheet" href="{{asset('css/admin/categories/create.css')}}">
    <link rel="stylesheet" href="{{asset('css/admin/categories/edit.css')}}">
    <link rel="stylesheet" href="{{asset('css/admin/roles/create.css')}}">
    <link rel="stylesheet" href="{{asset('css/admin/roles/edit.css')}}">
    <link rel="stylesheet" href="{{asset('css/admin/roles/index.css')}}">
    <link rel="stylesheet" href="{{asset('css/admin/users/create.css')}}">
    <link rel="stylesheet" href="{{asset('css/admin/users/edit.css')}}">

</head>
<body>

<!-- ===== TOPBAR ===== -->
<nav class="navbar navbar-expand-lg admin-topbar">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <button class="hamburger-btn" id="sidebarToggle" aria-label="Toggle sidebar">
                <i class="bi bi-list"></i>
            </button>

            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <span class="brand-pill">B</span>
                <span class="brand-text">Bella Italia Admin</span>
                <span class="brand-text-short">Admin</span>
            </a>
        </div>

        <div class="topbar-right">
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light rounded-pill d-none d-sm-inline-flex">
                <i class="bi bi-eye"></i>
                <span>go back to home page</span>
            </a>

            <button type="button" class="btn btn-sm btn-outline-light rounded-pill" id="adminThemeToggle">
                <i class="bi bi-moon-stars"></i>
            </button>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button class="btn btn-sm btn-light rounded-pill">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</nav>

<!-- ===== OVERLAY ===== -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ===== LAYOUT ===== -->
<div class="layout-wrap">
    <!-- ===== SIDEBAR ===== -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <div class="brand-mark">B</div>
            <div>
                <div class="brand-name">Bella Italia</div>
                <div class="brand-subtitle">Admin Panel</div>
            </div>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-label">Main</div>
            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-speedometer2"></i></span><span>Dashboard</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-grid-1x2"></i></span><span>Categories</span>
                </a>
                <a href="{{ route('admin.dishes.index') }}" class="{{ request()->routeIs('admin.dishes.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-cup-hot"></i></span><span>Dishes</span>
                </a>
                <a href="{{ route('admin.reservations.index') }}" class="{{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-calendar-check"></i></span><span>Reservations</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-people"></i></span><span>Users</span>
                </a>
                <a href="{{ route('admin.roles.index') }}" class="{{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-shield-lock"></i></span><span>Roles</span>
                </a>
            </nav>
        </div>

        <div class="sidebar-section mt-auto">
            <div class="sidebar-label">Quick Actions</div>
            <div class="d-grid gap-2">
                <a href="{{ route('admin.dishes.create') }}" class="btn btn-brand btn-sm">
                    <i class="bi bi-plus-lg"></i> Add Dish
                </a>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-light-custom btn-sm">
                    <i class="bi bi-plus-lg"></i> Add Category
                </a>
            </div>

            <div class="sidebar-footer">
                <a href="{{ route('home') }}" class="sidebar-footer-link">
                    <i class="bi bi-box-arrow-up-right"></i>
                    View Public Site
                </a>
            </div>
        </div>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="main-content">
        @include('partials.alerts')

        <div class="page-hero">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div>
                    <h1 class="h3 fw-bold mb-2">@yield('page-title', 'Welcome to the Admin Dashboard')</h1>
                    <p class="text-muted mb-0">@yield('page-subtitle', 'Manage dishes, reservations, users, and roles from one elegant control panel.')</p>
                </div>
                <div class="page-actions">
                    @yield('page-actions')
                </div>
            </div>
        </div>

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('js/admin/layouts/app.js')}}"></script>
<script src="{{ asset('js/admin/dishes/dishes.js') }}"></script>
<script src="{{asset('js/admin/dishes/create.js')}}"></script>
<script src="{{asset('js/admin/categories/create.js')}}"></script>
<script src="{{asset('js/admin/categories/edit.js')}}"></script>
<script src="{{asset('js/admin/roles/create.js')}}"></script>
<script src="{{asset('js/admin/roles/edit.js')}}"></script>
<script src="{{asset('js/admin/users/create.js')}}"></script>
<script src="{{asset('js/admin/users/edit.js')}}"></script>
</body>
</html>