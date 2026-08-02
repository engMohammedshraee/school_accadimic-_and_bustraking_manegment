<?php

namespace App\Http\Controllers\AccadimicManegment;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ClassworkRepositoryInterface;
use App\Repositories\Contracts\GradeRepositoryInterface;
use App\Repositories\Contracts\TermResultRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class FinalDegreesController extends Controller
{
    public function __construct(
        protected GradeRepositoryInterface $grades,
              protected ClassworkRepositoryInterface $clasdegrees,
              protected TermResultRepositoryInterface $TermResult
    ) {}
    
    public function index()
    {
        $grades = $this->grades->getAllBySchool(Auth::user()->school_id);
        // dd($grades);
        return Inertia::render('Admin/ControlManagement/FinalDegrees/index', [
            'clases' => $grades
        ]);
    }
    public function create()
    {
        $grades = $this->grades->getAllBySchool(Auth::user()->school_id);
        // dd($grades);
        return Inertia::render('Admin/ControlManagement/FinalDegrees/create', [
            'clases' => $grades
        ]);
    }
      public function fetchStudentswithTermResult(Request $request)
    {
        //  dd($request->all());
        $students = $this->TermResult->getStudentsWithTermResult($request->all());
        return response()->json($students);
    }
    
    public function store(Request $request)
    {
        //  dd($request->all());
        $save = $this->clasdegrees->saveCourseworkScores($request);
        if ($save['message']) {
            $request->session()->flash('flash.banner', 'تم إنشاء  الدرجات بنجاح');

            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ
            return redirect()->back();
        } else {
            $request->session()->flash('flash.banner', ' خطا في الحفظ او قد تم رفع الدرجة مسبقا');

            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ
            return redirect()->back();
        }
    }
    public function showfinaldegrees()
    {
        $grades = $this->grades->getAllBySchool(Auth::user()->school_id);
        return Inertia::render('Admin/ControlManagement/FinalDegrees/subjectsfinaldegrees', [
            'clases' => $grades
        ]);
    }

    public function fetchSubjectsFinalDegrees(Request $request)
    {
        $filters = array_filter([
            'school_id' => Auth::user()->school_id,
            'grade_id' => $request->input('grade_id'),
            'academic_year' => $request->input('academic_year'),
            'term_id' => $request->input('term_id'),
        ]);

        // getFiltered returns a paginator; fetch many rows by setting a high perPage
        $perPage = 1000;
        $results = $this->TermResult->getFiltered($filters, $perPage);

        $items = collect($results->items())->map(function($r) {
            return [
                'id' => $r->id,
                'student_id' => $r->student->id ?? null,
                'student_name' => $r->student->user->name ?? ($r->student->name ?? ''),
                'subject' => $r->assignment->subject->name ?? '',
                'coursework_score' => $r->coursework_score,
                'final_exam_score' => $r->final_exam_score,
                'total' => $r->total,
                'grade' => $r->assignment->grade->name ?? '',
                'section' => $r->assignment->section->name ?? '',
            ];
        })->values();

        return response()->json($items);
    }
}
