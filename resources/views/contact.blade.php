@extends('layouts.app')

@section('title', 'تواصل معنا | Colagen')

@section('content')

<style>

    /* =========================================
       Contact Page
    ========================================= */

    .contact-page {
        padding: 80px 30px 100px;
        background: #f8fafc;
    }

    .contact-page-container {
        max-width: 1400px;
        margin: 0 auto;
    }


    /* =========================================
       Header
    ========================================= */

    .contact-page-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .contact-page-badge {
        display: inline-block;
        padding: 7px 17px;
        margin-bottom: 12px;
        border-radius: 30px;
        background: #eaf4fb;
        color: #1769aa;
        font-size: 13px;
        font-weight: bold;
    }

    .contact-page-header h1 {
        margin: 0 0 14px;
        color: #1f2933;
        font-size: 40px;
        font-weight: 800;
        line-height: 1.5;
    }

    .contact-page-header p {
        max-width: 700px;
        margin: 0 auto;
        color: #667085;
        font-size: 16px;
        line-height: 1.9;
    }


    /* =========================================
       Contact Cards
    ========================================= */

    .contact-page-grid {
        display: grid;

        grid-template-columns: repeat(4, 1fr);

        gap: 24px;
    }

    .contact-page-card {
        padding: 30px 25px;

        background: #ffffff;

        border: 1px solid #e5edf3;

        border-radius: 20px;

        text-align: center;

        box-shadow:
            0 8px 25px rgba(0, 0, 0, 0.04);

        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease,
            border-color 0.3s ease;
    }

    .contact-page-card:hover {
        transform: translateY(-6px);

        border-color: #cfe4f2;

        box-shadow:
            0 16px 35px rgba(23, 105, 170, 0.10);
    }

    .contact-page-icon {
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

    .contact-page-card h2 {
        margin: 0 0 10px;

        color: #1f2933;

        font-size: 22px;

        font-weight: 800;
    }

    .contact-page-card > p {
        margin: 0 0 18px;

        color: #667085;

        font-size: 14px;

        line-height: 1.8;
    }


    /* =========================================
       Phone Numbers
    ========================================= */

    .contact-page-numbers {
        display: flex;

        flex-direction: column;

        gap: 10px;
    }

    .contact-page-numbers a {
        display: block;

        padding: 12px 18px;

        border-radius: 10px;

        background: #eaf4fb;

        color: #1769aa !important;

        text-decoration: none;

        font-size: 17px;

        font-weight: bold;

        direction: ltr;

        transition:
            background 0.25s ease,
            color 0.25s ease,
            transform 0.25s ease;
    }

    .contact-page-numbers a:hover {
        background: #1769aa;

        color: #ffffff !important;

        transform: translateY(-2px);
    }


    /* =========================================
       Single Number
    ========================================= */

    .contact-single-number {
        display: inline-block;

        padding: 13px 24px;

        border-radius: 10px;

        background: #eaf4fb;

        color: #1769aa !important;

        text-decoration: none;

        font-size: 18px;

        font-weight: bold;

        direction: ltr;

        transition:
            background 0.25s ease,
            color 0.25s ease,
            transform 0.25s ease;
    }

    .contact-single-number:hover {
        background: #1769aa;

        color: #ffffff !important;

        transform: translateY(-2px);
    }


    /* =========================================
       Facebook Button
    ========================================= */

    .contact-facebook-button {
        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 8px;

        width: 100%;

        box-sizing: border-box;

        padding: 13px 20px;

        border-radius: 10px;

        background: #eaf4fb;

        color: #1769aa !important;

        text-decoration: none;

        font-size: 16px;

        font-weight: bold;

        transition:
            background 0.25s ease,
            color 0.25s ease,
            transform 0.25s ease,
            box-shadow 0.25s ease;
    }

    .contact-facebook-button:hover {
        background: #1769aa;

        color: #ffffff !important;

        transform: translateY(-2px);

        box-shadow:
            0 8px 18px rgba(23, 105, 170, 0.18);
    }


    /* =========================================
       Services Information
    ========================================= */

    .contact-services-card {
        grid-column: 1 / -1;

        padding: 32px;

        background: #ffffff;

        border: 1px solid #e5edf3;

        border-radius: 20px;

        box-shadow:
            0 8px 25px rgba(0, 0, 0, 0.04);
    }

    .contact-services-title {
        display: flex;

        align-items: center;

        gap: 12px;

        margin-bottom: 25px;
    }

    .contact-services-title-icon {
        width: 52px;

        height: 52px;

        display: flex;

        align-items: center;

        justify-content: center;

        border-radius: 50%;

        background: #eaf4fb;

        font-size: 24px;
    }

    .contact-services-title h2 {
        margin: 0;

        color: #1f2933;

        font-size: 24px;

        font-weight: 800;
    }

    .contact-services-list {
        display: grid;

        grid-template-columns: repeat(2, 1fr);

        gap: 16px;
    }

    .contact-service-item {
        display: flex;

        align-items: flex-start;

        gap: 12px;

        padding: 18px;

        border-radius: 14px;

        background: #f8fafc;

        border: 1px solid #edf2f6;
    }

    .contact-service-item-icon {
        font-size: 22px;

        line-height: 1.4;
    }

    .contact-service-item strong {
        display: block;

        margin-bottom: 4px;

        color: #1f2933;

        font-size: 15px;
    }

    .contact-service-item span {
        color: #667085;

        font-size: 14px;

        line-height: 1.8;
    }


    /* =========================================
       Bottom Call To Action
    ========================================= */

    .contact-page-cta {
        margin-top: 30px;

        padding: 25px 30px;

        border-radius: 18px;

        background:
            linear-gradient(
                135deg,
                #1769aa 0%,
                #125587 100%
            );

        color: #ffffff;

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 25px;
    }

    .contact-page-cta-content h3 {
        margin: 0 0 6px;

        color: #ffffff;

        font-size: 22px;
    }

    .contact-page-cta-content p {
        margin: 0;

        color: #eaf4fb;

        font-size: 14px;

        line-height: 1.8;
    }

    .contact-page-cta-button {
        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 8px;

        padding: 13px 23px;

        border-radius: 10px;

        background: #ffffff;

        color: #1769aa !important;

        text-decoration: none;

        font-size: 15px;

        font-weight: bold;

        white-space: nowrap;

        transition:
            transform 0.25s ease,
            box-shadow 0.25s ease;
    }

    .contact-page-cta-button:hover {
        transform: translateY(-2px);

        box-shadow:
            0 8px 20px rgba(0, 0, 0, 0.15);
    }


    /* =========================================
       Responsive
    ========================================= */

    @media (max-width: 1100px) {

        .contact-page-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }


    @media (max-width: 700px) {

        .contact-page {
            padding: 60px 18px 80px;
        }

        .contact-page-header {
            margin-bottom: 35px;
        }

        .contact-page-header h1 {
            font-size: 31px;
        }

        .contact-page-header p {
            font-size: 15px;
        }

        .contact-page-grid {
            grid-template-columns: 1fr;
        }

        .contact-services-card {
            padding: 22px;
        }

        .contact-services-title h2 {
            font-size: 20px;
        }

        .contact-page-cta {
            flex-direction: column;

            align-items: stretch;

            text-align: center;
        }

        .contact-page-cta-button {
            width: 100%;

            box-sizing: border-box;
        }
    }

</style>


<section class="contact-page">

    <div class="contact-page-container">


        {{-- =====================================
             Page Header
        ====================================== --}}

        <div class="contact-page-header">

            <span class="contact-page-badge">
                COLAGEN
            </span>

            <h1>
                تواصل معنا
            </h1>

            <p>
                نحن جاهزون لاستقبال طلباتكم واستفساراتكم،
                ومساعدتكم في اختيار الأجهزة الطبية والتجميلية
                المناسبة لاحتياجاتكم.
            </p>

        </div>


        {{-- =====================================
             Contact Cards
        ====================================== --}}

        <div class="contact-page-grid">


            {{-- =====================================
                 المبيعات
            ====================================== --}}

            <article class="contact-page-card">

                <div class="contact-page-icon">
                    📞
                </div>

                <h2>
                    قسم المبيعات
                </h2>

                <p>
                    للطلبات والاستفسارات عن الأجهزة والمنتجات.
                </p>

                <div class="contact-page-numbers">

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


            {{-- =====================================
                 الصيانة
            ====================================== --}}

            <article class="contact-page-card">

                <div class="contact-page-icon">
                    🔧
                </div>

                <h2>
                    قسم الصيانة
                </h2>

                <p>
                    للتواصل بخصوص الصيانة والدعم الفني.
                </p>

                <a
                    href="tel:0982599782"
                    class="contact-single-number"
                >
                    0982599782
                </a>

            </article>


            {{-- =====================================
                 الهاتف الأرضي
            ====================================== --}}

            <article class="contact-page-card">

                <div class="contact-page-icon">
                    ☎️
                </div>

                <h2>
                    الهاتف الأرضي
                </h2>

                <p>
                    يمكنكم التواصل معنا عبر أرقام الهاتف الأرضي.
                </p>

                <div class="contact-page-numbers">

                    <a href="tel:0116770994">
                        0116770994
                    </a>

                    <a href="tel:0116776994">
                        0116776994
                    </a>

                </div>

            </article>


            {{-- =====================================
                 Facebook
            ====================================== --}}

            <article class="contact-page-card">

                <div class="contact-page-icon">
                    📘
                </div>

                <h2>
                    صفحتنا على فيسبوك
                </h2>

                <p>
                    تابعونا على فيسبوك لمعرفة آخر المنتجات
                    والعروض والأخبار.
                </p>

                <a
                    href="https://www.facebook.com/profile.php?id=100089327011854"
                    class="contact-facebook-button"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    📘 زيارة صفحة فيسبوك
                </a>

            </article>


            {{-- =====================================
                 معلومات الخدمات
            ====================================== --}}

            <div class="contact-services-card">

                <div class="contact-services-title">

                    <div class="contact-services-title-icon">
                        ℹ️
                    </div>

                    <h2>
                        معلومات الطلب والخدمات
                    </h2>

                </div>


                <div class="contact-services-list">


                    <div class="contact-service-item">

                        <div class="contact-service-item-icon">
                            📍
                        </div>

                        <div>

                            <strong>
                                موقع المتجر
                            </strong>

                            <span>
                                سوريا – محافظة درعا
                            </span>

                        </div>

                    </div>


                    <div class="contact-service-item">

                        <div class="contact-service-item-icon">
                            🚚
                        </div>

                        <div>

                            <strong>
                                الشحن والتوصيل
                            </strong>

                            <span>
                                التوصيل مجاني إلى كافة المحافظات والمدن السورية.
                            </span>

                        </div>

                    </div>


                    <div class="contact-service-item">

                        <div class="contact-service-item-icon">
                            💳
                        </div>

                        <div>

                            <strong>
                                طرق الدفع
                            </strong>

                            <span>
                                الدفع نقدًا أو عبر تطبيق شام كاش.
                            </span>

                        </div>

                    </div>


                    <div class="contact-service-item">

                        <div class="contact-service-item-icon">
                            🎁
                        </div>

                        <div>

                            <strong>
                                الحسم على الكميات
                            </strong>

                            <span>
                                عند طلب أكثر من جهاز يحصل العميل على حسم خاص.
                            </span>

                        </div>

                    </div>


                    <div class="contact-service-item">

                        <div class="contact-service-item-icon">
                            🏥
                        </div>

                        <div>

                            <strong>
                                نوع المنتجات
                            </strong>

                            <span>
                                أجهزة طبية وتجميلية.
                            </span>

                        </div>

                    </div>


                    <div class="contact-service-item">

                        <div class="contact-service-item-icon">
                            👤
                        </div>

                        <div>

                            <strong>
                                طريقة استقبال الطلبات
                            </strong>

                            <span>
                                يتم استقبال الطلبات عبر أرقام قسم المبيعات.
                            </span>

                        </div>

                    </div>


                </div>

            </div>

        </div>


        {{-- =====================================
             Call To Action
        ====================================== --}}

        <div class="contact-page-cta">

            <div class="contact-page-cta-content">

                <h3>
                    جاهز لطلب جهازك؟
                </h3>

                <p>
                    تواصل مع قسم المبيعات وسيساعدك فريقنا في إتمام الطلب.
                </p>

            </div>

            <a
                href="tel:0982859391"
                class="contact-page-cta-button"
            >
                📞 اتصل بالمبيعات
            </a>

        </div>

    </div>

</section>

@endsection