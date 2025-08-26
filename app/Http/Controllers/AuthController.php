<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // نمایش فرم ثبت‌نام
    public function showRegister()
    {
        return view('auth.register');
    }

    // پردازش ثبت‌نام
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|min:3', // حذف شرط unique از name
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ], [
            'name.required'      => 'نام کاربری الزامی است.',
            'email.required'     => 'ایمیل الزامی است.',
            'email.email'        => 'فرمت ایمیل معتبر نیست.',
            'email.unique'       => 'این ایمیل قبلاً ثبت شده است.',
            'password.required'  => 'رمز عبور الزامی است.',
            'password.min'       => 'رمز عبور باید حداقل ۶ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور مطابقت ندارد.'
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password)
        ]);

        session([
            'user_id' => $user->id,
            'name'    => $user->name
        ]);

        return redirect('/dashboard');
    }

    // نمایش فرم ورود
    public function showLogin()
    {
        return view('auth.login');
    }

    // پردازش ورود
    public function login(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'password' => 'required'
        ], [
            'name.required'     => 'نام کاربری یا ایمیل الزامی است.',
            'password.required' => 'رمز عبور الزامی است.'
        ]);

        $user = User::where('name', $request->name)
                    ->orWhere('email', $request->name)
                    ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['name' => 'نام کاربری/ایمیل یا رمز عبور اشتباه است.']);
        }

        session([
            'user_id' => $user->id,
            'name'    => $user->name
        ]);

        return redirect('/dashboard');
    }

    // خروج
    public function logout()
    {
        session()->forget(['user_id', 'name']);
        return redirect('/login');
    }
}
