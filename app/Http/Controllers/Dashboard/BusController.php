<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Bus;
use App\DTOs\BusDTO;
use App\Models\BusLocation;
use App\Models\User;
use inertia\Inertia;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\BusService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Bus\BusUpdateRequest;
use App\Http\Requests\BusStoreRequest;
use App\Http\Requests\BusLocationRequest;
use App\Repositories\Eloquent\BusRepository;
use App\Services\StudentManagementService;
use App\Services\TeacherService;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(
        private BusService $busService,
        protected TeacherService $teachers,
        protected BusRepository $busRepository,
        public StudentManagementService $studentmanegmant

    ) {
    }



    public function index()
    {
        return $this->busService->index();

        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $supervisors =$this->teachers->getBySchool();
        // dd($supervisors);
        return inertia::render('Buses/create', [
            'supervisors' => $supervisors,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BusStoreRequest $request)
    {

        return   $this->busService->createBus($request);
       
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return $this->busService->findBusById((int) $id);


    }
    public function showstudent(string $bus_id)
    {
           return $this->studentmanegmant->getStudentsByBus((int) $bus_id);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $supervisors =$this->teachers->getBySchool();
        $bus=$this->busRepository->findById((int)$id);
        return inertia::render('Buses/Edit', [
            'bus' => $bus,
            'supervisors' => $supervisors,
        ]);
        // return $this->busService->edit((int)$id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BusUpdateRequest $request, string $id)
    {
        dd($request->all());
        return $this->busService->updateBus($request, (int) $id);
       
    }
  



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $bus=Bus::FindOrFail((int)$id);
        return $this->busService->deleteBus($bus);
     
    }
    public function updatelocation(BusLocationRequest $request): JsonResponse
    {
        return $this->busService->handleLocationUpdate($request);
    }
    public function map(int $busId)
    {
        $bus = Bus::with('locations')->findOrFail($busId);
        // $user = User::find(19);

        // $notifications = $user->notifications()
        //     ->whereNull('read_at')
        //     ->take(10)
        //     ->get();
        return inertia::render('Buses/Map', [
            'bus' => [
                'id'        => $bus->id,
                'bus_number' => $bus->bus_number,
                'latitude'  => $bus->locations?->latitude,
                'longitude' => $bus->locations?->longitude,
            ],
        ]);
    }
}
