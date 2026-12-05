<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * عرض جميع المنتجات مع البحث والفلترة
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categorySlug = $request->input('category');

        $categories = Category::where('is_active', true)
            ->withCount([
                'products' => function ($query) {
                    $query->where('is_active', true);
                }
            ])
            ->orderBy('name')
            ->get();

        $query = Product::with('category')
            ->where('is_active', true);

        /*
        |--------------------------------------------------------------------------
        | البحث
        |--------------------------------------------------------------------------
        | يبحث في:
        | - اسم المنتج
        | - الشركة
        | - الموديل
        */
        if ($search) {
            $query->where(function ($q) use ($search) {
        
                $q->where('name', 'like', '%' . $search . '%')
        
                    ->orWhere('brand', 'like', '%' . $search . '%')
        
                    ->orWhere('model', 'like', '%' . $search . '%')
        
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
        
                        $categoryQuery
                            ->where('name', 'like', '%' . $search . '%')
                            ->orWhere('slug', 'like', '%' . $search . '%');
        
                    });
        
            });
        }

        /*
        |--------------------------------------------------------------------------
        | الفلترة حسب التصنيف
        |--------------------------------------------------------------------------
        */
        if ($categorySlug) {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug)
                    ->where('is_active', true);
            });
        }

        $products = $query
            ->latest()
            ->get();

        return view('products.index', compact(
            'products',
            'categories',
            'search',
            'categorySlug'
        ));
    }


     
    /**
     * عرض منتجات تصنيف معين
     */
    public function category($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $products = Product::with('category')
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('products.index', compact('products', 'category'));
    }


    /**
     * عرض تفاصيل منتج
     */
    public function show($slug)
    {
        $product = Product::with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('products.show', compact('product'));
    }
    /**
 * عرض جميع التصنيفات
 */
public function categories()
{
    $categories = Category::where('is_active', true)
        ->withCount([
            'products' => function ($query) {
                $query->where('is_active', true);
            }
        ])
        ->orderBy('name')
        ->get();

    return view('categories.index', compact('categories'));
}
}