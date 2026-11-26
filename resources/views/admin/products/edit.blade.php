@extends('layouts.admin')

@section('title', 'تعديل المنتج - FZ Accessories')
@section('page_title', 'تعديل المنتج: ' . $product->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="checkout-card">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <h5 class="mb-0 font-weight-bold" style="color: #2b1724;">
                    <i class="fa-solid fa-pen-to-square text-pink ms-2"></i> تعديل بيانات المنتج
                </h5>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-right ms-1"></i> العودة للمنتجات
                </a>
            </div>

            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label font-weight-bold">اسم المنتج <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control fz-form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label font-weight-bold">التصنيف <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select fz-form-control @error('category_id') is-invalid @enderror" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label font-weight-bold">السعر الحالي (درهم) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="price" class="form-control fz-form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" required>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label font-weight-bold">السعر القديم</label>
                        <input type="number" step="0.01" name="old_price" class="form-control fz-form-control @error('old_price') is-invalid @enderror" value="{{ old('old_price', $product->old_price) }}">
                        @error('old_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label font-weight-bold">الكمية المتوفرة بالمخزون <span class="text-danger">*</span></label>
                        <input type="number" name="stock" class="form-control fz-form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock) }}" required>
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3 align-items-center">
                    <div class="col-md-3 text-center">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="max-height: 100px; border-radius: 12px; background: #fff5f7; border: 1px solid var(--fz-pink-border); padding: 4px;">
                        <small class="text-muted d-block mt-1">الصورة الحالية</small>
                    </div>
                    <div class="col-md-9">
                        <label class="form-label font-weight-bold">تغيير صورة المنتج</label>
                        <input type="file" name="image" class="form-control fz-form-control @error('image') is-invalid @enderror" accept="image/*">
                        <small class="text-muted">اتركيها فارغة إذا كنتِ لا ترغبين في تغيير الصورة</small>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label font-weight-bold">وصف المنتج</label>
                    <textarea name="description" rows="4" class="form-control fz-form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-check form-switch p-3 bg-light rounded-3 border">
                            <input class="form-check-input ms-0 me-3" type="checkbox" name="is_active" id="isActiveSwitch" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label font-weight-bold" for="isActiveSwitch">
                                تفعيل المنتج (يظهر في المتجر)
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch p-3 bg-light rounded-3 border">
                            <input class="form-check-input ms-0 me-3" type="checkbox" name="is_featured" id="isFeaturedSwitch" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label font-weight-bold" for="isFeaturedSwitch">
                                تمييز المنتج (يظهر في المنتجات المميزة)
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill px-4">إلغاء</a>
                    <button type="submit" class="btn hero-btn rounded-pill px-5">
                        <span>حفظ التعديلات</span>
                        <i class="fa-solid fa-check ms-1"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
