<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthCheck
{
    public function handle($request, Closure $next)
{
    if (!session()->has('user_id')) {
        return redirect('/login');
    }
    return $next($request);
}

}
