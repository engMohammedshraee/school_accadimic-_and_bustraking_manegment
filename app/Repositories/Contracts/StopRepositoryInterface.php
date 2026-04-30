<?php

namespace App\Repositories\Contracts;

use App\Models\Stop;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface StopRepositoryInterface
{
    public function findById(int $id): ?Stop;
    public function getAllBySchool(int $schoolId): Collection;
    public function getPaginatedBySchool(int $schoolId, int $perPage = 15): LengthAwarePaginator;
    public function create(array $data): Stop;
    public function update(Stop $stop, array $data): bool;
    public function delete(Stop $stop): bool;
    public function findNearestStops(float $latitude, float $longitude, int $schoolId, float $radiusKm = 5): Collection;
    public function getStopsWithStudentCount(int $schoolId): Collection;
    public function assignStudentToStop(int $studentId, int $stopId): bool;
}
