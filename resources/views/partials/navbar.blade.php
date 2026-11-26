<nav class="navbar navbar-expand-lg fz-navbar">
    <div class="container">
        <!-- Brand Logo -->
        <a class="navbar-brand fz-brand-logo" href="{{ route('home') }}">
            <img src="{{ asset('images/logo/logo.svg') }}" alt="FZ Accessories Logo" height="48">
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler border-0 shadow-none text-pink" type="button" data-bs-toggle="collapse" data-bs-target="#fzNavbarContent" aria-controls="fzNavbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars fs-4" style="color: var(--fz-pink);"></i>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="fzNavbarContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fz-nav-links">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        الرئيسية
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                        المنتجات
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                        التصنيفات
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                        من نحن
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                        تواصل معنا
                    </a>
                </li>
            </ul>

            <!-- Navigation Action Icons -->
            <div class="fz-nav-icons">
                <!-- Search Button -->
                <button type="button" class="fz-icon-btn" data-bs-toggle="modal" data-bs-target="#searchModal" title="بحث عن منتج">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>

                <!-- Wishlist Icon -->
                <a href="{{ route('products.index') }}" class="fz-icon-btn" title="المفضلة">
                    <i class="fa-regular fa-heart"></i>
                </a>

                <!-- Cart Icon with Badge Counter -->
                @php
                    $cartCount = array_sum(array_column(session('cart', []), 'quantity'));
                @endphp
                <a href="{{ route('cart.index') }}" class="fz-icon-btn" title="سلة التسوق">
                    <i class="fa-solid fa-bag-shopping"></i>
                    @if($cartCount > 0)
                        <span class="fz-badge-count">{{ $cartCount }}</span>
                    @endif
                </a>

                <!-- Admin / User Profile Link -->
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="fz-icon-btn" title="لوحة التحكم">
                            <i class="fa-solid fa-crown" style="color: var(--fz-gold);"></i>
                        </a>
                    @endif
                @else
                    <a href="{{ route('admin.login') }}" class="fz-icon-btn" title="تسجيل الدخول">
                        <i class="fa-regular fa-user"></i>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Search Modal -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg" style="border: 1px solid var(--fz-pink-border) !important;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold" id="searchModalLabel" style="color: var(--fz-pink-dark);">
                    <i class="fa-solid fa-magnifying-glass ms-2"></i> ابحثي في متجر FZ
                </h5>
                <button type="button" class="btn-close ms-0 me-auto" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3 pb-4">
                <form action="{{ route('products.index') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control fz-form-control rounded-pill ps-5" placeholder="اكتبي اسم المنتج (مثال: قلادة، ساعة، سوار...)" value="{{ request('search') }}" autofocus>
                        <button class="btn hero-btn rounded-pill px-4 position-absolute start-0 top-0 bottom-0 m-1 z-3" type="submit">
                            بحث
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
