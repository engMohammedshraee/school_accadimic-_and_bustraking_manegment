<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTeacherAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->user_type !== 'teacher') {
            return response()->json([
                'message' => 'صلاحية المعلم مطلوبة للوصول إلى هذا المورد'
            ], 403);
        }

        return $next($request);
    }
}
