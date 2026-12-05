@extends('layouts.app')

@section('title', 'إضافة جهاز جديد')

@section('content')

<style>

    /* ================================
       صفحة إضافة الجهاز
    ================================= */

    .admin-product-create {
        max-width: 1000px;
        margin: 60px auto;
        padding: 0 25px;
        direction: rtl;
    }


    /* ================================
       عنوان الصفحة
    ================================= */

    .admin-product-header {
        margin-bottom: 30px;
    }

    .admin-product-header h1 {
        margin: 0 0 10px;

        color: #1f2933;

        font-size: 34px;
        font-weight: 800;

        line-height: 1.5;
    }

    .admin-product-header p {
        margin: 0;

        color: #667085;

        font-size: 17px;
        line-height: 1.8;
    }


    /* ================================
       رسائل الأخطاء
    ================================= */

    .admin-product-errors {
        background: #ffe8e8;
        color: #b42318;

        padding: 18px 22px;

        border-radius: 12px;

        margin-bottom: 25px;

        border: 1px solid #f5c2c2;

        font-size: 16px;

        line-height: 1.8;
    }

    .admin-product-errors ul {
        margin: 0;
        padding-right: 22px;
    }


    /* ================================
       نموذج الجهاز
    ================================= */

    .admin-product-form {
        background: #ffffff;

        padding: 35px;

        border-radius: 20px;

        border: 1px solid #e5edf3;

        box-shadow:
            0 10px 30px rgba(0, 0, 0, 0.06);
    }


    /* ================================
       الحقول
    ================================= */

    .admin-form-group {
        margin-bottom: 25px;
    }

    .admin-form-group label {
        display: block;

        margin-bottom: 9px;

        color: #1f2933;

        font-size: 17px;

        font-weight: 700;

        line-height: 1.6;
    }


    /* ================================
       المدخلات
    ================================= */

    .admin-form-group input[type="text"],
    .admin-form-group input[type="number"],
    .admin-form-group select,
    .admin-form-group textarea {
        width: 100%;

        box-sizing: border-box;

        padding: 14px 16px;

        border: 1px solid #dbe5ec;

        border-radius: 11px;

        background: #f8fafc;

        color: #1f2933;

        font-family: inherit;

        font-size: 17px;

        line-height: 1.7;

        outline: none;

        transition:
            border-color 0.25s ease,
            background 0.25s ease,
            box-shadow 0.25s ease;
    }


    .admin-form-group input[type="text"]:focus,
    .admin-form-group input[type="number"]:focus,
    .admin-form-group select:focus,
    .admin-form-group textarea:focus {

        background: #ffffff;

        border-color: #1769aa;

        box-shadow:
            0 0 0 3px rgba(23, 105, 170, 0.10);
    }


    /* ================================
       القوائم
    ================================= */

    .admin-form-group select {
        cursor: pointer;
    }


    /* ================================
       أوصاف الحقول
    ================================= */

    .admin-form-help {
        margin-top: 8px;

        color: #667085;

        font-size: 14px;

        line-height: 1.8;
    }


    /* ================================
       الوصف
    ================================= */

    .admin-form-group textarea {
        min-height: 125px;

        resize: vertical;
    }

    .admin-form-group textarea[name="description"] {
        min-height: 180px;
    }


    /* ================================
       رفع الصورة
    ================================= */

    .admin-file-input {
        width: 100%;

        box-sizing: border-box;

        padding: 13px;

        border: 1px dashed #b8d2e3;

        border-radius: 11px;

        background: #f8fafc;

        color: #1f2933;

        font-family: inherit;

        font-size: 16px;

        cursor: pointer;
    }


    /* ================================
       السعر
    ================================= */

    .admin-price-note {
        margin-top: 8px;

        color: #1769aa;

        font-size: 15px;

        line-height: 1.8;

        font-weight: 600;
    }


    /* ================================
       خيار الظهور
    ================================= */

    .admin-active-option {
        display: flex !important;

        align-items: center;

        gap: 10px;

        cursor: pointer;

        font-size: 17px !important;
    }

    .admin-active-option input {
        width: 19px;

        height: 19px;

        cursor: pointer;

        accent-color: #1769aa;
    }


    /* ================================
       زر الحفظ
    ================================= */

    .admin-submit-button {
        width: 100%;

        padding: 15px 25px;

        border: 0;

        border-radius: 11px;

        background: #1769aa;

        color: #ffffff;

        font-family: inherit;

        font-size: 18px;

        font-weight: 700;

        cursor: pointer;

        transition:
            background 0.25s ease,
            transform 0.25s ease,
            box-shadow 0.25s ease;
    }

    .admin-submit-button:hover {
        background: #125587;

        transform: translateY(-2px);

        box-shadow:
            0 8px 20px rgba(23, 105, 170, 0.20);
    }


    /* ================================
       Mobile
    ================================= */

    @media (max-width: 700px) {

        .admin-product-create {
            margin: 40px auto;

            padding: 0 16px;
        }

        .admin-product-header h1 {
            font-size: 28px;
        }

        .admin-product-header p {
            font-size: 15px;
        }

        .admin-product-form {
            padding: 22px;
        }

        .admin-form-group label {
            font-size: 16px;
        }

        .admin-form-group input[type="text"],
        .admin-form-group input[type="number"],
        .admin-form-group select,
        .admin-form-group textarea {
            font-size: 16px;

            padding: 13px 14px;
        }

        .admin-submit-button {
            font-size: 17px;
        }
    }

</style>


<div class="admin-product-create">


    {{-- ================================
         عنوان الصفحة
    ================================= --}}

    <div class="admin-product-header">

        <h1>
            إضافة جهاز جديد
        </h1>

        <p>
            أدخل معلومات الجهاز والصورة ليظهر في متجر Colagen.
        </p>

    </div>


    {{-- ================================
         رسائل الأخطاء
    ================================= --}}

    @if ($errors->any())

        <div class="admin-product-errors">

            <ul>

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- ================================
         النموذج
    ================================= --}}

    <form
        action="{{ route('admin.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="admin-product-form"
    >

        @csrf


        {{-- التصنيف --}}

        <div class="admin-form-group">

            <label for="category_id">
                التصنيف
            </label>

            <select
                name="category_id"
                id="category_id"
                required
            >

                <option value="">
                    اختر التصنيف
                </option>

                @foreach($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        @selected(old('category_id') == $category->id)
                    >

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>

        </div>


        {{-- اسم الجهاز --}}

        <div class="admin-form-group">

            <label for="name">
                اسم الجهاز
            </label>

            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name') }}"
                placeholder="أدخل اسم الجهاز"
                required
            >

        </div>


        {{-- الشركة --}}

        <div class="admin-form-group">

            <label for="brand">
                الشركة
            </label>

            <input
                type="text"
                name="brand"
                id="brand"
                value="{{ old('brand') }}"
                placeholder="أدخل اسم الشركة"
            >

        </div>


        {{-- الموديل --}}

        <div class="admin-form-group">

            <label for="model">
                الموديل
            </label>

            <input
                type="text"
                name="model"
                id="model"
                value="{{ old('model') }}"
                placeholder="أدخل موديل الجهاز"
            >

        </div>


        {{-- الوصف المختصر --}}

        <div class="admin-form-group">

            <label for="short_description">
                الوصف المختصر
            </label>

            <textarea
                name="short_description"
                id="short_description"
                placeholder="اكتب وصفًا مختصرًا للجهاز..."
            >{{ old('short_description') }}</textarea>

        </div>


        {{-- الوصف الكامل --}}

        <div class="admin-form-group">

            <label for="description">
                الوصف الكامل
            </label>

            <textarea
                name="description"
                id="description"
                placeholder="اكتب جميع تفاصيل ومواصفات الجهاز..."
            >{{ old('description') }}</textarea>

        </div>


        {{-- السعر --}}

        <div class="admin-form-group">

            <label for="price">
                السعر
            </label>

            <input
                type="number"
                name="price"
                id="price"
                value="{{ old('price') }}"
                step="0.01"
                min="0"
                placeholder="اتركه فارغًا إذا كان السعر عند الطلب"
            >

            <div class="admin-price-note">

                اترك السعر فارغًا ليظهر في المتجر:
                <strong>السعر عند الطلب</strong>

            </div>

        </div>


        {{-- صورة الجهاز --}}

        <div class="admin-form-group">

            <label for="main_image">
                صورة الجهاز
            </label>

            <input
                type="file"
                name="main_image"
                id="main_image"
                class="admin-file-input"
                accept="image/*"
            >

            <div class="admin-form-help">

                يفضل استخدام صورة واضحة وعالية الجودة للجهاز.

            </div>

        </div>


        {{-- حالة الجهاز --}}

        <div class="admin-form-group">

            <label class="admin-active-option">

                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', true))
                >

                <span>
                    ظاهر في المتجر
                </span>

            </label>

        </div>


        {{-- زر الحفظ --}}

        <button
            type="submit"
            class="admin-submit-button"
        >

            حفظ الجهاز

        </button>


    </form>

</div>

@endsection