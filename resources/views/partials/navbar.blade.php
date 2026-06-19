<aside id="sidebar">
    <a class="sidebar-brand" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon"><i class="fas fa-boxes-stacked"></i></div>
        <div class="sidebar-brand-text">ProductApp <span>Management System</span></div>
    </a>

    <nav class="sidebar-nav">
        <ul style="list-style:none">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <span class="nav-icon"><i class="fas fa-gauge-high"></i></span>
                    Dashboard
                </a>
            </li>

            <div class="nav-section-label">Categories</div>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('categories.index') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                    <span class="nav-icon"><i class="fas fa-folder-open"></i></span>
                    Category List
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('categories.create') ? 'active' : '' }}" href="{{ route('categories.create') }}">
                    <span class="nav-icon"><i class="fas fa-folder-plus"></i></span>
                    Add Category
                </a>
            </li>

            <div class="nav-section-label">Products</div>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('products.index') || request()->routeIs('products.search') ? 'active' : '' }}" href="{{ route('products.index') }}">
                    <span class="nav-icon"><i class="fas fa-list-ul"></i></span>
                    Product List
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('products.create') ? 'active' : '' }}" href="{{ route('products.create') }}">
                    <span class="nav-icon"><i class="fas fa-circle-plus"></i></span>
                    Add Product
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-version">Laravel 10 &mdash; Module 15 Assignment</div>
    </div>
</aside>
