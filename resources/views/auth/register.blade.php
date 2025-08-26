<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ثبت‌نام - طلای ناب</title>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700;900&display=swap" rel="stylesheet" />
    <style>
        :root {
            --primary-blue: #003049;
            --secondary-gold: #ffd700;
            --text-light: #f5f9fa;
            --background-dark: #1a1a2e;
            --form-bg: #2a2a4a;
            --border-color: #005f73;
            --button-hover: #ffc400;
            --input-focus-border: #007bff;
        }

        body {
            font-family: 'Vazirmatn', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--background-dark) 100%);
            color: var(--text-light);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: right;
            direction: rtl;
        }

        .container {
            background-color: var(--form-bg);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 450px;
            box-sizing: border-box;
            border: 1px solid var(--border-color);
        }

        h2 {
            text-align: center;
            color: var(--secondary-gold);
            margin-bottom: 30px;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 16px;
            color: var(--text-light);
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            background-color: #3f3f6e;
            color: var(--text-light);
            font-size: 16px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }

        input::placeholder {
            color: #ccc;
        }

        input:focus {
            outline: none;
            border-color: var(--input-focus-border);
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: var(--secondary-gold);
            color: var(--primary-blue);
            border: none;
            border-radius: 5px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            margin-top: 20px;
        }

        button:hover {
            background-color: var(--button-hover);
            transform: translateY(-2px);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            font-size: 15px;
            color: var(--text-light);
        }

        .login-link a {
            color: var(--secondary-gold);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s ease;
        }

        .login-link a:hover {
            color: var(--button-hover);
            text-decoration: underline;
        }

        .error-message {
            background-color: #ff4d4d;
            color: white;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>ثبت‌نام در طلای اسپارک کد</h2>

        {{-- نمایش ارورها --}}
        @if ($errors->any())
            <div class="error-message">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">نام کاربری:</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="نام کاربری خود را وارد کنید"
                    required
                    value="{{ old('name') }}"
                />
            </div>

            <div class="form-group">
                <label for="email">ایمیل:</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="ایمیل خود را وارد کنید"
                    required
                    value="{{ old('email') }}"
                />
            </div>

            <div class="form-group">
                <label for="password">رمز عبور:</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="رمز عبور خود را وارد کنید"
                    required
                />
            </div>

            <div class="form-group">
                <label for="password_confirmation">تکرار رمز عبور:</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="رمز عبور را دوباره وارد کنید"
                    required
                />
            </div>

            <button type="submit">ثبت‌نام</button>
        </form>

        <div class="login-link">
            حساب کاربری دارید؟ <a href="{{ route('login.form') }}">وارد شوید</a>
        </div>
    </div>
</body>
</html>
