<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // من الـ Session أو من الـ Request
        $locale = $request->session()->get('locale', config('app.locale'));

        // أو من المستخدم
        if (Auth::check() && Auth::user()->locale) {
            $locale = Auth::user()->locale;
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
