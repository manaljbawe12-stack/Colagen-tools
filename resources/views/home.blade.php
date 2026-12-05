@extends('layouts.app')

@section('title', 'Colagen | الأجهزة الطبية والتجميلية')

@section('content')

{{-- =====================================================
     HERO
===================================================== --}}

<section class="hero">

    <div class="hero-container">

        <div class="hero-content">

            <span class="hero-badge">
                COLAGEN
            </span>

            <h1>
                حلول متقدمة للأجهزة
                <span>الطبية والتجميلية</span>
            </h1>

            <p>
                نوفر أحدث الأجهزة والتجهيزات الطبية والتجميلية
                للعيادات والمراكز المتخصصة، بجودة عالية وحلول
                تلبي احتياجات المختصين.
            </p>

            <div class="hero-buttons">

                <a
                    href="{{ route('products.index') }}"
                    class="hero-btn primary"
                >
                    استعرض منتجاتنا
                </a>

                <a
                    href="#categories"
                    class="hero-btn secondary"
                >
                    تعرف علينا
                </a>

            </div>

        </div>


        <div class="hero-image">

            <img
                src="{{ asset('image/hero.jpg') }}"
                alt="أحد أجهزة Colagen الطبية"
            >

        </div>

    </div>

</section>


{{-- =====================================================
     FEATURES
===================================================== --}}

<section class="features-section">

    <div class="features-container">

        <article class="feature-card">

            <div class="feature-icon">
                🚚
            </div>

            <div class="feature-content">

                <h3>
                    توصيل مجاني
                </h3>

                <p>
                    شحن وتوصيل مجاني إلى كافة المحافظات والمدن السورية.
                </p>

            </div>

        </article>


        <article class="feature-card">

            <div class="feature-icon">
                💳
            </div>

            <div class="feature-content">

                <h3>
                    طرق دفع مرنة
                </h3>

                <p>
                     الدفع نقدًا او بالتقسيط.
                </p>

            </div>

        </article>


        <article class="feature-card">

            <div class="feature-icon">
                🎁
            </div>

            <div class="feature-content">

                <h3>
                    حسم على الكميات
                </h3>

                <p>
                    عند طلب أكثر من جهاز يحصل العميل على حسم خاص.
                </p>

            </div>

        </article>


        <article class="feature-card">

            <div class="feature-icon">
                🏥
            </div>

            <div class="feature-content">

                <h3>
                    أجهزة طبية وتجميلية
                </h3>

                <p>
                    نوفر أجهزة متخصصة للاستخدامات الطبية والتجميلية.
                </p>

            </div>

        </article>

    </div>

</section>


{{-- =====================================================
     ABOUT
===================================================== --}}

<section class="about-section" id="about">

    <div class="about-container">

        <div class="about-content">

            <span class="about-badge">
                COLAGEN
            </span>

            <h2>
                من نحن
            </h2>

            <p>
                Colagen متجر متخصص في بيع الأجهزة الطبية والتجميلية،
                ونوفر مجموعة من الأجهزة والتقنيات التي تلبي احتياجات
                العيادات والمراكز المتخصصة.
            </p>

            <p>
                يقع متجرنا في سوريا – محافظة درعا، ونوفر خدمة الشحن
                والتوصيل المجاني إلى كافة المحافظات والمدن السورية.
            </p>

            <a
                href="#about"
                class="hero-btn secondary about-main-button"
            >
                تعرف علينا
            </a>

        </div>


        <div class="about-highlights">

            <div class="about-highlight">

                <div class="about-highlight-icon">
                    🏥
                </div>

                <div>
                    <h3>
                        أجهزة طبية وتجميلية
                    </h3>

                    <p>
                        منتجات متخصصة للاستخدامات الطبية والتجميلية.
                    </p>
                </div>

            </div>


            <div class="about-highlight">

                <div class="about-highlight-icon">
                    📍
                </div>

                <div>
                    <h3>
                        موقعنا
                    </h3>

                    <p>
                        سوريا – محافظة درعا
                    </p>
                </div>

            </div>


            <div class="about-highlight">

                <div class="about-highlight-icon">
                    🚚
                </div>

                <div>
                    <h3>
                        توصيل مجاني
                    </h3>

                    <p>
                        إلى كافة المحافظات والمدن السورية.
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>


{{-- =====================================================
     CONTACT
===================================================== --}}


{{-- =====================================================
     CATEGORIES
===================================================== --}}

<section
    class="section categories-section"
    id="categories"
>

    <div class="section-title">

        <span>
            COLAGEN
        </span>

        <h2>
            تصفح التصنيفات
        </h2>

        <p>
            اكتشف مجموعتنا المتنوعة من الأجهزة الطبية والتجميلية
        </p>

    </div>


    <div class="categories">

        @forelse ($categories as $category)

            <a
                href="{{ route('products.category', $category->slug) }}"
                class="category"
            >

                <div class="category-icon">

                    @switch($category->slug)

                        @case('medical-imaging')
                            🖥️
                            @break

                        @case('x-ray')
                            ☢️
                            @break

                        @case('ct-scan')
                            🌀
                            @break

                        @case('mri')
                            🧲
                            @break

                        @case('ultrasound')
                            📡
                            @break

                        @case('aesthetic-devices')
                            ✨
                            @break

                        @case('laser-devices')
                            🔆
                            @break

                        @case('medical-supplies')
                            🩺
                            @break

                        @case('cryo-devices')
                            ❄️
                            @break

                        @case('cavitation-devices')
                            💠
                            @break

                        @default
                            ✚

                    @endswitch

                </div>


                <h3>
                    {{ $category->name }}
                </h3>


                <p>
                    {{ $category->description }}
                </p>


                <div class="category-count">

                    {{ $category->products_count }} منتجات

                </div>

            </a>

        @empty

            <div class="categories-empty">
                لا توجد تصنيفات متاحة حاليًا.
            </div>

        @endforelse

    </div>

</section>





{{-- =====================================================
     CONTACT
===================================================== --}}

<section class="contact-section" id="contact">

    <div class="contact-container">

        <div class="contact-header">

            <span class="contact-badge">
                COLAGEN
            </span>

            <h2>
                تواصل معنا
            </h2>

            <p>
                فريقنا جاهز لاستقبال طلباتكم واستفساراتكم
                ومساعدتكم في اختيار الجهاز المناسب.
            </p>

        </div>


        <div class="contact-grid">

            {{-- المبيعات --}}

            <article class="contact-card">

                <div class="contact-icon">
                    📞
                </div>

                <h3>
                    قسم المبيعات
                </h3>

                <p>
                    للطلبات والاستفسارات
                </p>

                <div class="contact-numbers">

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

            </article>


            {{-- فيسبوك --}}

            <article class="contact-card">

                <div class="contact-icon">
                    📘
                </div>

                <h3>
                    صفحتنا على فيسبوك
                </h3>

                <p>
                    تابعونا على فيسبوك لمعرفة آخر المنتجات
                    والعروض والأخبار.
                </p>

                <a
                    href="https://www.facebook.com/profile.php?id=100089327011854"
                    class="facebook-contact-button"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    📘 زيارة صفحة فيسبوك
                </a>

            </article>


            {{-- الصيانة --}}

            <article class="contact-card">

                <div class="contact-icon">
                    🔧
                </div>

                <h3>
                    قسم الصيانة
                </h3>

                <p>
                    للدعم والاستفسارات الخاصة بالصيانة
                </p>

                <a
                    href="tel:0982599782"
                    class="single-contact-number"
                >
                    0982599782
                </a>

            </article>


            {{-- الهاتف الأرضي --}}

            <article class="contact-card">

                <div class="contact-icon">
                    ☎️
                </div>

                <h3>
                    الهاتف الأرضي
                </h3>

                <div class="contact-numbers">

                    <a href="tel:0156770994">
                        0156770994
                    </a>

                    <a href="tel:0156776994">
                        0156776994
                    </a>

                </div>

            </article>


            {{-- الموقع والشحن والدفع --}}

            <article class="contact-card contact-card-wide">

                <div class="contact-icon">
                    📍
                </div>

                <h3>
                    موقعنا وخدماتنا
                </h3>

                <div class="contact-service">

                    <strong>
                        الموقع:
                    </strong>

                    سوريا – محافظة درعا

                </div>

                <div class="contact-service">

                    <strong>
                        الشحن والتوصيل:
                    </strong>

                    مجاني إلى كافة المحافظات والمدن السورية.

                </div>

                <div class="contact-service">

                    <strong>
                        الدفع:
                    </strong>

                    نقدًا أو بالتقسيط.

                </div>

                <div class="contact-service">

                    <strong>
                        الحسم:
                    </strong>

                    حسم خاص عند طلب أكثر من جهاز.

                </div>

            </article>

        </div>


        <div class="contact-note">

            <span>
                🚚
            </span>

            <p>
                نوفر الشحن والتوصيل المجاني إلى كافة المحافظات والمدن السورية.
            </p>

        </div>

    </div>

</section>
{{-- =====================================================
     LATEST PRODUCTS
===================================================== --}}

<section class="products-section">

    <div class="products-container">


        <div class="section-heading">

            <span>
                COLAGEN
            </span>

            <h2>
                أحدث المنتجات
            </h2>

            <p>
                اكتشف أحدث الأجهزة والتجهيزات الطبية والتجميلية لدينا
            </p>

        </div>


        <div class="products-grid">

            @forelse ($products as $product)

                <article class="product-card">


                    {{-- صورة المنتج --}}

                    <div class="product-image">

                        @if ($product->main_image)

                            <img
                                src="{{ str_starts_with($product->main_image, 'products/')
                                    ? asset('storage/' . $product->main_image)
                                    : asset($product->main_image) }}"
                                alt="{{ $product->name }}"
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


                        <h3>

                            {{ $product->name }}

                        </h3>


                        @if ($product->brand)

                            <div class="product-brand">

                                <strong>
                                    الشركة:
                                </strong>

                                {{ $product->brand }}

                            </div>

                        @endif


                        @if ($product->model)

                            <div class="product-model">

                                <strong>
                                    الموديل:
                                </strong>

                                {{ $product->model }}

                            </div>

                        @endif


                        <p class="product-description">

                            {{ $product->short_description }}

                        </p>


                        <a
                            href="{{ route('products.show', $product->slug) }}"
                            class="product-btn"
                        >
                            عرض التفاصيل
                        </a>

                    </div>

                </article>

            @empty

                <div class="products-empty">

                    لا توجد منتجات متاحة حاليًا.

                </div>

            @endforelse

        </div>


        {{-- زر جميع المنتجات --}}

        <div class="products-all-button">

            <a
                href="{{ route('products.index') }}"
                class="view-all-products"
            >

                عرض جميع المنتجات

                <span>
                    ←
                </span>

            </a>

        </div>

    </div>

</section>


{{-- =====================================================
     PAGE CSS
===================================================== --}}

<style>

/* =====================================================
   GENERAL ANIMATION SYSTEM
===================================================== */

html {
    scroll-behavior: smooth;
}


/* حركة ظهور عامة */

@keyframes fadeUp {

    from {
        opacity: 0;
        transform: translateY(25px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }

}


/* حركة خفيفة للصورة الرئيسية */

@keyframes heroImageFloat {

    0%,
    100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-7px);
    }

}


/* حركة زر المبيعات */

@keyframes salesPulse {

    0% {
        box-shadow: 0 0 0 0 rgba(23, 105, 170, 0.25);
    }

    70% {
        box-shadow: 0 0 0 10px rgba(23, 105, 170, 0);
    }

    100% {
        box-shadow: 0 0 0 0 rgba(23, 105, 170, 0);
    }

}


/* =====================================================
   HEADER / NAVIGATION
===================================================== */

/*
|--------------------------------------------------------------------------
| هذه القواعد تستهدف القائمة العلوية الموجودة في layouts.app
|--------------------------------------------------------------------------
*/

header nav a,
.navbar nav a,
nav a {

    position: relative;

    display: inline-block;

    padding: 8px 5px;

    color: #1f2933;

    font-size: 18px;

    font-weight: 800;

    text-decoration: none;

    transition:
        color 0.25s ease,
        transform 0.25s ease;

}


/* حركة الرابط */

header nav a:hover,
.navbar nav a:hover,
nav a:hover {

    color: #1769aa;

    transform: translateY(-3px);

}


/* الخط المتحرك أسفل الرابط */

header nav a::after,
.navbar nav a::after,
nav a::after {

    content: "";

    position: absolute;

    right: 50%;

    bottom: 0;

    width: 0;

    height: 3px;

    border-radius: 10px;

    background: #1769aa;

    transform: translateX(50%);

    transition:
        width 0.3s ease;

}


header nav a:hover::after,
.navbar nav a:hover::after,
nav a:hover::after {

    width: 75%;

}


/*
|--------------------------------------------------------------------------
| زر المبيعات في الهيدر
|--------------------------------------------------------------------------
|
| إذا كان الزر الحالي رابط tel سيتم تطبيق التنسيق عليه.
|
*/

header a[href^="tel:"],
.navbar a[href^="tel:"] {

    padding: 13px 22px !important;

    min-width: 120px;

    border-radius: 12px;

    background: #1769aa;

    color: #ffffff !important;

    font-size: 17px !important;

    font-weight: 800;

    text-align: center;

    text-decoration: none;

    box-shadow:
        0 8px 20px rgba(23, 105, 170, 0.18);

    animation: salesPulse 3s infinite;

    transition:
        background 0.25s ease,
        transform 0.25s ease,
        box-shadow 0.25s ease;

}


header a[href^="tel:"]:hover,
.navbar a[href^="tel:"]:hover {

    background: #125587;

    color: #ffffff !important;

    transform: translateY(-3px) scale(1.03);

    box-shadow:
        0 12px 28px rgba(23, 105, 170, 0.25);

}


/* منع الخط المتحرك من الظهور على زر المبيعات */

header a[href^="tel:"]::after,
.navbar a[href^="tel:"]::after {

    display: none;

}


/* =====================================================
   HERO
===================================================== */

.hero {

    animation:
        fadeUp 0.7s ease both;

}


.hero-image img {

    animation:
        heroImageFloat 5s ease-in-out infinite;

}


/* =====================================================
   CATEGORIES
===================================================== */

.categories-section {

    padding-top: 90px;

    padding-bottom: 90px;

}


.section-title {

    text-align: center;

    margin-bottom: 45px;

}


.section-title > span {

    display: inline-block;

    padding: 7px 17px;

    border-radius: 30px;

    background: #eaf4fb;

    color: #1769aa;

    font-size: 13px;

    font-weight: bold;

    margin-bottom: 12px;

}


.section-title h2 {

    margin: 0 0 12px;

    color: #1f2933;

    font-size: 36px;

    font-weight: 800;

    line-height: 1.5;

}


.section-title p {

    margin: 0;

    color: #667085;

    font-size: 16px;

    line-height: 1.8;

}


/* شبكة التصنيفات */

.categories {

    max-width: 1400px;

    margin: 0 auto;

    padding: 0 30px;

    display: grid;

    grid-template-columns: repeat(4, 1fr);

    gap: 25px;

}


/* بطاقة التصنيف */

.category {

    display: block;

    padding: 30px 25px;

    background: #ffffff;

    border: 1px solid #e5edf3;

    border-radius: 20px;

    text-align: center;

    text-decoration: none;

    box-shadow:
        0 8px 25px rgba(0, 0, 0, 0.05);

    transition:
        transform 0.35s ease,
        box-shadow 0.35s ease,
        border-color 0.35s ease;

}


.category:hover {

    transform: translateY(-9px);

    border-color: #cfe4f2;

    box-shadow:
        0 18px 40px rgba(23, 105, 170, 0.12);

}


/* أيقونة التصنيف */

.category-icon {

    width: 75px;

    height: 75px;

    margin: 0 auto 18px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background: #eaf4fb;

    font-size: 36px;

    transition:
        transform 0.35s ease;

}


.category:hover .category-icon {

    transform:
        scale(1.08)
        rotate(3deg);

}


.category h3 {

    margin: 0 0 12px;

    color: #1f2933;

    font-size: 19px;

    line-height: 1.6;

}


.category p {

    margin: 0;

    color: #667085;

    font-size: 14px;

    line-height: 1.8;

}


.category-count {

    margin-top: 15px;

    color: #1769aa;

    font-size: 14px;

    font-weight: bold;

}


.categories-empty {

    grid-column: 1 / -1;

    padding: 50px;

    text-align: center;

    color: #667085;

    background: #ffffff;

    border-radius: 15px;

}


/* =====================================================
   FEATURES
===================================================== */

.features-section {

    padding: 35px 30px 20px;

    background: #ffffff;

}


.features-container {

    max-width: 1400px;

    margin: 0 auto;

    display: grid;

    grid-template-columns: repeat(4, 1fr);

    gap: 20px;

}


.feature-card {

    display: flex;

    align-items: center;

    gap: 16px;

    padding: 22px 20px;

    background: #ffffff;

    border: 1px solid #e5edf3;

    border-radius: 16px;

    box-shadow:
        0 6px 20px rgba(0, 0, 0, 0.04);

    transition:
        transform 0.3s ease,
        box-shadow 0.3s ease,
        border-color 0.3s ease;

}


.feature-card:hover {

    transform: translateY(-6px);

    border-color: #cfe4f2;

    box-shadow:
        0 14px 30px rgba(23, 105, 170, 0.10);

}


.feature-icon {

    width: 58px;

    height: 58px;

    min-width: 58px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background: #eaf4fb;

    font-size: 28px;

    transition:
        transform 0.3s ease;

}


.feature-card:hover .feature-icon {

    transform:
        scale(1.08)
        rotate(4deg);

}


.feature-content {

    text-align: right;

}


.feature-content h3 {

    margin: 0 0 6px;

    color: #1f2933;

    font-size: 17px;

    font-weight: 800;

}


.feature-content p {

    margin: 0;

    color: #667085;

    font-size: 13px;

    line-height: 1.8;

}


/* =====================================================
   ABOUT
===================================================== */

.about-section {

    padding: 90px 30px;

    background: #ffffff;

}


.about-container {

    max-width: 1400px;

    margin: 0 auto;

    display: grid;

    grid-template-columns: 1.2fr 0.8fr;

    gap: 60px;

    align-items: center;

}


.about-content {

    text-align: right;

    animation:
        fadeUp 0.7s ease both;

}


.about-badge {

    display: inline-block;

    padding: 7px 17px;

    margin-bottom: 12px;

    border-radius: 30px;

    background: #eaf4fb;

    color: #1769aa;

    font-size: 13px;

    font-weight: bold;

}


.about-content h2 {

    margin: 0 0 20px;

    color: #1f2933;

    font-size: 38px;

    font-weight: 800;

    line-height: 1.5;

}


.about-content p {

    margin: 0 0 18px;

    color: #667085;

    font-size: 16px;

    line-height: 2;

}


/* زر تعرف علينا */

.about-main-button {

    display: inline-block;

    margin-top: 10px;

    transition:
        transform 0.3s ease,
        box-shadow 0.3s ease;

}


.about-main-button:hover {

    transform: translateY(-3px);

    box-shadow:
        0 10px 22px rgba(23, 105, 170, 0.18);

}


.about-highlights {

    display: flex;

    flex-direction: column;

    gap: 18px;

}


.about-highlight {

    display: flex;

    align-items: center;

    gap: 16px;

    padding: 22px;

    border: 1px solid #e5edf3;

    border-radius: 16px;

    background: #f8fafc;

    transition:
        transform 0.3s ease,
        box-shadow 0.3s ease,
        border-color 0.3s ease;

}


.about-highlight:hover {

    transform: translateY(-5px);

    border-color: #cfe4f2;

    box-shadow:
        0 12px 28px rgba(23, 105, 170, 0.08);

}


.about-highlight-icon {

    width: 58px;

    height: 58px;

    min-width: 58px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background: #eaf4fb;

    font-size: 27px;

    transition:
        transform 0.3s ease;

}


.about-highlight:hover .about-highlight-icon {

    transform:
        scale(1.08)
        rotate(4deg);

}


.about-highlight h3 {

    margin: 0 0 5px;

    color: #1f2933;

    font-size: 17px;

    font-weight: 800;

}


.about-highlight p {

    margin: 0;

    color: #667085;

    font-size: 14px;

    line-height: 1.8;

}


/* =====================================================
   CONTACT
===================================================== */

.contact-section {

    padding: 90px 30px;

    background: #f8fafc;

}


.contact-container {

    max-width: 1400px;

    margin: 0 auto;

}


.contact-header {

    text-align: center;

    margin-bottom: 45px;

}


.contact-badge {

    display: inline-block;

    padding: 7px 17px;

    margin-bottom: 12px;

    border-radius: 30px;

    background: #eaf4fb;

    color: #1769aa;

    font-size: 13px;

    font-weight: bold;

}


.contact-header h2 {

    margin: 0 0 12px;

    color: #1f2933;

    font-size: 38px;

    font-weight: 800;

    line-height: 1.5;

}


.contact-header p {

    margin: 0;

    color: #667085;

    font-size: 16px;

    line-height: 1.9;

}


.contact-grid {

display: grid;

grid-template-columns: repeat(4, minmax(0, 1fr));

gap: 22px;

width: 100%;

}


.contact-card {

    padding: 28px 24px;

    background: #ffffff;

    border: 1px solid #e5edf3;

    border-radius: 18px;

    text-align: center;

    box-shadow:
        0 8px 25px rgba(0, 0, 0, 0.04);

    transition:
        transform 0.35s ease,
        box-shadow 0.35s ease,
        border-color 0.35s ease;

}


.contact-card:hover {

    transform: translateY(-7px);

    border-color: #cfe4f2;

    box-shadow:
        0 14px 30px rgba(23, 105, 170, 0.10);

}


.contact-card-wide {

    grid-column: 1 / -1;

    text-align: right;

}


.contact-icon {

    width: 64px;

    height: 64px;

    margin: 0 auto 15px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background: #eaf4fb;

    font-size: 28px;

    transition:
        transform 0.3s ease;

}


.contact-card:hover .contact-icon {

    transform:
        scale(1.08)
        rotate(4deg);

}


.contact-card-wide .contact-icon {

    margin-right: 0;

    margin-left: 0;

}


.contact-card h3 {

    margin: 0 0 8px;

    color: #1f2933;

    font-size: 20px;

    font-weight: 800;

}


.contact-card > p {

    margin: 0 0 15px;

    color: #667085;

    font-size: 14px;

    line-height: 1.8;

}


.contact-numbers {

    display: flex;

    flex-direction: column;

    gap: 9px;

}


.contact-numbers a,
.single-contact-number {

    color: #1769aa !important;

    font-size: 17px;

    font-weight: bold;

    text-decoration: none;

    direction: ltr;

    transition:
        color 0.25s ease,
        transform 0.25s ease;

}


.contact-numbers a:hover,
.single-contact-number:hover {

    color: #125587 !important;

}


.contact-service {

    margin-top: 12px;

    color: #667085;

    font-size: 15px;

    line-height: 1.9;

}


.contact-service strong {

    color: #1f2933;

}


.contact-note {

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 12px;

    margin-top: 28px;

    padding: 18px 22px;

    background: #eaf4fb;

    border-radius: 14px;

    color: #1769aa;

    text-align: center;

}


.contact-note span {

    font-size: 24px;

}


.contact-note p {

    margin: 0;

    font-size: 15px;

    font-weight: bold;

    line-height: 1.8;

}


/* =====================================================
   PRODUCTS
===================================================== */

.products-section {

    padding: 90px 30px;

    background: #f8fafc;

}


.products-container {

    max-width: 1400px;

    margin: 0 auto;

}


/* عنوان المنتجات */

.section-heading {

    text-align: center;

    margin-bottom: 45px;

}


.section-heading > span {

    display: inline-block;

    padding: 7px 17px;

    border-radius: 30px;

    background: #eaf4fb;

    color: #1769aa;

    font-size: 13px;

    font-weight: bold;

    margin-bottom: 12px;

}


.section-heading h2 {

    margin: 0 0 12px;

    color: #1f2933;

    font-size: 36px;

    font-weight: 800;

    line-height: 1.5;

}


.section-heading p {

    margin: 0;

    color: #667085;

    font-size: 16px;

    line-height: 1.8;

}


/* شبكة المنتجات */

.products-grid {

    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 30px;

    align-items: stretch;

}


/* بطاقة المنتج */

.product-card {

    background: #ffffff;

    border: 1px solid #e5edf3;

    border-radius: 20px;

    overflow: hidden;

    box-shadow:
        0 8px 25px rgba(0, 0, 0, 0.05);

    display: flex;

    flex-direction: column;

    transition:
        transform 0.35s ease,
        box-shadow 0.35s ease,
        border-color 0.35s ease;

}


.product-card:hover {
    transform: translateY(-8px);



    border-color: #cfe4f2;

    box-shadow:
        0 18px 40px rgba(23, 105, 170, 0.12);

}

/* =====================================================
   حركة صور المنتجات في الصفحة الرئيسية
   نفس الحركة الموجودة في صفحة المنتجات
===================================================== */

/* =====================================================
   حركة صور المنتجات في الصفحة الرئيسية
   حركة هادئة وناعمة
===================================================== */

.product-image {
    width: 100%;
    height: 380px;

    background: #f8fafc;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 10px;

    overflow: hidden;
    box-sizing: border-box;
}


/* =====================================================
   حركة هادئة وناعمة لصور المنتجات
===================================================== */

/* =====================================================
   حركة صور المنتجات - هادئة وناعمة
===================================================== */

/* =====================================================
   حركة صور المنتجات - نفس حركة صفحة المنتجات
   ولكن بشكل هادئ وناعم
===================================================== */

.product-image img {

width: 100%;
height: 100%;

max-width: 100%;
max-height: 100%;

object-fit: contain;
object-position: center;

display: block;

/* التكبير الطبيعي */
transform: scale(1.08);

/* حركة ناعمة وهادئة */
transition: transform 0.6s ease;
}


/* عند مرور الماوس */

.product-card:hover .product-image img {

transform: scale(1.12);

}




/* صورة غير موجودة */

.product-image-placeholder {

    display: flex;

    align-items: center;

    justify-content: center;

    width: 100%;

    height: 100%;

    color: #1769aa;

    font-size: 50px;

}


/* محتوى المنتج */

.product-content {

    padding: 24px 26px 26px;

    text-align: right;

    display: flex;

    flex-direction: column;

    flex: 1;

}


/* التصنيف */

.product-category {

    display: inline-block;

    width: fit-content;

    padding: 6px 14px;

    margin-bottom: 13px;

    border-radius: 30px;

    background: #eaf4fb;

    color: #1769aa;

    font-size: 13px;

    font-weight: bold;

}


/* اسم المنتج */

.product-content h3 {

    margin: 0 0 14px;

    color: #1f2933;

    font-size: 20px;

    font-weight: 800;

    line-height: 1.65;

}


/* الشركة والموديل */

.product-brand,
.product-model {

    margin-bottom: 6px;

    color: #667085;

    font-size: 14px;

    line-height: 1.7;

}


.product-brand strong,
.product-model strong {

    color: #1f2933;

}


/* الوصف */

.product-description {

    margin: 14px 0 22px;

    color: #667085;

    font-size: 14px;

    line-height: 1.9;

    flex: 1;

}


/* زر التفاصيل */

.product-btn {

    display: block;

    width: 100%;

    box-sizing: border-box;

    padding: 12px 18px;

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


.product-btn:hover {

    background: #125587;

    transform: translateY(-2px);

    box-shadow:
        0 7px 18px rgba(23, 105, 170, 0.20);

}


/* =====================================================
   زر جميع المنتجات
===================================================== */

.products-all-button {

    text-align: center;

    margin-top: 45px;

}


.view-all-products {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 10px;

    padding: 13px 28px;

    border: 2px solid #1769aa;

    border-radius: 10px;

    background: #ffffff;

    color: #1769aa !important;

    text-decoration: none;

    font-size: 15px;

    font-weight: bold;

    transition:
        background 0.3s ease,
        color 0.3s ease,
        transform 0.3s ease,
        box-shadow 0.3s ease;

}


.view-all-products span {

    font-size: 18px;

    transition:
        transform 0.3s ease;

}


.view-all-products:hover {

    background: #1769aa;

    color: #ffffff !important;

    transform: translateY(-3px);

    box-shadow:
        0 10px 22px rgba(23, 105, 170, 0.15);

}


.view-all-products:hover span {

    transform: translateX(-5px);

}


/* =====================================================
   لا توجد منتجات
===================================================== */

.products-empty {

    grid-column: 1 / -1;

    padding: 50px;

    text-align: center;

    color: #667085;

    background: #ffffff;

    border-radius: 15px;

}


/* =====================================================
   TABLET
===================================================== */

@media (max-width: 1100px) {

    header nav a,
    .navbar nav a,
    nav a {

        font-size: 17px;

    }


    .features-container {

        grid-template-columns: repeat(2, 1fr);

    }


    .categories {

        grid-template-columns: repeat(2, 1fr);

        gap: 22px;

    }


    .products-section {

        padding: 75px 25px;

    }


    .products-grid {

        grid-template-columns: repeat(2, 1fr);

        gap: 25px;

    }


    .product-image {

        height: 320px;

    }


    .contact-grid {

        grid-template-columns: repeat(2, 1fr);

    }


    .contact-card-wide {

        grid-column: 1 / -1;

    }


    .about-container {

        grid-template-columns: 1fr;

        gap: 35px;

    }

}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 700px) {

    /* الهيدر */

    header nav a,
    .navbar nav a,
    nav a {

        font-size: 16px;

        padding: 7px 4px;

    }


    header a[href^="tel:"],
    .navbar a[href^="tel:"] {

        min-width: auto;

        padding: 11px 16px !important;

        font-size: 15px !important;

    }


    /* Features */

    .features-section {

        padding: 25px 18px 10px;

    }


    .features-container {

        grid-template-columns: 1fr;

        gap: 15px;

    }


    .feature-card {

        padding: 18px;

    }


    /* Categories */

    .categories-section {

        padding-top: 60px;

        padding-bottom: 60px;

    }


    .categories {

        grid-template-columns: 1fr;

        padding: 0 18px;

        gap: 18px;

    }


    .section-title h2,
    .section-heading h2 {

        font-size: 30px;

    }


    .section-title p,
    .section-heading p {

        font-size: 15px;

    }


    /* About */

    .about-section {

        padding: 60px 18px;

    }


    .about-content h2 {

        font-size: 30px;

    }


    .about-content p {

        font-size: 15px;

    }


    .about-highlight {

        padding: 18px;

    }


    /* Contact */

    .contact-section {

        padding: 60px 18px;

    }


    .contact-header h2 {

        font-size: 30px;

    }


    .contact-header p {

        font-size: 15px;

    }


    .contact-grid {

        grid-template-columns: 1fr;

    }


    @media (max-width: 1100px) {

.contact-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));

    gap: 15px;
}

}


    .contact-card-wide .contact-icon {

        margin-right: auto;

        margin-left: auto;

    }


    /* Products */

    .products-section {

        padding: 60px 18px;

    }


    .products-grid {

        grid-template-columns: 1fr;

        gap: 22px;

    }


    .product-image {

        height: 320px;

    }


    .product-content {

        padding: 22px;

    }


    .product-content h3 {

        font-size: 19px;

    }

}


/* =====================================================
   REDUCED MOTION
===================================================== */

/*
|--------------------------------------------------------------------------
| إذا كان المستخدم يفضل تقليل الحركة في نظام التشغيل،
| نوقف الحركات الزائدة ونبقي التصميم طبيعيًا.
|--------------------------------------------------------------------------
*/

@media (prefers-reduced-motion: reduce) {

    html {
        scroll-behavior: auto;
    }


    *,
    *::before,
    *::after {

        animation-duration: 0.01ms !important;

        animation-iteration-count: 1 !important;

        transition-duration: 0.01ms !important;

        scroll-behavior: auto !important;

    }

}
@media (prefers-reduced-motion: reduce) {

html {
    scroll-behavior: auto;
}

*,
*::before,
*::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
    scroll-behavior: auto !important;
}

}


/* =====================================================
تكبير النصوص بشكل بسيط - الصفحة الرئيسية
===================================================== */

.feature-content h3 {
font-size: 18px;
}

.feature-content p {
font-size: 14px;
}


/* =====================================================
   جعل نصوص الصفحة الرئيسية أغمق وأكثر وضوحًا
   لا يغيّر الأحجام أو التصميم أو الحركات
===================================================== */




/*{{-- =====================================================
     CATEGORIES
===================================================== --}}
*/
<section
    class="section categories-section"
    id="categories"
>

    <div class="section-title">

        <span>
            COLAGEN
        </span>

        <h2>
            تصفح التصنيفات
        </h2>

        <p>
            اكتشف مجموعتنا المتنوعة من الأجهزة الطبية والتجميلية
        </p>

    </div>


    <div class="categories">

        @forelse ($categories as $category)

            <a
                href="{{ route('products.category', $category->slug) }}"
                class="category"
            >

                <div class="category-icon">

                    @switch($category->slug)

                        @case('medical-imaging')
                            🖥️
                            @break

                        @case('x-ray')
                            ☢️
                            @break

                        @case('ct-scan')
                            🌀
                            @break

                        @case('mri')
                            🧲
                            @break

                        @case('ultrasound')
                            📡
                            @break

                        @case('aesthetic-devices')
                            ✨
                            @break

                        @case('laser-devices')
                            🔆
                            @break

                        @case('medical-supplies')
                            🩺
                            @break

                        @case('cryo-devices')
                            ❄️
                            @break

                        @case('cavitation-devices')
                            💠
                            @break

                        @default
                            ✚

                    @endswitch

                </div>


                <h3>
                    {{ $category->name }}
                </h3>


                <p>
                    {{ $category->description }}
                </p>


                <div class="category-count">

                    {{ $category->products_count }} منتجات

                </div>

            </a>

        @empty

            <div class="categories-empty">
                لا توجد تصنيفات متاحة حاليًا.
            </div>

        @endforelse

    </div>

</section>
/* النصوص العادية */
/* =====================================================
   تحسين وضوح النصوص - Colagen
===================================================== */

/* النصوص العادية */
p {
    color: #263238;
}

/* العناوين */
h1,
h2,
h3 {
    color: #101828;
}

/* =====================================================
   قسم من نحن
===================================================== */

.about-content p {
    color: #263238;
    font-weight: 500;
}

/* =====================================================
   البطاقات والمعلومات
===================================================== */

.feature-content p,
.about-highlight p,
.contact-header p,
.contact-card > p,
.contact-service,
.category p,
.section-title p,
.section-heading p,
.product-description {
    color: #263238;
    font-weight: 500;
}

/* عناوين البطاقات */
.feature-content h3,
.about-highlight h3,
.contact-card h3,
.category h3,
.product-content h3 {
    color: #101828;
    font-weight: 800;
}

/* =====================================================
   معلومات المنتجات
===================================================== */

.product-brand,
.product-model {
    color: #263238;
    font-weight: 500;
}

.product-brand strong,
.product-model strong,
.contact-service strong {
    color: #101828;
    font-weight: 700;

}

/* =====================================================
   تحسين القراءة على الهاتف
===================================================== */

@media (max-width: 700px) {

    .about-content p,
    .feature-content p,
    .about-highlight p,
    .contact-header p,
    .contact-card > p,
    .contact-service,
    .category p,
    .section-title p,
    .section-heading p,
    .product-description {
        color: #263238;
        font-weight: 500;
    }

}
/* =====================================================
   COLAGEN LOGO - FORCE HEARTBEAT
   نبض الشعار في الصفحة الرئيسية
   ===================================================== */

   header .logo {
    display: inline-flex !important;

    align-items: center !important;
    justify-content: center !important;

    transform-origin: center center !important;

    animation-name: colagenHeartbeat !important;
    animation-duration: 2.8s !important;
    animation-timing-function: ease-in-out !important;
    animation-iteration-count: infinite !important;

    will-change: transform !important;
}

header .logo img {
    display: block !important;

    transform-origin: center center !important;
}
</style>

@endsection




