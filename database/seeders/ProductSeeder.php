<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [

            [
                'category_slug' => 'aesthetic-devices',
                'name' => 'جهاز كرايو إذابة الدهون ونحت الجسم',
                'slug' => 'cryo-fat-freezing-body-sculpting',
                'brand' => 'Colagen Medical',
                'model' => null,
                'short_description' => 'جهاز كرايو مخصص لإذابة الدهون ونحت الجسم.',
                'description' => 'جهاز كرايو للاستخدامات التجميلية ونحت الجسم وإذابة الدهون.',
                'image' => 'image/products/product-01.jpg',
            ],

            [
                'category_slug' => 'aesthetic-devices',
                'name' => 'جهاز كرايو',
                'slug' => 'cryo-device',
                'brand' => 'Colagen Medical',
                'model' => null,
                'short_description' => 'جهاز كرايو للاستخدامات التجميلية.',
                'description' => 'جهاز كرايو مخصص للاستخدامات التجميلية.',
                'image' => 'image/products/product-02.jpg',
            ],

            [
                'category_slug' => 'laser-devices',
                'name' => 'جهاز إزالة الشعر الماتيتانيوم سوبرانو',
                'slug' => 'matitanium-soprano-hair-removal',
                'brand' => 'Colagen Medical',
                'model' => null,
                'short_description' => 'جهاز متقدم لإزالة الشعر بالليزر.',
                'description' => 'جهاز لإزالة الشعر باستخدام تقنية الليزر.',
                'image' => 'image/products/product-03.jpg',
            ],

            [
                'category_slug' => 'aesthetic-devices',
                'name' => 'جهاز ULTRA_C',
                'slug' => 'ultra-c-device',
                'brand' => 'Colagen Medical',
                'model' => null,
                'short_description' => 'جهاز تجميلي متعدد الاستخدامات.',
                'description' => 'جهاز ULTRA_C للاستخدامات التجميلية والعناية بالبشرة.',
                'image' => 'image/products/product-04.jpg',
            ],

            [
                'category_slug' => 'laser-devices',
                'name' => 'جهاز فراكشينال',
                'slug' => 'fractional-device',
                'brand' => 'Colagen Medical',
                'model' => null,
                'short_description' => 'جهاز فراكشينال للاستخدامات التجميلية.',
                'description' => 'جهاز فراكشينال للاستخدامات التجميلية والعناية بالبشرة.',
                'image' => 'image/products/product-05.jpg',
            ],

            [
                'category_slug' => 'laser-devices',
                'name' => 'جهاز بيكو إزالة الوشم والتصبغات والتقشير الكربوني',
                'slug' => 'pico-tattoo-pigmentation-carbon-peeling',
                'brand' => 'Colagen Medical',
                'model' => null,
                'short_description' => 'جهاز بيكو لإزالة الوشم والتصبغات والتقشير الكربوني.',
                'description' => 'جهاز بيكو للاستخدامات التجميلية، بما في ذلك إزالة الوشم والتصبغات والتقشير الكربوني.',
                'image' => 'image/products/product-06.jpg',
            ],

            [
                'category_slug' => 'aesthetic-devices',
                'name' => 'جهاز كافيتيشن إذابة الدهون',
                'slug' => 'cavitation-fat-dissolving',
                'brand' => 'Colagen Medical',
                'model' => null,
                'short_description' => 'جهاز كافيتيشن لإذابة الدهون.',
                'description' => 'جهاز كافيتيشن مخصص للاستخدامات التجميلية ونحت الجسم.',
                'image' => 'image/products/product-07.jpg',
            ],

            [
                'category_slug' => 'aesthetic-devices',
                'name' => 'جهاز هايدروفيشيل تنظيف البشرة 14 وظيفة مرفق بكاميرا',
                'slug' => 'hydrafacial-14-functions-camera',
                'brand' => 'Colagen Medical',
                'model' => null,
                'short_description' => 'جهاز هايدروفيشيل لتنظيف البشرة مع 14 وظيفة وكاميرا.',
                'description' => 'جهاز هايدروفيشيل متعدد الوظائف لتنظيف البشرة والعناية بها، ومرفق بكاميرا.',
                'image' => 'image/products/product-08.jpg',
            ],

            [
                'category_slug' => 'laser-devices',
                'name' => 'جهاز إزالة الشعر ساينشور',
                'slug' => 'cynosure-hair-removal',
                'brand' => 'Colagen Medical',
                'model' => null,
                'short_description' => 'جهاز لإزالة الشعر بالليزر.',
                'description' => 'جهاز ساينشور لإزالة الشعر باستخدام تقنية الليزر.',
                'image' => 'image/products/product-09.jpg',
            ],

            [
                'category_slug' => 'laser-devices',
                'name' => 'جهاز دايود بورتبل لإزالة الشعر',
                'slug' => 'portable-diode-hair-removal',
                'brand' => 'Colagen Medical',
                'model' => null,
                'short_description' => 'جهاز دايود بورتبل لإزالة الشعر.',
                'description' => 'جهاز دايود محمول مخصص لإزالة الشعر.',
                'image' => 'image/products/product-10.jpg',
            ],

        ];

        foreach ($products as $product) {

            $category = Category::where(
                'slug',
                $product['category_slug']
            )->first();

            if (!$category) {
                continue;
            }

            Product::updateOrCreate(
                [
                    'slug' => $product['slug'],
                ],
                [
                    'category_id' => $category->id,
                    'name' => $product['name'],
                    'brand' => $product['brand'],
                    'model' => $product['model'],
                    'short_description' => $product['short_description'],
                    'description' => $product['description'],

                    // السعر غير موجود حالياً
                    'price' => null,

                    // مسار صورة المنتج
                    'main_image' => $product['image'],

                    'is_active' => true,
                ]
            );
        }
    }
}
