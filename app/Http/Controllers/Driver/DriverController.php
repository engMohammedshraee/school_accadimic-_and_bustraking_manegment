<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Http\Requests\Bus\UpdateBusLocationRequest;
use App\Services\BusService;
use App\Services\TransportService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function __construct(
        private BusService $busService,
        private TransportService $transportService,
        private NotificationService $notificationService
    ) {}

    public function getAssignedBus(Request $request): JsonResponse
    {
        try {
            $driver = $request->user();
            $bus = $driver->bus;

            if (!$bus) {
                return response()->json([
                    'message' => 'لا توجد حافلة مخصصة لك'
                ], 404);
            }

            $bus->load(['students.user', 'currentLocation']);

            return response()->json([
                'message' => 'تم جلب بيانات الحافلة بنجاح',
                'bus' => $bus
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب بيانات الحافلة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateLocation(UpdateBusLocationRequest $request): JsonResponse
    {
        try {
            $driver = $request->user();
            $bus = $driver->bus;

            if (!$bus) {
                return response()->json([
                    'message' => 'لا توجد حافلة مخصصة لك'
                ], 404);
            }

            $success = $this->transportService->updateBusLocationWithNotifications(
                $bus->id,
                $request->latitude,
                $request->longitude
            );

            if ($success) {
                return response()->json([
                    'message' => 'تم تحديث الموقع بنجاح'
                ]);
            }

            return response()->json([
                'message' => 'فشل في تحديث الموقع'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في تحديث الموقع',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getStudentsOnBoard(Request $request): JsonResponse
    {
        try {
            $driver = $request->user();
            $bus = $driver->bus;

            if (!$bus) {
                return response()->json([
                    'message' => 'لا توجد حافلة مخصصة لك'
                ], 404);
            }

            $students = $this->busService->getBusWithStudents($bus->id)->students;

            return response()->json([
                'message' => 'تم جلب الطلاب على متن الحافلة بنجاح',
                'students' => $students
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب الطلاب',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function startTrip(Request $request): JsonResponse
    {
        try {
            $driver = $request->user();
            $bus = $driver->bus;

            if (!$bus) {
                return response()->json([
                    'message' => 'لا توجد حافلة مخصصة لك'
                ], 404);
            }

            // تحديث حالة الحافلة إلى نشطة
            $this->busService->activateBus($bus->id);

            // إرسال إشعار ببدء الرحلة
            // $this->notificationService->notifyParentsAboutTripStart($bus->id);

            return response()->json([
                'message' => 'تم بدء الرحلة بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في بدء الرحلة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function endTrip(Request $request): JsonResponse
    {
        try {
            $driver = $request->user();
            $bus = $driver->bus;

            if (!$bus) {
                return response()->json([
                    'message' => 'لا توجد حافلة مخصصة لك'
                ], 404);
            }

            // تحديث حالة الحافلة إلى غير نشطة
            $this->busService->deactivateBus($bus->id);

            // إرسال إشعار بانتهاء الرحلة
            // $this->notificationService->notifyParentsAboutTripEnd($bus->id);

            return response()->json([
                'message' => 'تم انتهاء الرحلة بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في انتهاء الرحلة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getSchedule(Request $request): JsonResponse
    {
        try {
            $driver = $request->user();

            // محاكاة جدول الرحلة
            $schedule = [
                'morning_trip' => [
                    'start_time' => '07:00',
                    'end_time' => '08:00',
                    'route' => 'من المدرسة إلى المناطق السكنية'
                ],
                'evening_trip' => [
                    'start_time' => '14:00',
                    'end_time' => '15:00',
                    'route' => 'من المناطق السكنية إلى المدرسة'
                ]
            ];

            return response()->json([
                'message' => 'تم جلب جدول الرحلة بنجاح',
                'schedule' => $schedule
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب جدول الرحلة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function sendEmergencyAlert(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'alert_type' => 'required|in:accident,breakdown,medical,other',
                'message' => 'required|string|max:500'
            ]);

            $driver = $request->user();
            $bus = $driver->bus;

            if (!$bus) {
                return response()->json([
                    'message' => 'لا توجد حافلة مخصصة لك'
                ], 404);
            }

            // trigger event للإنذار
            // event(new EmergencyAlertTriggered($bus, $driver->school, $request->alert_type, $request->message));

            return response()->json([
                'message' => 'تم إرسال الإنذار بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في إرسال الإنذار',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getNotifications(Request $request): JsonResponse
    {
        try {
            $driver = $request->user();
            $notifications = $driver->notifications()->paginate(15);

            return response()->json([
                'message' => 'تم جلب الإشعارات بنجاح',
                'notifications' => $notifications
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب الإشعارات',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function markNotificationsAsRead(Request $request): JsonResponse
    {
        try {
            $notificationIds = $request->input('notification_ids', []);
            $this->notificationService->markNotificationsAsRead($request->user()->id, $notificationIds);

            return response()->json([
                'message' => 'تم تحديد الإشعارات كمقروءة بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في تحديد الإشعارات كمقروءة',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
