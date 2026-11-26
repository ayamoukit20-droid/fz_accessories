@extends('layouts.app')

@section('title', 'جميع المنتجات - FZ Accessories')

@section('content')
<div class="row g-4">
    <!-- Right Sidebar: Categories Filter (Matching Screenshot) -->
    <div class="col-lg-3 order-lg-2">
        <div class="category-sidebar-card mb-4">
            <h5 class="category-sidebar-title">
                <i class="fa-solid fa-list-ul" style="color: var(--fz-pink);"></i>
                <span>التصنيفات</span>
            </h5>

            <div class="d-flex flex-column">
                <a href="{{ route('products.index') }}" class="cat-filter-btn {{ !request('category') ? 'active' : '' }}">
                    <span>كل المنتجات</span>
                    <i class="fa-solid fa-bag-shopping cat-icon"></i>
                </a>

                @foreach($categories as $cat)
                    <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="cat-filter-btn {{ request('category') == $cat->slug ? 'active' : '' }}">
                        <span>{{ $cat->name }}</span>
                        <i class="fa-solid {{ $cat->icon ?? 'fa-gem' }} cat-icon"></i>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Filter Card: Sorting & Price -->
        <div class="category-sidebar-card">
            <h5 class="category-sidebar-title">
                <i class="fa-solid fa-sliders" style="color: var(--fz-pink);"></i>
                <span>تصفية النتائج</span>
            </h5>

            <form action="{{ route('products.index') }}" method="GET">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <div class="mb-3">
                    <label class="form-label font-weight-bold" style="font-size: 0.88rem;">الترتيب حسب:</label>
                    <select name="sort" class="form-select fz-form-control py-2" onchange="this.form.submit()">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>الأحدث أولاً</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>الأقل سعراً</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>الأعلى سعراً</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>الأكثر تقييماً</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label font-weight-bold" style="font-size: 0.88rem;">نطاق السعر (درهم):</label>
                    <div class="d-flex gap-2">
                        <input type="number" name="min_price" class="form-control fz-form-control py-2" placeholder="من" value="{{ request('min_price') }}">
                        <input type="number" name="max_price" class="form-control fz-form-control py-2" placeholder="إلى" value="{{ request('max_price') }}">
                    </div>
                </div>

                <button type="submit" class="btn hero-btn w-100 py-2 rounded-pill font-weight-bold">
                    تطبيق التصفية
                </button>
            </form>
        </div>
    </div>

    <!-- Main Products Column (Left Side RTL) -->
    <div class="col-lg-9 order-lg-1">
        <!-- Section Title Header (Matching Screenshot) -->
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <div class="section-header-title mb-0 text-start">
                <span class="heart-deco">♥</span>
                <span>
                    @if(request('search'))
                        نتائج البحث عن: "{{ request('search') }}"
                    @elseif($selectedCategory)
                        {{ $categories->firstWhere('slug', $selectedCategory)->name ?? 'جميع المنتجات' }}
                    @else
                        جميع المنتجات
                    @endif
                </span>
                <span class="heart-deco">♥</span>
            </div>
            <span class="text-muted" style="font-size: 0.9rem;">
                عرض {{ $products->count() }} من أصل {{ $products->total() }} منتج
            </span>
        </div>

        @if($products->isEmpty())
            <div class="text-center py-5 bg-white rounded-4 border p-5 shadow-sm">
                <i class="fa-solid fa-box-open fs-1 text-pink mb-3"></i>
                <h5 class="font-weight-bold text-secondary">لم يتم العثور على أي منتجات مطابقة</h5>
                <p class="text-muted mb-4">جربي تغيير معايير البحث أو تصفح جميع التصنيفات</p>
                <a href="{{ route('products.index') }}" class="btn hero-btn rounded-pill px-4">
                    عرض كل المنتجات
                </a>
            </div>
        @else
            <!-- Products Grid (Matching Reference Screenshot) -->
            <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3 g-md-4">
                @foreach($products as $product)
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

                            <!-- Product Content -->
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

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
