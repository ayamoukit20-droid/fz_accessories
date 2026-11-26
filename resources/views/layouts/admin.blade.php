<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التحكم - FZ Accessories')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo/logo.svg') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 RTL CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    @stack('styles')
</head>
<body>
    <div class="admin-layout">
        <!-- Admin Sidebar (Right Side RTL) -->
        <aside class="admin-sidebar">
            <!-- Brand / Logo -->
            <div class="admin-sidebar-header">
                <a href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('images/logo/logo.svg') }}" alt="FZ Accessories" height="48">
                </a>
            </div>

            <!-- Profile Info Card (Matching Reference Screenshot) -->
            <div class="admin-profile-card">
                <img src="{{ asset('images/avatar/admin.svg') }}" alt="Aya Moukit" class="admin-avatar">
                <div>
                    <small class="text-muted d-block" style="font-size: 0.78rem;">مرحباً بك</small>
                    <strong style="color: #2b1724; font-size: 0.95rem;">{{ auth()->user()->name ?? 'Aya Moukit' }}</strong>
                </div>
            </div>

            <!-- Sidebar Navigation Links -->
            <ul class="admin-nav">
                <li class="admin-nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-house"></i>
                        <span>لوحة التحكم</span>
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="{{ route('admin.products.index') }}" class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-box-open"></i>
                        <span>المنتجات</span>
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="{{ route('admin.categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-folder-tree"></i>
                        <span>التصنيفات</span>
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="{{ route('admin.orders.index') }}" class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span>الطلبات</span>
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="{{ route('home') }}" target="_blank" class="admin-nav-link">
                        <i class="fa-solid fa-store"></i>
                        <span>زيارة المتجر</span>
                    </a>
                </li>
                <li class="admin-nav-item">
                    <a href="{{ route('admin.settings') }}" class="admin-nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                        <i class="fa-solid fa-gear"></i>
                        <span>الإعدادات</span>
                    </a>
                </li>
                <li class="admin-nav-item mt-4 pt-2 border-top">
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="admin-nav-link w-100 text-start border-0 bg-transparent text-danger">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>تسجيل الخروج</span>
                        </button>
                    </form>
                </li>
            </ul>
        </aside>

        <!-- Main Content Area -->
        <div class="admin-content">
            <!-- Topbar -->
            <div class="admin-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn d-lg-none p-0 border-0 fs-4 text-pink" id="adminSidebarToggle">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h5 class="mb-0 font-weight-bold" style="color: #2b1724;">
                        @yield('page_title', 'لوحة التحكم')
                    </h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="fa-solid fa-arrow-up-right-from-square ms-1"></i> المتجر
                    </a>
                </div>
            </div>

            <!-- Flash Messages -->
            @include('partials.alerts')

            <!-- Page Body -->
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
