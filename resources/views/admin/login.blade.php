@extends('layouts.app')

@section('title', 'تسجيل دخول الإدارة - FZ Accessories')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-5 col-lg-4">
        <div class="checkout-card p-4 p-md-5 text-center">
            <!-- Brand Logo with Crown -->
            <div class="mb-4">
                <img src="{{ asset('images/logo/logo.svg') }}" alt="FZ Accessories" height="60" class="mb-2">
                <h4 class="font-weight-bold" style="color: #2b1724;">لوحة تحكم الإدارة</h4>
                <small class="text-muted">الرجاء إدخال بيانات حساب المدير للمتابعة</small>
            </div>

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf

                <div class="mb-3 text-start">
                    <label class="form-label font-weight-bold" style="font-size: 0.9rem;">البريد الإلكتروني</label>
                    <div class="input-group">
                        <input type="email" name="email" class="form-control fz-form-control @error('email') is-invalid @enderror" placeholder="admin@fzaccessories.com" value="{{ old('email', 'admin@fzaccessories.com') }}" required autofocus>
                    </div>
                    @error('email')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4 text-start">
                    <label class="form-label font-weight-bold" style="font-size: 0.9rem;">كلمة المرور</label>
                    <input type="password" name="password" class="form-control fz-form-control @error('password') is-invalid @enderror" placeholder="••••••••" value="password123" required>
                    @error('password')
                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                        <label class="form-check-label text-muted" for="remember" style="font-size: 0.88rem;">
                            تذكرني
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn hero-btn w-100 py-3 rounded-pill justify-content-center">
                    <span>دخول إلى لوحة التحكم</span>
                    <i class="fa-solid fa-arrow-left ms-1"></i>
                </button>
            </form>

            <div class="mt-4 pt-3 border-top text-center">
                <small class="text-muted d-block mb-1">بيانات الدخول الافتراضية للتجربة:</small>
                <code class="d-block p-2 rounded bg-light border" style="font-size: 0.82rem; color: #2b1724;" dir="ltr">
                    admin@fzaccessories.com / password123
                </code>
            </div>
        </div>
    </div>
</div>
@endsection
