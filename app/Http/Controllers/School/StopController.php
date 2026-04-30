<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\Stop\CreateStopRequest;
use App\Services\StopService;
use App\DTOs\StopDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StopController extends Controller
{
    public function __construct(private StopService $stopService) {}

    public function index(Request $request): JsonResponse
    {
        try {
            $schoolId = $request->user()->school_id;
            $perPage = $request->get('per_page', 15);

            $stops = $this->stopService->getStopsBySchool($schoolId, $perPage);

            return response()->json([
                'message' => 'تم جلب المواقف بنجاح',
                'stops' => $stops
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب المواقف',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(CreateStopRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $data['school_id'] = $request->user()->school_id;

            $stopDTO = StopDTO::fromArray($data);
            $stop = $this->stopService->createStop($stopDTO);

            return response()->json([
                'message' => 'تم إنشاء الموقف بنجاح',
                'stop' => $stop
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في إنشاء الموقف',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $stop = $this->stopService->findStopById($id);

            if (!$stop) {
                return response()->json([
                    'message' => 'الموقف غير موجود'
                ], 404);
            }

            if ($stop->school_id !== request()->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بالوصول إلى هذا الموقف'
                ], 403);
            }

            return response()->json([
                'message' => 'تم جلب بيانات الموقف بنجاح',
                'stop' => $stop->load(['students.user'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب بيانات الموقف',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function findNearest(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
                'radius' => 'sometimes|numeric|min:0.1|max:50'
            ]);

            $schoolId = $request->user()->school_id;
            $radius = $request->get('radius', 5);

            $stops = $this->stopService->findNearestStops(
                $request->latitude,
                $request->longitude,
                $schoolId,
                $radius
            );

            return response()->json([
                'message' => 'تم العثور على المواقف القريبة بنجاح',
                'stops' => $stops
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في العثور على المواقف القريبة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getStatistics(int $id): JsonResponse
    {
        try {
            $stop = $this->stopService->findStopById($id);

            if (!$stop) {
                return response()->json([
                    'message' => 'الموقف غير موجود'
                ], 404);
            }

            if ($stop->school_id !== request()->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بالوصول إلى إحصائيات هذا الموقف'
                ], 403);
            }

            $stats = $this->stopService->getStopStatistics($id);

            return response()->json([
                'message' => 'تم جلب إحصائيات الموقف بنجاح',
                'statistics' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب إحصائيات الموقف',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getStopStudents(int $id): JsonResponse
    {
        try {
            $stop = $this->stopService->findStopById($id);

            if (!$stop) {
                return response()->json([
                    'message' => 'الموقف غير موجود'
                ], 404);
            }

            $students = $stop->students()->with('user')->get();

            return response()->json([
                'message' => 'تم جلب طلاب الموقف بنجاح',
                'students' => $students
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب طلاب الموقف',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
