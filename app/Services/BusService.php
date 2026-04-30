<?php

namespace App\Services;

use Exception;
use App\Models\Bus;
use App\DTOs\BusDTO;
use App\DTOs\BusLocationData;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Events\BuslocationUpdateEvent;
use App\Http\Requests\Bus\BusUpdateRequest;
use App\Http\Requests\BusLocationRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Repositories\Contracts\BusRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;
use Illuminate\Support\Facades\Log;
use App\Traits\UserFileTrait;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class BusService
{
    use UserFileTrait;
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private BusRepositoryInterface $busRepository,
        private StudentRepositoryInterface $studentRepository
    ) {}
    public function index()
    {
        $buses = $this->busRepository->index();
        $totalCapacity = $buses->sum('capacity');
        $totabusesStudents = $buses->sum('students_count');
        $precentage = $totabusesStudents / $totalCapacity * 100;
        return Inertia::render('Buses/index', [
            'buses' => $buses,
            'totalStudents' => $totabusesStudents,
            'totalCapacity' => $totalCapacity,
            'precentage' => $precentage,
        ]);
    }
    public function createBus( $request)
    {
        $validatedData = $request->validated();
        $busDTO = BusDTO::fromRequest($validatedData);
        
        try {
            DB::beginTransaction();
            
            // 1. إنشاء المستخدم (السائق)
            $driverData = $busDTO->driverdata();
            $driver = $this->userRepository->create($request);
            
            // 2. رفع الوثائق وحفظها في جدول documents
            $uploadedDocuments = $busDTO->uploadDocuments();
            
            foreach ($uploadedDocuments as $docType => $docInfo) {
                // حفظ في جدول documents باستخدام العلاقة polymorphic
                $driver->documents()->create([
                    'document_type' => $docType,      // license, guarantee, criminal_record, contract
                    'file_path' => $docInfo['path'],   // مسار الملف
                    'file_name' => $docInfo['original_name'], // الاسم الأصلي
                ]);
            }
            
            // 3. إنشاء الباص
            $bus = $this->busRepository->create($busDTO->Busdata($driver->id));
            
            DB::commit();
            
            $request->session()->flash('flash.banner', 'تم إنشاء الباص ورفع الوثائق بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success');
            
            return redirect()->route('buses.index');
            
        } catch (Exception $e) {
            DB::rollBack();
            
            Log::error('خطأ في إنشاء الباص: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            $request->session()->flash('flash.banner', 'فشل إنشاء الباص: ' . $e->getMessage());
            $request->session()->flash('flash.bannerStyle', 'danger');
            
            return redirect()->back()->withInput();
        }
    }
    public function edit($id){
        $bus=$this->busRepository->findById($id);
        return Inertia::render('Buses/Edit', [
            'bus' => $bus
        ]);
    }


    public function deleteBus(Bus $bus)
    {
        try {
            DB::beginTransaction();

            // Get the driver associated with the bus
            $driver = $bus->driver;

            if ($driver) {
                // Delete driver's documents (files and records)
                foreach ($driver->documents as $document) {
                    $this->deleteFile($document->file_path);
                    $document->delete();
                }

                // Delete driver's photo if exists
                if ($driver->photo) {
                    $this->deleteFile($driver->photo);
                }

                // Delete the driver
                $driver->delete();
            }

            // Delete the bus
            $bus->delete();

            DB::commit();

            return redirect()->route('buses.index')->with('success','تم حذف الباص والسائق بنجاح');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('خطأ في حذف الباص: ' . $e->getMessage());
            return redirect()->route('buses.index')->with('error','فشل حذف الباص: ' . $e->getMessage());
        }
    }
   //show bus details with driver and students count and documents of the driver
    public function findBusById(int $id)
    {
       $bus= $this->busRepository->findById($id);
        return Inertia::render('Buses/Show', [
            'bus' => $bus
        ]);   
    }
    public function updateBus( $request,  $id)
    {
        $validatedData = $request->validated();
        
        try {
            DB::beginTransaction();
            
            // 1. العثور على الباص
            $bus = $this->busRepository->findById($id);
            if (!$bus) {
                throw new Exception('الباص غير موجود');
            }
            
            // 2. تحديث بيانات الباص
            $busData = [
                'plate_number' => $validatedData['plate_number'],
                'capacity' => $validatedData['capacity'],
                'bus_number' => $validatedData['bus_number'] ?? null,
                // 'status' => $validatedData['status'],
                'busAdmin_id' => $validatedData['busAdmin_id'],
            ];
            $this->busRepository->update($bus, $busData);
            
            // 3. تحديث بيانات السائق
            $driver = $bus->driver;
            $driverData = [
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'],
            ];
            
            // تحديث كلمة المرور إذا تم إدخالها
            if (!empty($validatedData['password'])) {
                $driverData['password'] = Hash::make($validatedData['password']);
            }
            
            // رفع الصورة الشخصية الجديدة إذا تم إرسالها
            if ($request->hasFile('photo')) {
                // حذف الصورة القديمة إذا وجدت
                if ($driver->photo) {
                    $this->deleteFile($driver->photo);
                }
                $driverData['photo'] = $this->uploadFileDirect(
                    $request->file('photo'),
                    'users/photos',
                    time() . '_' . uniqid() . '_photo_' . $request->file('photo')->getClientOriginalName()
                );
            }
            
            $driver->update($driverData);
            
            // 4. معالجة الوثائق
            $documentTypes = ['license', 'guarantee', 'criminal_record', 'contract'];
            
            foreach ($documentTypes as $docType) {
                // التحقق من طلب الحذف
                if ($request->input("delete_{$docType}")) {
                    $existingDoc = $driver->documents()->where('document_type', $docType)->first();
                    if ($existingDoc) {
                        $this->deleteFile($existingDoc->file_path);
                        $existingDoc->delete();
                    }
                }
                
                // رفع ملف جديد إذا تم إرساله
                if ($request->hasFile("{$docType}_file")) {
                    // حذف الملف القديم إذا وجد
                    $existingDoc = $driver->documents()->where('document_type', $docType)->first();
                    if ($existingDoc) {
                        $this->deleteFile($existingDoc->file_path);
                        $existingDoc->delete();
                    }
                    
                    // رفع الملف الجديد
                    $filePath = $this->uploadFileDirect(
                        $request->file("{$docType}_file"),
                        'users/documents',
                        time() . '_' . uniqid() . "_{$docType}_" . $request->file("{$docType}_file")->getClientOriginalName()
                    );
                    
                    // حفظ في جدول documents
                    $driver->documents()->create([
                        'document_type' => $docType,
                        'file_path' => $filePath,
                        'file_name' => $request->file("{$docType}_file")->getClientOriginalName(),
                    ]);
                }
            }
            
            DB::commit();
            
            $request->session()->flash('flash.banner', 'تم تحديث الباص بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success');
            
            return redirect()->route('buses.index');
            
        } catch (Exception $e) {
            DB::rollBack();
            
            Log::error('خطأ في تحديث الباص: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            $request->session()->flash('flash.banner', 'فشل تحديث الباص: ' . $e->getMessage());
            $request->session()->flash('flash.bannerStyle', 'danger');
            
            return redirect()->back()->withInput();
        }
    }
  


    public function getBusesBySchool(int $schoolId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->busRepository->getPaginatedBySchool($schoolId, $perPage);
    }

    public function getActiveBuses(int $schoolId): Collection
    {
        return $this->busRepository->getActiveBuses($schoolId);
    }

    public function assignDriverToBus(int $busId, int $driverId): bool
    {
        $bus = $this->busRepository->findById($busId);

        if (!$bus) {
            return false;
        }

        return $this->busRepository->assignDriver($bus, $driverId);
    }

    public function handleLocationUpdate(BusLocationRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $busLocationData = BusLocationData::fromRequest($request);
            // 1. التحقق من صلاحية السائق
            if (!$this->canDriverUpdateLocation(1, $busLocationData->busId)) {
                return $this->unauthorizedResponse();
            }

            // 2. تحديث الموقع باستخدام updateOrCreate (يحافظ على سرعة الجدول)
            // نستخدم دالة updateOrCreateLocation التي تفترض وجودها في Repository
            $location = $this->busRepository->updatelocation($busLocationData);



            // 4. إطلاق الحدث للبث الآني (Real-Time) على الخريطة
            event(new BuslocationUpdateEvent($location));
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث موقع الحافلة والبث بنجاح',
                'data' => $location
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->errorResponse('فشل في تحديث موقع الحافلة. يرجى مراجعة Logs.', $e);
        }
    }


    public function getBusWithStudents(int $busId): ?Bus
    {
        $bus = $this->busRepository->findById($busId);

        if ($bus) {
            $bus->load(['students.user', 'currentLocation']);
        }

        return $bus;
    }

    public function getAvailableBuses(int $schoolId): Collection
    {
        return $this->busRepository->getAvailableBuses($schoolId);
    }

    public function getBusStatistics(int $busId): array
    {
        $bus = $this->busRepository->findById($busId);

        if (!$bus) {
            return [];
        }

        $students = $this->studentRepository->getStudentsByBus($busId);

        return [
            'total_capacity' => $bus->capacity,
            'occupied_seats' => $students->count(),
            'available_seats' => $bus->getAvailableSeats(),
            'utilization_rate' => round(($students->count() / $bus->capacity) * 100, 2),
            'current_location' => $bus->currentLocation,
        ];
    }

    public function activateBus(int $busId): bool
    {
        $bus = $this->busRepository->findById($busId);

        if (!$bus) {
            return false;
        }

        return $this->busRepository->update($bus, ['status' => 'active']);
    }

    public function deactivateBus(int $busId): bool
    {
        $bus = $this->busRepository->findById($busId);

        if (!$bus) {
            return false;
        }

        return $this->busRepository->update($bus, ['status' => 'idle']);
    }
    private function createSuccessResponse($busdata, $driverdata): array
    {
        return [
            'success' => true,
            'message' => 'تم تسجيل اضافة الباص والسائق  بنجاح',
            'data' => [
                'driver' => [
                    'id' => $driverdata->id,
                    'name' => $driverdata->name,
                    'email' => $driverdata->email,
                ],
                'bus' => [
                    'id' => $busdata->id,
                    'school_id' => $busdata->school_id,
                    'driver_id' => $busdata->driver_id,
                    'busAdmin_id' => $busdata->busAdmin_id,
                ]
            ]
        ];
    }
    private function createErrorResponse(Exception $e): array
    {
        return [
            'success' => false,
            'message' => 'فشل في تسجيل الباص',
            'error' => config('app.debug') ? $e->getMessage() : null
        ];
    }
    private function canDriverUpdateLocation(int $driverId, int $busId): bool
    {
        // يجب أن تضع منطق التحقق هنا
        return true;
    }

    private function unauthorizedResponse(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'غير مصرح بتحديث موقع هذه الحافلة'
        ], 403);
    }

    private function notFoundResponse(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], 404);
    }

    private function errorResponse(string $message, \Exception $e): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 500);
    }
}
