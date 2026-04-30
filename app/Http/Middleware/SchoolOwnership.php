<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SchoolOwnership
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'غير مصرح بالوصول'
            ], 401);
        }

        // الحصول على school_id من الطلب
        $schoolId = $this->getSchoolIdFromRequest($request);

        if ($schoolId && $user->school_id != $schoolId) {
            return response()->json([
                'message' => 'غير مصرح بالوصول إلى بيانات هذه المدرسة'
            ], 403);
        }

        return $next($request);
    }

    private function getSchoolIdFromRequest(Request $request): ?int
    {
        // محاولة الحصول على school_id من مختلف المصادر
        if ($request->has('school_id')) {
            return $request->school_id;
        }

        if ($request->route('school_id')) {
            return $request->route('school_id');
        }

        if ($request->route('school')) {
            return $request->route('school');
        }

        // إذا كان المورد له علاقة مع المدرسة
        if ($request->route('bus')) {
            return $request->route('bus')->school_id;
        }

        if ($request->route('student')) {
            return $request->route('student')->school_id;
        }

        if ($request->route('user')) {
            return $request->route('user')->school_id;
        }

        return null;
    }
}
