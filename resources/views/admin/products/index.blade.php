@extends('layouts.admin')

@section('title', 'إدارة المنتجات - FZ Accessories')
@section('page_title', 'إدارة المنتجات')

@section('content')
<div class="checkout-card">
    <!-- Header with Search & Add Product Button (Matching Screenshot) -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <a href="{{ route('admin.products.create') }}" class="btn hero-btn rounded-pill px-4">
                <i class="fa-solid fa-plus ms-1"></i> إضافة منتج جديد
            </a>
        </div>

        <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <div class="input-group">
                <input type="text" name="search" class="form-control fz-form-control py-2 ps-4 rounded-pill" placeholder="ابحث عن منتج..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-sm hero-btn rounded-pill px-3 position-absolute start-0 top-0 bottom-0 m-1 z-3">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Products Table (Matching Reference Screenshot) -->
    @if($products->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="fa-solid fa-box-open fs-1 mb-2 text-pink"></i>
            <p>لم يتم العثور على أي منتجات</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="fz-admin-table">
                <thead>
                    <tr>
                        <th>الصورة</th>
                        <th>الاسم</th>
                        <th>التصنيف</th>
                        <th>السعر</th>
                        <th>المخزون</th>
                        <th>الحالة</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td style="width: 70px;">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 52px; height: 52px; border-radius: 12px; object-fit: contain; background: #fff5f7; border: 1px solid var(--fz-pink-border);">
                            </td>
                            <td>
                                <strong class="d-block text-dark">{{ $product->name }}</strong>
                                @if($product->is_featured)
                                    <span class="badge rounded-pill" style="background: var(--fz-pink-light); color: var(--fz-pink-dark); font-size: 0.7rem;">مميز</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border px-2 py-1 rounded-pill">
                                    {{ $product->category->name ?? 'غير محدد' }}
                                </span>
                            </td>
                            <td>
                                <strong style="color: var(--fz-pink);">{{ number_format($product->price, 0) }} درهم</strong>
                                @if($product->old_price)
                                    <small class="text-muted text-decoration-line-through d-block" style="font-size: 0.78rem;">{{ number_format($product->old_price, 0) }} درهم</small>
                                @endif
                            </td>
                            <td>
                                <span class="font-weight-bold {{ $product->stock <= 5 ? 'text-danger' : 'text-dark' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('admin.products.toggle-status', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="badge rounded-pill border-0 px-3 py-1 cursor-pointer {{ $product->is_active ? 'bg-success text-white' : 'bg-secondary text-white' }}" title="تغيير الحالة">
                                        {{ $product->is_active ? 'مفعل' : 'معطل' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="fz-icon-btn" title="تعديل" style="width: 36px; height: 36px;">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من رغبتك في حذف هذا المنتج نهائياً؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="fz-icon-btn text-danger" title="حذف" style="width: 36px; height: 36px;">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
