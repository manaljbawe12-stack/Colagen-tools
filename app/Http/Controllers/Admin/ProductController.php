<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * عرض جميع المنتجات في لوحة التحكم
     */
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->get();

        return view('admin.products.index', compact('products'));
    }


    /**
     * صفحة إضافة منتج جديد
     */
    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }


    /**
     * حفظ المنتج
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'category_id' => 'required|exists:categories,id',

            'name' => 'required|string|max:255',

            'brand' => 'nullable|string|max:255',

            'model' => 'nullable|string|max:255',

            'short_description' => 'nullable|string',

            'description' => 'nullable|string',

            'price' => 'nullable|numeric|min:0',
            'main_image' => 'nullable|image|max:2048',

            'is_active' => 'nullable|boolean',

        ]);


        /*
        |--------------------------------------------------------------------------
        | إنشاء slug
        |--------------------------------------------------------------------------
        */

        $slug = Str::slug($request->name);

        if (Product::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $validated['slug'] = $slug;


        /*
        |--------------------------------------------------------------------------
        | حالة المنتج
        |--------------------------------------------------------------------------
        */

        $validated['is_active'] = $request->has('is_active');


        /*
        |--------------------------------------------------------------------------
        | رفع الصورة
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('main_image')) {

            $validated['main_image'] =
                $request->file('main_image')
                    ->store('products', 'public');
        }


        Product::create($validated);


        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم إضافة الجهاز بنجاح');
    }


    /**
     * صفحة تعديل المنتج
     */
    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'admin.products.edit',
            compact('product', 'categories')
        );
    }


    /**
     * تحديث المنتج
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([

            'category_id' => 'required|exists:categories,id',

            'name' => 'required|string|max:255',

            'brand' => 'nullable|string|max:255',

            'model' => 'nullable|string|max:255',

            'short_description' => 'nullable|string',

            'description' => 'nullable|string',

            'price' => 'nullable|numeric|min:0',       
            'main_image' => 'nullable|image|max:2048',

            'is_active' => 'nullable|boolean',

        ]);


        /*
        |--------------------------------------------------------------------------
        | تحديث slug
        |--------------------------------------------------------------------------
        */

        $slug = Str::slug($request->name);

        $existingProduct = Product::where('slug', $slug)
            ->where('id', '!=', $product->id)
            ->exists();

        if ($existingProduct) {
            $slug .= '-' . time();
        }

        $validated['slug'] = $slug;


        /*
        |--------------------------------------------------------------------------
        | تحديث حالة المنتج
        |--------------------------------------------------------------------------
        */

        $validated['is_active'] = $request->has('is_active');


        /*
        |--------------------------------------------------------------------------
        | رفع صورة جديدة
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('main_image')) {

            $validated['main_image'] =
                $request->file('main_image')
                    ->store('products', 'public');
        }


        $product->update($validated);


        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم تعديل الجهاز بنجاح');
    }


    /**
     * حذف المنتج
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم حذف الجهاز بنجاح');
    }
}