<?php

namespace App\Repositories\Eloquent;

use App\Models\Bus;
use App\Models\BusLocation;
use App\DTOs\BusLocationData;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Repositories\Contracts\BusRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class BusRepository implements BusRepositoryInterface
{
    public function index(){
      
        $buses = Bus::with(['driver:id,name,phone', 'busadmin.user:id,name,phone'])
            ->withCount('students')
            ->where('school_id', '=', Auth::user()->school_id)
            ->get();
            return $buses;

    }
    //this to show the bus details with the driver and the students count and the documents of the driver
    public function findById(int $id): ?Bus
    {
        return Bus::with([
            'driver:id,name,phone,email,photo',           // السائق
            'driver.documents', // وثائق السائق
            'busadmin.user:id,name,phone',    // بيانات المستخدم للمشرف
        ])
        ->withCount('students')
        ->findOrFail($id);
    }

    public function findByPlateNumber(string $plateNumber): ?Bus
    {
        return Bus::where('plate_number', $plateNumber)
            ->with(['driver:id,name,phone', 'school'])
            ->first();
    }

    public function getAllBySchool(int $schoolId): Collection
    {
        return Bus::where('school_id', $schoolId)
            ->with(['driver', 'busAdmin'])
            ->get();
    }

    public function getPaginatedBySchool(int $schoolId, int $perPage = 15): LengthAwarePaginator
    {
        return Bus::where('school_id', $schoolId)
            ->with(['driver', 'currentLocation'])
            ->paginate($perPage);
    }

    public function create(array $data): Bus
    {
        return Bus::create($data);
    }

    public function update(Bus $bus, array $data): bool
    {
        return $bus->update($data);
    }

    public function delete(Bus $bus): bool
    {
        return $bus->delete();
    }

    public function assignDriver(Bus $bus, int $driverId): bool
    {
        return $bus->update(['user_id' => $driverId]);
    }

    public function getActiveBuses(int $schoolId): Collection
    {
        return Bus::where('school_id', $schoolId)
            ->where('status', 'active')
            ->with(['driver', 'currentLocation'])
            ->get();
    }

    public function getBusesWithDriver(int $schoolId): Collection
    {
        return Bus::where('school_id', $schoolId)
            ->whereNotNull('user_id')
            ->with(['driver', 'currentLocation'])
            ->get();
    }

  public function updatelocation(BusLocationData $data):BusLocation
    {
        return BusLocation::updateOrCreate(
            [
                'bus_id' => $data->busId // المعايير للبحث
            ],
            [
                'latitude' => $data->latitude,
                'longitude' => $data->longitude
            ]
        );
    }

    public function getAvailableBuses(int $schoolId): Collection
    {
        return Bus::where('school_id', $schoolId)
            ->where('status', 'active')
            ->withCount('students')
            ->having('students_count', '<', DB::raw('capacity'))
            ->with(['driver', 'currentLocation'])
            ->get();
    }
}
