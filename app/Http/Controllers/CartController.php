<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $deliveryFee = $subtotal > 0 ? 20.00 : 0.00;
        $total = $subtotal + $deliveryFee;

        return view('cart.index', compact('cart', 'subtotal', 'deliveryFee', 'total'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = max(1, (int) $request->input('quantity', 1));

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'image' => $product->image_url,
                'quantity' => $quantity,
                'category' => $product->category ? $product->category->name : '',
            ];
        }

        session()->put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تمت إضافة المنتج إلى السلة بنجاح ❤️',
                'cartCount' => array_sum(array_column($cart, 'quantity')),
                'cartTotal' => array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart)),
            ]);
        }

        return redirect()->back()->with('success', 'تمت إضافة "' . $product->name . '" إلى السلة بنجاح ❤️');
    }

    public function update(Request $request, $id)
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $quantity;
            session()->put('cart', $cart);
        }

        if ($request->wantsJson()) {
            $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));
            $deliveryFee = $subtotal > 0 ? 20.00 : 0.00;
            return response()->json([
                'success' => true,
                'message' => 'تم تحديث السلة بنجاح',
                'itemTotal' => isset($cart[$id]) ? $cart[$id]['price'] * $cart[$id]['quantity'] : 0,
                'subtotal' => $subtotal,
                'deliveryFee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee,
                'cartCount' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'تم تحديث كمية المنتج بنجاح');
    }

    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        if ($request->wantsJson()) {
            $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));
            $deliveryFee = $subtotal > 0 ? 20.00 : 0.00;
            return response()->json([
                'success' => true,
                'message' => 'تم حذف المنتج من السلة',
                'subtotal' => $subtotal,
                'deliveryFee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee,
                'cartCount' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'تم حذف المنتج من السلة');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'تم إفراغ السلة بنجاح');
    }
}
