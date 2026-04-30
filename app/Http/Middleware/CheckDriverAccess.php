<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDriverAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->user_type !== 'driver') {
            return response()->json([
                'message' => 'صلاحية السائق مطلوبة للوصول إلى هذا المورد'
            ], 403);
        }

        // التحقق من أن السائق لديه حافلة مخصصة
        if (!$user->bus) {
            return response()->json([
                'message' => 'لا توجد حافلة مخصصة لك'
            ], 403);
        }

        return $next($request);
    }
}
