<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ], [
            'name.required' => 'يرجى إدخال اسم المنتج',
            'category_id.required' => 'يرجى اختيار التصنيف',
            'category_id.exists' => 'التصنيف المختار غير صالح',
            'price.required' => 'يرجى إدخال سعر المنتج',
            'price.numeric' => 'السعر يجب أن يكون رقماً',
            'image.image' => 'الملف يجب أن يكون صورة',
            'image.mimes' => 'صيغ الصور المسموحة: jpeg, png, jpg, webp, svg',
            'image.max' => 'أقصى حجم للصورة هو 4 ميجابايت',
        ]);

        $data = $request->except(['image', 'images']);
        $data['slug'] = Str::slug($request->name, '-', null) ?: 'product-' . time();
        $data['is_active'] = $request->has('is_active');
        $data['is_featured'] = $request->has('is_featured');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'تمت إضافة المنتج بنجاح ✨');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ], [
            'name.required' => 'يرجى إدخال اسم المنتج',
            'category_id.required' => 'يرجى اختيار التصنيف',
            'price.required' => 'يرجى إدخال سعر المنتج',
            'image.image' => 'الملف يجب أن يكون صورة',
            'image.mimes' => 'صيغ الصور المسموحة: jpeg, png, jpg, webp, svg',
        ]);

        $data = $request->except(['image', 'images']);
        $data['is_active'] = $request->has('is_active');
        $data['is_featured'] = $request->has('is_featured');

        if ($request->hasFile('image')) {
            // Delete old custom upload if exists
            if ($product->image && !str_starts_with($product->image, '/images/') && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'تم تحديث بيانات المنتج بنجاح ✨');
    }

    public function destroy(Product $product)
    {
        if ($product->image && !str_starts_with($product->image, '/images/') && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'تم حذف المنتج بنجاح');
    }

    public function toggleStatus(Product $product)
    {
        $product->is_active = !$product->is_active;
        $product->save();

        return back()->with('success', 'تم تعديل حالة المنتج بنجاح');
    }
}
