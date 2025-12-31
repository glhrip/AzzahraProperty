<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <h2>Azzahra<span>Admin</span></h2>
    </div>

    <nav class="sidebar-menu">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            🏠 Dashboard
        </a>

        <a href="{{ route('admin.property.index') }}"
            class="{{ request()->routeIs('admin.property.*') ? 'active' : '' }}">
            🏘 Property
        </a>
    </nav>
</aside>
