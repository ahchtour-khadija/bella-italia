
    
    <aside class="admin-sidebar">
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
                    <i class="bi bi-plus-lg me-1"></i>Add Dish
                </a>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>Add Category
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