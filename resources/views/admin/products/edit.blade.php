@extends('layouts.app')

@section('title', 'تعديل الجهاز')

@section('content')

<style>

    .admin-product-edit {
        max-width: 1000px;
        margin: 60px auto;
        padding: 0 25px;
        direction: rtl;
    }

    .admin-product-header {
        margin-bottom: 30px;
    }

    .admin-product-header h1 {
        margin: 0 0 10px;
        color: #1f2933;
        font-size: 34px;
        font-weight: 800;
    }

    .admin-product-header p {
        color: #667085;
        font-size: 17px;
    }

    .admin-product-errors {
        background: #ffe8e8;
        color: #b42318;
        padding: 18px;
        border-radius: 12px;
        margin-bottom: 25px;
        border: 1px solid #f5c2c2;
    }

    .admin-product-errors ul {
        margin: 0;
        padding-right: 22px;
    }

    .admin-product-form {
        background: #fff;
        padding: 35px;
        border-radius: 20px;
        border: 1px solid #e5edf3;
        box-shadow: 0 10px 30px rgba(0,0,0,.06);
    }

    .admin-form-group {
        margin-bottom: 24px;
    }

    .admin-form-group label {
        display: block;
        margin-bottom: 9px;
        color: #1f2933;
        font-size: 17px;
        font-weight: 700;
    }

    .admin-form-group input[type=text],
    .admin-form-group input[type=number],
    .admin-form-group select,
    .admin-form-group textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 14px 16px;
        border: 1px solid #dbe5ec;
        border-radius: 11px;
        background: #f8fafc;
        font-size: 17px;
        outline: none;
        transition: .25s;
    }

    .admin-form-group input:focus,
    .admin-form-group select:focus,
    .admin-form-group textarea:focus {
        background: #fff;
        border-color: #1769aa;
        box-shadow: 0 0 0 3px rgba(23,105,170,.1);
    }

    .admin-form-group textarea {
        min-height: 130px;
        resize: vertical;
    }

    .admin-form-group textarea[name=description] {
        min-height: 190px;
    }

    .current-image {
        width: 220px;
        height: 220px;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #dbe5ec;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .current-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .admin-file-input {
        width: 100%;
        box-sizing: border-box;
        padding: 13px;
        border: 1px dashed #b8d2e3;
        border-radius: 11px;
        background: #f8fafc;
        font-size: 16px;
    }

    .admin-form-help {
        margin-top: 8px;
        color: #667085;
        font-size: 14px;
    }

    .admin-active-option {
        display: flex !important;
        align-items: center;
        gap: 10px;
        font-size: 17px !important;
        cursor: pointer;
    }

    .admin-active-option input {
        width: 19px;
        height: 19px;
        accent-color: #1769aa;
    }

    .buttons {
        display: flex;
        gap: 15px;
        margin-top: 10px;
    }

    .save-btn,
    .cancel-btn {
        flex: 1;
        padding: 15px;
        border-radius: 11px;
        text-align: center;
        text-decoration: none;
        font-size: 17px;
        font-weight: 700;
    }

    .save-btn {
        background: #1769aa;
        color: #fff;
        border: 0;
        cursor: pointer;
    }

    .save-btn:hover {
        background: #125587;
    }

    .cancel-btn {
        background: #eef4f8;
        color: #1769aa;
        border: 1px solid #dbe5ec;
    }

    @media(max-width:700px){
        .admin-product-edit{
            padding:0 16px;
        }

        .admin-product-form{
            padding:22px;
        }

        .buttons{
            flex-direction:column;
        }

        .current-image{
            width:100%;
            height:260px;
        }
    }

</style>

<div class="admin-product-edit">

    <div class="admin-product-header">
        <h1>تعديل الجهاز</h1>
        <p>يمكنك تعديل بيانات الجهاز أو استبدال صورته.</p>
    </div>

    @if ($errors->any())
        <div class="admin-product-errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update',$product) }}" method="POST" enctype="multipart/form-data" class="admin-product-form">

        @csrf
        @method('PUT')

        <div class="admin-form-group">
            <label>التصنيف</label>
            <select name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id',$product->category_id)==$category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="admin-form-group">
            <label>اسم الجهاز</label>
            <input type="text" name="name" value="{{ old('name',$product->name) }}" required>
        </div>

        <div class="admin-form-group">
            <label>الشركة</label>
            <input type="text" name="brand" value="{{ old('brand',$product->brand) }}">
        </div>

        <div class="admin-form-group">
            <label>الموديل</label>
            <input type="text" name="model" value="{{ old('model',$product->model) }}">
        </div>

        <div class="admin-form-group">
            <label>الوصف المختصر</label>
            <textarea name="short_description">{{ old('short_description',$product->short_description) }}</textarea>
        </div>

        <div class="admin-form-group">
            <label>الوصف الكامل</label>
            <textarea name="description">{{ old('description',$product->description) }}</textarea>
        </div>

        <div class="admin-form-group">
            <label>السعر</label>
            <input type="number" name="price" value="{{ old('price',$product->price) }}" step="0.01" min="0" placeholder="اتركه فارغًا إذا كان السعر عند الطلب">
            <div class="admin-form-help">عند ترك السعر فارغًا سيظهر في المتجر: <strong>السعر عند الطلب</strong></div>
        </div>

        @if($product->main_image)
            <div class="admin-form-group">
                <label>الصورة الحالية</label>
                <div class="current-image">
                    <img src="{{ str_starts_with($product->main_image,'products/') ? asset('storage/'.$product->main_image) : asset($product->main_image) }}" alt="{{ $product->name }}">
                </div>
            </div>
        @endif

        <div class="admin-form-group">
            <label>استبدال الصورة</label>
            <input type="file" name="main_image" class="admin-file-input" accept="image/*">
            <div class="admin-form-help">اترك الحقل فارغًا للاحتفاظ بالصورة الحالية.</div>
        </div>

        <div class="admin-form-group">
            <label class="admin-active-option">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active',$product->is_active))>
                <span>ظاهر في المتجر</span>
            </label>
        </div>

        <div class="buttons">
            <button type="submit" class="save-btn">💾 حفظ التعديلات</button>
            <a href="{{ route('admin.products.index') }}" class="cancel-btn">إلغاء</a>
        </div>

    </form>

</div>

@endsection