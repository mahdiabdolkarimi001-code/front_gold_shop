<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحه برداشت</title>
    <style>
        /* استایل‌های CSS در اینجا قرار می‌گیرند */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Vazirmatn', sans-serif; /* فونت فارسی */
            background: linear-gradient(to left, #000c1a, #001f3f); /* گرادیان تیره */
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
            overflow: hidden; /* برای جلوگیری از اسکرول اضافه */
        }

        .container {
            background-color: rgba(0, 0, 0, 0.5); /* پس‌زمینه کمی شفاف */
            padding: 40px 50px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 200, 255, 0.2); /* سایه ملایم آبی */
            animation: fadeIn 1s ease-in-out; /* انیمیشن ورود */
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo img {
            max-width: 180px; /* اندازه بزرگتر لوگو */
            margin-bottom: 30px;
            filter: drop-shadow(0 0 15px rgba(0, 200, 255, 0.7)); /* افکت نئونی */
        }

        h1 {
            font-size: 2.5em; /* اندازه بزرگتر عنوان */
            margin-bottom: 20px;
            text-shadow: 0 0 10px rgba(0, 200, 255, 0.7); /* سایه متن */
        }

        p {
            font-size: 1.2em;
            line-height: 1.6;
            max-width: 500px;
            margin: 0 auto;
        }

        /* افکت Hover برای صفحه */
        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 200, 255, 0.3);
        }

        /* اضافه کردن فونت فارسی */
        @font-face {
            font-family: 'Vazirmatn';
            src: url('vazirmatn.woff2') format('woff2'); /* مسیر احتمالی فونت */
            font-weight: normal;
            font-style: normal;
        }
    </style>
    
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/fontsource/fonts/vazirmatn/latest/variable.css">
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="{{ asset('storage/images/logo.png') }}" alt="لوگوی شرکت">
        </div>
        <h1>صفحه برداشت</h1>
        <p>
            این قابلیت به‌زودی اضافه خواهد شد. ما در حال کار روی ارائه بهترین تجربه برای شما هستیم!
        </p>
    </div>
</body>
</html>
