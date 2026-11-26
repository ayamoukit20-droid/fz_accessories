<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'new_orders' => Order::whereIn('status', ['جديد', 'قيد المعالجة'])->count(),
            'contacted_orders' => Order::where('status', 'تم التواصل')->count(),
            'confirmed_orders' => Order::where('status', 'مؤكد')->count(),
            'delivered_orders' => Order::where('status', 'تم التسليم')->count(),
            'total_sales' => Order::whereNotIn('status', ['ملغى'])->sum('total'),
            'total_categories' => Category::count(),
        ];

        $recentOrders = Order::with('items')->latest()->take(6)->get();
        $recentProducts = Product::with('category')->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentProducts'));
    }
}
