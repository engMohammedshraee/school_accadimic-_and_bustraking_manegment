<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;

class MaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (App::isDownForMaintenance()) {
            return response()->json([
                'message' => 'النظام قيد الصيانة حالياً',
                'estimated_recovery_time' => '30 دقيقة',
                'contact_support' => 'support@smartschool.com'
            ], 503);
        }

        return $next($request);
    }
}
