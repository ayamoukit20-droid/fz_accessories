@extends('layouts.admin')

@section('title', 'لوحة التحكم الرئيسية - FZ Accessories')
@section('page_title', 'لوحة التحكم والإحصائيات')

@section('content')
<!-- Top Stat Cards (Matching Reference Screenshot) -->
<div class="row g-3 mb-4">
    <!-- Total Products -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">إجمالي المنتجات</div>
                <div class="stat-value">{{ $stats['total_products'] }}</div>
            </div>
            <div class="stat-icon">
                <i class="fa-solid fa-box-open"></i>
            </div>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">إجمالي الطلبات</div>
                <div class="stat-value">{{ $stats['total_orders'] }}</div>
            </div>
            <div class="stat-icon">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
        </div>
    </div>

    <!-- New Orders -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">طلبات جديدة</div>
                <div class="stat-value" style="color: var(--fz-pink);">{{ $stats['new_orders'] }}</div>
            </div>
            <div class="stat-icon" style="background: #fde8ef; color: var(--fz-pink);">
                <i class="fa-solid fa-bell"></i>
            </div>
        </div>
    </div>

    <!-- Total Sales -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">إجمالي المبيعات</div>
                <div class="stat-value" style="color: #10b981; font-size: 1.5rem;">{{ number_format($stats['total_sales'], 0) }} <small style="font-size: 0.9rem;">درهم</small></div>
            </div>
            <div class="stat-icon" style="background: #def7ec; color: #10b981;">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>
    </div>
</div>

<!-- Additional Status Metrics -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="p-3 bg-white rounded-4 border d-flex align-items-center justify-content-between shadow-sm">
            <div>
                <small class="text-muted d-block">طلبات تم التواصل معها</small>
                <strong class="fs-4 text-success">{{ $stats['contacted_orders'] }}</strong>
            </div>
            <span class="status-badge status-contacted">تم التواصل</span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-3 bg-white rounded-4 border d-flex align-items-center justify-content-between shadow-sm">
            <div>
                <small class="text-muted d-block">طلبات مؤكدة</small>
                <strong class="fs-4 text-primary">{{ $stats['confirmed_orders'] }}</strong>
            </div>
            <span class="status-badge status-confirmed">مؤكد</span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-3 bg-white rounded-4 border d-flex align-items-center justify-content-between shadow-sm">
            <div>
                <small class="text-muted d-block">طلبات تم تسليمها</small>
                <strong class="fs-4 text-success">{{ $stats['delivered_orders'] }}</strong>
            </div>
            <span class="status-badge status-delivered">تم التسليم</span>
        </div>
    </div>
</div>

<!-- Recent Orders Section (Matching Reference Screenshot) -->
<div class="checkout-card mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="font-weight-bold mb-0" style="color: #2b1724;">
            <i class="fa-solid fa-heart text-pink ms-2"></i> أحدث الطلبات
        </h5>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm hero-btn rounded-pill px-3">
            عرض كل الطلبات <i class="fa-solid fa-arrow-left me-1"></i>
        </a>
    </div>

    @if($recentOrders->isEmpty())
        <div class="text-center py-4 text-muted">
            <p class="mb-0">لا توجد أي طلبات مسجلة حتى الآن</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="fz-admin-table">
                <thead>
                    <tr>
                        <th>رقم الطلب</th>
                        <th>اسم الزبون</th>
                        <th>التاريخ</th>
                        <th>المجموع</th>
                        <th>الحالة</th>
                        <th class="text-center">التفاصيل</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                        <tr>
                            <td>
                                <strong style="color: #2b1724;">{{ $order->order_number }}</strong>
                            </td>
                            <td>
                                <div>
                                    <strong class="d-block text-dark">{{ $order->customer_name }}</strong>
                                    <small class="text-muted">{{ $order->city }} • {{ $order->phone }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="text-muted">{{ $order->created_at->format('Y-m-d') }}</span>
                            </td>
                            <td>
                                <strong style="color: var(--fz-pink);">{{ number_format($order->total, 0) }} درهم</strong>
                            </td>
                            <td>
                                <span class="{{ $order->status_badge_class }}">{{ $order->status }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="fz-icon-btn d-inline-flex mx-auto" title="عرض التفاصيل">
                                    <i class="fa-regular fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
