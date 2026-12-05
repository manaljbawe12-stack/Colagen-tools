@extends('layouts.app')

@section('title', 'من نحن | Colagen')

@section('content')

<style>

    /* =========================================
       About Page
    ========================================= */

    .about-page {
        padding: 80px 30px 100px;
        background: #f8fafc;
    }

    .about-page-container {
        max-width: 1400px;
        margin: 0 auto;
    }


    /* =========================================
       Header
    ========================================= */

    .about-page-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .about-page-badge {
        display: inline-block;

        padding: 7px 17px;
        margin-bottom: 12px;

        border-radius: 30px;

        background: #eaf4fb;
        color: #1769aa;

        font-size: 13px;
        font-weight: bold;
    }

    .about-page-header h1 {
        margin: 0 0 15px;

        color: #1f2933;

        font-size: 40px;
        font-weight: 800;

        line-height: 1.5;
    }

    .about-page-header p {
        max-width: 760px;

        margin: 0 auto;

        color: #667085;

        font-size: 16px;
        line-height: 2;
    }


    /* =========================================
       Main About Card
    ========================================= */

    .about-main-card {
        display: grid;

        grid-template-columns: 1.1fr 0.9fr;

        gap: 40px;

        padding: 40px;

        background: #ffffff;

        border: 1px solid #e5edf3;

        border-radius: 24px;

        box-shadow:
            0 12px 35px rgba(0, 0, 0, 0.05);

        margin-bottom: 30px;
    }

    .about-main-content {
        text-align: right;
    }

    .about-main-content h2 {
        margin: 0 0 20px;

        color: #1f2933;

        font-size: 30px;
        font-weight: 800;

        line-height: 1.5;
    }

    .about-main-content p {
        margin: 0 0 18px;

        color: #667085;

        font-size: 16px;

        line-height: 2;
    }

    .about-main-content strong {
        color: #1769aa;
    }


    /* =========================================
       Highlights
    ========================================= */

    .about-highlights {
        display: flex;

        flex-direction: column;

        gap: 16px;
    }

    .about-highlight-card {
        display: flex;

        align-items: center;

        gap: 15px;

        padding: 20px;

        background: #f8fafc;

        border: 1px solid #e7eef4;

        border-radius: 16px;

        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease;
    }

    .about-highlight-card:hover {
        transform: translateY(-4px);

        box-shadow:
            0 12px 25px rgba(23, 105, 170, 0.08);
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
    }

    .about-highlight-card h3 {
        margin: 0 0 5px;

        color: #1f2933;

        font-size: 17px;

        font-weight: 800;
    }

    .about-highlight-card p {
        margin: 0;

        color: #667085;

        font-size: 14px;

        line-height: 1.8;
    }


    /* =========================================
       Values
    ========================================= */

    .about-values {
        display: grid;

        grid-template-columns: repeat(3, 1fr);

        gap: 22px;

        margin-bottom: 30px;
    }

    .about-value-card {
        padding: 30px 24px;

        background: #ffffff;

        border: 1px solid #e5edf3;

        border-radius: 18px;

        text-align: center;

        box-shadow:
            0 8px 25px rgba(0, 0, 0, 0.04);
    }

    .about-value-icon {
        width: 62px;
        height: 62px;

        margin: 0 auto 15px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 50%;

        background: #eaf4fb;

        font-size: 28px;
    }

    .about-value-card h3 {
        margin: 0 0 8px;

        color: #1f2933;

        font-size: 19px;

        font-weight: 800;
    }

    .about-value-card p {
        margin: 0;

        color: #667085;

        font-size: 14px;

        line-height: 1.9;
    }


    /* =========================================
       Shipping Banner
    ========================================= */

    .about-banner {
        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 25px;

        padding: 28px 32px;

        border-radius: 18px;

        background:
            linear-gradient(
                135deg,
                #1769aa 0%,
                #125587 100%
            );

        color: #ffffff;
    }

    .about-banner-content h3 {
        margin: 0 0 7px;

        color: #ffffff;

        font-size: 23px;
    }

    .about-banner-content p {
        margin: 0;

        color: #eaf4fb;

        font-size: 14px;

        line-height: 1.9;
    }

    .about-banner-button {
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

    .about-banner-button:hover {
        transform: translateY(-2px);

        box-shadow:
            0 8px 20px rgba(0, 0, 0, 0.15);
    }


    /* =========================================
       Responsive
    ========================================= */

    @media (max-width: 1000px) {

        .about-main-card {
            grid-template-columns: 1fr;
        }

        .about-values {
            grid-template-columns: repeat(2, 1fr);
        }
    }


    @media (max-width: 700px) {

        .about-page {
            padding: 60px 18px 80px;
        }

        .about-page-header {
            margin-bottom: 35px;
        }

        .about-page-header h1 {
            font-size: 31px;
        }

        .about-page-header p {
            font-size: 15px;
        }

        .about-main-card {
            padding: 24px 20px;

            gap: 25px;
        }

        .about-main-content h2 {
            font-size: 25px;
        }

        .about-main-content p {
            font-size: 15px;
        }

        .about-values {
            grid-template-columns: 1fr;
        }

        .about-banner {
            flex-direction: column;

            align-items: stretch;

            text-align: center;
        }

        .about-banner-button {
            width: 100%;

            box-sizing: border-box;
        }
    }

</style>


<section class="about-page">

    <div class="about-page-container">


        {{-- =====================================
             Page Header
        ====================================== --}}

        <div class="about-page-header">

            <span class="about-page-badge">
                COLAGEN
            </span>

            <h1>
                من نحن
            </h1>

            <p>
                تعرف على Colagen وخدماتنا في مجال الأجهزة
                الطبية والتجميلية.
            </p>

        </div>


        {{-- =====================================
             Main About Content
        ====================================== --}}

        <div class="about-main-card">

            <div class="about-main-content">

                <h2>
                    Colagen للأجهزة الطبية والتجميلية
                </h2>

                <p>
                    <strong>
                        Colagen
                    </strong>
                    متجر متخصص في بيع الأجهزة الطبية والتجميلية،
                    ونوفر مجموعة من الأجهزة والتقنيات التي تلبي
                    احتياجات العيادات والمراكز المتخصصة.
                </p>

                <p>
                    يقع متجرنا في
                    <strong>
                        سوريا – محافظة درعا
                    </strong>
                    ، ونسعى إلى توفير أجهزة وتجهيزات مناسبة
                    للاستخدامات الطبية والتجميلية.
                </p>

                <p>
                    كما نوفر خدمة
                    <strong>
                        الشحن والتوصيل المجاني
                    </strong>
                    إلى كافة المحافظات والمدن السورية.
                </p>

            </div>


            <div class="about-highlights">

                <div class="about-highlight-card">

                    <div class="about-highlight-icon">
                        🏥
                    </div>

                    <div>

                        <h3>
                            أجهزة طبية وتجميلية
                        </h3>

                        <p>
                            منتجات وأجهزة مخصصة للاستخدامات الطبية والتجميلية.
                        </p>

                    </div>

                </div>


                <div class="about-highlight-card">

                    <div class="about-highlight-icon">
                        📍
                    </div>

                    <div>

                        <h3>
                            موقع المتجر
                        </h3>

                        <p>
                            سوريا – محافظة درعا
                        </p>

                    </div>

                </div>


                <div class="about-highlight-card">

                    <div class="about-highlight-icon">
                        📞
                    </div>

                    <div>

                        <h3>
                            استقبال الطلبات
                        </h3>

                        <p>
                            يتم استقبال الطلبات عبر أرقام قسم المبيعات.
                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================
             Values
        ====================================== --}}

        <div class="about-values">


            <div class="about-value-card">

                <div class="about-value-icon">
                    🚚
                </div>

                <h3>
                    توصيل مجاني
                </h3>

                <p>
                    شحن وتوصيل مجاني إلى كافة المحافظات والمدن السورية.
                </p>

            </div>


            <div class="about-value-card">

                <div class="about-value-icon">
                    💳
                </div>

                <h3>
                    طرق دفع مرنة
                </h3>

                <p>
                    الدفع نقدًا أو بالتقسيط.
                </p>

            </div>


            <div class="about-value-card">

                <div class="about-value-icon">
                    🎁
                </div>

                <h3>
                    حسم على الكميات
                </h3>

                <p>
                    عند طلب أكثر من جهاز يحصل العميل على حسم خاص.
                </p>

            </div>

        </div>


        {{-- =====================================
             Bottom Banner
        ====================================== --}}

        <div class="about-banner">

            <div class="about-banner-content">

                <h3>
                    هل لديك استفسار عن أحد الأجهزة؟
                </h3>

                <p>
                    تواصل مع قسم المبيعات لمعرفة التفاصيل
                    وإتمام طلبك.
                </p>

            </div>

            <a
                href="{{ route('contact') }}"
                class="about-banner-button"
            >
                📞 تواصل معنا
            </a>

        </div>

    </div>

</section>

@endsection