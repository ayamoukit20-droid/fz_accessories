@extends('layouts.admin')

@section('title', 'إضافة تصنيف جديد - FZ Accessories')
@section('page_title', 'إضافة تصنيف جديد')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="checkout-card">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <h5 class="mb-0 font-weight-bold" style="color: #2b1724;">
                    <i class="fa-solid fa-folder-plus text-pink ms-2"></i> بيانات التصنيف الجديد
                </h5>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-right ms-1"></i> العودة
                </a>
            </div>

            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label font-weight-bold">اسم التصنيف <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control fz-form-control @error('name') is-invalid @enderror" placeholder="مثال: أساور ذهبية" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label font-weight-bold">رمز الأيقونة (FontAwesome class)</label>
                    <input type="text" name="icon" class="form-control fz-form-control @error('icon') is-invalid @enderror" placeholder="fa-gem" value="{{ old('icon', 'fa-gem') }}">
                    <small class="text-muted">أمثلة: fa-gem, fa-bag-shopping, fa-clock, fa-glasses, fa-ring, fa-wand-magic-sparkles</small>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary rounded-pill px-4">إلغاء</a>
                    <button type="submit" class="btn hero-btn rounded-pill px-5">
                        <span>حفظ التصنيف</span>
                        <i class="fa-solid fa-check ms-1"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
