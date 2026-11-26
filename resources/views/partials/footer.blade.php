<footer class="fz-footer">
    <div class="container">
        <div class="row gy-4 align-items-center justify-content-between text-center text-md-start">
            <!-- Col 1: Brand Info -->
            <div class="col-lg-4 col-md-5 text-center text-md-end">
                <a href="{{ route('home') }}" class="d-inline-block mb-3">
                    <img src="{{ asset('images/logo/logo.svg') }}" alt="FZ Accessories" height="52">
                </a>
                <p class="text-muted mb-3" style="font-size: 0.95rem;">
                    متجركم المفضل للإكسسوارات النسائية الفاخرة والمميزة. تصاميم ملكية راقية تليق بجمالك وأناقتك اليومية.
                </p>
                <div class="d-flex justify-content-center justify-content-md-start gap-2">
                    <a href="https://instagram.com" target="_blank" class="footer-social-link" title="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://tiktok.com" target="_blank" class="footer-social-link" title="TikTok">
                        <i class="fa-brands fa-tiktok"></i>
                    </a>
                    <a href="https://facebook.com" target="_blank" class="footer-social-link" title="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://wa.me/212612345678" target="_blank" class="footer-social-link" title="WhatsApp">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <!-- Col 2: Quick Links -->
            <div class="col-lg-4 col-md-4 text-center">
                <h6 class="font-weight-bold mb-3" style="color: var(--fz-pink-dark); font-size: 1.1rem;">
                    روابط سريعة
                </h6>
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('home') }}" class="text-secondary hover-pink">الرئيسية</a>
                    <a href="{{ route('products.index') }}" class="text-secondary hover-pink">جميع المنتجات</a>
                    <a href="{{ route('categories.index') }}" class="text-secondary hover-pink">التصنيفات</a>
                    <a href="{{ route('about') }}" class="text-secondary hover-pink">من نحن</a>
                    <a href="{{ route('contact') }}" class="text-secondary hover-pink">تواصل معنا</a>
                </div>
            </div>

            <!-- Col 3: Customer Service & Features -->
            <div class="col-lg-3 col-md-3 text-center text-md-start">
                <h6 class="font-weight-bold mb-3" style="color: var(--fz-pink-dark); font-size: 1.1rem;">
                    خدمة الزبائن
                </h6>
                <p class="text-muted mb-2" style="font-size: 0.9rem;">
                    <i class="fa-solid fa-truck-fast text-pink ms-1"></i> توصيل لجميع مدن المغرب
                </p>
                <p class="text-muted mb-2" style="font-size: 0.9rem;">
                    <i class="fa-solid fa-handshake text-pink ms-1"></i> الدفع نقدًا عند الاستلام
                </p>
                <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    <i class="fa-solid fa-gem text-pink ms-1"></i> جودة مضمونة 100%
                </p>
            </div>
        </div>

        <!-- Subtitle & Copyright -->
        <div class="footer-bottom-bar text-center">
            <div class="mb-2" style="color: var(--fz-pink); font-weight: 700; font-size: 0.96rem;">
                مع FZ Accessories ... دائماً أكثر أناقة ❤️
            </div>
            <div>
                © {{ date('Y') }} FZ Accessories. جميع الحقوق محفوظة.
            </div>
        </div>
    </div>
</footer>
