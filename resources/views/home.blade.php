@extends('layouts.app')

@section('title', 'FZ Accessories - إكسسواراتك .. حكاية أناقتك')

@section('content')
<!-- Hero Section (Background Banner Matching Design) -->
<section class="hero-wrapper" style="background-image: url('{{ asset('images/hero/hero-bg.jpg') }}?v={{ time() }}');">
    <div class="hero-inner-container">
        <!-- Hero Text & CTA positioned in Center/Right Area -->
        <div class="hero-content">
            <div class="mb-3 d-inline-block hero-logo-wrap">
                <img src="{{ asset('images/logo/logo.svg') }}" alt="FZ Accessories" height="65" class="hero-logo-img">
            </div>
            <h1 class="hero-title">
                أكسسواراتك .. حكاية أناقتك
            </h1>
            <p class="hero-subtitle">
                <i class="fa-solid fa-heart ms-1" style="color: var(--fz-pink);"></i> لأنكِ تستحقين كل ما هو مميز <i class="fa-solid fa-heart me-1" style="color: var(--fz-pink);"></i>
            </p>
            <div class="hero-btn-wrap">
                <a href="{{ route('products.index') }}" class="hero-btn">
                    <span>تسوقي الآن</span>
                    <i class="fa-solid fa-bag-shopping"></i>
                </a>
            </div>
        </div>

        <!-- Integrated Translucent Trust Badges Bar (Matching Reference Screenshot) -->
        <div class="hero-trust-bar">
            <div class="hero-trust-item">
                <i class="fa-solid fa-truck-fast"></i>
                <div>
                    <strong>توصيل سريع</strong>
                    <span>لجميع المدن</span>
                </div>
            </div>
            <div class="hero-trust-divider"></div>
            <div class="hero-trust-item">
                <i class="fa-solid fa-shield-halved"></i>
                <div>
                    <strong>الدفع عند الاستلام</strong>
                    <span>بلا مخاطر</span>
                </div>
            </div>
            <div class="hero-trust-divider"></div>
            <div class="hero-trust-item">
                <i class="fa-solid fa-gem"></i>
                <div>
                    <strong>منتجات أصلية</strong>
                    <span>وعالية الجودة</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Quick Navigation Pills -->
<section class="mb-5">
    <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="{{ route('products.index') }}" class="btn rounded-pill px-4 py-2 border shadow-sm {{ !request('category') ? 'bg-white text-pink border-pink font-weight-bold' : 'bg-light text-secondary' }}">
            <i class="fa-solid fa-sparkles ms-1"></i> كل المنتجات
        </a>
        @foreach($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="btn rounded-pill px-4 py-2 bg-white border shadow-sm text-dark hover-pink">
                <i class="fa-solid {{ $category->icon ?? 'fa-gem' }} ms-1" style="color: var(--fz-pink);"></i> {{ $category->name }}
            </a>
        @endforeach
    </div>
</section>

<!-- Products Section Header -->
<section class="mb-5">
    <div class="section-header-title">
        <span class="heart-deco">♥</span>
        <span>جميع المنتجات</span>
        <span class="heart-deco">♥</span>
    </div>

    <!-- Product Grid (Matching Reference Screenshot) -->
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
        @foreach($featuredProducts as $product)
            <div class="col">
                <div class="fz-product-card">
                    <!-- Wishlist Heart Button -->
                    <button class="wishlist-heart-btn" title="إضافة للمفضلة">
                        <i class="fa-regular fa-heart"></i>
                    </button>

                    <!-- Discount Badge -->
                    @if($product->has_discount)
                        <span class="product-discount-badge">-{{ $product->discount_percentage }}%</span>
                    @endif

                    <!-- Product Image -->
                    <a href="{{ route('products.show', $product->slug) }}" class="product-img-wrap">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                    </a>

                    <!-- Product Info -->
                    <div class="product-content">
                        <span class="product-category-tag">{{ $product->category->name ?? 'إكسسوارات' }}</span>
                        <a href="{{ route('products.show', $product->slug) }}" class="product-title">
                            {{ $product->name }}
                        </a>

                        <div class="product-prices">
                            <span class="current-price">{{ number_format($product->price, 0) }} درهم</span>
                            @if($product->has_discount)
                                <span class="old-price">{{ number_format($product->old_price, 0) }} درهم</span>
                            @endif
                        </div>

                        <!-- Add to Cart Form -->
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-auto">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn-add-to-cart">
                                <span>أضف إلى السلة</span>
                                <i class="fa-solid fa-bag-shopping"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('products.index') }}" class="btn btn-outline-dark rounded-pill px-5 py-2 font-weight-bold" style="border-color: var(--fz-pink); color: var(--fz-pink);">
            عرض جميع المنتجات <i class="fa-solid fa-arrow-left me-1"></i>
        </a>
    </div>
</section>
@endsection
