@extends('layouts.admin')

@section('title', 'إدارة التصنيفات - FZ Accessories')
@section('page_title', 'إدارة التصنيفات')

@section('content')
<div class="checkout-card">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <h5 class="mb-0 font-weight-bold" style="color: #2b1724;">
            <i class="fa-solid fa-folder-tree text-pink ms-2"></i> قائمة التصنيفات ({{ $categories->count() }})
        </h5>
        <a href="{{ route('admin.categories.create') }}" class="btn hero-btn rounded-pill px-4">
            <i class="fa-solid fa-plus ms-1"></i> إضافة تصنيف جديد
        </a>
    </div>

    @if($categories->isEmpty())
        <div class="text-center py-5 text-muted">
            <p>لا توجد أي تصنيفات حالياً</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="fz-admin-table">
                <thead>
                    <tr>
                        <th>الأيقونة</th>
                        <th>اسم التصنيف</th>
                        <th>الرابط (Slug)</th>
                        <th>عدد المنتجات</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td style="width: 70px;">
                                <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 44px; height: 44px; background: var(--fz-pink-light); color: var(--fz-pink);">
                                    <i class="fa-solid {{ $category->icon ?? 'fa-gem' }}"></i>
                                </div>
                            </td>
                            <td>
                                <strong class="text-dark">{{ $category->name }}</strong>
                            </td>
                            <td>
                                <code class="text-muted" dir="ltr">{{ $category->slug }}</code>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill font-weight-bold">
                                    {{ $category->products_count }} منتجات
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="fz-icon-btn" title="تعديل" style="width: 36px; height: 36px;">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا التصنيف؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="fz-icon-btn text-danger" title="حذف" style="width: 36px; height: 36px;">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
