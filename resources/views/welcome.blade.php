
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحه اصلی سایت طلا</title>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Vazirmatn', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f0f2f5;
            color: #333;
            direction: rtl;
            text-align: right;
        }
        .navbar {
            background-color: #003049; /* Dark blue, inspired by gold and luxury */
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand {
            color: #ffd700; /* Gold color */
            font-size: 28px;
            font-weight: 900;
            text-decoration: none;
            letter-spacing: 1px;
        }
        .nav-buttons {
            display: flex;
            gap: 20px;
        }
        .nav-button {
            background-color: #ffd700; /* Gold color */
            color: #003049; /* Dark blue */
            padding: 10px 25px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }
        .nav-button:hover {
            background-color: #e6c200; /* Slightly darker gold on hover */
            transform: translateY(-2px);
        }
        .nav-button:active {
            transform: translateY(0);
        }
        .hero-section {
            background: linear-gradient(135deg, #003049, #005f73); /* Gradient from dark blue to teal */
            color: #fff;
            text-align: center;
            padding: 100px 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 400px;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://via.placeholder.com/1500x800/ffd700/003049?text=Gold+Pattern'); /* Placeholder for a subtle gold pattern */
            background-size: cover;
            opacity: 0.1;
            z-index: 0;
        }
        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
        }
        .hero-title {
            font-size: 56px;
            font-weight: 900;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        .hero-subtitle {
            font-size: 24px;
            font-weight: 400;
            line-height: 1.6;
            margin-bottom: 40px;
            opacity: 0.9;
        }
        .cta-button {
            background-color: #ffd700; /* Gold color */
            color: #003049; /* Dark blue */
            padding: 15px 40px;
            border: none;
            border-radius: 10px;
            font-size: 20px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }
        .cta-button:hover {
            background-color: #e6c200;
            transform: translateY(-3px);
        }
        .features-section {
            padding: 80px 50px;
            text-align: center;
            background-color: #fff;
        }
        .section-title {
            font-size: 42px;
            font-weight: 900;
            color: #003049;
            margin-bottom: 60px;
            position: relative;
            display: inline-block;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            right: 50%;
            transform: translateX(50%);
            width: 80px;
            height: 5px;
            background-color: #ffd700;
            border-radius: 3px;
        }
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .feature-item {
            background-color: #f9f9f9;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
        }
        .feature-icon {
            font-size: 60px;
            color: #ffd700;
            margin-bottom: 20px;
        }
        .feature-title {
            font-size: 28px;
            font-weight: 700;
            color: #005f73;
            margin-bottom: 15px;
        }
        .feature-description {
            font-size: 18px;
            line-height: 1.7;
            color: #555;
        }
        .footer {
            background-color: #003049;
            color: #e0f2f1;
            text-align: center;
            padding: 40px 20px;
            font-size: 16px;
            line-height: 1.6;
        }
        .footer-links a {
            color: #ffd700;
            text-decoration: none;
            margin: 0 15px;
            transition: color 0.3s ease;
        }
        .footer-links a:hover {
            color: #fff;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="#" class="navbar-brand">طلای اسپارک کد</a>
        <div class="nav-buttons">
            <a href="/register" class="nav-button">ثبت نام</a>
            <a href="/login" class="nav-button">ورود</a>
        </div>
    </nav>

    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">به دنیای طلای اسپارک کد خوش آمدید</h1>
            <p class="hero-subtitle">
                تجربه‌ای بی‌نظیر از خرید و فروش طلا و جواهرات با بهترین کیفیت و قیمت‌ها. 
                همین امروز به ما بپیوندید و درخشش طلا را تجربه کنید.
            </p>
            <a href="/products" class="cta-button">مشاهده محصولات</a>
        </div>
    </section>

    <section class="features-section">
        <h2 class="section-title">چرا طلای اسپارک کد؟</h2>
        <div class="feature-grid">
            <div class="feature-item">
                <div class="feature-icon">✨</div>
                <h3 class="feature-title">تنوع بی‌نظیر</h3>
                <p class="feature-description">
                    مجموعه‌ای وسیع از زیورآلات و شمش‌های طلا برای هر سلیقه و نیازی.
                </p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🛡️</div>
                <h3 class="feature-title">امنیت و اصالت</h3>
                <p class="feature-description">
                    تمامی محصولات ما دارای گواهی اصالت و ضمانت بازگشت هستند.
                </p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">💎</div>
                <h3 class="feature-title">قیمت رقابتی</h3>
                <p class="feature-description">
                    بهترین قیمت‌های بازار را با شفافیت کامل ارائه می‌دهیم.
                </p>
            </div>
        </div>
    </section>

    <footer class="footer">
        <p>&copy; 2025 طلای ناب. تمامی حقوق محفوظ است.</p>
        <div class="footer-links">
            <a href="/privacy">سیاست حفظ حریم خصوصی</a>
            <a href="/terms">شرایط و ضوابط</a>
            <a href="/contact">تماس با ما</a>
        </div>
    </footer>
</body>
</html>