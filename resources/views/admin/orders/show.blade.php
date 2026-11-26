@extends('layouts.admin')

@section('title', 'تفاصيل الطلب ' . $order->order_number . ' - FZ Accessories')
@section('page_title', 'تفاصيل الطلب ' . $order->order_number)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="checkout-card p-4 p-md-5">
            <!-- Header with Order Number and Status Badge (Matching Screenshot) -->
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3 flex-wrap gap-2">
                <div>
                    <h4 class="font-weight-bold mb-1" style="color: #2b1724;">
                        تفاصيل الطلب {{ $order->order_number }}
                    </h4>
                    <small class="text-muted">تاريخ الطلب: {{ $order->created_at->format('Y-m-d H:i') }}</small>
                </div>
                <span class="{{ $order->status_badge_class }} fs-6 px-3 py-1">
                    {{ $order->status }}
                </span>
            </div>

            <!-- Customer Information (Matching Screenshot) -->
            <div class="mb-4">
                <h6 class="font-weight-bold mb-3" style="color: #2b1724;">
                    <i class="fa-solid fa-user text-pink ms-2"></i> معلومات الزبون
                </h6>
                <div class="bg-light p-3 rounded-4 border">
                    <div class="row gy-2">
                        <div class="col-sm-6">
                            <span class="text-muted d-block" style="font-size: 0.85rem;">الاسم:</span>
                            <strong class="text-dark">{{ $order->customer_name }}</strong>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted d-block" style="font-size: 0.85rem;">الهاتف:</span>
                            <strong class="text-dark" dir="ltr">{{ $order->phone }}</strong>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted d-block" style="font-size: 0.85rem;">المدينة:</span>
                            <strong class="text-dark">{{ $order->city }}</strong>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted d-block" style="font-size: 0.85rem;">العنوان بالتفصيل:</span>
                            <span class="text-dark">{{ $order->address }}</span>
                        </div>
                        @if($order->email)
                            <div class="col-sm-6">
                                <span class="text-muted d-block" style="font-size: 0.85rem;">البريد الإلكتروني:</span>
                                <span>{{ $order->email }}</span>
                            </div>
                        @endif
                        @if($order->note)
                            <div class="col-12 mt-2 pt-2 border-top">
                                <span class="text-muted d-block" style="font-size: 0.85rem;">ملاحظات إضافية:</span>
                                <em class="text-secondary">{{ $order->note }}</em>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Requested Products (Matching Screenshot) -->
            <div class="mb-4">
                <h6 class="font-weight-bold mb-3" style="color: #2b1724;">
                    <i class="fa-solid fa-bag-shopping text-pink ms-2"></i> المنتجات المطلوبة
                </h6>
                <div class="border rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="bg-light">
                                <tr class="text-muted" style="font-size: 0.85rem;">
                                    <th>المنتج</th>
                                    <th>السعر الفردي</th>
                                    <th>الكمية</th>
                                    <th>المجموع</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if($item->product_image)
                                                    <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}" style="width: 46px; height: 46px; border-radius: 10px; object-fit: contain; background: #fff5f7; border: 1px solid var(--fz-pink-border);">
                                                @endif
                                                <strong>{{ $item->product_name }}</strong>
                                            </div>
                                        </td>
                                        <td>{{ number_format($item->price, 0) }} درهم</td>
                                        <td><span class="badge bg-light text-dark border px-2">{{ $item->quantity }}</span></td>
                                        <td><strong style="color: var(--fz-pink);">{{ number_format($item->subtotal, 0) }} درهم</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="3" class="text-start font-weight-bold">المجموع الفرعي:</td>
                                    <td class="font-weight-bold">{{ number_format($order->subtotal, 0) }} درهم</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-start font-weight-bold">رسوم التوصيل:</td>
                                    <td class="text-success font-weight-bold">{{ number_format($order->delivery_fee, 0) }} درهم</td>
                                </tr>
                                <tr style="background: var(--fz-pink-light);">
                                    <td colspan="3" class="text-start font-weight-bold fs-5" style="color: #2b1724;">المجموع الكلي:</td>
                                    <td class="font-weight-bold fs-5" style="color: var(--fz-pink);">{{ number_format($order->total, 0) }} درهم</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Update Status Box (Matching Screenshot) -->
            <div class="p-3 rounded-4 mb-4" style="background: #fff5f7; border: 1.5px dashed var(--fz-pink-border);">
                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="row g-2 align-items-center">
                        <div class="col-sm-4">
                            <label class="form-label font-weight-bold mb-0" style="color: #2b1724;">
                                <i class="fa-solid fa-arrows-rotate text-pink ms-1"></i> تغيير حالة الطلب:
                            </label>
                        </div>
                        <div class="col-sm-5">
                            <select name="status" class="form-select fz-form-control">
                                @foreach($statuses as $st)
                                    <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>
                                        {{ $st }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-3">
                            <button type="submit" class="btn hero-btn w-100 py-2 rounded-pill font-weight-bold">
                                حفظ الحالة
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Contact Customer Action Buttons (Matching Screenshot) -->
            <div class="d-flex flex-column flex-sm-row gap-3">
                <a href="{{ $whatsappUrl }}" target="_blank" class="btn btn-success py-3 rounded-pill flex-grow-1 d-inline-flex align-items-center justify-content-center gap-2 font-weight-bold shadow-sm" style="background-color: #25d366; border-color: #25d366;">
                    <i class="fa-brands fa-whatsapp fs-5"></i>
                    <span>تواصل مع الزبون عبر WhatsApp</span>
                </a>

                <a href="tel:{{ $order->phone }}" class="btn btn-outline-dark py-3 rounded-pill px-4 d-inline-flex align-items-center justify-content-center gap-2 font-weight-bold">
                    <i class="fa-solid fa-phone"></i>
                    <span>الاتصال الهاتفي</span>
                </a>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('admin.orders.index') }}" class="text-muted" style="font-size: 0.9rem;">
                    <i class="fa-solid fa-arrow-right ms-1"></i> العودة لقائمة الطلبات
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
