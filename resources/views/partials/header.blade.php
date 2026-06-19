<header id="topbar">
    <div class="topbar-left">
        <button id="hamburger" onclick="openSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <span class="topbar-title">
            @yield('topbar-title', 'Laravel Product Management')
        </span>
    </div>
    <div class="topbar-right">
        <a href="{{ route('products.create') }}" class="topbar-btn" title="Add Product">
            <i class="fas fa-plus"></i>
        </a>
        <a href="{{ route('products.index') }}" class="topbar-btn" title="Products">
            <i class="fas fa-box"></i>
        </a>
        <div class="topbar-user">
            <div class="topbar-avatar">D</div>
            <span class="topbar-username">Developer</span>
        </div>
    </div>
</header>
