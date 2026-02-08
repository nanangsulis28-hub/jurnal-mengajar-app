<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user login DAN role_id nya 1 (Admin)
        if (Auth::check() && Auth::user()->role_id == 1) {
            return $next($request); // Silakan masuk
        }

        // Kalau bukan admin, tendang ke dashboard guru
        return redirect('/dashboard');
    }
}