<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{

    /**
     * عرض المنتجات للأدمن
     */
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->get();

        return view('admin.products.index', compact('products'));
    }



    /**
     * صفحة إضافة جهاز
     */
    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }



    /**
     * حفظ الجهاز الجديد
     */
    public function store(Request $request)
    {

        $data = $request->validate([

            'category_id' => 'required|exists:categories,id',

            'name' => 'required|string|max:255',

            'brand' => 'nullable|string|max:255',

            'model' => 'nullable|string|max:255',

            'short_description' => 'nullable|string',

            'description' => 'nullable|string',

            'price' => 'nullable|numeric',

            'main_image' => 'nullable|image|max:2048',

        ]);



        /*
        حفظ الصورة
        */

        if ($request->hasFile('main_image')) {

            $data['main_image'] =
                $request->file('main_image')
                ->store('products', 'public');

        }



        /*
        إنشاء الرابط
        */

        $data['slug'] =
            Str::slug($data['name']);



        Product::create($data);



        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم إضافة الجهاز بنجاح');

    }




    /**
     * صفحة التعديل
     */
    public function edit(Product $product)
    {

        $categories = Category::where('is_active', true)
            ->get();


        return view(
            'admin.products.edit',
            compact('product', 'categories')
        );

    }



    /**
     * تحديث الجهاز
     */
    public function update(Request $request, Product $product)
    {

        $data = $request->validate([

            'category_id' => 'required|exists:categories,id',

            'name' => 'required|string|max:255',

            'brand' => 'nullable|string|max:255',

            'model' => 'nullable|string|max:255',

            'short_description' => 'nullable|string',

            'description' => 'nullable|string',

            'price' => 'nullable|numeric',

            'main_image' => 'nullable|image|max:2048',

        ]);



        if ($request->hasFile('main_image')) {

            $data['main_image'] =
                $request->file('main_image')
                ->store('products', 'public');

        }


        $data['slug'] =
            Str::slug($data['name']);


        $product->update($data);


        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم تعديل الجهاز بنجاح');

    }




    /**
     * حذف الجهاز
     */
    public function destroy(Product $product)
    {

        $product->delete();


        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم حذف الجهاز');

    }

}
