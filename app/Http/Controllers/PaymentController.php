<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function deposit()
    {
        return view('deposit');
    }

    public function withdraw()
    {
        return view('withdraw');
    }
}
