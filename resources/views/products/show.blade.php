@extends('layouts.app')

@section('title', $product->name . ' | Colagen')

@section('content')

<style>

    /* =====================================================
       صفحة تفاصيل المنتج
    ===================================================== */

    .product-details-page {
        max-width: 1450px;

        margin: 65px auto;

        padding: 0 30px;

        direction: rtl;
    }


    /* =====================================================
       البطاقة الرئيسية
    ===================================================== */

    .product-details-card {

        display: grid;

        grid-template-columns: 1.08fr 0.92fr;

        gap: 55px;

        background: #ffffff;

        border: 1px solid #e5edf3;

        border-radius: 24px;

        padding: 35px;

        box-shadow:
            0 12px 35px rgba(0, 0, 0, 0.06);

        overflow: hidden;
    }


    /* =====================================================
       منطقة الصورة
    ===================================================== */

    .product-details-image {

        min-height: 650px;

        display: flex;

        align-items: center;

        justify-content: center;

        background: #f8fafc;

        border-radius: 20px;

        padding: 15px;

        overflow: hidden;

        box-sizing: border-box;
    }


    /* =====================================================
       صورة الجهاز
    ===================================================== */

    .product-details-image img {

        width: 100%;

        height: 620px;

        max-width: 100%;

        max-height: 100%;

        object-fit: contain;

        object-position: center;

        display: block;

        transform: scale(1.08);

        transition:
            transform 0.4s ease;
    }

    .product-details-image:hover img {

        transform: scale(1.13);
    }


    /* =====================================================
       في حال عدم وجود صورة
    ===================================================== */

    .product-details-image-placeholder {

        width: 100%;

        height: 100%;

        min-height: 500px;

        display: flex;

        align-items: center;

        justify-content: center;

        color: #1769aa;

        font-size: 70px;
    }


    /* =====================================================
       معلومات المنتج
    ===================================================== */

    .product-details-content {

        display: flex;

        flex-direction: column;

        justify-content: center;

        text-align: right;

        padding: 10px 0;
    }


    /* =====================================================
       التصنيف
    ===================================================== */

    .product-details-category {

        display: inline-block;

        width: fit-content;

        padding: 8px 17px;

        margin-bottom: 18px;

        border-radius: 30px;

        background: #eaf4fb;

        color: #1769aa;

        font-size: 14px;

        font-weight: bold;
    }


    /* =====================================================
       اسم المنتج
    ===================================================== */

    .product-details-content h1 {

        margin: 0 0 25px;

        color: #1f2933;

        font-size: 40px;

        font-weight: 800;

        line-height: 1.55;
    }


    /* =====================================================
       الشركة والموديل
    ===================================================== */

    .product-details-info {

        display: flex;

        flex-direction: column;

        gap: 12px;

        padding: 20px 0;

        border-top: 1px solid #edf1f4;

        border-bottom: 1px solid #edf1f4;
    }

    .product-details-row {

        display: flex;

        align-items: center;

        gap: 10px;

        font-size: 15px;

        line-height: 1.7;
    }

    .product-details-row strong {

        color: #1f2933;
    }

    .product-details-row span {

        color: #667085;
    }


    /* =====================================================
       السعر
    ===================================================== */

    .product-details-price {

        display: flex;

        align-items: center;

        gap: 8px;

        margin-top: 22px;

        color: #1769aa;

        font-size: 20px;

        font-weight: 800;
    }

    .product-details-price span {

        color: #1f2933;

        font-size: 15px;
    }

    .product-details-price.request {

        display: inline-flex;

        width: fit-content;

        padding: 9px 16px;

        border-radius: 30px;

        background: #eaf4fb;

        color: #1769aa;

        font-size: 15px;
    }


    /* =====================================================
       الوصف المختصر
    ===================================================== */

    .product-short-description {

        margin: 25px 0 0;

        color: #1769aa;

        font-size: 17px;

        font-weight: bold;

        line-height: 1.9;
    }


    /* =====================================================
       الوصف الكامل
    ===================================================== */

    .product-details-description {

        margin-top: 15px;

        color: #667085;

        font-size: 16px;

        line-height: 2;
    }


    /* =====================================================
       ملاحظة الطلب
    ===================================================== */

    .product-order-note {

        display: flex;

        align-items: center;

        gap: 8px;

        margin-top: 25px;

        color: #1769aa;

        font-size: 14px;

        font-weight: bold;
    }


    /* =====================================================
       الأزرار
    ===================================================== */

    .product-details-buttons {

        display: flex;

        align-items: center;

        gap: 12px;

        margin-top: 25px;

        flex-wrap: wrap;
    }


    .product-order-button {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 8px;

        min-width: 190px;

        padding: 14px 24px;

        border: 0;

        border-radius: 10px;

        background: #1769aa;

        color: #ffffff !important;

        text-decoration: none;

        font-family: inherit;

        font-size: 16px;

        font-weight: 800;

        cursor: pointer;

        box-shadow:
            0 8px 20px rgba(23, 105, 170, 0.18);

        transition:
            background 0.3s ease,
            transform 0.3s ease,
            box-shadow 0.3s ease;
    }

    .product-order-button:hover {

        background: #125587;

        transform: translateY(-2px);

        box-shadow:
            0 12px 25px rgba(23, 105, 170, 0.25);
    }


    .product-back-button {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 8px;

        padding: 13px 24px;

        border-radius: 10px;

        background: #1769aa;

        color: #ffffff !important;

        text-decoration: none;

        font-size: 15px;

        font-weight: bold;

        transition:
            background 0.3s ease,
            transform 0.3s ease,
            box-shadow 0.3s ease;
    }

    .product-back-button:hover {

        background: #125587;

        transform: translateY(-2px);

        box-shadow:
            0 8px 20px rgba(23, 105, 170, 0.20);
    }


    .product-category-button {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        padding: 13px 24px;

        border: 1px solid #d7e5ee;

        border-radius: 10px;

        background: #ffffff;

        color: #1769aa !important;

        text-decoration: none;

        font-size: 15px;

        font-weight: bold;

        transition:
            background 0.3s ease,
            color 0.3s ease,
            transform 0.3s ease;
    }

    .product-category-button:hover {

        background: #eaf4fb;

        transform: translateY(-2px);
    }


    /* =====================================================
       معلومات الخدمة
    ===================================================== */

    .product-service-info {

        margin-top: 25px;

        padding: 18px;

        border-radius: 14px;

        background: #f8fafc;

        border: 1px solid #e5edf3;

        display: flex;

        flex-direction: column;

        gap: 11px;
    }

    .service-item {

        display: flex;

        align-items: center;

        gap: 10px;

        color: #667085;

        font-size: 14px;

        line-height: 1.8;
    }

    .service-item:first-child {

        color: #1769aa;
    }


    /* =====================================================
       Tablet
    ===================================================== */

    @media (max-width: 1100px) {

        .product-details-page {

            margin: 50px auto;

            padding: 0 25px;
        }

        .product-details-card {

            grid-template-columns: 1fr;

            gap: 35px;

            padding: 30px;
        }

        .product-details-image {

            min-height: 560px;
        }

        .product-details-image img {

            height: 530px;
        }

        .product-details-content h1 {

            font-size: 34px;
        }
    }


    /* =====================================================
       Mobile
    ===================================================== */

    @media (max-width: 600px) {

        .product-details-page {

            margin: 35px auto;

            padding: 0 15px;
        }

        .product-details-card {

            gap: 25px;

            padding: 18px;

            border-radius: 18px;
        }

        .product-details-image {

            min-height: 430px;

            padding: 8px;
        }

        .product-details-image img {

            height: 410px;

            transform: scale(1.05);
        }

        .product-details-content h1 {

            font-size: 27px;

            line-height: 1.6;
        }

        .product-short-description {

            font-size: 16px;
        }

        .product-details-description {

            font-size: 15px;
        }

        .product-details-buttons {

            flex-direction: column;

            align-items: stretch;
        }

        .product-order-button,
        .product-back-button,
        .product-category-button {

            width: 100%;

            box-sizing: border-box;
        }
    }

</style>


<section class="product-details-page">

    <div class="product-details-card">


        {{-- =================================================
             صورة المنتج
        ================================================== --}}

        <div class="product-details-image">

            @if ($product->main_image)

                <img
                    src="{{ str_starts_with($product->main_image, 'products/')
                        ? asset('storage/' . $product->main_image)
                        : asset($product->main_image) }}"
                    alt="{{ $product->name }}"
                >

            @else

                <div class="product-details-image-placeholder">
                    +
                </div>

            @endif

        </div>


        {{-- =================================================
             معلومات المنتج
        ================================================== --}}

        <div class="product-details-content">


            <span class="product-details-category">

                {{ $product->category->name }}

            </span>


            <h1>

                {{ $product->name }}

            </h1>


            <div class="product-details-info">

                @if ($product->brand)

                    <div class="product-details-row">

                        <strong>
                            الشركة:
                        </strong>

                        <span>
                            {{ $product->brand }}
                        </span>

                    </div>

                @endif


                @if ($product->model)

                    <div class="product-details-row">

                        <strong>
                            الموديل:
                        </strong>

                        <span>
                            {{ $product->model }}
                        </span>

                    </div>

                @endif

            </div>


            {{-- السعر --}}

            @if ($product->price)

                <div class="product-details-price">

                    <span>
                        السعر:
                    </span>

                    <strong>
                        {{ number_format($product->price, 2) }}
                    </strong>

                </div>

            @else

                <div class="product-details-price request">

                    السعر عند الطلب

                </div>

            @endif


            {{-- الوصف المختصر --}}

            @if ($product->short_description)

                <p class="product-short-description">

                    {{ $product->short_description }}

                </p>

            @endif


            {{-- الوصف الكامل --}}

            @if ($product->description)

                <div class="product-details-description">

                    {{ $product->description }}

                </div>

            @endif


            {{-- ملاحظة الطلب --}}

            <div class="product-order-note">

                📞

                <span>
                    للطلب والاستفسار تواصل مع قسم المبيعات
                </span>

            </div>


            {{-- الأزرار --}}

            <div class="product-details-buttons">

                <button
                    type="button"
                    class="product-order-button"
                    onclick="openSalesModal(@js($product->name))"
                >
                    📞 اطلب هذا الجهاز
                </button>


                <a
                    href="{{ route('products.index') }}"
                    class="product-back-button"
                >
                    ← العودة إلى المنتجات
                </a>


                <a
                    href="{{ route('products.category', $product->category->slug) }}"
                    class="product-category-button"
                >
                    منتجات التصنيف
                </a>

            </div>


            {{-- معلومات الخدمة --}}

            <div class="product-service-info">

                <div class="service-item">

                    🚚

                    <span>
                        التوصيل مجاني إلى كافة المحافظات والمدن السورية.
                    </span>

                </div>


                <div class="service-item">

                    💳

                    <span>
                        الدفع نقدًا أو بالتقسيط.
                    </span>

                </div>


                <div class="service-item">

                    🎁

                    <span>
                        حسم خاص عند طلب أكثر من جهاز.
                    </span>

                </div>

            </div>


        </div>

    </div>

</section>

@endsection