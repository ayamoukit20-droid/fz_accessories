@extends('layouts.app')

@section('title', 'التصنيفات - FZ Accessories')

@section('content')
<div class="mb-4">
    <div class="section-header-title">
        <span class="heart-deco">♥</span>
        <span>تصنيفات المتجر</span>
        <span class="heart-deco">♥</span>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    @foreach($categories as $category)
        <div class="col">
            <div class="fz-product-card p-4 text-center">
                <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle mx-auto" style="width: 80px; height: 80px; background: var(--fz-pink-light); border: 2px solid var(--fz-pink-border);">
                    <i class="fa-solid {{ $category->icon ?? 'fa-gem' }} fs-2" style="color: var(--fz-pink);"></i>
                </div>
                <h4 class="font-weight-bold mb-2" style="color: #2b1724;">{{ $category->name }}</h4>
                <p class="text-muted mb-3">{{ $category->active_products_count ?? $category->products()->count() }} منتجات متوفرة</p>
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="btn hero-btn rounded-pill px-4">
                    <span>استعراض التصنيف</span>
                    <i class="fa-solid fa-arrow-left me-1"></i>
                </a>
            </div>
        </div>
    @endforeach
</div>
@endsection
