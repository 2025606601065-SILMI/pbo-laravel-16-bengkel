<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFirstUserRegistration
{
    public function handle(Request $request, Closure $next): Response
    {
        if (User::query()->exists()) {
            return redirect()->route('login')
                ->with('error', 'Akun awal sudah dibuat. Silakan masuk untuk melanjutkan.');
        }

        return $next($request);
    }
}
