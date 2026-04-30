<?php

namespace App\Repositories\Eloquent;

use App\Models\Stop;
use App\Repositories\Contracts\StopRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class StopRepository implements StopRepositoryInterface
{
    public function findById(int $id): ?Stop
    {
        return Stop::with(['school', 'students'])->find($id);
    }

    public function getAllBySchool(int $schoolId): Collection
    {
        return Stop::where('school_id', $schoolId)->get();
    }

    public function getPaginatedBySchool(int $schoolId, int $perPage = 15): LengthAwarePaginator
    {
        return Stop::where('school_id', $schoolId)->paginate($perPage);
    }

    public function create(array $data): Stop
    {
        return Stop::create($data);
    }

    public function update(Stop $stop, array $data): bool
    {
        return $stop->update($data);
    }

    public function delete(Stop $stop): bool
    {
        return $stop->delete();
    }

    public function findNearestStops(float $latitude, float $longitude, int $schoolId, float $radiusKm = 5): Collection
    {
        $earthRadius = 6371;

        return Stop::where('school_id', $schoolId)
                 ->selectRaw("
                     *,
                     ($earthRadius * ACOS(COS(RADIANS(?)) * COS(RADIANS(latitude)) *
                     COS(RADIANS(longitude) - RADIANS(?)) + SIN(RADIANS(?)) *
                     SIN(RADIANS(latitude)))) AS distance
                 ", [$latitude, $longitude, $latitude])
                 ->having('distance', '<=', $radiusKm)
                 ->orderBy('distance')
                 ->get();
    }

    public function getStopsWithStudentCount(int $schoolId): Collection
    {
        return Stop::where('school_id', $schoolId)
                 ->withCount('students')
                 ->get();
    }

    public function assignStudentToStop(int $studentId, int $stopId): bool
    {
        $stop = $this->findById($stopId);
        if (!$stop) {
            return false;
        }

        $studentRepository = app(\App\Repositories\Contracts\StudentRepositoryInterface::class);
        return $studentRepository->assignToStop(
            $studentRepository->findById($studentId),
            $stopId
        );
    }
}
