<?php

namespace App\Services;

use App\DTOs\StopDTO;
use App\Repositories\Contracts\StopRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Models\Stop;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class StopService
{
    public function __construct(
        private StopRepositoryInterface $stopRepository,
        private StudentRepositoryInterface $studentRepository
    ) {}

    public function createStop(StopDTO $stopDTO): Stop
    {
        return $this->stopRepository->create($stopDTO->toArray());
    }

    public function updateStop(Stop $stop, StopDTO $stopDTO): bool
    {
        return $this->stopRepository->update($stop, $stopDTO->toArray());
    }

    public function deleteStop(Stop $stop): bool
    {
        return $this->stopRepository->delete($stop);
    }

    public function findStopById(int $id): ?Stop
    {
        return $this->stopRepository->findById($id);
    }

    public function getStopsBySchool(int $schoolId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->stopRepository->getPaginatedBySchool($schoolId, $perPage);
    }

    public function findNearestStops(float $latitude, float $longitude, int $schoolId, float $radiusKm = 5): Collection
    {
        return $this->stopRepository->findNearestStops($latitude, $longitude, $schoolId, $radiusKm);
    }

    public function getStopsWithStudentCount(int $schoolId): Collection
    {
        return $this->stopRepository->getStopsWithStudentCount($schoolId);
    }

    public function assignStudentToStop(int $studentId, int $stopId): bool
    {
        return $this->stopRepository->assignStudentToStop($studentId, $stopId);
    }

    public function getStopStatistics(int $stopId): array
    {
        $stop = $this->stopRepository->findById($stopId);

        if (!$stop) {
            return [];
        }

        $students = $this->studentRepository->getStudentsByStop($stopId);

        return [
            'stop_name' => $stop->name,
            'total_students' => $students->count(),
            'location' => [
                'latitude' => $stop->latitude,
                'longitude' => $stop->longitude,
            ],
            'students' => $students->map(function($student) {
                return [
                    'id' => $student->id,
                    'name' => $student->user->name,
                    'bus' => $student->bus?->plate_number,
                ];
            })
        ];
    }

    public function calculateDistanceBetweenStops(int $stop1Id, int $stop2Id): ?float
    {
        $stop1 = $this->stopRepository->findById($stop1Id);
        $stop2 = $this->stopRepository->findById($stop2Id);

        if (!$stop1 || !$stop2) {
            return null;
        }

        return $stop1->distanceTo($stop2);
    }
}
