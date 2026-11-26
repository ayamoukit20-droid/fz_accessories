@extends('layouts.app')

@section('title', $product->name . ' - FZ Accessories')

@section('content')
<!-- Breadcrumbs (Matching Reference Screenshot) -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
        @if($product->category)
            <li class="breadcrumb-item">
                <a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
            </li>
        @endif
        <li class="breadcrumb-item active" aria-current="page" style="color: var(--fz-pink-dark); font-weight: 700;">
            {{ $product->name }}
        </li>
    </ol>
</nav>

<!-- Main Product Details Card (Matching Screenshot) -->
<div class="product-detail-card">
    <div class="row g-4 align-items-center">
        <!-- Gallery Images Column -->
        <div class="col-lg-6">
            <div class="d-flex flex-column flex-md-row gap-3">
                <!-- Thumbnails -->
                @php
                    $galleryImages = is_array($product->images) && count($product->images) > 0 ? $product->images : [$product->image_url];
                    if (!in_array($product->image_url, $galleryImages)) {
                        array_unshift($galleryImages, $product->image_url);
                    }
                @endphp
                @if(count($galleryImages) > 1)
                    <div class="d-flex flex-md-column gap-2 order-2 order-md-1">
                        @foreach($galleryImages as $index => $img)
                            <div class="thumb-item {{ $index === 0 ? 'active' : '' }}" data-src="{{ $img }}">
                                <img src="{{ $img }}" alt="{{ $product->name }}">
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Large Main Image with Heart Button -->
                <div class="product-gallery-main flex-grow-1 order-1 order-md-2">
                    <button class="wishlist-heart-btn" title="إضافة للمفضلة" style="top: 16px; left: 16px; width: 40px; height: 40px;">
                        <i class="fa-regular fa-heart fs-6"></i>
                    </button>
                    @if($product->has_discount)
                        <span class="product-discount-badge" style="top: 16px; right: 16px; font-size: 0.85rem; padding: 4px 12px;">
                            -{{ $product->discount_percentage }}%
                        </span>
                    @endif
                    <img id="mainProductImg" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                </div>
            </div>
        </div>

        <!-- Product Information Column -->
        <div class="col-lg-6">
            <h1 class="product-detail-title">{{ $product->name }}</h1>

            <div class="product-detail-price">
                <span>{{ number_format($product->price, 0) }} درهم</span>
                @if($product->has_discount)
                    <span class="old-price fs-5 ms-2">{{ number_format($product->old_price, 0) }} درهم</span>
                @endif
            </div>

            <!-- Star Rating & Review Count (Matching Screenshot) -->
            <div class="star-rating">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star-half-stroke"></i>
                <span class="text-dark font-weight-bold ms-1">({{ $product->rating }})</span>
                <span class="text-muted ms-1">{{ $product->reviews_count }} تقييم</span>
            </div>

            <!-- Description -->
            <p class="text-secondary mb-4" style="font-size: 1.02rem; line-height: 1.7;">
                {{ $product->description }}
            </p>

            <!-- Quantity & Add to Cart Form -->
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="font-weight-bold" style="color: #2b1724;">الكمية:</span>
                    <div class="quantity-control">
                        <button type="button" class="qty-btn qty-minus">-</button>
                        <input type="number" name="quantity" class="qty-input" value="1" min="1" max="{{ $product->stock }}">
                        <button type="button" class="qty-btn qty-plus">+</button>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-3">
                    <button type="submit" class="btn btn-add-to-cart py-3 fs-5 flex-grow-1">
                        <span>إضافة إلى السلة</span>
                        <i class="fa-solid fa-cart-plus"></i>
                    </button>

                    <a href="{{ route('checkout.index', ['product_id' => $product->id, 'quantity' => 1]) }}" class="btn hero-btn py-3 fs-5 px-4 text-center justify-content-center" id="directBuyBtn">
                        <span>شراء الآن</span>
                        <i class="fa-solid fa-bolt"></i>
                    </a>
                </div>
            </form>

            <!-- Trust Badges Underneath (Matching Screenshot) -->
            <div class="trust-badges-bar">
                <div class="trust-item">
                    <i class="fa-solid fa-truck-fast"></i>
                    <span>توصيل سريع</span>
                </div>
                <div class="trust-item">
                    <i class="fa-solid fa-gem"></i>
                    <span>جودة مضمونة</span>
                </div>
                <div class="trust-item">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                    <span>الدفع عند الاستلام</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Products Section -->
@if($relatedProducts->isNotEmpty())
    <div class="mt-5">
        <div class="section-header-title">
            <span class="heart-deco">♥</span>
            <span>منتجات قد تعجبكِ أيضاً</span>
            <span class="heart-deco">♥</span>
        </div>

        <div class="row row-cols-2 row-cols-md-4 g-3 g-md-4">
            @foreach($relatedProducts as $rel)
                <div class="col">
                    <div class="fz-product-card">
                        <button class="wishlist-heart-btn" title="إضافة للمفضلة">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        @if($rel->has_discount)
                            <span class="product-discount-badge">-{{ $rel->discount_percentage }}%</span>
                        @endif
                        <a href="{{ route('products.show', $rel->slug) }}" class="product-img-wrap">
                            <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}">
                        </a>
                        <div class="product-content">
                            <span class="product-category-tag">{{ $rel->category->name ?? 'إكسسوارات' }}</span>
                            <a href="{{ route('products.show', $rel->slug) }}" class="product-title">
                                {{ $rel->name }}
                            </a>
                            <div class="product-prices">
                                <span class="current-price">{{ number_format($rel->price, 0) }} درهم</span>
                            </div>
                            <form action="{{ route('cart.add', $rel->id) }}" method="POST" class="mt-auto">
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
    </div>
@endif
@endsection
