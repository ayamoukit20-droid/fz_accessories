@extends('layouts.app')

@section('title', 'تأكيد الطلب - FZ Accessories')

@section('content')
<!-- Stepped Progress Bar (Matching Reference Screenshot) -->
<div class="checkout-steps-bar">
    <!-- Step 1: Customer Info (Active) -->
    <div class="step-node active">
        <div class="step-number">1</div>
        <span class="step-label">معلومات الزبون</span>
    </div>

    <div class="step-line"></div>

    <!-- Step 2: Review Order -->
    <div class="step-node">
        <div class="step-number">2</div>
        <span class="step-label">مراجعة الطلب</span>
    </div>

    <div class="step-line"></div>

    <!-- Step 3: Order Sent -->
    <div class="step-node">
        <div class="step-number">3</div>
        <span class="step-label">تم الإرسال</span>
    </div>
</div>

<div class="row g-4">
    <!-- Right Column: Customer Info Form (Left side in LTR, Right side in RTL) -->
    <div class="col-lg-7 order-lg-1">
        <div class="checkout-card">
            <h5 class="checkout-card-title">
                <i class="fa-solid fa-user-pen" style="color: var(--fz-pink);"></i>
                <span>معلومات الزبون</span>
            </h5>

            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf

                @if($isDirect && isset($product))
                    <input type="hidden" name="direct_product_id" value="{{ $product->id }}">
                    <input type="hidden" name="direct_quantity" value="{{ $quantity }}">
                @endif

                <div class="mb-3">
                    <label class="form-label font-weight-bold" style="color: #2b1724;">الاسم الكامل <span class="text-danger">*</span></label>
                    <input type="text" name="customer_name" class="form-control fz-form-control @error('customer_name') is-invalid @enderror" placeholder="أدخلِ اسمكِ الكامل" value="{{ old('customer_name') }}" required>
                    @error('customer_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label font-weight-bold" style="color: #2b1724;">رقم الهاتف <span class="text-danger">*</span></label>
                    <input type="tel" name="phone" class="form-control fz-form-control @error('phone') is-invalid @enderror" placeholder="06XXXXXXXX / 07XXXXXXXX" value="{{ old('phone') }}" required>
                    <small class="text-muted">سنتصل بكِ على هذا الرقم لتأكيد تفاصيل التوصيل</small>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label font-weight-bold" style="color: #2b1724;">المدينة <span class="text-danger">*</span></label>
                    <select name="city" class="form-select fz-form-control @error('city') is-invalid @enderror" required>
                        <option value="">-- اختاري مدينتكِ --</option>
                        @php
                            $cities = ['الرباط', 'الدار البيضاء', 'مراكش', 'طنجة', 'فاس', 'أكادير', 'مكناس', 'وجدة', 'القنيطرة', 'تطوان', 'تمارة', 'سلا', 'المحمدية', 'الجديدة', 'بني ملال', 'الناظور', 'آسفي', 'خريبكة', 'سطات', 'العرائش', 'كلميم', 'العيون', 'الداخلة', 'أخرى'];
                        @endphp
                        @foreach($cities as $city)
                            <option value="{{ $city }}" {{ old('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                    @error('city')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label font-weight-bold" style="color: #2b1724;">العنوان بالتفصيل <span class="text-danger">*</span></label>
                    <textarea name="address" rows="2" class="form-control fz-form-control @error('address') is-invalid @enderror" placeholder="الحي، اسم الشارع، رقم العمارة أو المنزل..." required>{{ old('address') }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label font-weight-bold" style="color: #2b1724;">البريد الإلكتروني <small class="text-muted">(اختياري)</small></label>
                    <input type="email" name="email" class="form-control fz-form-control @error('email') is-invalid @enderror" placeholder="yourname@example.com" value="{{ old('email') }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label font-weight-bold" style="color: #2b1724;">ملاحظات إضافية <small class="text-muted">(اختيارية)</small></label>
                    <textarea name="note" rows="2" class="form-control fz-form-control" placeholder="أي ملاحظة أو وقت مفضل للاتصال بكِ...">{{ old('note') }}</textarea>
                </div>

                <button type="submit" class="btn hero-btn w-100 py-3 fs-5 rounded-pill justify-content-center shadow-lg">
                    <span>تأكيد الطلب</span>
                    <i class="fa-solid fa-circle-check ms-1"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Left Column: Order Summary (Matching Screenshot) -->
    <div class="col-lg-5 order-lg-2">
        <div class="order-summary-box">
            <h5 class="font-weight-bold mb-3 d-flex align-items-center gap-2" style="color: #2b1724;">
                <i class="fa-solid fa-heart" style="color: var(--fz-pink);"></i>
                <span>ملخص الطلب</span>
            </h5>

            <!-- Items List -->
            <div class="mb-3">
                @foreach($items as $item)
                    <div class="order-summary-item">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                        <div class="flex-grow-1">
                            <strong class="d-block" style="color: #2b1724; font-size: 0.98rem;">{{ $item['name'] }}</strong>
                            <small class="text-muted">الكمية: {{ $item['quantity'] }}</small>
                        </div>
                        <span class="font-weight-bold" style="color: var(--fz-pink);">
                            {{ number_format($item['price'] * $item['quantity'], 0) }} درهم
                        </span>
                    </div>
                @endforeach
            </div>

            <!-- Price Breakdown -->
            <div class="border-top border-pink-subtle pt-3 mb-2">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">المجموع الفرعي</span>
                    <strong class="text-dark">{{ number_format($subtotal, 0) }} درهم</strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">رسوم التوصيل</span>
                    <strong class="text-dark">{{ number_format($deliveryFee, 0) }} درهم</strong>
                </div>

                <div class="d-flex justify-content-between order-total-row">
                    <span>المجموع الكلي</span>
                    <span class="fs-4">{{ number_format($total, 0) }} درهم</span>
                </div>
            </div>

            <!-- Notice / Guarantees -->
            <div class="bg-white p-3 rounded-3 mt-3 border text-center">
                <small class="text-muted d-block mb-1">
                    <i class="fa-solid fa-handshake text-pink ms-1"></i> الدفع نقدًا عند استلام ومعاينة الطلب
                </small>
                <small class="text-muted d-block">
                    <i class="fa-solid fa-truck-fast text-pink ms-1"></i> توصيل سريع خلال 24 إلى 48 ساعة
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
