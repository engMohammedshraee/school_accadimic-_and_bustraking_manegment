<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckParentAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->user_type !== 'parent') {
            return response()->json([
                'message' => 'صلاحية ولي الأمر مطلوبة للوصول إلى هذا المورد'
            ], 403);
        }

        // التحقق من الوصول إلى الطالب إذا كان موجوداً في الـ URL
        if ($request->has('childId') || $request->route('childId')) {
            $childId = $request->route('childId') ?? $request->childId;
            $child = $user->studentsAsParent()->find($childId);

            if (!$child) {
                return response()->json([
                    'message' => 'غير مصرح بالوصول إلى بيانات هذا الطالب'
                ], 403);
            }
        }

        return $next($request);
    }
}
