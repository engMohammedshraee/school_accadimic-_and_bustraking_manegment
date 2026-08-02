<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Bus;
use Inertia\Inertia;
use App\Models\School;
use App\Models\Teacher;
use App\DTOs\TeacherDTO;
use Illuminate\Http\Request;
use App\Services\service;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Teacher\TeacherRequest;
use App\Models\User;
use App\Services\TeacherService;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(
        protected TeacherService $service
    ) {}


    public function index(Request $request)
    {


        return $this->service->getAllteacherForSchool($request);
    }


    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {

        return $this->service->create();
    }

    public function store(TeacherRequest $request)
    {
        // dd($request->all());
        // $request = $request;

        return $this->service->store($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        return $this->service->show((int) $id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // dd($id);
        return $this->service->edit((int)$id);
    }
    public function teacherSubjects(int $id)
    {
        // dd($id);
        return $this->service->teacherSubjects($id);
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(TeacherRequest $request, string $id)
    // {
    //     return $this->service->update($request,(int)$id);
    // }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(string $id)
    // {
    //     return $this->service->delete((int)$id);


    // }

    public function BusAdmin()
    {
        $buses = Bus::with(['busadmin.user', 'driver']) // تحميل المشرف والسائق
            ->where('school_id', 1)
            ->whereNotNull('busAdmin_id') // فقط الباصات التي لها مشرف
            ->get();

        return Inertia::render('Teachers/BusAdmins', [
            'buses' => $buses,
        ]);
    }


    // public function store(TeacherRequest $request)
    // {
    //     // dd($request->all());
    //     $this->service->store( $request);

    //     return redirect()
    //         ->route('teachers.index')
    //         ->with('success', 'Teacher created successfully');
    // }

    public function update(TeacherRequest $request, int $id)
    {
        // DD($request->all());
        $this->service->update($request, (int) $id);

        return redirect()
            ->route('teachers.index')
            ->with('success', 'Teacher updated successfully');
    }

    public function destroy(int $id)
    {
        $this->service->delete((int) $id);

        return back()->with('success', 'Deleted');
    }
    public function teacherattendance()
    {
        // $school=School::with('teachers.user:id,name')->find(1);
        $teachers = User::where('user_type', 'teacher')
            ->where('school_id', Auth::user()->school_id)->get();
        return Inertia::render('Attendance/teacherAttendance', [
            'teachers' => $teachers
        ]);
        // dd($school->teachers);
    }
    public function teacherattendancestor(Request $request){
     
    // dd('mm');
    dd($request->all());
    }
}
