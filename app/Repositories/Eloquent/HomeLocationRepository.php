<?php

namespace App\Repositories\Eloquent;

use App\Models\HomeLocation;
use App\Repositories\Contracts\HomeLocationRepositoryInterface;

class HomeLocationRepository implements HomeLocationRepositoryInterface
{
    public function create(array $data): HomeLocation
    {
        return HomeLocation::create($data);
    }

    public function update(HomeLocation $location, array $data): bool
    {
        return $location->update($data);
    }

    public function delete(HomeLocation $location): bool
    {
        return $location->delete();
    }

    public function findById(int $id): ?HomeLocation
    {
        return HomeLocation::find($id);
    }

    public function findByCoordinates(float $latitude, float $longitude): ?HomeLocation
    {
        return HomeLocation::where('latitude', $latitude)
            ->where('longitude', $longitude)
            ->first();
    }
}
