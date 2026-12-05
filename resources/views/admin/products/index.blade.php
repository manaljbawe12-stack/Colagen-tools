@extends('layouts.app')

@section('title', 'إدارة المنتجات')

@section('content')

<div class="section">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">

        <h1>
            إدارة المنتجات
        </h1>


        <a href="{{ route('admin.products.create') }}"
           class="product-btn">

            + إضافة جهاز جديد

        </a>

    </div>


    @if(session('success'))

        <div style="
            background:#eaf4fb;
            color:#1769aa;
            padding:15px;
            border-radius:10px;
            margin-bottom:20px;
        ">

            {{ session('success') }}

        </div>

    @endif



    <div class="products-grid">


        @foreach($products as $product)


            <div class="product-card">


                <div class="product-image">

                    @if ($product->main_image)

                    @if (str_starts_with($product->main_image, 'image/'))
                
                        <img
                            src="{{ asset($product->main_image) }}"
                            alt="{{ $product->name }}"
                        >
                
                    @else
                
                        <img
                            src="{{ asset('storage/' . $product->main_image) }}"
                            alt="{{ $product->name }}"
                        >
                
                    @endif
                
                @else

                        <div class="product-image-placeholder">
                            📦
                        </div>

                    @endif


                </div>
                <p>
                    السعر:
                
                    @if($product->price !== null)
                
                        {{ number_format($product->price, 0) }} ل.س
                
                    @else
                
                        <span style="color:#1769aa;">
                            عند الطلب
                        </span>
                
                    @endif
                
                </p>



                <div class="product-content">


                    <h3>
                        {{ $product->name }}
                    </h3>


                    <p>
                        التصنيف:
                        {{ $product->category->name ?? '-' }}
                    </p>


                    <div style="margin-top:20px;">


                        <a href="{{ route('admin.products.edit',$product->id) }}"
                           class="product-btn">

                            تعديل

                        </a>



                        <form
                            action="{{ route('admin.products.destroy',$product->id) }}"
                            method="POST"
                            style="display:inline;"
                        >

                            @csrf
                            @method('DELETE')


                            <button
                                type="submit"
                                class="product-btn"
                                style="background:#b42318;"
                                onclick="return confirm('هل تريد حذف الجهاز؟')"
                            >

                                حذف

                            </button>


                        </form>


                    </div>


                </div>


            </div>


        @endforeach


    </div>


</div>


@endsection