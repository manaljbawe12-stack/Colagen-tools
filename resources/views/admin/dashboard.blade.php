@extends('layouts.app')

@section('title', 'لوحة التحكم | Colagen')

@section('content')

<style>

    .admin-dashboard {
        max-width: 1200px;

        margin: 70px auto;

        padding: 0 25px;
    }

    .admin-dashboard-header {
        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 20px;

        margin-bottom: 30px;
    }

    .admin-dashboard-header h1 {
        margin: 0;

        color: #1f2933;

        font-size: 32px;
    }

    .admin-dashboard-header p {
        margin: 8px 0 0;

        color: #667085;
    }

    .admin-logout {
        padding: 11px 18px;

        border: 0;

        border-radius: 10px;

        background: #eef2f6;

        color: #1f2933;

        font-family: inherit;

        font-weight: bold;

        cursor: pointer;
    }

    .admin-card {
        padding: 30px;

        background: #ffffff;

        border: 1px solid #e5edf3;

        border-radius: 18px;

        box-shadow:
            0 8px 25px rgba(0, 0, 0, 0.05);
    }

    .admin-card h2 {
        margin-top: 0;

        color: #1769aa;
    }

</style>

<section class="admin-dashboard">

    <div class="admin-dashboard-header">

        <div>

            <h1>
                لوحة التحكم
            </h1>

            <p>
                مرحبًا {{ auth()->user()->name }}
            </p>

        </div>

        <form
            method="POST"
            action="{{ route('admin.logout') }}"
        >

            @csrf

            <button
                type="submit"
                class="admin-logout"
            >
                تسجيل الخروج
            </button>

        </form>

    </div>

    <div class="admin-card">

        <h2>
            إدارة Colagen
        </h2>

        <p>
            تم تسجيل الدخول بنجاح.
        </p>

        <p>
            الخطوة التالية ستكون إضافة إدارة المنتجات:
            إضافة، تعديل، إخفاء وحذف الأجهزة.
        </p>

    </div>

</section>

@endsection