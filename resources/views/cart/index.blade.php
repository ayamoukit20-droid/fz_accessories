@extends('layouts.app')

@section('title', 'سلة التسوق - FZ Accessories')

@section('content')
<div class="mb-4">
    <div class="section-header-title">
        <span class="heart-deco">♥</span>
        <span>سلة التسوق الخاصة بكِ</span>
        <span class="heart-deco">♥</span>
    </div>
</div>

@if(empty($cart))
    <div class="text-center py-5 bg-white rounded-4 border p-5 shadow-sm">
        <div class="mb-3">
            <i class="fa-solid fa-bag-shopping fs-1" style="color: var(--fz-pink);"></i>
        </div>
        <h4 class="font-weight-bold" style="color: #2b1724;">سلة التسوق فارغة حالياً</h4>
        <p class="text-muted mb-4">اختاري ما يناسب أناقتك من مجموعتنا الحصرية والراقية</p>
        <a href="{{ route('products.index') }}" class="btn hero-btn rounded-pill px-5">
            <span>تصفحي المنتجات الآن</span>
            <i class="fa-solid fa-sparkles ms-1"></i>
        </a>
    </div>
@else
    <div class="row g-4">
        <!-- Cart Items Column -->
        <div class="col-lg-8">
            <div class="checkout-card mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
                    <h5 class="mb-0 font-weight-bold" style="color: #2b1724;">
                        المنتجات المختارة ({{ count($cart) }})
                    </h5>
                    <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('هل أنت متأكدة من إفراغ السلة بالكامل؟')">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                            <i class="fa-solid fa-trash-can ms-1"></i> إفراغ السلة
                        </button>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted" style="font-size: 0.9rem;">
                                <th>المنتج</th>
                                <th>السعر</th>
                                <th>الكمية</th>
                                <th>المجموع</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $id => $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" style="width: 60px; height: 60px; border-radius: 12px; object-fit: contain; background: #fff5f7; border: 1px solid var(--fz-pink-border);">
                                            <div>
                                                <strong class="d-block text-dark">{{ $item['name'] }}</strong>
                                                <small class="text-muted">{{ $item['category'] ?? '' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold" style="color: var(--fz-pink);">{{ number_format($item['price'], 0) }} درهم</span>
                                    </td>
                                    <td>
                                        <form action="{{ route('cart.update', $id) }}" method="POST" data-auto-submit="true">
                                            @csrf
                                            <div class="quantity-control">
                                                <button type="button" class="qty-btn qty-minus">-</button>
                                                <input type="number" name="quantity" class="qty-input" value="{{ $item['quantity'] }}" min="1">
                                                <button type="button" class="qty-btn qty-plus">+</button>
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-link text-decoration-none p-0 d-none">تحديث</button>
                                        </form>
                                    </td>
                                    <td>
                                        <span class="font-weight-bold" style="color: var(--fz-pink);">{{ number_format($item['price'] * $item['quantity'], 0) }} درهم</span>
                                    </td>
                                    <td>
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm text-danger" title="حذف">
                                                <i class="fa-solid fa-xmark fs-5"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-dark rounded-pill px-4" style="border-color: var(--fz-pink-border);">
                        <i class="fa-solid fa-arrow-right ms-1"></i> متابعة التسوق
                    </a>
                </div>
            </div>
        </div>

        <!-- Order Summary & Checkout Action Column -->
        <div class="col-lg-4">
            <div class="checkout-card">
                <h5 class="checkout-card-title">
                    <i class="fa-solid fa-receipt" style="color: var(--fz-pink);"></i>
                    <span>ملخص الطلب</span>
                </h5>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-secondary">المجموع الفرعي:</span>
                    <strong class="font-weight-bold">{{ number_format($subtotal, 0) }} درهم</strong>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-secondary">رسوم التوصيل:</span>
                    <strong class="text-success">{{ number_format($deliveryFee, 0) }} درهم</strong>
                </div>

                <div class="d-flex justify-content-between order-total-row mb-4">
                    <span>المجموع الكلي:</span>
                    <span>{{ number_format($total, 0) }} درهم</span>
                </div>

                <a href="{{ route('checkout.index') }}" class="btn hero-btn w-100 py-3 fs-5 rounded-pill text-center justify-content-center">
                    <span>إتمام الطلب</span>
                    <i class="fa-solid fa-arrow-left me-1"></i>
                </a>

                <div class="text-center mt-3">
                    <small class="text-muted d-block">
                        <i class="fa-solid fa-shield-halved text-pink ms-1"></i> الدفع عند الاستلام بعد معاينة الطلب
                    </small>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
