<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'غير مصرح بالوصول'
            ], 401);
        }

        // يمكنك تعديل هذا الشرط حسب نظام الصلاحيات الخاص بك
        if ($user->user_type !== 'admin' && !$user->hasRole('admin')) {
            return response()->json([
                'message' => 'صلاحية المشرفين مطلوبة للوصول إلى هذا المورد'
            ], 403);
        }

        return $next($request);
    }
}
