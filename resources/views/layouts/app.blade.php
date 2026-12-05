<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Colagen | الأجهزة الطبية والتجميلية')</title>

    <style>

        /* =========================================
           General
        ========================================= */

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            padding: 0;

            font-family:
                Arial,
                "Tahoma",
                sans-serif;

            background: #f7f9fc;
            color: #1f2933;

            direction: rtl;
        }

        a {
            text-decoration: none;
        }

        img {
            max-width: 100%;
        }

        main {
            min-height: 70vh;
        }


        /* =========================================
           Header
        ========================================= */
        .header {
    background: #ffffff;
    border-bottom: 1px solid #e8edf2;

    padding: 25px 20px 18px;

    position: relative;
    z-index: 10;
}

        .header-container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;

            display: flex;
            flex-direction: column;
            align-items: center;

            gap: 14px;
        }


        /* =========================================
           Navigation
        ========================================= */


.navigation {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;

    gap: 35px;

    padding: 16px 0 8px;
}

.navigation a {
    color: #333;

    font-size: 30px;
    font-weight: 600;

    text-decoration: none;

    transition:
        color 0.25s ease,
        transform 0.25s ease;
}

.navigation a:hover {
    color: #1769aa;

    transform: translateY(-1px);
}



        /* =========================================
           COLAGEN LOGO
           الشعار + نبض هادئ ومستمر
        ========================================= */

        .logo {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            width: auto;

            margin: 0;
            padding: 0;

            line-height: 0;

            transform-origin: center center;

            animation:
                colagenHeartbeat 2.8s ease-in-out infinite;

            will-change: transform;
        }

        .logo img {
            display: block;

            width: 1200px;
            max-width: 90%;

            height: auto;

            object-fit: contain;

            margin: 0;
            padding: 0;

            border: 0;
        }


        /* =========================================
           COLAGEN LOGO BANNER
           منطقة شعار إضافية إن وجدت
        ========================================= */

        .logo-banner {
            width: 100%;

            height: 300px;

            background: #ffffff;

            display: flex;

            justify-content: center;
            align-items: center;

            overflow: hidden;

            padding: 0;
            margin: 0;
        }

        .logo-banner img {
            display: block;

            width: 1500px;
            max-width: 94%;

            height: auto;

            object-fit: contain;

            margin: 0;
            padding: 0;
        }


        /* =========================================
           HEARTBEAT ANIMATION
           نبض هادئ مثل دقات القلب
        ========================================= */

        @keyframes colagenHeartbeat {

            0%,
            100% {
                transform: scale(1);
            }

            8% {
                transform: scale(1.035);
            }

            16% {
                transform: scale(1);
            }

            24% {
                transform: scale(1.025);
            }

            32% {
                transform: scale(1);
            }

            55% {
                transform: scale(1);
            }

            75% {
                transform: scale(1);
            }

        }


        /* =========================================
           Tablet Logo
        ========================================= */

        @media (max-width: 992px) {

            .logo-banner {
                height: 270px;
            }

            .logo-banner img {
                width: 1000px;
                max-width: 94%;
            }

            .logo img {
                width: 1000px;
                max-width: 94%;
            }
        }


        /* =========================================
           Mobile Logo
        ========================================= */

        @media (max-width: 768px) {

            .logo-banner {
                height: 210px;
            }

            .logo-banner img {
                width: 800px;
                max-width: 97%;
            }

            .logo {
                width: 100%;

                padding: 3px 0 0;
            }

            .logo img {
                width: 100%;

                max-width: 650px;

                height: auto;
            }
        }


        /* =========================================
           Small Mobile Logo
        ========================================= */

        @media (max-width: 480px) {

            .logo-banner {
                height: 170px;
            }

            .logo-banner img {
                width: 650px;
                max-width: 100%;
            }

            .logo img {
                width: 100%;

                max-width: 720px;

                height: auto;
            }
        }


        /* =========================================
           Header Sales Button
        ========================================= */

        
         .header-sales-button {
          position: absolute;

          top: 30px;
          left: 25px;

          display: inline-flex;

          align-items: center;
          justify-content: center;

          gap: 8px;

          min-width: 155px;

          padding: 13px 20px;

          border: 0;
          border-radius: 11px;

          background: #1769aa;
          color: #ffffff !important;

          font-family: inherit;
 
          font-size: 17px;
          font-weight: 800;

          white-space: nowrap;
        }
  


        /* =========================================
           Hero
        ========================================= */

        .hero {
            background:
                linear-gradient(
                    135deg,
                    #f5faff 0%,
                    #ffffff 100%
                );

            padding: 70px 20px;

            overflow: hidden;
        }

        .hero-container {
            max-width: 1200px;

            margin: 0 auto;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 60px;
        }

        .hero-content {
            flex: 1;
        }

        .hero-badge {
            display: inline-block;

            background: #eaf4fb;

            color: #1769aa;

            padding: 8px 16px;

            border-radius: 30px;

            font-size: 14px;

            font-weight: bold;

            margin-bottom: 20px;
        }

        .hero h1 {
            margin: 0 0 20px;

            font-size: 48px;

            line-height: 1.35;

            color: #1f2933;
        }

        .hero h1 span {
            display: block;

            color: #1769aa;
        }

        .hero p {
            max-width: 620px;

            margin: 0 0 30px;

            color: #667085;

            font-size: 18px;

            line-height: 1.9;
        }

        .hero-buttons {
            display: flex;

            align-items: center;

            gap: 15px;
        }

        .hero-btn {
            display: inline-block;

            padding: 13px 25px;

            border-radius: 8px;

            font-size: 16px;

            font-weight: bold;

            transition: all 0.25s ease;
        }

        .hero-btn.primary {
            background: #1769aa;

            color: #ffffff;
        }

        .hero-btn.primary:hover {
            background: #125587;

            transform: translateY(-2px);
        }

        .hero-btn.secondary {
            background: #ffffff;

            color: #1769aa;

            border: 1px solid #1769aa;
        }

        .hero-btn.secondary:hover {
            background: #eaf4fb;
        }

        .hero-image {
            flex: 1;

            display: flex;

            justify-content: center;
        }

        .hero-image img {
            width: 100%;

            max-width: 520px;

            height: 360px;

            object-fit: cover;

            border-radius: 20px;

            border: 6px solid #ffffff;

            box-shadow:
                0 20px 50px
                rgba(23, 105, 170, 0.15);
        }


        /* =========================================
           Categories
        ========================================= */

        .section {
            max-width: 1200px;

            margin: 70px auto;

            padding: 0 20px;
        }

        .section h2 {
            text-align: center;

            color: #1f2933;

            font-size: 32px;

            margin: 0 0 40px;
        }

        .categories {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 22px;
        }

        .category {
            background: #ffffff;

            padding: 30px 20px;

            text-align: center;

            border-radius: 16px;

            border: 1px solid #eef2f5;

            box-shadow:
                0 5px 20px
                rgba(0, 0, 0, 0.05);

            transition: all 0.3s ease;

            position: relative;

            overflow: hidden;

            display: block;

            text-decoration: none;

            color: #1f2933;
        }

        .category:visited {
            color: #1f2933;
        }

        .category::before {
            content: "";

            position: absolute;

            top: 0;

            right: 0;

            left: 0;

            height: 4px;

            background: #1769aa;
        }

        .category:hover {
            transform: translateY(-7px);

            box-shadow:
                0 15px 35px
                rgba(23, 105, 170, 0.12);

            border-color: #d9eaf5;
        }

        .category-icon {
            width: 60px;

            height: 60px;

            margin: 5px auto 15px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background: #eaf4fb;

            color: #1769aa;

            font-size: 28px;

            font-weight: bold;

            transition: all 0.3s ease;
        }

        .category:hover .category-icon {
            background: #1769aa;

            color: #ffffff;

            transform: scale(1.08);
        }

        .category h3 {
            margin: 10px 0 12px;

            font-size: 19px;

            color: #1769aa;
        }

        .category p {
            margin: 0;

            color: #667085;

            font-size: 14px;

            line-height: 1.8;
        }


        /* =========================================
           Products Section
        ========================================= */

        .products-section {
            background: #ffffff;

            padding: 80px 20px;

            margin-top: 40px;
        }

        .products-container {
            max-width: 1200px;

            margin: 0 auto;
        }

        .section-heading {
            text-align: center;

            margin-bottom: 45px;
        }

        .section-heading > span {
            display: inline-block;

            color: #1769aa;

            background: #eaf4fb;

            padding: 7px 15px;

            border-radius: 30px;

            font-size: 13px;

            font-weight: bold;

            margin-bottom: 12px;
        }

        .section-heading h2 {
            margin: 0 0 12px;

            font-size: 34px;

            color: #1f2933;
        }

        .section-heading p {
            margin: 0;

            color: #667085;

            font-size: 16px;
        }


        /* =========================================
           Products Grid
        ========================================= */

        .products-grid {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 25px;
        }


        /* =========================================
           Product Card
        ========================================= */

        .product-card {
            background: #ffffff;

            border: 1px solid #e8edf2;

            border-radius: 18px;

            overflow: hidden;

            box-shadow:
                0 8px 25px
                rgba(0, 0, 0, 0.06);

            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-7px);

            box-shadow:
                0 18px 40px
                rgba(23, 105, 170, 0.12);

            border-color: #d7e8f3;
        }


        /* =========================================
           Product Image
        ========================================= */

        .product-image {
            height: 260px;

            background: #f4f8fb;

            display: flex;

            align-items: center;

            justify-content: center;

            overflow: hidden;
        }

        .product-image img {
            width: 100%;

            height: 100%;

            object-fit: contain;

            padding: 15px;

            display: block;

            transition: transform 0.35s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.04);
        }

        .product-image-placeholder {
            width: 70px;

            height: 70px;

            border-radius: 50%;

            background: #e5f1f8;

            color: #1769aa;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 35px;

            font-weight: bold;
        }


        /* =========================================
           Product Content
        ========================================= */

        .product-content {
            padding: 22px;
        }

        .product-category {
            display: inline-block;

            color: #1769aa;

            background: #eaf4fb;

            padding: 5px 10px;

            border-radius: 20px;

            font-size: 12px;

            margin-bottom: 10px;
        }

        .product-content h3 {
            margin: 0 0 10px;

            color: #1f2933;

            font-size: 20px;

            line-height: 1.5;
        }

        .product-content p {
            margin: 0;

            color: #667085;

            font-size: 14px;

            line-height: 1.8;
        }

        .product-brand,
        .product-model {
            font-size: 14px;

            color: #667085;

            margin-top: 6px;
        }


        /* =========================================
           Product Button
        ========================================= */

        .product-btn {
            display: inline-block;

            margin-top: 18px;

            padding: 10px 18px;

            border-radius: 8px;

            background: #1769aa;

            color: #ffffff;

            font-size: 14px;

            font-weight: bold;

            transition: all 0.25s ease;
        }

        .product-btn:hover {
            background: #125587;

            transform: translateY(-2px);
        }


        /* =========================================
           Footer
        ========================================= */

        .footer {
            background: #1f2933;

            color: #ffffff;

            margin-top: 0;
        }

        .footer-container {
            width: 100%;

            max-width: 1400px;

            margin: 0 auto;

            padding: 55px 40px;

            display: grid;

            grid-template-columns:
                1.3fr 1fr 1fr 1.3fr;

            gap: 45px;

            direction: rtl;
        }

        .footer-column {
            min-width: 0;

            text-align: right;
        }

        .footer-column h3 {
            margin: 0 0 18px;

            color: #ffffff;

            font-size: 18px;

            font-weight: 800;
        }

        .footer-column p {
            margin: 0 0 10px;

            color: #cbd5df;

            font-size: 14px;

            line-height: 2;
        }

        .footer-column a {
            display: block;

            width: fit-content;

            margin-bottom: 10px;

            color: #d7e6f2 !important;

            font-size: 14px;

            font-weight: 500;

            text-decoration: none;

            transition: color 0.25s ease;
        }

        .footer-column p a {
            display: inline;

            width: auto;

            margin-bottom: 0;
        }

        .footer-column a:hover {
            color: #ffffff !important;
        }

        .footer-bottom {
            max-width: 1400px;

            margin: 0 auto;

            padding: 18px 40px;

            border-top: 1px solid
                rgba(255, 255, 255, 0.12);

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

            direction: rtl;
        }

        .footer-bottom p {
            margin: 0;

            color: #aeb8c2;

            font-size: 13px;

            line-height: 1.8;
        }


        /* =========================================
           Global Sales Modal
        ========================================= */

        .sales-modal {
            position: fixed;

            inset: 0;

            z-index: 99999;

            display: none;

            align-items: center;

            justify-content: center;

            padding: 20px;
        }

        .sales-modal.active {
            display: flex;
        }

        .sales-modal-overlay {
            position: absolute;

            inset: 0;

            background:
                rgba(15, 23, 42, 0.60);

            backdrop-filter: blur(3px);

            cursor: pointer;
        }

        .sales-modal-content {
            position: relative;

            z-index: 2;

            width: 100%;

            max-width: 430px;

            padding: 35px 28px;

            background: #ffffff;

            border-radius: 22px;

            text-align: center;

            box-shadow:
                0 25px 70px
                rgba(0, 0, 0, 0.20);
        }

        .sales-modal-close {
            position: absolute;

            top: 12px;

            left: 14px;

            width: 35px;

            height: 35px;

            border: 0;

            border-radius: 50%;

            background: #f1f5f9;

            color: #475467;

            font-size: 24px;

            line-height: 1;

            cursor: pointer;
        }

        .sales-modal-icon {
            width: 70px;

            height: 70px;

            margin: 0 auto 18px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background: #eaf4fb;

            font-size: 30px;
        }

        .sales-modal-content h3 {
            margin: 0 0 10px;

            color: #1f2933;

            font-size: 24px;

            font-weight: 800;
        }

        .sales-modal-content p {
            margin: 0 0 22px;

            color: #667085;

            font-size: 14px;

            line-height: 1.8;
        }

        .sales-numbers {
            display: flex;

            flex-direction: column;

            gap: 10px;
        }

        .sales-numbers a {
            display: block;

            padding: 13px 18px;

            border-radius: 10px;

            background: #1769aa;

            color: #ffffff !important;

            text-decoration: none;

            font-size: 18px;

            font-weight: bold;

            direction: ltr;

            transition:
                background 0.25s ease,
                transform 0.25s ease;
        }

        .sales-numbers a:hover {
            background: #125587;

            transform: translateY(-2px);
        }


        /* =========================================
           Responsive
        ========================================= */

        @media (max-width: 1000px) {

            .footer-container {
                grid-template-columns:
                    repeat(2, 1fr);

                gap: 35px;
            }
        }


        @media (max-width: 992px) {

            .categories {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .products-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .hero-container {
                gap: 35px;
            }

            .hero h1 {
                font-size: 40px;
            }
        }


        @media (max-width: 768px) {

            .header {
                padding: 0 12px 15px;
            }

            .header-container {
                gap: 10px;
            }

            .navigation {
                width: 100%;

                gap: 12px;

                flex-wrap: wrap;

                justify-content: center;

                padding: 12px 0 5px;
            }

            .navigation a {
                font-size: 14px;
            }


            /* =====================================
               Mobile Logo
            ===================================== */

            .logo {
                width: 100%;

                padding: 3px 0 0;

                display: inline-flex;

                align-items: center;
                justify-content: center;

                animation:
                    colagenHeartbeat 2.8s ease-in-out infinite;
            }

            .logo img {
                width: 100%;

                max-width: 650px;

                height: auto;
            }


            /* =====================================
               Sales Button
            ===================================== */

            .header-sales-button {
                position: static;

                width: auto;

                min-width: 140px;

                max-width: 200px;

                margin-top: 3px;
            }


            /* =====================================
               Hero
            ===================================== */

            .hero {
                padding: 50px 20px;
            }

            .hero-container {
                flex-direction: column;

                gap: 40px;

                text-align: center;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero p {
                font-size: 16px;
            }

            .hero-buttons {
                justify-content: center;

                flex-wrap: wrap;
            }

            .hero-image {
                width: 100%;
            }

            .hero-image img {
                height: 280px;
            }


            /* =====================================
               Products
            ===================================== */

            .products-grid {
                grid-template-columns: 1fr;
            }

            .products-section {
                padding: 60px 20px;
            }


            /* =====================================
               Sales
            ===================================== */

            .header-sales-button {
                width: 100%;

                max-width: 220px;
            }

            .sales-modal {
                padding: 15px;
            }

            .sales-modal-content {
                padding: 30px 20px;
            }

            .sales-numbers a {
                font-size: 17px;
            }


            /* =====================================
               Footer
            ===================================== */

            .footer-container {
                grid-template-columns: 1fr;

                padding: 40px 22px;

                gap: 30px;
            }

            .footer-column {
                text-align: center;
            }

            .footer-column a {
                margin-left: auto;

                margin-right: auto;
            }

            .footer-column p {
                text-align: center;
            }

            .footer-bottom {
                flex-direction: column;

                justify-content: center;

                text-align: center;

                padding: 18px 22px;
            }
        }


        /* =========================================
           Very Small Mobile
        ========================================= */

        @media (max-width: 576px) {

            .section {
                margin: 50px auto;
            }

            .section h2 {
                font-size: 27px;
            }

            .categories {
                grid-template-columns: 1fr;
            }

            .category {
                padding: 25px 20px;
            }

            .section-heading h2 {
                font-size: 28px;
            }

            .product-image {
                height: 280px;
            }
        }

    </style>

</head>


<body>

    <!-- =========================================
         Header
    ========================================= -->

    <header class="header">

        <div class="header-container">

            {{-- القائمة --}}
            <nav class="navigation">

                <a href="{{ url('/') }}">
                    الرئيسية
                </a>

                <a href="{{ route('products.index') }}">
                    المنتجات
                </a>

                <a href="{{ route('categories.index') }}">
                    التصنيفات
                </a>

                <a href="{{ route('about') }}">
                    من نحن
                </a>

                <a href="{{ route('contact') }}">
                    تواصل معنا
                </a>

            </nav>


            {{-- =====================================
                 الشعار
                 النبض مطبق على الحاوية نفسها
            ====================================== --}}

            <a
                href="{{ url('/') }}"
                class="logo"
                aria-label="Colagen"
            >

                <img
                    src="{{ asset('image/logo-banner.png') }}"
                    alt="Colagen | للأجهزة الطبية والتجميلية"
                >

            </a>


            {{-- زر المبيعات --}}
            <button
                type="button"
                class="header-sales-button"
                onclick="openSalesModal()"
            >
                📞 المبيعات
            </button>

        </div>

    </header>


    <!-- =========================================
         Main
    ========================================= -->

    <main>

        @yield('content')

    </main>


    {{-- =========================================
         Global Sales Modal
    ========================================= --}}

    <div
        id="salesModal"
        class="sales-modal"
        aria-hidden="true"
    >

        <div
            class="sales-modal-overlay"
            onclick="closeSalesModal()"
        ></div>


        <div class="sales-modal-content">

            <button
                type="button"
                class="sales-modal-close"
                onclick="closeSalesModal()"
                aria-label="إغلاق"
            >
                ×
            </button>


            <div class="sales-modal-icon">
                📞
            </div>


            <h3>
                قسم المبيعات
            </h3>


            <p id="salesModalProduct">
                اختر أحد أرقام المبيعات للتواصل والاستفسار.
            </p>


            <div class="sales-numbers">

                <a href="tel:0982859391">
                    0982859391
                </a>

                <a href="tel:0952701739">
                    0952701739
                </a>

                <a href="tel:0951672608">
                    0951672608
                </a>

            </div>

        </div>

    </div>


    <!-- =========================================
         Sales JavaScript
    ========================================= -->

    <script>

        function openSalesModal(productName = '') {

            const modal =
                document.getElementById('salesModal');

            const productText =
                document.getElementById('salesModalProduct');

            if (!modal) {
                return;
            }

            if (productText) {

                if (productName) {

                    productText.innerHTML =
                        'طلب الجهاز:<br><strong>' +
                        productName +
                        '</strong><br>' +
                        'اختر أحد أرقام المبيعات للتواصل وإتمام الطلب.';

                } else {

                    productText.innerHTML =
                        'اختر أحد أرقام المبيعات للتواصل والاستفسار.';
                }

            }

            modal.classList.add('active');

            modal.setAttribute(
                'aria-hidden',
                'false'
            );

            document.body.style.overflow = 'hidden';
        }


        function closeSalesModal() {

            const modal =
                document.getElementById('salesModal');

            if (!modal) {
                return;
            }

            modal.classList.remove('active');

            modal.setAttribute(
                'aria-hidden',
                'true'
            );

            document.body.style.overflow = '';
        }


        document.addEventListener(
            'keydown',
            function (event) {

                if (event.key === 'Escape') {

                    closeSalesModal();

                }

            }
        );

    </script>


    <!-- =========================================
         Footer
    ========================================= -->

    <footer class="footer">

        <div class="footer-container">


            {{-- تعريف الشركة --}}

            <div class="footer-column">

                <h3>
                    Colagen
                </h3>

                <p>
                    متجر متخصص في بيع الأجهزة الطبية والتجميلية.
                </p>

                <p>
                    سوريا – محافظة درعا
                </p>

            </div>


            {{-- روابط الموقع --}}

            <div class="footer-column">

                <h3>
                    روابط سريعة
                </h3>

                <a href="{{ url('/') }}">
                    الرئيسية
                </a>

                <a href="{{ route('products.index') }}">
                    المنتجات
                </a>

                <a href="{{ route('about') }}">
                    من نحن
                </a>

                <a href="{{ route('contact') }}">
                    تواصل معنا
                </a>

            </div>


            {{-- المبيعات --}}

            <div class="footer-column">

                <h3>
                    قسم المبيعات
                </h3>

                <a href="tel:0982859391">
                    0982859391
                </a>

                <a href="tel:0952701739">
                    0952701739
                </a>

                <a href="tel:0951672608">
                    0951672608
                </a>

            </div>


            {{-- الصيانة والخدمات --}}

            <div class="footer-column">

                <h3>
                    الخدمات
                </h3>

                <p>
                    🔧 الصيانة:

                    <a href="tel:0982599782">
                        0982599782
                    </a>
                </p>

                <p>
                    🚚 شحن وتوصيل مجاني
                    إلى كافة المحافظات والمدن السورية.
                </p>

                <p>
                    💳 الدفع: كاش أو بالتقسيط.
                </p>

            </div>

        </div>


        <div class="footer-bottom">

            <p>
                © {{ date('2023') }} Colagen — جميع الحقوق محفوظة
            </p>

            <p>
                للأجهزة الطبية والتجميلية
            </p>

        </div>

    </footer>

</body>

</html>


    
