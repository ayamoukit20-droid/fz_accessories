@extends('layouts.app')

@section('title', 'تواصل معنا - FZ Accessories')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="checkout-card p-4 p-md-5">
            <div class="text-center mb-4">
                <h3 class="font-weight-bold" style="color: #2b1724;">
                    <i class="fa-solid fa-headset text-pink ms-2"></i> تواصلِ معنا
                </h3>
                <p class="text-muted">يسعدنا دائماً استقبال استفساراتكِ ومساعدتكِ على مدار الأسبوع</p>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <a href="tel:+212612345678" class="feature-box text-decoration-none">
                        <div class="feature-icon-wrap">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="feature-text">
                            <h6>اتصال هاتفي</h6>
                            <small dir="ltr">+212 612 345 678</small>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="https://wa.me/212612345678" target="_blank" class="feature-box text-decoration-none">
                        <div class="feature-icon-wrap" style="color: #25d366; background: #def7ec;">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <div class="feature-text">
                            <h6>محادثة واتساب</h6>
                            <small>رد فوري ومباشر</small>
                        </div>
                    </a>
                </div>
            </div>

            <form action="{{ route('contact') }}" method="GET" onsubmit="alert('شكراً لرسالتكِ! سنتواصل معكِ قريباً ❤️'); return false;">
                <div class="mb-3">
                    <label class="form-label font-weight-bold">الاسم الكامل</label>
                    <input type="text" class="form-control fz-form-control" placeholder="أدخلِ اسمكِ" required>
                </div>
                <div class="mb-3">
                    <label class="form-label font-weight-bold">رقم الهاتف أو البريد الإلكتروني</label>
                    <input type="text" class="form-control fz-form-control" placeholder="للتواصل معكِ" required>
                </div>
                <div class="mb-4">
                    <label class="form-label font-weight-bold">رسالتكِ</label>
                    <textarea rows="4" class="form-control fz-form-control" placeholder="كيف يمكننا مساعدتكِ اليوم؟" required></textarea>
                </div>
                <button type="submit" class="btn hero-btn w-100 py-3 rounded-pill justify-content-center">
                    <span>إرسال الرسالة</span>
                    <i class="fa-solid fa-paper-plane ms-1"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
