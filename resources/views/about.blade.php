@extends('layouts.app')

@section('title', 'من نحن - FZ Accessories')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="checkout-card p-4 p-md-5">
            <div class="text-center mb-4">
                <img src="{{ asset('images/logo/logo.svg') }}" alt="FZ Accessories" height="70" class="mb-3">
                <h2 class="font-weight-bold" style="color: #2b1724;">حكايتنا .. شغف الأناقة والجمال</h2>
                <p class="text-pink font-weight-bold fs-5">لأنكِ تستحقين التميز في كل إطلالة ❤️</p>
            </div>

            <div class="row g-4 align-items-center mb-5">
                <div class="col-md-6">
                    <p class="text-secondary" style="font-size: 1.05rem; line-height: 1.8;">
                        تأسست <strong>FZ Accessories</strong> لتكون وجهتكِ الأولى في عالم الإكسسوارات والمجوهرات العصرية الراقية. نختار قطعنا بعناية فائقة لتجمع بين الفخامة الملكية واللمسات العصرية الجذابة التي تبرز شخصيتكِ وأنوثتكِ.
                    </p>
                    <p class="text-secondary" style="font-size: 1.05rem; line-height: 1.8;">
                        نلتزم بأعلى معايير الجودة، مع توفير تجربة تسوق سلسة وخدمة توصيل سريعة ودفع آمن عند الاستلام في جميع أنحاء المغرب.
                    </p>
                </div>
                <div class="col-md-6 text-center">
                    <img src="{{ asset('images/hero/model.svg') }}" alt="FZ Style" style="max-height: 300px; border-radius: 20px;">
                </div>
            </div>

            <div class="row g-3 text-center">
                <div class="col-md-4">
                    <div class="p-3 rounded-4" style="background: var(--fz-pink-light); border: 1px solid var(--fz-pink-border);">
                        <i class="fa-solid fa-gem fs-2 mb-2" style="color: var(--fz-pink);"></i>
                        <h6 class="font-weight-bold">جودة عالية</h6>
                        <small class="text-muted">مواد متينة مقاومة لتغير اللون</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-4" style="background: var(--fz-pink-light); border: 1px solid var(--fz-pink-border);">
                        <i class="fa-solid fa-truck-fast fs-2 mb-2" style="color: var(--fz-pink);"></i>
                        <h6 class="font-weight-bold">توصيل سريع</h6>
                        <small class="text-muted">تغطية شاملة لجميع المدن</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-4" style="background: var(--fz-pink-light); border: 1px solid var(--fz-pink-border);">
                        <i class="fa-solid fa-heart fs-2 mb-2" style="color: var(--fz-pink);"></i>
                        <h6 class="font-weight-bold">رضاكم أولويتنا</h6>
                        <small class="text-muted">خدمة عملاء راقية ومتعاونة</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
