<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use App\Models\GoldPurchase;

class GoldController extends Controller
{
    /**
     * گرفتن قیمت لحظه‌ای طلا از API
     */
    private function getGoldPrice()
    {
        // اگر API Key داری این رو فعال کن
        // $response = Http::get('https://api.navasan.tech/latest/?api_key=API_KEY');
        // $data = $response->json();
        // return $data['geram18']['value'];

        // برای تست بدون API:
        return 7_389_000; // قیمت هر گرم طلا (تومان)
    }

    /**
     * نمایش داشبورد با قیمت طلا
     */
    public function index()
    {
        $user = Auth::user();
        $goldPrice = $this->getGoldPrice();

        return view('dashboard', [
            'user' => $user,
            'goldPrice' => $goldPrice,
        ]);
    }

    /**
     * محاسبه سود یا ضرر کاربر
     */
    public function getProfit()
    {
        $currentPrice = $this->getGoldPrice();

        $purchase = GoldPurchase::where('user_id', Auth::id())
            ->latest()
            ->first();

        if (!$purchase) {
            return response()->json([
                'profit' => 0,
                'percent' => 0
            ]);
        }

        $profit = ($currentPrice - $purchase->price_per_gram) * $purchase->weight;
        $percent = (($currentPrice - $purchase->price_per_gram) / $purchase->price_per_gram) * 100;

        return response()->json([
            'profit' => round($profit, 0),
            'percent' => round($percent, 2)
        ]);
    }

    /**
     * متد جدید برای Chart.js داینامیک
     * بازگرداندن آخرین n قیمت لحظه‌ای طلا برای چارت
     */
    public function getGoldPriceChart(Request $request)
    {
        $count = $request->query('count', 20); // تعداد نقاط، پیش‌فرض 20
        $data = [];

        // شبیه‌سازی داده‌ها یا استفاده از API واقعی
        for ($i = 0; $i < $count; $i++) {
            $data[] = [
                'time' => now()->subMinutes($count - $i)->format('H:i:s'), // زمان شبیه‌سازی
                'price' => $this->getGoldPrice() + rand(-20000, 20000) // +/- تغییر قیمت کوچک
            ];
        }

        return response()->json($data);
    }
}
