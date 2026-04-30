<?php

namespace App\Http\Controllers\Teacher\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // dd($teacher);
        $teacher = Teacher::find(1);
        $sections1 = $teacher->sections;
        // $sections = $teacher->sections->with('grade')->get();
        // dd($sections1);
        $sections = $teacher->sections->pluck('id'); // أو $teacher->sectionsViaSubjects()
        // 2. جلب جميع المعلمين الذين يدرسون في الشعبة
        $section = Section::find(1);
        $teachers = $section->teachers->pluck('id');

        // $teacher = Teacher::where('user_id', Auth::user()->id)->get();
        $teacher = Teacher::find(1);
        // $section = Section::find(1);

        // $sectionteacher=
        // $teacher->sections()->subjects()->dd();
        // $section->teachers->dd();
        // $section_ids = $teacher->sections()->count();
        // dd($sectionteacher);

        // $section_ids=$teacher->subjects()->pluck('id');
        // dd($section_ids);

        $students = Student::where('school_id', Auth::user()->school_id)
            ->whereIn('section_id', $sections)
            ->get();
        $sections = Section::where('school_id', Auth::user()->school_id)
            ->whereIn('id', $sections)
            ->get();
        $subject_ids = $teacher->subjects->pluck('id');
        $subjects = Subject::whereIn('id', $subject_ids)
            ->with('section.grade')
            ->get();
        // ->whereIn('id',$sections)
        // ->get();
        // dd($students);


        $teacher = Teacher::with(['sections.grade','subjects.section.grade'])->where('user_id', Auth::user()->id)->first();

        $teacherdata = [
            'subjects_count' => $teacher->subjects->count(),
            'sections_count' => $teacher->sections->count()
        ];
        return Inertia::render('Teachers/Dashboard/Dashboard', [
            'teacher'=>$teacher
            // 'teacherdata' => $teacherdata,
            // 'subjects' => $subjects
        ]);
        // dd($sections, $teachers,$teacherdata,$students,$subjects);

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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
}
