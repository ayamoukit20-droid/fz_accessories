<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items.product');

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        $statuses = [
            'جديد',
            'قيد المعالجة',
            'تم التواصل',
            'مؤكد',
            'قيد التجهيز',
            'تم الشحن',
            'تم التسليم',
            'ملغى',
        ];

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order)
    {
        $order->load('items.product');
        $statuses = [
            'جديد',
            'قيد المعالجة',
            'تم التواصل',
            'مؤكد',
            'قيد التجهيز',
            'تم الشحن',
            'تم التسليم',
            'ملغى',
        ];

        // Format phone for whatsapp (remove leading 0 and prepend +212 for Morocco or as is)
        $cleanPhone = preg_replace('/[^0-9]/', '', $order->phone);
        if (str_starts_with($cleanPhone, '0')) {
            $whatsappPhone = '212' . substr($cleanPhone, 1);
        } else {
            $whatsappPhone = $cleanPhone;
        }

        $whatsappMessage = urlencode("مرحباً {$order->customer_name}، معك متجر FZ Accessories بخصوص طلبك رقم {$order->order_number} بمبلغ {$order->total} درهم. هل تودين تأكيد الطلب؟ ❤️");
        $whatsappUrl = "https://wa.me/{$whatsappPhone}?text={$whatsappMessage}";

        return view('admin.orders.show', compact('order', 'statuses', 'whatsappUrl'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $order->status = $request->input('status');
        $order->save();

        return back()->with('success', "تم تحديث حالة الطلب {$order->order_number} إلى '{$order->status}' بنجاح ✨");
    }

    public function destroy(Order $order)
    {
        $order->items()->delete();
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'تم حذف الطلب بنجاح');
    }
}
