<?php

namespace App\Repositories\Contracts;

use App\Models\HomeLocation;

interface HomeLocationRepositoryInterface
{
    public function create(array $data): HomeLocation;
    public function update(HomeLocation $location, array $data): bool;
    public function delete(HomeLocation $location): bool;
    public function findById(int $id): ?HomeLocation;
    public function findByCoordinates(float $latitude, float $longitude): ?HomeLocation;
}
