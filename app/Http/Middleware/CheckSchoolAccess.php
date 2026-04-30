<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSchoolAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'غير مصرح بالوصول'
            ], 401);
        }

        // التحقق من أن المستخدم ينتمي إلى مدرسة
        if (!$user->school_id) {
            return response()->json([
                'message' => 'المستخدم غير مرتبط بأي مدرسة'
            ], 403);
        }

        // للطلبات التي تحتوي على school_id في الـ parameters
        if ($request->has('school_id') && $request->school_id != $user->school_id) {
            return response()->json([
                'message' => 'غير مصرح بالوصول إلى بيانات هذه المدرسة'
            ], 403);
        }

        return $next($request);
    }
}
