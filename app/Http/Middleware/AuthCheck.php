<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthCheck
{

    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('token')) {
            return redirect()->route('showlogin')->with('error', 'يجب تسجيل الدخول أولاً');
        }

        return $next($request);
    }
}
