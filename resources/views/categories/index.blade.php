@extends('layouts.app')

@section('title', 'التصنيفات | Colagen')

@section('content')

<style>
    /* =====================================================
       صفحة التصنيفات
    ===================================================== */

    .categories-page {
        padding: 65px 20px 90px;
        background: #f8fbfe;
        min-height: 600px;
    }

    .categories-page-container {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
    }


    /* =====================================================
       عنوان الصفحة
    ===================================================== */

    .categories-page-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .categories-page-header span {
        display: inline-block;
        padding: 8px 22px;
        margin-bottom: 16px;

        background: #eaf4fb;
        color: #1769aa;

        border-radius: 30px;

        font-size: 15px;
        font-weight: 800;
        letter-spacing: 0.5px;
    }

    .categories-page-header h1 {
        margin: 0 0 14px;

        color: #1f2933;

        font-size: 40px;
        line-height: 1.3;
        font-weight: 900;
    }

    .categories-page-header p {
        margin: 0 auto;

        max-width: 700px;

        color: #52606d;

        font-size: 17px;
        line-height: 1.8;
    }


    /* =====================================================
       شبكة التصنيفات
    ===================================================== */

    .categories-grid {
        display: grid;

        grid-template-columns: repeat(4, minmax(0, 1fr));

        gap: 26px;
    }


    /* =====================================================
       بطاقة التصنيف
    ===================================================== */

    .category-card {
        position: relative;

        display: flex;
        flex-direction: column;
        align-items: center;

        min-height: 280px;

        padding: 32px 24px 28px;

        background: #ffffff;

        border: 1px solid #e1edf5;
        border-radius: 22px;

        text-align: center;
        text-decoration: none;

        box-shadow: 0 8px 25px rgba(23, 105, 170, 0.07);

        overflow: hidden;

        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease,
            border-color 0.3s ease;
    }

    .category-card::before {
        content: "";

        position: absolute;

        top: 0;
        right: 0;
        left: 0;

        height: 4px;

        background: #1769aa;

        transform: scaleX(0);

        transform-origin: center;

        transition: transform 0.3s ease;
    }

    .category-card:hover {
        transform: translateY(-8px);

        border-color: #b9d9ec;

        box-shadow: 0 18px 40px rgba(23, 105, 170, 0.14);
    }

    .category-card:hover::before {
        transform: scaleX(1);
    }


    /* =====================================================
       أيقونة التصنيف
    ===================================================== */

    .category-icon {
        width: 82px;
        height: 82px;

        margin-bottom: 21px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #eaf4fb;

        border: 1px solid #d5eaf7;
        border-radius: 50%;

        color: #1769aa;

        font-size: 36px;

        box-shadow: 0 6px 18px rgba(23, 105, 170, 0.08);

        transition:
            transform 0.3s ease,
            background 0.3s ease;
    }

    .category-card:hover .category-icon {
        transform: scale(1.08);

        background: #dff1fc;
    }


    /* =====================================================
       اسم التصنيف
    ===================================================== */

    .category-card h2 {
        margin: 0 0 11px;

        color: #1f2933;

        font-size: 21px;
        line-height: 1.5;
        font-weight: 900;
    }


    /* =====================================================
       وصف التصنيف
    ===================================================== */

    .category-card p {
        flex: 1;

        width: 100%;

        margin: 0 0 18px;

        color: #52606d;

        font-size: 14px;
        line-height: 1.9;
    }


    /* =====================================================
       عدد المنتجات
    ===================================================== */

    .category-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        min-width: 120px;

        padding: 8px 16px;

        background: #f1f8fc;

        border-radius: 30px;

        color: #1769aa;

        font-size: 14px;
        font-weight: 900;

        transition:
            background 0.3s ease,
            color 0.3s ease;
    }

    .category-card:hover .category-count {
        background: #1769aa;
        color: #ffffff;
    }


    /* =====================================================
       حالة عدم وجود تصنيفات
    ===================================================== */

    .empty-categories {
        width: 100%;

        padding: 60px 20px;

        background: #ffffff;

        border: 1px solid #e1edf5;
        border-radius: 22px;

        text-align: center;

        color: #52606d;

        font-size: 18px;
        font-weight: 700;

        box-shadow: 0 8px 25px rgba(23, 105, 170, 0.06);
    }


    /* =====================================================
       شاشات متوسطة
    ===================================================== */

    @media (max-width: 1200px) {

        .categories-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

    }


    /* =====================================================
       التابلت
    ===================================================== */

    @media (max-width: 900px) {

        .categories-page {
            padding: 55px 18px 75px;
        }

        .categories-page-header {
            margin-bottom: 40px;
        }

        .categories-page-header h1 {
            font-size: 34px;
        }

        .categories-page-header p {
            font-size: 16px;
        }

        .categories-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .category-card {
            min-height: 270px;
            padding: 28px 20px 25px;
        }

    }


    /* =====================================================
       الهاتف
    ===================================================== */

    @media (max-width: 600px) {

        .categories-page {
            padding: 45px 15px 65px;
        }

        .categories-page-header {
            margin-bottom: 32px;
        }

        .categories-page-header span {
            padding: 7px 18px;
            font-size: 14px;
        }

        .categories-page-header h1 {
            font-size: 30px;
        }

        .categories-page-header p {
            font-size: 15px;
            line-height: 1.8;
        }

        .categories-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .category-card {
            min-height: auto;
            padding: 26px 20px 24px;
            border-radius: 20px;
        }

        .category-icon {
            width: 75px;
            height: 75px;
            margin-bottom: 17px;
            font-size: 33px;
        }

        .category-card h2 {
            font-size: 20px;
        }

        .category-card p {
            font-size: 14px;
            margin-bottom: 16px;
        }

    }


    /* =====================================================
       الهواتف الصغيرة
    ===================================================== */

    @media (max-width: 400px) {

        .categories-page {
            padding-left: 12px;
            padding-right: 12px;
        }

        .categories-page-header h1 {
            font-size: 27px;
        }

        .categories-page-header p {
            font-size: 14px;
        }

        .category-card {
            padding: 23px 17px;
        }

    }


    /* =====================================================
       تقليل الحركة لمن يفضل ذلك
    ===================================================== */

    @media (prefers-reduced-motion: reduce) {

        .category-card,
        .category-icon,
        .category-count,
        .category-card::before {
            transition: none;
        }

        .category-card:hover {
            transform: none;
        }

        .category-card:hover .category-icon {
            transform: none;
        }

    }
</style>

<section class="categories-page">

```
<div class="categories-page-container">


    {{-- =================================================
         عنوان الصفحة
    ================================================= --}}

    <div class="categories-page-header">

        <span>COLAGEN</span>

        <h1>
            التصنيفات
        </h1>

        <p>
            اكتشف مجموعتنا المتنوعة من الأجهزة الطبية والتجميلية
            واختر التصنيف المناسب لاحتياجاتك.
        </p>

    </div>


    {{-- =================================================
         عرض التصنيفات
    ================================================= --}}

    @if($categories->count())

        <div class="categories-grid">

            @foreach($categories as $category)

                @php

                    $icon = match($category->slug) {

                        'medical-imaging'   => '🖥️',
                        'x-ray'             => '☢️',
                        'ct-scan'           => '🌀',
                        'mri'               => '🧲',
                        'ultrasound'        => '📡',

                        'aesthetic-devices' => '✨',
                        'laser-devices'     => '🔆',
                        'medical-supplies'  => '🩺',

                        'cryo-devices'      => '❄️',
                        'cavitation-devices'=> '💠',

                        default             => '✚',

                    };

                @endphp


                <a
                    href="{{ route('products.category', $category->slug) }}"
                    class="category-card"
                >

                    {{-- الأيقونة --}}

                    <div class="category-icon">
                        {{ $icon }}
                    </div>


                    {{-- اسم التصنيف --}}

                    <h2>
                        {{ $category->name }}
                    </h2>


                    {{-- وصف التصنيف --}}

                    @if($category->description)

                        <p>
                            {{ $category->description }}
                        </p>

                    @else

                        <p>
                            استكشف الأجهزة المتوفرة ضمن هذا التصنيف
                        </p>

                    @endif


                    {{-- عدد المنتجات --}}

                    <div class="category-count">

                        {{ $category->products_count }}

                        {{ $category->products_count == 1 ? 'منتج' : 'منتجات' }}

                    </div>

                </a>

            @endforeach

        </div>

    @else

        <div class="empty-categories">

            لا توجد تصنيفات متاحة حاليًا.

        </div>

    @endif

</div>
```

</section>

@endsection
