<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController
{
    public function index()
    {
        $categories = Category::withCount('products')
            ->where('is_active', true)
            ->latest()
            ->get();

        $products = Product::with('category')
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('categories', 'products'));
    }
}
