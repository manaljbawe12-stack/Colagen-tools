<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>تسجيل دخول الإدارة | Colagen</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;

            min-height: 100vh;

            display: flex;

            align-items: center;
            justify-content: center;

            padding: 20px;

            background: #f7f9fc;

            font-family:
                Arial,
                Tahoma,
                sans-serif;
        }

        .admin-login {
            width: 100%;
            max-width: 430px;

            padding: 35px;

            background: #ffffff;

            border: 1px solid #e5edf3;

            border-radius: 20px;

            box-shadow:
                0 15px 40px rgba(0, 0, 0, 0.08);
        }

        .admin-logo {
            text-align: center;

            margin-bottom: 25px;
        }

        .admin-logo img {
            width: 150px;
        }

        .admin-login h1 {
            margin: 0 0 10px;

            text-align: center;

            color: #1f2933;

            font-size: 27px;
        }

        .admin-login-subtitle {
            margin: 0 0 25px;

            text-align: center;

            color: #667085;

            font-size: 14px;

            line-height: 1.8;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;

            margin-bottom: 8px;

            color: #1f2933;

            font-size: 14px;

            font-weight: bold;
        }

        .form-group input {
            width: 100%;

            padding: 13px 15px;

            border: 1px solid #dbe5ec;

            border-radius: 10px;

            outline: none;

            font-family: inherit;

            font-size: 14px;
        }

        .form-group input:focus {
            border-color: #1769aa;

            box-shadow:
                0 0 0 3px rgba(23, 105, 170, 0.10);
        }

        .login-button {
            width: 100%;

            padding: 13px;

            border: 0;

            border-radius: 10px;

            background: #1769aa;

            color: #ffffff;

            font-family: inherit;

            font-size: 15px;

            font-weight: bold;

            cursor: pointer;
        }

        .login-button:hover {
            background: #125587;
        }

        .login-error {
            margin-bottom: 18px;

            padding: 12px;

            border-radius: 10px;

            background: #fff1f2;

            color: #b42318;

            font-size: 14px;

            line-height: 1.7;
        }

        .back-home {
            display: block;

            margin-top: 18px;

            text-align: center;

            color: #1769aa;

            font-size: 14px;
        }

    </style>

</head>

<body>

    <div class="admin-login">

        <div class="admin-logo">

            <img
                src="{{ asset('image/logo.jpg') }}"
                alt="Colagen"
            >

        </div>

        <h1>
            لوحة الإدارة
        </h1>

        <p class="admin-login-subtitle">
            تسجيل الدخول لإدارة منتجات Colagen
        </p>

        @if ($errors->any())

            <div class="login-error">

                {{ $errors->first() }}

            </div>

        @endif

        <form
            method="POST"
            action="{{ route('admin.login.submit') }}"
        >

            @csrf

            <div class="form-group">

                <label for="email">
                    البريد الإلكتروني
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >

            </div>

            <div class="form-group">

                <label for="password">
                    كلمة المرور
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                >

            </div>

            <button
                type="submit"
                class="login-button"
            >
                تسجيل الدخول
            </button>

        </form>

        <a
            href="{{ url('/') }}"
            class="back-home"
        >
            ← العودة إلى الموقع
        </a>

    </div>

</body>

</html>