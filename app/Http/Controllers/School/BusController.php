<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\Bus\CreateBusRequest;
use App\Http\Requests\Bus\UpdateBusLocationRequest;
use App\Services\BusService;
use App\Services\TransportService;
use App\DTOs\BusDTO;
use App\Http\Requests\BusStoreRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BusController extends Controller
{
    public function __construct(
        private BusService $busService,
        private TransportService $transportService
    ) {}

    public function index(Request $request): JsonResponse
    {
        try {
            $schoolId = $request->user()->school_id;
            $perPage = $request->get('per_page', 15);

            $buses = $this->busService->getBusesBySchool($schoolId, $perPage);

            return response()->json([
                'message' => 'تم جلب الحافلات بنجاح',
                'buses' => $buses
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب الحافلات',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(BusStoreRequest $request)
    {
        try {
            $data = $request->validated();
            $data['school_id'] = $request->user()->school_id;

            $busDTO = BusDTO::fromRequest($data);
            $bus = $this->busService->createBus($busDTO);

            return response()->json([
                'message' => 'تم إنشاء الحافلة بنجاح',
                'bus' => $bus
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في إنشاء الحافلة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $bus = $this->busService->findBusById($id);

            if (!$bus) {
                return response()->json([
                    'message' => 'الحافلة غير موجودة'
                ], 404);
            }

            if ($bus->school_id !== request()->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بالوصول إلى هذه الحافلة'
                ], 403);
            }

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
    

    public function updateLocation(UpdateBusLocationRequest $request, int $id): JsonResponse
    {
        try {
            $bus = $this->busService->findBusById($id);

            if (!$bus) {
                return response()->json([
                    'message' => 'الحافلة غير موجودة'
                ], 404);
            }

            if ($bus->school_id !== $request->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بتحديث موقع هذه الحافلة'
                ], 403);
            }

            $success = $this->transportService->updateBusLocationWithNotifications(
                $id,
                $request->latitude,
                $request->longitude
            );

            if ($success) {
                return response()->json([
                    'message' => 'تم تحديث موقع الحافلة بنجاح'
                ]);
            }

            return response()->json([
                'message' => 'فشل في تحديث موقع الحافلة'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في تحديث موقع الحافلة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getLiveLocations(Request $request): JsonResponse
    {
        try {
            $schoolId = $request->user()->school_id;
            $locations = $this->transportService->getLiveBusLocations($schoolId);

            return response()->json([
                'message' => 'تم جلب المواقع الحية بنجاح',
                'locations' => $locations
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب المواقع الحية',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getStatistics(int $id): JsonResponse
    {
        try {
            $bus = $this->busService->findBusById($id);

            if (!$bus) {
                return response()->json([
                    'message' => 'الحافلة غير موجودة'
                ], 404);
            }

            if ($bus->school_id !== request()->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بالوصول إلى إحصائيات هذه الحافلة'
                ], 403);
            }

            $stats = $this->busService->getBusStatistics($id);

            return response()->json([
                'message' => 'تم جلب إحصائيات الحافلة بنجاح',
                'statistics' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب إحصائيات الحافلة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function activate(int $id): JsonResponse
    {
        try {
            $bus = $this->busService->findBusById($id);

            if (!$bus) {
                return response()->json([
                    'message' => 'الحافلة غير موجودة'
                ], 404);
            }

            if ($bus->school_id !== request()->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بتفعيل هذه الحافلة'
                ], 403);
            }

            $success = $this->busService->activateBus($id);

            if ($success) {
                return response()->json([
                    'message' => 'تم تفعيل الحافلة بنجاح'
                ]);
            }

            return response()->json([
                'message' => 'فشل في تفعيل الحافلة'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في تفعيل الحافلة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deactivate(int $id): JsonResponse
    {
        try {
            $bus = $this->busService->findBusById($id);

            if (!$bus) {
                return response()->json([
                    'message' => 'الحافلة غير موجودة'
                ], 404);
            }

            if ($bus->school_id !== request()->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بتعطيل هذه الحافلة'
                ], 403);
            }

            $success = $this->busService->deactivateBus($id);

            if ($success) {
                return response()->json([
                    'message' => 'تم تعطيل الحافلة بنجاح'
                ]);
            }

            return response()->json([
                'message' => 'فشل في تعطيل الحافلة'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في تعطيل الحافلة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getBusStudents(int $id): JsonResponse
    {
        try {
            $bus = $this->busService->findBusById($id);

            if (!$bus) {
                return response()->json([
                    'message' => 'الحافلة غير موجودة'
                ], 404);
            }

            $students = $this->busService->getBusWithStudents($id)->students;

            return response()->json([
                'message' => 'تم جلب طلاب الحافلة بنجاح',
                'students' => $students
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب طلاب الحافلة',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
