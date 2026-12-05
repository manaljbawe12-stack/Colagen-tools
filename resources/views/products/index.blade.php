@extends('layouts.app')

@section('title', 'منتجات Colagen')

@section('content')

<style>

    /* =====================================================
       صفحة المنتجات
    ===================================================== */

    .products-section {
        max-width: 1400px;
        margin: 70px auto;
        padding: 0 30px;
        direction: rtl;
    }


    /* =====================================================
       عنوان الصفحة
    ===================================================== */

    .products-header {
        text-align: center;
        margin-bottom: 45px;
    }

    .products-badge {
        display: inline-block;

        padding: 8px 18px;

        border-radius: 30px;

        background: #eaf4fb;
        color: #1769aa;

        font-size: 14px;
        font-weight: bold;

        margin-bottom: 15px;
    }

    .products-header h1 {
        margin: 0 0 15px;

        color: #1f2933;

        font-size: 42px;
        font-weight: 800;

        line-height: 1.4;
    }

    .products-header p {
        margin: 0;

        color: #667085;

        font-size: 17px;
        line-height: 1.8;
    }


    /* =====================================================
       معلومات النتائج
    ===================================================== */

    .products-results-info {
        display: flex;

        align-items: center;
        justify-content: center;

        flex-wrap: wrap;

        gap: 7px;

        margin: -20px 0 25px;

        color: #667085;

        font-size: 15px;

        line-height: 1.8;

        text-align: center;
    }

    .products-results-info strong {
        color: #1769aa;
    }

    .products-results-info .results-count {
        color: #1f2933;
        font-weight: bold;
    }


    /* =====================================================
       البحث والفلترة
    ===================================================== */

    .products-filters {
        margin-bottom: 45px;
    }

    .products-search-form {
        display: flex;

        align-items: center;

        gap: 15px;

        padding: 18px;

        background: #ffffff;

        border: 1px solid #e5edf3;

        border-radius: 16px;

        box-shadow:
            0 8px 25px rgba(0, 0, 0, 0.04);
    }

    .search-box {
        flex: 1;

        display: flex;

        align-items: center;

        gap: 10px;
    }

    .search-box input {
        flex: 1;

        min-width: 0;

        padding: 13px 16px;

        border: 1px solid #dbe5ec;

        border-radius: 10px;

        outline: none;

        background: #f8fafc;

        color: #1f2933;

        font-family: inherit;

        font-size: 14px;

        transition:
            border-color 0.25s ease,
            box-shadow 0.25s ease,
            background 0.25s ease;
    }

    .search-box input:focus {
        background: #ffffff;

        border-color: #1769aa;

        box-shadow:
            0 0 0 3px rgba(23, 105, 170, 0.10);
    }

    .search-box button {
        padding: 13px 20px;

        border: 0;

        border-radius: 10px;

        background: #1769aa;

        color: #ffffff;

        font-family: inherit;

        font-size: 14px;

        font-weight: bold;

        cursor: pointer;

        white-space: nowrap;

        transition:
            background 0.25s ease,
            transform 0.25s ease;
    }

    .search-box button:hover {
        background: #125587;

        transform: translateY(-1px);
    }

    .category-filter {
        min-width: 240px;
    }

    .category-filter select {
        width: 100%;

        padding: 13px 15px;

        border: 1px solid #dbe5ec;

        border-radius: 10px;

        outline: none;

        background: #f8fafc;

        color: #1f2933;

        font-family: inherit;

        font-size: 14px;

        cursor: pointer;
    }

    .clear-filters {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        padding: 12px 16px;

        border: 1px solid #d7e5ee;

        border-radius: 10px;

        background: #ffffff;

        color: #1769aa !important;

        font-size: 14px;

        font-weight: bold;

        white-space: nowrap;

        text-decoration: none;

        transition:
            background 0.25s ease,
            transform 0.25s ease;
    }

    .clear-filters:hover {
        background: #eaf4fb;

        transform: translateY(-1px);
    }


    /* =====================================================
       شبكة المنتجات
    ===================================================== */

    .products-grid {
        display: grid;

        grid-template-columns: repeat(3, 1fr);

        gap: 30px;

        align-items: stretch;
    }


    /* =====================================================
       بطاقة المنتج
    ===================================================== */

    .product-card {
        background: #ffffff;

        border: 1px solid #e5edf3;

        border-radius: 22px;

        overflow: hidden;

        box-shadow:
            0 8px 25px rgba(0, 0, 0, 0.05);

        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease,
            border-color 0.3s ease;

        display: flex;

        flex-direction: column;

        min-width: 0;
    }

    .product-card:hover {
        transform: translateY(-7px);

        border-color: #cfe4f2;

        box-shadow:
            0 18px 40px rgba(23, 105, 170, 0.12);
    }


    /* =====================================================
       منطقة صورة المنتج
       تم تكبيرها
    ===================================================== */

    .product-image {
        width: 100%;

        height: 400px;

        background: #f8fafc;

        display: flex;

        align-items: center;
        justify-content: center;

        padding: 12px;

        overflow: hidden;

        box-sizing: border-box;
    }


    /* =====================================================
       صورة المنتج
       تكبير واضح بدون تشويه
    ===================================================== */

    /* =====================================================
   حركة صور المنتجات - هادئة وناعمة
===================================================== */

.product-image img {

width: 100%;
height: 100%;

max-width: 100%;
max-height: 100%;

object-fit: contain;
object-position: center;

display: block;

transform: scale(1.08);

transition:
    transform 0.6s ease;
}

.product-card:hover .product-image img {

transform: scale(1.12);

}


    /* =====================================================
       الصورة الاحتياطية
    ===================================================== */

    .product-image-placeholder {
        width: 100%;
        height: 100%;

        display: flex;

        align-items: center;
        justify-content: center;

        color: #1769aa;

        font-size: 55px;

        background: #f8fafc;
    }


    /* =====================================================
       محتوى المنتج
    ===================================================== */

    .product-content {
        padding: 25px 26px 26px;

        text-align: right;

        display: flex;

        flex-direction: column;

        flex: 1;
    }


    .product-category {
        display: inline-block;

        width: fit-content;

        padding: 6px 14px;

        border-radius: 30px;

        background: #eaf4fb;

        color: #1769aa;

        font-size: 13px;

        font-weight: bold;

        margin-bottom: 13px;
    }


    .product-content h2 {
        margin: 0 0 14px;

        color: #1f2933;

        font-size: 21px;

        font-weight: 800;

        line-height: 1.65;
    }


    .product-info {
        margin: 0 0 6px;

        color: #667085;

        font-size: 14px;

        line-height: 1.7;
    }

    .product-info strong {
        color: #1f2933;
    }


    .product-description {
        margin: 15px 0 22px;

        color: #667085;

        font-size: 14px;

        line-height: 1.9;

        flex: 1;
    }


    /* =====================================================
       زر التفاصيل
    ===================================================== */

    .product-button {
        display: block;

        width: 100%;

        box-sizing: border-box;

        padding: 13px 18px;

        border-radius: 10px;

        background: #1769aa;

        color: #ffffff !important;

        text-decoration: none;

        text-align: center;

        font-size: 15px;

        font-weight: bold;

        transition:
            background 0.3s ease,
            transform 0.3s ease,
            box-shadow 0.3s ease;
    }

    .product-button:hover {
        background: #125587;

        transform: translateY(-2px);

        box-shadow:
            0 7px 18px rgba(23, 105, 170, 0.20);
    }


    /* =====================================================
       لا توجد نتائج
    ===================================================== */

    .no-products {
        padding: 65px 25px;

        text-align: center;

        background: #ffffff;

        border: 1px solid #e5edf3;

        border-radius: 20px;

        box-shadow:
            0 8px 25px rgba(0, 0, 0, 0.04);
    }

    .no-products-icon {
        margin-bottom: 12px;

        font-size: 45px;
    }

    .no-products h2 {
        margin: 0 0 10px;

        color: #1f2933;

        font-size: 24px;
    }

    .no-products p {
        margin: 0 0 22px;

        color: #667085;

        font-size: 15px;

        line-height: 1.8;
    }

    .no-products-button {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        padding: 12px 22px;

        border-radius: 10px;

        background: #1769aa;

        color: #ffffff !important;

        text-decoration: none;

        font-size: 14px;

        font-weight: bold;
    }


    /* =====================================================
       Tablet
    ===================================================== */

    @media (max-width: 1100px) {

        .products-section {
            padding: 0 25px;
        }

        .products-grid {
            grid-template-columns: repeat(2, 1fr);

            gap: 25px;
        }

        .product-image {
            height: 390px;
        }
    }


    /* =====================================================
       Tablet صغير
    ===================================================== */

    @media (max-width: 900px) {

        .products-search-form {
            flex-direction: column;

            align-items: stretch;
        }

        .search-box {
            width: 100%;
        }

        .category-filter {
            width: 100%;

            min-width: 0;
        }

        .clear-filters {
            width: 100%;

            box-sizing: border-box;
        }
    }


    /* =====================================================
       Mobile
    ===================================================== */

    @media (max-width: 700px) {

        .products-section {
            margin: 50px auto;

            padding: 0 18px;
        }

        .products-header {
            margin-bottom: 35px;
        }

        .products-header h1 {
            font-size: 31px;
        }

        .products-header p {
            font-size: 15px;
        }

        .products-grid {
            grid-template-columns: 1fr;

            gap: 22px;
        }

        .product-image {
            height: 380px;

            padding: 10px;
        }

        .product-image img {
            transform: scale(1.08);
        }

        .product-card:hover .product-image img {
            transform: scale(1.10);
        }

        .product-content {
            padding: 23px;
        }

        .product-content h2 {
            font-size: 20px;
        }

        .products-results-info {
            margin: -15px 0 20px;

            font-size: 14px;
        }
    }


    /* =====================================================
       شاشات صغيرة جدًا
    ===================================================== */

    @media (max-width: 420px) {

        .product-image {
            height: 340px;
        }

        .products-header h1 {
            font-size: 27px;
        }
    }

</style>


<section class="products-section">


    {{-- =====================================
         عنوان الصفحة
    ====================================== --}}

    <div class="products-header">

        <span class="products-badge">
            منتجاتنا
        </span>

        <h1>
            منتجات Colagen
        </h1>

        <p>
            اكتشف أحدث الأجهزة والتقنيات الطبية والتجميلية لدينا
        </p>

    </div>


    {{-- =====================================
         معلومات النتائج
    ====================================== --}}

    @if (($search ?? '') || ($categorySlug ?? ''))

        <div class="products-results-info">

            @if ($search)

                <span>
                    نتائج البحث عن:
                </span>

                <strong>
                    "{{ $search }}"
                </strong>

            @endif


            @if ($categorySlug)

                @php
                    $selectedCategory =
                        ($categories ?? collect())->firstWhere('slug', $categorySlug);
                @endphp

                @if ($selectedCategory)

                    <span>
                        ضمن تصنيف:
                    </span>

                    <strong>
                        {{ $selectedCategory->name }}
                    </strong>

                @endif

            @endif


            <span class="results-count">
                — {{ $products->count() }} منتجات
            </span>

        </div>

    @endif


    {{-- =====================================
         البحث والفلترة
    ====================================== --}}

    <div class="products-filters">

        <form
            action="{{ route('products.index') }}"
            method="GET"
            class="products-search-form"
        >

            <div class="search-box">

                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="ابحث باسم الجهاز أو الشركة أو الموديل..."
                >

                <button type="submit">
                    🔍 بحث
                </button>

            </div>


            <div class="category-filter">

                <select name="category">

                    <option value="">
                        جميع التصنيفات
                    </option>

                    @foreach (($categories ?? collect()) as $category)

                        <option
                            value="{{ $category->slug }}"
                            @selected(($categorySlug ?? '') === $category->slug)
                        >
                            {{ $category->name }}
                            ({{ $category->products_count }})
                        </option>

                    @endforeach

                </select>

            </div>


            @if (($search ?? '') || ($categorySlug ?? ''))

                <a
                    href="{{ route('products.index') }}"
                    class="clear-filters"
                >
                    ✕ مسح الفلاتر
                </a>

            @endif

        </form>

    </div>


    {{-- =====================================
         المنتجات
    ====================================== --}}

    @if ($products->count())

        <div class="products-grid">

            @foreach ($products as $product)

                <article class="product-card">


                    {{-- صورة المنتج --}}

                    <div class="product-image">

                        @if ($product->main_image)

                            <img
                                src="{{ str_starts_with($product->main_image, 'products/')
                                    ? asset('storage/' . $product->main_image)
                                    : asset($product->main_image) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                            >

                        @else

                            <div class="product-image-placeholder">
                                +
                            </div>

                        @endif

                    </div>


                    {{-- معلومات المنتج --}}

                    <div class="product-content">

                        <span class="product-category">
                            {{ $product->category->name }}
                        </span>


                        <h2>
                            {{ $product->name }}
                        </h2>


                        @if ($product->brand)

                            <p class="product-info">

                                <strong>
                                    الشركة:
                                </strong>

                                {{ $product->brand }}

                            </p>

                        @endif


                        @if ($product->model)

                            <p class="product-info">

                                <strong>
                                    الموديل:
                                </strong>

                                {{ $product->model }}

                            </p>

                        @endif


                        @if ($product->short_description)

                            <p class="product-description">
                                {{ $product->short_description }}
                            </p>

                        @endif


                        <a
                            href="{{ route('products.show', $product->slug) }}"
                            class="product-button"
                        >
                            عرض التفاصيل
                        </a>

                    </div>

                </article>

            @endforeach

        </div>

    @else

        <div class="no-products">

            <div class="no-products-icon">
                🔍
            </div>

            <h2>
                لا توجد نتائج مطابقة
            </h2>

            <p>
                لم نجد منتجات تطابق البحث أو التصنيف المحدد.
            </p>

            <a
                href="{{ route('products.index') }}"
                class="no-products-button"
            >
                عرض جميع المنتجات
            </a>

        </div>

    @endif


</section>

@endsection


