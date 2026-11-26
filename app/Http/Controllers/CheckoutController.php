<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = session()->get('cart', []);

        // Direct buy single product support: /checkout?product_id=1&quantity=1
        if ($request->filled('product_id')) {
            $product = Product::findOrFail($request->input('product_id'));
            $quantity = max(1, (int) $request->input('quantity', 1));
            
            $directItem = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'image' => $product->image_url,
                'quantity' => $quantity,
                'category' => $product->category ? $product->category->name : '',
            ];
            
            $items = [$product->id => $directItem];
            $subtotal = $product->price * $quantity;
            $deliveryFee = 20.00;
            $total = $subtotal + $deliveryFee;
            $isDirect = true;

            return view('checkout.index', compact('items', 'subtotal', 'deliveryFee', 'total', 'isDirect', 'product', 'quantity'));
        }

        if (empty($cart)) {
            return redirect()->route('products.index')->with('info', 'سلة التسوق فارغة، يرجى اختيار المنتجات أولاً');
        }

        $items = $cart;
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $deliveryFee = $subtotal > 0 ? 20.00 : 0.00;
        $total = $subtotal + $deliveryFee;
        $isDirect = false;

        return view('checkout.index', compact('items', 'subtotal', 'deliveryFee', 'total', 'isDirect'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'email' => 'nullable|email|max:255',
            'note' => 'nullable|string|max:1000',
        ], [
            'customer_name.required' => 'يرجى إدخال الاسم الكامل',
            'phone.required' => 'يرجى إدخال رقم الهاتف للتواصل معك',
            'city.required' => 'يرجى اختيار أو إدخال المدينة',
            'address.required' => 'يرجى إدخال العنوان بالتفصيل',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح',
        ]);

        $cart = session()->get('cart', []);
        $items = [];
        $subtotal = 0;

        // Check if direct product submission
        if ($request->filled('direct_product_id')) {
            $product = Product::findOrFail($request->input('direct_product_id'));
            $quantity = max(1, (int) $request->input('direct_quantity', 1));
            
            $items[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image' => $product->image_url,
                'subtotal' => $product->price * $quantity,
            ];
            $subtotal = $product->price * $quantity;
        } else {
            if (empty($cart)) {
                return redirect()->route('products.index')->with('error', 'السلة فارغة!');
            }
            foreach ($cart as $item) {
                $itemSubtotal = $item['price'] * $item['quantity'];
                $subtotal += $itemSubtotal;
                $items[] = [
                    'product_id' => $item['id'] ?? null,
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'image' => $item['image'] ?? null,
                    'subtotal' => $itemSubtotal,
                ];
            }
        }

        $deliveryFee = 20.00;
        $total = $subtotal + $deliveryFee;

        DB::beginTransaction();
        try {
            $order = Order::create([
                'customer_name' => $request->customer_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'city' => $request->city,
                'address' => $request->address,
                'note' => $request->note,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $total,
                'status' => 'جديد',
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'product_image' => $item['image'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            DB::commit();

            // Clear cart if ordered from cart
            if (!$request->filled('direct_product_id')) {
                session()->forget('cart');
            }

            return redirect()->route('order.success', $order->id)->with('order_id', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'حدث خطأ أثناء حفظ الطلب، يرجى المحاولة مرة أخرى: ' . $e->getMessage());
        }
    }

    public function success($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        return view('checkout.success', compact('order'));
    }
}
