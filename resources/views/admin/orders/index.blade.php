@extends('layouts.admin')

@section('title', 'إدارة الطلبات - FZ Accessories')
@section('page_title', 'إدارة الطلبات')

@section('content')
<div class="checkout-card">
    <!-- Header with Filters & Search -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm rounded-pill px-3 {{ !request('status') ? 'hero-btn' : 'btn-outline-secondary' }}">
                الكل ({{ \App\Models\Order::count() }})
            </a>
            @foreach($statuses as $st)
                @php
                    $cnt = \App\Models\Order::where('status', $st)->count();
                @endphp
                @if($cnt > 0 || request('status') == $st)
                    <a href="{{ route('admin.orders.index', ['status' => $st]) }}" class="btn btn-sm rounded-pill px-3 {{ request('status') == $st ? 'hero-btn' : 'btn-outline-secondary' }}">
                        {{ $st }} ({{ $cnt }})
                    </a>
                @endif
            @endforeach
        </div>

        <form action="{{ route('admin.orders.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <div class="input-group">
                <input type="text" name="search" class="form-control fz-form-control py-2 ps-4 rounded-pill" placeholder="رقم الطلب أو اسم الزبون أو الهاتف..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-sm hero-btn rounded-pill px-3 position-absolute start-0 top-0 bottom-0 m-1 z-3">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    @if($orders->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="fa-solid fa-cart-shopping fs-1 mb-2 text-pink"></i>
            <p>لم يتم العثور على أي طلبات مطابقة</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="fz-admin-table">
                <thead>
                    <tr>
                        <th>رقم الطلب</th>
                        <th>اسم الزبون</th>
                        <th>الهاتف</th>
                        <th>المدينة</th>
                        <th>المبلغ الكلي</th>
                        <th>التاريخ</th>
                        <th>الحالة</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>
                                <strong style="color: #2b1724;">{{ $order->order_number }}</strong>
                            </td>
                            <td>
                                <strong class="text-dark">{{ $order->customer_name }}</strong>
                            </td>
                            <td>
                                <span dir="ltr">{{ $order->phone }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border px-2 py-1 rounded-pill">{{ $order->city }}</span>
                            </td>
                            <td>
                                <strong style="color: var(--fz-pink);">{{ number_format($order->total, 0) }} درهم</strong>
                            </td>
                            <td>
                                <small class="text-muted">{{ $order->created_at->format('Y-m-d') }}</small>
                            </td>
                            <td>
                                <span class="{{ $order->status_badge_class }}">{{ $order->status }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="fz-icon-btn" title="معاينة وتعديل الطلب" style="width: 36px; height: 36px;">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الطلب نهائياً؟')">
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

        <div class="d-flex justify-content-center mt-4">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
