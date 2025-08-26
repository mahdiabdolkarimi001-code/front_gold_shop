<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد فرانت‌اند</title>
    <!-- استایل‌های داخلی -->
    <style>
        :root {
            --bg-dark-gradient: linear-gradient(135deg, #1a2a6c 0%, #b224ef 50%, #ff6a00 100%);
            --bg-card: #2c3e50;
            --bg-card-hover: #34495e;
            --text-primary: #ecf0f1;
            --text-secondary: #bdc3c7;
            --text-accent: #f1c40f; /* رنگ طلایی */
            --border-color: #4ca1af;
            --shadow-dark: 0 10px 20px rgba(0, 0, 0, 0.3);
            --shadow-light: 0 5px 15px rgba(0, 0, 0, 0.2);
            --border-radius: 12px;
            --padding-card: 25px;
            --padding-section: 30px;
        }

        body {
            font-family: 'Vazirmatn', sans-serif;
            background-color: #12181b; /* پس‌زمینه تیره */
            color: var(--text-primary);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px 20px;
            width: 100%;
            flex-grow: 1;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: var(--padding-section);
            background-color: var(--bg-card);
            border-radius: var(--border-radius);
            margin-bottom: 30px;
            box-shadow: var(--shadow-light);
        }

        .header-left h1 {
            font-size: 32px;
            color: var(--text-accent);
            margin: 0;
            font-weight: 900;
        }

        .header-left .subtitle {
            font-size: 16px;
            color: var(--text-secondary);
            margin-top: 5px;
        }

        .header-right input[type="text"] {
            padding: 12px 20px;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            background-color: #2c3e50; /* کمی تیره‌تر از پس‌زمینه کارت */
            color: var(--text-primary);
            width: 300px;
            box-shadow: inset var(--shadow-light);
            transition: all 0.3s ease;
        }

        .header-right input[type="text"]::placeholder {
            color: var(--text-secondary);
        }

        .header-right input[type="text"]:focus {
            outline: none;
            border-color: var(--text-accent);
            box-shadow: 0 0 10px rgba(241, 194, 15, 0.5);
        }

        .main-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .card {
            background-color: var(--bg-card);
            border-radius: var(--border-radius);
            padding: var(--padding-card);
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
            justify-content: space-between; /* برای فشردن محتوا به بالا */
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-dark);
            background-color: var(--bg-card-hover);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .card-header i {
            font-size: 30px;
            color: var(--text-accent);
        }

        .card-header h3 {
            font-size: 22px;
            color: var(--text-primary);
            margin: 0;
            font-weight: 700;
        }

        .card-content .value {
            font-size: 36px;
            color: var(--text-accent);
            font-weight: 900;
            display: block; /* برای اطمینان از اینکه روی خط جدید نمایش داده شود */
            margin-bottom: 10px;
        }

        .card-content .label {
            font-size: 16px;
            color: var(--text-secondary);
        }

        .card-content .sub-label {
            font-size: 14px;
            color: var(--text-secondary);
            opacity: 0.8;
        }

        .quick-actions .card-header h3,
        .filters .card-header h3 {
            font-size: 20px;
        }

        .quick-actions .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .quick-actions .action-button {
            background-color: #34495e;
            color: var(--text-primary);
            padding: 10px 18px;
            border-radius: var(--border-radius);
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .quick-actions .action-button:hover {
            background-color: var(--text-accent);
            color: #12181b; /* رنگ متن تیره برای کنتراست */
            border-color: var(--text-accent);
        }

        .filters .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .filters .filter-button {
            background-color: transparent;
            color: var(--text-secondary);
            padding: 8px 15px;
            border-radius: var(--border-radius);
            font-size: 16px;
            cursor: pointer;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .filters .filter-button:hover,
        .filters .filter-button.active {
            background-color: var(--text-accent);
            color: #12181b;
            border-color: var(--text-accent);
        }

        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr; /* نمودار اصلی بزرگتر، ستون کناری کوچکتر */
            gap: 30px;
            margin-top: 30px;
        }

        .main-chart-card {
            background-color: var(--bg-card);
            border-radius: var(--border-radius);
            padding: var(--padding-section);
            box-shadow: var(--shadow-light);
            display: flex;
            flex-direction: column;
        }

        .main-chart-card .card-header {
            margin-bottom: 25px;
        }

        .main-chart-card .chart-container {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            /* اینجا نمودار canvas یا svg قرار می گیرد */
        }

        /* استایل های نمودار فرضی با Chart.js */
        .chart-placeholder {
            width: 100%;
            height: 300px; /* ارتفاع مناسب برای نمودار */
            background-color: #34495e; /* پس زمینه کمی متفاوت برای نمودار */
            border-radius: var(--border-radius);
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            font-size: 18px;
            color: var(--text-secondary);
        }

        .chart-placeholder i {
            font-size: 40px;
            color: var(--text-accent);
            margin-bottom: 15px;
        }

        .sidebar {
            background-color: var(--bg-card);
            border-radius: var(--border-radius);
            padding: var(--padding-section);
            box-shadow: var(--shadow-light);
            display: flex;
            flex-direction: column;
        }

        .sidebar .card-header {
            margin-bottom: 20px;
        }

        .sidebar .transaction-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar .transaction-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
            opacity: 0.9;
            transition: all 0.3s ease;
        }

        .sidebar .transaction-item:last-child {
            border-bottom: none;
        }

        .sidebar .transaction-item:hover {
            background-color: var(--bg-card-hover);
            padding-left: 10px; /* کمی جابجایی برای حس هاور */
            border-radius: 0 6px 6px 0; /* گوشه گرد برای سمت راست */
            opacity: 1;
        }

        .sidebar .transaction-details .name {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .sidebar .transaction-details .date {
            font-size: 13px;
            color: var(--text-secondary);
            display: block;
            margin-top: 4px;
        }

        .sidebar .transaction-amount {
            font-size: 16px;
            font-weight: 700;
        }

        .sidebar .transaction-amount.positive {
            color: #2ecc71; /* سبز */
        }

        .sidebar .transaction-amount.negative {
            color: #e74c3c; /* قرمز */
        }

        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .charts-section {
                grid-template-columns: 1fr; /* نمودارها زیر هم قرار می گیرند */
            }
            .sidebar {
                margin-top: 30px; /* فاصله از نمودار بالا */
            }
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
            }
            .header-right input[type="text"] {
                width: 100%;
                margin-top: 15px;
            }
            .main-content {
                grid-template-columns: 1fr;
            }
            .card-header i {
                font-size: 24px;
            }
            .card-header h3 {
                font-size: 18px;
            }
            .card-content .value {
                font-size: 30px;
            }
            .sidebar .transaction-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            .sidebar .transaction-amount {
                margin-top: 5px;
            }
        }
    </style>
    <!-- فونت وزیرمطلب -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">
    <!-- آیکون‌های Material Design -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- برای نمودار Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <h1>داشبورد</h1>
                <div class="subtitle">تحلیل جامع وضعیت مالی</div>
            </div>
        </div>

        <!-- Main Content Cards -->
        <div class="main-content">
            <!-- کارت موجودی کیف پول -->
            <div class="card">
                <div class="card-header">
                    <h3>موجودی کیف پول</h3>
                </div>
                <div class="card-content">
                    <span class="value">{{ number_format($walletBalance ?? 0) }}</span>
                    <span class="label">تومان</span>
                </div>
            </div>

            <!-- کارت مقدار طلا -->
            <div class="card">
                <div class="card-header">
                    <h3>مقدار طلای شما</h3>
                </div>
                <div class="card-content">
                <span class="value">{{ $user->gold_formatted['value'] ?? '0' }}</span>
                <span class="label">{{ $user->gold_formatted['unit'] ?? 'گرم' }}</span>
                <span class="sub-label">
                    قیمت فعلی: {{ number_format($goldPrice ?? 0) }} تومان
                </span>
            </div>

            </div>

            <!-- کارت نمونه سود-->
            <div class="card">
                <div class="card-header">
                    <h3>سود شما</h3>
                </div>
                <div class="card-content">
                    <span id="profit-value" class="value"></span>
                    <span class="label">تومان</span>
                    <span id="profit-percent" class="sub-label"></span>
                </div>
            </div>
        </div>

        <div class="charts-section">
            <div class="main-chart-card">
                <div class="card-header">
                    <h3>نمودار قیمت طلا (لحظه‌ای)</h3>
                </div>
                <div class="chart-container">
                    <canvas id="goldPriceChart" width="800" height="300"></canvas>
                </div>
            </div>

            <!-- ستون کناری: اکشن‌های سریع و فیلترها -->
            <div style="display: flex; flex-direction: column; gap: 30px;">
                <!-- کارت اکشن‌های سریع -->
                <div class="card quick-actions">
                    <div class="card-header">
                        <h3>عملیات سریع</h3>
                    </div>
                    <div class="actions">
                        <!-- کامنت برای اتصال به بک‌اند: دکمه‌های عملیات سریع -->
                        <a href="{{ route('deposit') }}" class="action-button">واریز</a>
                        <a href="{{ route('withdraw') }}" class="action-button">برداشت</a>
                        <a href="{{ route('exchange.index') }}" class="action-button">تبادل</a>
                        <button class="action-button">گزارش</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- آخرین تراکنش‌ها (در سایدبار) -->
        <div class="sidebar" style="margin-top: 30px;">
            <div class="card-header">
                <h3>آخرین تراکنش‌ها</h3>
            </div>
            <ul class="transaction-list">
                <!-- کامنت برای اتصال به بک‌اند: حلقه برای نمایش تراکنش‌ها -->

                <!-- تراکنش نمونه 1 -->
                <li class="transaction-item">
                    <div class="transaction-details">
                        <span class="name">واریز به کیف پول</span>
                        <span class="date">2024/07/20 14:30</span>
                    </div>
                    <span class="transaction-amount positive">10,000,000 تومان</span>
                </li>
                <!-- تراکنش نمونه 2 -->
                <li class="transaction-item">
                    <div class="transaction-details">
                        <span class="name">خرید طلا</span>
                        <span class="date">2024/07/19 10:15</span>
                    </div>
                    <span class="transaction-amount negative">- 5,000,000 تومان</span>
                </li>
                <!-- تراکنش نمونه 3 -->
                <li class="transaction-item">
                    <div class="transaction-details">
                        <span class="name">سود سرمایه گذاری</span>
                        <span class="date">2024/07/18 09:00</span>
                    </div>
                    <span class="transaction-amount positive">+ 2,500,000 تومان</span>
                </li>
                 <!-- تراکنش نمونه 4 -->
                <li class="transaction-item">
                    <div class="transaction-details">
                        <span class="name">برداشت از حساب</span>
                        <span class="date">2024/07/17 16:00</span>
                    </div>
                    <span class="transaction-amount negative">- 1,000,000 تومان</span>
                </li>
            </ul>
        </div>
    </div>

    <script>
    async function fetchProfit() {
        try {
            let res = await fetch('/api/user-profit');
            let data = await res.json();

            let valueEl = document.getElementById('profit-value');
            let percentEl = document.getElementById('profit-percent');

            // نمایش سود یا ضرر
            valueEl.textContent = (data.profit >= 0 ? '+ ' : '- ') + Math.abs(data.profit).toLocaleString('fa-IR');
            valueEl.style.color = data.profit >= 0 ? 'green' : 'red';

            // نمایش درصد تغییر
            percentEl.textContent = `رشد نسبت به قیمت خرید: ${data.percent}%`;
        } catch (error) {
            console.error('خطا در دریافت داده سود:', error);
        }
    }

    // بارگذاری اولیه
    fetchProfit();

    // هر 60 ثانیه بروزرسانی
    setInterval(fetchProfit, 60000);
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('goldPriceChart').getContext('2d');

// ایجاد چارت با داده خالی اولیه
const goldPriceChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: [], // برچسب‌ها (زمان)
        datasets: [{
            label: 'قیمت طلا (تومان)',
            data: [], // داده‌ها
            borderColor: 'rgba(241, 194, 15, 1)',
            backgroundColor: 'rgba(241, 194, 15, 0.2)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: { beginAtZero: false, ticks: { color: 'rgba(200, 200, 200, 0.8)' } },
            x: { ticks: { color: 'rgba(200, 200, 200, 0.8)' } }
        },
        plugins: { legend: { labels: { color: 'white' } } }
    }
});

// تابع گرفتن داده‌ها از سرور
function fetchGoldPriceData() {
    fetch('/gold-price-chart?count=20') // مسیر روتی که در Laravel تعریف کردیم
        .then(response => response.json())
        .then(data => {
            // پاک کردن داده‌های قبلی
            goldPriceChart.data.labels = [];
            goldPriceChart.data.datasets[0].data = [];

            // پر کردن چارت با داده سرور
            data.forEach(item => {
                goldPriceChart.data.labels.push(item.time);
                goldPriceChart.data.datasets[0].data.push(item.price);
            });

            goldPriceChart.update();
        })
        .catch(error => console.error('خطا در دریافت داده‌ها:', error));
}

// گرفتن داده‌ها برای اولین بار
fetchGoldPriceData();

// آپدیت چارت هر 60 ثانیه
setInterval(fetchGoldPriceData, 60000);
</script>

</body>
</html>
