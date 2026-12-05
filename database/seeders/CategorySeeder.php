<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'أجهزة التصوير الطبي',
                'slug' => 'medical-imaging',
                'description' => 'أجهزة التصوير والتشخيص الطبي المتقدمة.',
                'is_active' => true,
            ],
            [
                'name' => 'أجهزة الأشعة',
                'slug' => 'x-ray',
                'description' => 'أجهزة الأشعة والتصوير الطبي.',
                'is_active' => true,
            ],
            [
                'name' => 'أجهزة الطبقي المحوري',
                'slug' => 'ct-scan',
                'description' => 'أجهزة التصوير الطبقي المحوري.',
                'is_active' => true,
            ],
            [
                'name' => 'أجهزة الرنين المغناطيسي',
                'slug' => 'mri',
                'description' => 'أجهزة وتقنيات الرنين المغناطيسي.',
                'is_active' => true,
            ],
            [
                'name' => 'أجهزة الموجات فوق الصوتية',
                'slug' => 'ultrasound',
                'description' => 'أجهزة السونار والموجات فوق الصوتية.',
                'is_active' => true,
            ],
            [
                'name' => 'أجهزة التجميل',
                'slug' => 'aesthetic-devices',
                'description' => 'أجهزة وتقنيات التجميل والعناية بالبشرة.',
                'is_active' => true,
            ],
            [
                'name' => 'أجهزة الليزر',
                'slug' => 'laser-devices',
                'description' => 'أجهزة الليزر الطبية والتجميلية.',
                'is_active' => true,
            ],
            [
                'name' => 'المستلزمات الطبية',
                'slug' => 'medical-supplies',
                'description' => 'مستلزمات وتجهيزات طبية متنوعة.',
                'is_active' => true,
            ],
            [
                'name' => 'أجهزة الكرايو',
                'slug' => 'cryo-devices',
                'description' => 'أجهزة الكرايو والتبريد والتجميد.',
                'is_active' => true,
            ],
            
            [
                'name' => 'أجهزة الكافيتشن',
                'slug' => 'cavitation-devices',
                'description' => 'أجهزة الكافيتشن وتقنيات نحت الجسم.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
