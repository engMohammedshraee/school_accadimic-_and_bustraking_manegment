<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckStudentAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->user_type !== 'student') {
            return response()->json([
                'message' => 'صلاحية الطالب مطلوبة للوصول إلى هذا المورد'
            ], 403);
        }

        // التحقق من أن الطالب يطلب بياناته فقط
        $studentId = $request->route('studentId') ?? $request->route('id');
        if ($studentId && $user->student->id != $studentId) {
            return response()->json([
                'message' => 'غير مصرح بالوصول إلى بيانات طالب آخر'
            ], 403);
        }

        return $next($request);
    }
}
