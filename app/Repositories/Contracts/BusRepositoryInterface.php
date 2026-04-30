<?php

namespace App\Repositories\Contracts;

use App\Models\Bus;
use App\DTOs\BusLocationData;
use App\Models\BusLocation;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface BusRepositoryInterface
{
    public function index();
    public function findById(int $id): ?Bus;
    public function findByPlateNumber(string $plateNumber): ?Bus;
    public function getAllBySchool(int $schoolId): Collection;
    public function getPaginatedBySchool(int $schoolId, int $perPage = 15): LengthAwarePaginator;
    public function create(array $data): Bus;
    public function update(Bus $bus, array $data): bool;
    public function delete(Bus $bus): bool;
    public function updatelocation(BusLocationData $data): BusLocation;

    public function assignDriver(Bus $bus, int $driverId): bool;
    public function getActiveBuses(int $schoolId): Collection;
    public function getBusesWithDriver(int $schoolId): Collection;
    public function getAvailableBuses(int $schoolId): Collection;
}
