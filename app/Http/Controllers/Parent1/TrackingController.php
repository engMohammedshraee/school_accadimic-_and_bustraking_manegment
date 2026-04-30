<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Services\TransportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function __construct(private TransportService $transportService) {}

    public function trackChildBus(int $childId): JsonResponse
    {
        try {
            $parent = request()->user();
            $child = $parent->studentsAsParent()->find($childId);

            if (!$child) {
                return response()->json([
                    'message' => 'الابن غير موجود أو غير مصرح بالوصول'
                ], 404);
            }

            if (!$child->bus_id) {
                return response()->json([
                    'message' => 'الابن غير مسجل في نظام النقل'
                ], 400);
            }

            // $bus = $this->transportService->getBusWithStudents($child->bus_id);

            return response()->json([
                'message' => 'تم تتبع الحافلة بنجاح',
                // 'bus' => $bus,
                'child' => $child
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في تتبع الحافلة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // public function getLiveBusLocation(int $childId): JsonResponse
    // {
    //     try {
    //         $parent = request()->user();
    //         $child = $parent->studentsAsParent()->find($childId);

    //         if (!$child) {
    //             return response()->json([
    //                 'message' => 'الابن غير موجود أو غير مصرح بالوصول'
    //             ], 404);
    //         }

    //         if (!$child->bus_id) {
    //             return response()->json([
    //                 'message' => 'الابن غير مسجل في نظام النقل'
    //             ], 400);
    //         }

    //         // $bus = $this->transportService->getBusWithStudents($child->bus_id);
    //         // $currentLocation = $bus->currentLocation;

    //         // return response()->json([
    //         //     'message' => 'تم جلب موقع الحافلة بنجاح',
    //         //     'current_location' => $currentLocation,
    //         //     'bus_info' => [
    //         //         'plate_number' => $bus->plate_number,
    //         //         'driver' => $bus->driver->name,
    //         //         'estimated_arrival' => '15 دقيقة' // سيتم حسابها ديناميكياً
    //         //     ]
    //         // ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'message' => 'فشل في جلب موقع الحافلة',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function getBusRoute(int $childId): JsonResponse
    {
        try {
            $parent = request()->user();
            $child = $parent->studentsAsParent()->find($childId);

            if (!$child) {
                return response()->json([
                    'message' => 'الابن غير موجود أو غير مصرح بالوصول'
                ], 404);
            }

            if (!$child->bus_id || !$child->home_stop_id) {
                return response()->json([
                    'message' => 'الابن غير مسجل في نظام النقل بشكل كامل'
                ], 400);
            }

            // محاكاة بيانات المسار - الكود المصحح
            $route = [
                'stops' => [
                    [
                        'name' => 'بداية الرحلة - المدرسة',
                        'latitude' => 24.7136,
                        'longitude' => 46.6753,
                        'estimated_time' => '07:00'
                    ],
                    [
                        'name' => $child->homeStop->name,
                        'latitude' => $child->homeStop->latitude,
                        'longitude' => $child->homeStop->longitude,
                        'estimated_time' => '07:15',
                        'is_home_stop' => true
                    ] // ⬅️ كانت ناقصة
                ], // ⬅️ كانت ناقصة
                'current_stop_index' => 0,
                'next_stop' => $child->homeStop->name,
                'estimated_arrival' => '07:15'
            ]; // ⬅️ كانت ناقصة

            return response()->json([
                'message' => 'تم جلب مسار الحافلة بنجاح',
                'route' => $route
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب مسار الحافلة',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
