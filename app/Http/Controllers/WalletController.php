<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function showWallet()
    {
        $user = Auth::user();

        // اگر کاربر وارد نشده باشد
        if (!$user) {
            return redirect()->route('login');
        }

        // مقدار کیف پول با پیش‌فرض صفر
        $walletBalance = $user->wallet_balance ?? 0;

        // ارسال به ویو داشبورد
        return view('dashboard', compact('walletBalance'));
    }
}

