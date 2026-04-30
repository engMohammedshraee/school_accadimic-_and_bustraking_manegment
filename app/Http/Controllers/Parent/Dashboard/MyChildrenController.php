<?php

namespace App\Http\Controllers\Parent\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Fee_invoice;
use App\Models\Guardian;
use App\Models\MonthlyMark;
use App\Models\Student;
use App\Repositories\Contracts\ParentInterface;
use App\Services\MonthlyMarksService;
use App\Services\StudentManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class MyChildrenController extends Controller
{
    public function __construct(
        protected ParentInterface $parent,
        protected StudentManagementService $student,
    ) {}
    /**
     * Display a listing of the resource.
     */
    //this to return all children of parent
    public function index()
    {
        $parent = Guardian::where('user_id', Auth::user()->id)->first();

        $childrens = $this->parent->chelderns($parent->id);

        return Inertia::render('Parent/Dashboard/mychildren', [
            'students' => $childrens
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    //this to return all children of parent in attendance page
    public function create()
    {
        $parent = Guardian::With('cheldrens.user')->where('user_id', Auth::user()->id)->first();
        $students = $parent->cheldrens;
        // dd($students);
        return Inertia::render('Attendance/attendanceReport', [
            'students' => $students,
            'section_id'=>-2
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    //this to return degrees son of parent in studentmonthlymakrs page
    public function show(int $student_id)
    {
        $student = Student::findorFail($student_id);
        // التحقق مما إذا كان المستخدم الحالي هو أحد أوصياء هذا الطالب
        $isGuardian = $student->guardians()
            ->where('user_id', Auth::id())
            ->exists();
        if (!$isGuardian) {
            abort(403, 'غير مصرح لك بالوصول إلى بيانات هذا الطالب');
        }
        return $this->student->getStudentMonthlyDegrees($student_id);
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
    public function report_fees()
    {
        $parent = Guardian::With('cheldrens.user')->where('user_id', Auth::user()->id)->first();
        $students_ids = $parent->cheldrens->pluck('id')->toArray();
        $fees_invoices = Fee_invoice::with('student.user')
        ->whereIn('student_id', $students_ids)->get();

        // dd($fees_invoices);
        // dd($students);
        return Inertia::render('Parent/Dashboard/fees_invoices', [
            'fees_invoices' => $fees_invoices,
        ]);
    }
}
