<?php

namespace App\Http\Controllers\Parent1;

use App\Http\Controllers\Controller;
use App\Services\StudentService;
use App\Services\TransportService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ParentController extends Controller
{
    public function __construct(
        private StudentService $studentService,
        private TransportService $transportService,
        private NotificationService $notificationService
    ) {}

    public function getChildren(Request $request): JsonResponse
    {
        try {
            $parent = $request->user();
            $children = $parent->studentsAsParent()->with(['user', 'course', 'section'])->get();

            return response()->json([
                'message' => 'تم جلب الأبناء بنجاح',
                'children' => $children
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب الأبناء',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getChildTransportStatus(int $childId): JsonResponse
    {
        try {
            $parent = request()->user();
            $child = $parent->studentsAsParent()->find($childId);

            if (!$child) {
                return response()->json([
                    'message' => 'الابن غير موجود أو غير مصرح بالوصول'
                ], 404);
            }

            $transportStatus = $this->transportService->getStudentTransportStatus($childId);

            return response()->json([
                'message' => 'تم جلب حالة النقل بنجاح',
                'transport_status' => $transportStatus
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب حالة النقل',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getChildAcademicProgress(int $childId): JsonResponse
    {
        try {
            $parent = request()->user();
            $child = $parent->studentsAsParent()->find($childId);

            if (!$child) {
                return response()->json([
                    'message' => 'الابن غير موجود أو غير مصرح بالوصول'
                ], 404);
            }

            // سيتم استكمال هذا الجزء مع خدمة الدرجات
            $progress = []; // $this->markService->getStudentProgress($childId);

            return response()->json([
                'message' => 'تم جلب التقدم الأكاديمي بنجاح',
                'progress' => $progress
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب التقدم الأكاديمي',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getNotifications(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $notifications = $user->notifications()->paginate(15);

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
