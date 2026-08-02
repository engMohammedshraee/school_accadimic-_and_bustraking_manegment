<?php

namespace App\Http\Controllers\AccadimicManegment;

use App\Http\Controllers\Controller;
use App\Http\Requests\MonthlyMarks\StoreMonthlyMarksRequest;
use App\Http\Requests\SubjectAssigment;
use App\Models\Grade;
use App\Models\MonthlyGrade;
use App\Models\School;
use App\Models\Student;
use App\Models\SubjectAssignment;
use App\Services\MonthlyMarksService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class ControllManegment extends Controller
{
    public function __construct(protected MonthlyMarksService $service) {}
    public function index()
    {

        $grades = School::with('grades')->where('id', Auth::user()->school_id)->first();
        return Inertia::render('Admin/ControlManagement/DegreesEnter/index', [

            'grades' => $grades
        ]);
    }

 public function showmarks(Request $request)
    {
         $monthlymarks=MonthlyGrade::with(['student.user:id,name','assignment.subject:id,name','assignment.section:id,name','assignment.grade:id,name'])
        ->filter($request->all())->where('school_id',Auth::user()->school_id)->paginate(15);
    return response()->json($monthlymarks);
       
    }
    public function create()
    {

        $class = School::with('grades')->where('id', Auth::user()->school_id)->first();
        return Inertia::render('Admin/ControlManagement/DegreesEnter/MonthlyDegrees', [
            'clases' => $class
        ]);
    }
    public function sectionassiment(int $section_id)
    {
        $subjects = SubjectAssignment::with('subject:id,name')->where('section_id', $section_id)->get();

        return response()->json($subjects);
    }
    public function getallstudent( $section_id)
    {
        $students = Student::filter(['section_id' => (int)$section_id])->with('user')->get();
        // dd($students);
        return response()->json($students);
    }
    public function store(StoreMonthlyMarksRequest $request)
    {
        return $this->service->storemonthlymarks($request);
    }
}
