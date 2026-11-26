@extends('layouts.app')

@section('title', 'تم إرسال طلبك بنجاح ❤️ - FZ Accessories')

@section('content')
<!-- Progress Bar: Step 3 Active -->
<div class="checkout-steps-bar">
    <div class="step-node active">
        <div class="step-number"><i class="fa-solid fa-check"></i></div>
        <span class="step-label">معلومات الزبون</span>
    </div>

    <div class="step-line completed"></div>

    <div class="step-node active">
        <div class="step-number"><i class="fa-solid fa-check"></i></div>
        <span class="step-label">مراجعة الطلب</span>
    </div>

    <div class="step-line completed"></div>

    <div class="step-node active">
        <div class="step-number"><i class="fa-solid fa-heart"></i></div>
        <span class="step-label">تم الإرسال</span>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="checkout-card text-center p-4 p-md-5">
            <!-- Animated Success Check & Hearts -->
            <div class="mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 90px; height: 90px; background: linear-gradient(135deg, #fce2ea 0%, #fde8ef 100%); border: 3px solid var(--fz-pink);">
                    <i class="fa-solid fa-heart fs-1" style="color: var(--fz-pink);"></i>
                </div>
            </div>

            <h2 class="font-weight-bold mb-2" style="color: #2b1724;">
                تم إرسال طلبك بنجاح ❤️
            </h2>
            <p class="fs-5 mb-1" style="color: var(--fz-pink-dark); font-weight: 700;">
                شكراً لثقتكِ بنا
            </p>
            <p class="text-muted mb-4">
                سنتواصل معكِ قريباً عبر الهاتف أو الواتساب لتأكيد موعد التوصيل.
            </p>

            <!-- Order Number Badge -->
            <div class="d-inline-block px-4 py-2 rounded-pill mb-4" style="background: var(--fz-pink-light); border: 1.5px dashed var(--fz-pink);">
                <span class="text-muted">رقم طلبكِ:</span>
                <strong class="fs-4 ms-2" style="color: var(--fz-pink-dark);">{{ $order->order_number }}</strong>
            </div>

            <!-- Order Details Box -->
            <div class="order-summary-box text-start p-4 mb-4">
                <h6 class="font-weight-bold mb-3 border-bottom pb-2" style="color: #2b1724;">
                    <i class="fa-solid fa-file-lines text-pink ms-1"></i> تفاصيل الطلب:
                </h6>

                <div class="row gy-2 mb-3">
                    <div class="col-sm-6">
                        <small class="text-muted d-block">الاسم:</small>
                        <strong>{{ $order->customer_name }}</strong>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">رقم الهاتف:</small>
                        <strong dir="ltr">{{ $order->phone }}</strong>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">المدينة:</small>
                        <strong>{{ $order->city }}</strong>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">العنوان:</small>
                        <span>{{ $order->address }}</span>
                    </div>
                </div>

                <div class="border-top pt-3">
                    <h6 class="font-weight-bold mb-2" style="font-size: 0.95rem;">المنتجات:</h6>
                    @foreach($order->items as $item)
                        <div class="d-flex justify-content-between align-items-center py-1">
                            <span>{{ $item->product_name }} <small class="text-muted">({{ $item->quantity }}x)</small></span>
                            <span class="font-weight-bold" style="color: var(--fz-pink);">{{ number_format($item->subtotal, 0) }} درهم</span>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-between align-items-center border-top mt-2 pt-2 order-total-row">
                        <span>المبلغ الإجمالي عند الاستلام:</span>
                        <span>{{ number_format($order->total, 0) }} درهم</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                <a href="{{ route('home') }}" class="btn hero-btn rounded-pill px-4">
                    <i class="fa-solid fa-house ms-1"></i> العودة للرئيسية
                </a>
                <a href="https://wa.me/212612345678?text={{ urlencode('مرحباً، أود الاستفسار عن طلبي رقم ' . $order->order_number) }}" target="_blank" class="btn btn-outline-success rounded-pill px-4 d-inline-flex align-items-center justify-content-center gap-2">
                    <i class="fa-brands fa-whatsapp fs-5"></i>
                    <span>تواصلِ معنا عبر واتساب</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
