<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Guardian;
use App\Models\Student;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Inertia\Inertia;

class AttendanceController extends Controller
{
    public function __construct(
        protected AttendanceService $attendance
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->attendance->index();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return $this->attendance->storeattendance($request);
    }

    /**
     * Display the specified resource.
     */
    public function show($section_id)
    {
        return $this->attendance->show($section_id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function attendance_report($section_id)
    {
        // dd($section_id);
        $date = date('Y');
        $students = Student::with('user')
            ->where('section_id', $section_id)
            ->where('year_admitted', $date)
            ->get();

        return Inertia::render('Attendance/attendanceReport', [
            'students' => $students,
            'section_id' => $section_id
        ]);
    }
    public function attendanceSearch(Request $request)
    {
        // dd($request);
        $date = date('Y');
        if ($request->section_id == -2) {
            $parent = Guardian::where('user_id', Auth::user()->id)->first();
            $students = $parent->cheldrens()->with('user')
                // ->where('year_admitted', $date)
                ->get();
            $section_ids = $parent->cheldrens->pluck('section_id')->toArray();
        } else {
            $students = Student::with('user')
                ->where('section_id', $request->section_id)
                ->where('year_admitted', $date)
                ->get();
            $section_ids = $request->section_id;
        }

        if ($request->student_id == 0 && $request->section_id != -2) {
            $Studentswithattendance = Student::with(['attendance' => function ($query) use ($request) {
                if ($request->date_from && $request->date_to) {
                    $query->whereBetween('attendence_date', [$request->date_from, $request->date_to]);
                }
            }, 'user'])
                ->where('section_id', $request->section_id)
                ->where('year_admitted', $date)
                ->get();

            return Inertia::render('Attendance/attendanceReport', [
                'students' => $students,
                'Studentswithattendance' => $Studentswithattendance,
                'section_id' => $section_ids
            ]);
        }elseif($request->student_id == 0 && $request->section_id == -2){
            $Studentswithattendance = Student::with(['attendance' => function ($query) use ($request) {
                if ($request->date_from && $request->date_to) {
                    $query->whereBetween('attendence_date', [$request->date_from, $request->date_to]);
                }
            }, 'user'])
                ->whereIn('id', $students->pluck('id')->toArray())
                ->where('year_admitted', $date)
                ->get();

            return Inertia::render('Attendance/attendanceReport', [
                'students' => $students,
                'Studentswithattendance' => $Studentswithattendance,
                'section_id' => -2
            ]);
        }
        else {
            $Studentswithattendance = Student::with(['attendance' => function ($query) use ($request) {
                // يمكن إضافة فلترة التاريخ هنا إذا أردت
                if ($request->date_from && $request->date_to) {
                    $query->whereBetween('attendence_date', [$request->date_from, $request->date_to]);
                }
            }, 'user'])
                ->where('year_admitted', $date)
                ->findOrFail($request->student_id);
            return Inertia::render('Attendance/attendanceReport', [
                'students' => $students,
                'Studentswithattendance' => $Studentswithattendance,
                'section_id'=>$request->section_id
            ]);
        }
    }
}
