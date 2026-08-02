<?php

namespace App\Http\Controllers\AccadimicManegment;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ClassworkRepositoryInterface;
use App\Repositories\Contracts\GradeRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class classWorkDegreeController extends Controller
{
    public function __construct(
        protected GradeRepositoryInterface $grades,
        protected ClassworkRepositoryInterface $clasdegrees
    ) {}

    public function index()
    {
        $grades = $this->grades->getAllBySchool(Auth::user()->school_id);
        // dd($grades);
        return Inertia::render('Admin/ControlManagement/ClassWorkDegrees/index', [
            'clases' => $grades
        ]);
    }
    public function fetchStudentswithdegrees(Request $request)
    {
        //  dd($request->all());
        $students = $this->clasdegrees->getStudentsWithMonthlyGrades($request->all());
        return response()->json($students);
    }
    public function store(Request $request)
    {
        // dd($request->all());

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
}
