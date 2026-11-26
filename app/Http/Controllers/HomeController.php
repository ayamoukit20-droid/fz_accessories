<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('activeProducts')->get();
        $featuredProducts = Product::where('is_active', true)
            ->with('category')
            ->latest()
            ->take(8)
            ->get();
        $latestProducts = Product::where('is_active', true)
            ->with('category')
            ->latest()
            ->take(12)
            ->get();

        return view('home', compact('categories', 'featuredProducts', 'latestProducts'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}
