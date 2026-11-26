@extends('layouts.admin')

@section('title', 'الإعدادات - FZ Accessories')
@section('page_title', 'إعدادات الحساب والتواصل')

@section('content')

{{-- Success alerts specific to each form --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert"
         style="background: #d1fae5; color: #065f46; border-right: 4px solid #10b981 !important;">
        <i class="fa-solid fa-circle-check ms-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('success_password'))
    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert"
         style="background: #d1fae5; color: #065f46; border-right: 4px solid #10b981 !important;">
        <i class="fa-solid fa-lock ms-2"></i> {{ session('success_password') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">

    {{-- ===== LEFT COLUMN: Profile + Contact ===== --}}
    <div class="col-lg-7">

        {{-- ---- Card: Profile Info ---- --}}
        <div class="checkout-card mb-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="stat-icon" style="background: var(--fz-pink-light); color: var(--fz-pink); flex-shrink:0;">
                    <i class="fa-solid fa-user-pen"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold" style="color:#2b1724;">معلومات الحساب الشخصي</h5>
                    <small class="text-muted">الاسم والبريد الإلكتروني لتسجيل الدخول</small>
                </div>
            </div>

            <form action="{{ route('admin.settings.profile') }}" method="POST" novalidate>
                @csrf
                <div class="row g-3">

                    {{-- Name --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold" style="color:#553347;">
                            <i class="fa-solid fa-id-card ms-1" style="color:var(--fz-pink);"></i> الاسم الكامل
                        </label>
                        <input type="text" name="name"
                               class="form-control fz-admin-input @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}"
                               placeholder="مثال: Aya Moukit">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Login Email --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold" style="color:#553347;">
                            <i class="fa-solid fa-envelope ms-1" style="color:var(--fz-pink);"></i> البريد الإلكتروني (للدخول للوحة التحكم)
                        </label>
                        <input type="email" name="email"
                               class="form-control fz-admin-input @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}"
                               placeholder="admin@fzaccessories.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold" style="color:#553347;">
                            <i class="fa-solid fa-phone ms-1" style="color:var(--fz-pink);"></i> رقم الهاتف
                        </label>
                        <input type="text" name="phone"
                               class="form-control fz-admin-input @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $user->phone ?? '') }}"
                               placeholder="0612345678" dir="ltr">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- WhatsApp --}}
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold" style="color:#553347;">
                            <i class="fa-brands fa-whatsapp ms-1" style="color:#25D366;"></i> رقم واتساب
                        </label>
                        <input type="text" name="whatsapp"
                               class="form-control fz-admin-input @error('whatsapp') is-invalid @enderror"
                               value="{{ old('whatsapp', $user->whatsapp ?? '') }}"
                               placeholder="+212612345678" dir="ltr">
                        @error('whatsapp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted" style="font-size:0.8rem;">يُستخدم للتواصل مع العملاء</div>
                    </div>

                    {{-- Contact Email (receive orders/messages) --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold" style="color:#553347;">
                            <i class="fa-solid fa-inbox ms-1" style="color:var(--fz-pink);"></i> البريد الإلكتروني لاستقبال رسائل العملاء
                        </label>
                        <input type="email" name="contact_email"
                               class="form-control fz-admin-input @error('contact_email') is-invalid @enderror"
                               value="{{ old('contact_email', $user->contact_email ?? '') }}"
                               placeholder="contact@fzaccessories.com" dir="ltr">
                        @error('contact_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted" style="font-size:0.8rem;">
                            <i class="fa-solid fa-circle-info ms-1"></i>
                            هذا البريد يستقبل إشعارات الطلبات والرسائل من نموذج التواصل
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="col-12 mt-2">
                        <button type="submit" class="hero-btn">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>حفظ المعلومات</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>

    {{-- ===== RIGHT COLUMN: Password + Info Card ===== --}}
    <div class="col-lg-5">

        {{-- ---- Card: Current Account Info ---- --}}
        <div class="checkout-card mb-4" style="background: linear-gradient(135deg, #fff0f5 0%, #fff5f7 100%); border: 1.5px solid var(--fz-pink-border);">
            <div class="d-flex align-items-center gap-3 mb-3">
                <img src="{{ asset('images/avatar/admin.svg') }}" alt="Admin" style="width:56px; height:56px; border-radius:50%; border:2px solid var(--fz-pink-border);">
                <div>
                    <strong style="color:#2b1724; font-size:1.05rem; display:block;">{{ $user->name }}</strong>
                    <small class="text-muted">{{ $user->email }}</small>
                </div>
            </div>
            <hr style="border-color: var(--fz-pink-border); margin: 10px 0 14px;">
            <div class="d-flex flex-column gap-2">
                @if($user->phone ?? false)
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-phone" style="color:var(--fz-pink); width:18px;"></i>
                    <span style="color:#553347; font-size:0.92rem;" dir="ltr">{{ $user->phone }}</span>
                </div>
                @endif
                @if($user->whatsapp ?? false)
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-brands fa-whatsapp" style="color:#25D366; width:18px;"></i>
                    <span style="color:#553347; font-size:0.92rem;" dir="ltr">{{ $user->whatsapp }}</span>
                </div>
                @endif
                @if($user->contact_email ?? false)
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-inbox" style="color:var(--fz-pink); width:18px;"></i>
                    <span style="color:#553347; font-size:0.92rem;" dir="ltr">{{ $user->contact_email }}</span>
                </div>
                @endif
                @if(!($user->phone ?? false) && !($user->whatsapp ?? false) && !($user->contact_email ?? false))
                <p class="text-muted mb-0" style="font-size:0.88rem;">
                    <i class="fa-solid fa-triangle-exclamation ms-1 text-warning"></i>
                    لم يتم إضافة معلومات التواصل بعد
                </p>
                @endif
            </div>
        </div>

        {{-- ---- Card: Change Password ---- --}}
        <div class="checkout-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="stat-icon" style="background: #fde8ef; color: var(--fz-pink); flex-shrink:0;">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold" style="color:#2b1724;">تغيير كلمة المرور</h5>
                    <small class="text-muted">استخدم كلمة مرور قوية وآمنة</small>
                </div>
            </div>

            <form action="{{ route('admin.settings.password') }}" method="POST" novalidate>
                @csrf
                <div class="d-flex flex-column gap-3">

                    {{-- Current Password --}}
                    <div>
                        <label class="form-label fw-semibold" style="color:#553347;">
                            <i class="fa-solid fa-key ms-1" style="color:var(--fz-pink);"></i> كلمة المرور الحالية
                        </label>
                        <div class="input-group">
                            <input type="password" name="current_password" id="currentPwd"
                                   class="form-control fz-admin-input @error('current_password') is-invalid @enderror"
                                   placeholder="••••••••">
                            <button class="btn btn-outline-secondary fz-pwd-toggle" type="button" data-target="currentPwd">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                            @error('current_password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- New Password --}}
                    <div>
                        <label class="form-label fw-semibold" style="color:#553347;">
                            <i class="fa-solid fa-lock-open ms-1" style="color:var(--fz-pink);"></i> كلمة المرور الجديدة
                        </label>
                        <div class="input-group">
                            <input type="password" name="new_password" id="newPwd"
                                   class="form-control fz-admin-input @error('new_password') is-invalid @enderror"
                                   placeholder="8 أحرف على الأقل">
                            <button class="btn btn-outline-secondary fz-pwd-toggle" type="button" data-target="newPwd">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                            @error('new_password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Confirm New Password --}}
                    <div>
                        <label class="form-label fw-semibold" style="color:#553347;">
                            <i class="fa-solid fa-shield-halved ms-1" style="color:var(--fz-pink);"></i> تأكيد كلمة المرور الجديدة
                        </label>
                        <div class="input-group">
                            <input type="password" name="new_password_confirmation" id="confirmPwd"
                                   class="form-control fz-admin-input"
                                   placeholder="أعد الكتابة للتأكيد">
                            <button class="btn btn-outline-secondary fz-pwd-toggle" type="button" data-target="confirmPwd">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="mt-1">
                        <button type="submit" class="hero-btn w-100 justify-content-center">
                            <i class="fa-solid fa-rotate-right"></i>
                            <span>تحديث كلمة المرور</span>
                        </button>
                    </div>

                </div>
            </form>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
// Toggle password visibility
document.querySelectorAll('.fz-pwd-toggle').forEach(btn => {
    btn.addEventListener('click', function () {
        const input = document.getElementById(this.dataset.target);
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
});
</script>
@endpush

