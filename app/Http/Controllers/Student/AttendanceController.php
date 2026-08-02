<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\StudentAccount;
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
            ->get();

        return Inertia::render('Attendance/attendanceReport', [
            'students' => $students,
            'section_id' => $section_id
        ]);
    }
    public function attendanceSearch(Request $request)
    {
        if (!$request->student_id) {
            $Studentswithattendance = Student::with(['attendance' => function ($query) use ($request) {
                if ($request->date_from && $request->date_to) {
                    $query->whereBetween('attendence_date', [$request->date_from, $request->date_to]);
                }
            }, 'user'])
                ->where('section_id', $request->section_id)
                ->get();
        } else {
            $Studentswithattendance = Student::with(['attendance' => function ($query) use ($request) {
                if ($request->date_from && $request->date_to) {
                    $query->whereBetween('attendence_date', [$request->date_from, $request->date_to]);
                }
            }, 'user'])
                ->where('id', $request->student_id)->get();
        }



        return response()->json($Studentswithattendance);

        // return Inertia::render('Attendance/attendanceReport', [
        //     'students' => $student,
        //     'Studentswithattendance' => $Studentswithattendance,
        //     'section_id' => $request->section_id
        // ]);
    }

    //  public function attendance_report($section_id)
    // {
    //     $students = Student::with('user')
    //         ->where('section_id', $section_id)
    //         ->get();

    //     return Inertia::render('Attendance/attendanceReport', [
    //         'students' => $students,
    //         'section_id' => $section_id,
    //         'Studentswithattendance' => null // initial state
    //     ]);
    // }

    // public function attendanceSearch(Request $request)
    // {
    //     $request->validate([
    //         'date_from' => 'required|date',
    //         'date_to' => 'required|date|after_or_equal:date_from',
    //         'section_id' => 'required|exists:sections,id',
    //         'student_id' => 'nullable|exists:students,id'
    //     ]);

    //     // جلب الطلاب حسب القسم
    //     $students = Student::with('user')
    //         ->where('section_id', $request->section_id)
    //         ->get();

    //     // إذا تم اختيار طالب محدد
    //     if ($request->student_id && $request->student_id != '0') {
    //         $student = Student::with([
    //             'attendance' => function ($query) use ($request) {
    //                 $query->whereBetween('attendence_date', [$request->date_from, $request->date_to]);
    //             },
    //             'user'
    //         ])->find($request->student_id);

    //         return Inertia::render('Attendance/attendanceReport', [
    //             'students' => $students,
    //             'section_id' => $request->section_id,
    //             'Studentswithattendance' => $student
    //         ]);
    //     }

    //     // جلب جميع الطلاب مع سجلات الحضور
    //     $studentsWithAttendance = Student::with([
    //         'attendance' => function ($query) use ($request) {
    //             $query->whereBetween('attendence_date', [$request->date_from, $request->date_to]);
    //         },
    //         'user'
    //     ])
    //     ->where('section_id', $request->section_id)
    //     ->get();

    //     return Inertia::render('Attendance/attendanceReport', [
    //         'students' => $students,
    //         'section_id' => $request->section_id,
    //         'Studentswithattendance' => $studentsWithAttendance
    //     ]);
    // }

}
