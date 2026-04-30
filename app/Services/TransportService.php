<?php

namespace App\Services;

use App\Repositories\Contracts\BusRepositoryInterface;
use App\Repositories\Contracts\StopRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Services\NotificationService;
use Illuminate\Database\Eloquent\Collection;

class TransportService
{
    public function __construct(
        private BusRepositoryInterface $busRepository,
        private StopRepositoryInterface $stopRepository,
        private StudentRepositoryInterface $studentRepository,
        private NotificationService $notificationService
    ) {}

    public function getLiveBusLocations(int $schoolId): Collection
    {
        return $this->busRepository->getActiveBuses($schoolId)
            ->load('currentLocation')
            ->map(function($bus) {
                return [
                    'bus' => $bus,
                    'location' => $bus->currentLocation,
                    'students_count' => $bus->students->count(),
                    'driver' => $bus->driver
                ];
            });
    }

    public function assignStudentToTransport(int $studentId, int $busId, int $stopId): bool
    {
        $student = $this->studentRepository->findById($studentId);
        $bus = $this->busRepository->findById($busId);
        $stop = $this->stopRepository->findById($stopId);

        if (!$student || !$bus || !$stop) {
            return false;
        }

        // التحقق من توفر المقاعد
        if ($bus->isFull()) {
            throw new \Exception('الحافلة ممتلئة، لا يمكن إضافة المزيد من الطلاب');
        }

        // تعيين الحافلة والموقف للطالب
        $this->studentRepository->assignToBus($student, $busId);
        $this->studentRepository->assignToStop($student, $stopId);

        // إرسال إشعار لأولياء الأمور
        $this->notificationService->notifyParentsAboutStudent(
            $studentId,
            'تم تعيين النقل المدرسي للطالب',
            [
                'bus_number' => $bus->plate_number,
                'stop_name' => $stop->name,
                'assignment_date' => now()->format('Y-m-d')
            ]
        );

        return true;
    }

    public function optimizeBusRoutes(int $schoolId): array
    {
        $buses = $this->busRepository->getActiveBuses($schoolId);
        $stops = $this->stopRepository->getStopsWithStudentCount($schoolId);

        $optimizationResult = [];

        foreach ($buses as $bus) {
            $assignedStops = $this->calculateOptimalRoute($bus, $stops);
            $optimizationResult[$bus->id] = [
                'bus' => $bus->plate_number,
                'assigned_stops' => $assignedStops,
                'total_students' => collect($assignedStops)->sum('student_count'),
                'route_efficiency' => $this->calculateRouteEfficiency($assignedStops)
            ];
        }

        return $optimizationResult;
    }

    public function getStudentTransportStatus(int $studentId): array
    {
        $student = $this->studentRepository->findById($studentId);

        if (!$student) {
            return ['error' => 'الطالب غير موجود'];
        }

        $bus = $student->bus;
        $stop = $student->homeStop;

        return [
            'has_transport' => !is_null($bus),
            'bus' => $bus ? [
                'id' => $bus->id,
                'plate_number' => $bus->plate_number,
                'driver' => $bus->driver->name,
                'current_location' => $bus->currentLocation
            ] : null,
            'stop' => $stop ? [
                'id' => $stop->id,
                'name' => $stop->name,
                'location' => [
                    'latitude' => $stop->latitude,
                    'longitude' => $stop->longitude
                ]
            ] : null,
            'estimated_arrival' => $this->calculateEstimatedArrival($studentId)
        ];
    }

    public function updateBusLocationWithNotifications(int $busId, float $latitude, float $longitude): bool
    {
        $success = $this->busRepository->updateLocation($busId, $latitude, $longitude);

        if ($success) {
            // التحقق إذا كانت الحافلة قريبة من أي موقف
            $bus = $this->busRepository->findById($busId);
            $nearbyStops = $this->stopRepository->findNearestStops($latitude, $longitude, $bus->school_id, 1); // 1km radius

            foreach ($nearbyStops as $stop) {
                $this->notificationService->notifyBusArrival($busId, $stop->id);
            }
        }

        return $success;
    }

    private function calculateOptimalRoute($bus, $stops): array
    {
        // تنفيذ خوارزمية تحسين المسار
        // هذه دمية - تحتاج تنفيذ حقيقي
        return $stops->take(3)->toArray();
    }

    private function calculateRouteEfficiency(array $stops): float
    {
        // حساب كفاءة المسار
        return 0.85; // دمية
    }

    private function calculateEstimatedArrival(int $studentId): ?string
    {
        // حساب وقت الوصول المتوقع
        return now()->addMinutes(15)->format('H:i'); // دمية
    }
}
