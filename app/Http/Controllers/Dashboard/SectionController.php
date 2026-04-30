<?php

namespace App\Http\Controllers\Dashboard;

use Inertia\Inertia;
use App\Models\Grade;
use App\Models\Stage;
use Inertia\Response;
use App\Models\School;
use App\Models\Section;
use App\Models\Teacher;
use App\DTOs\SectionDTO;
use App\Services\GradeService;
use App\Services\SectionService;
use App\Services\TeacherService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\SectionRequest;
use App\Models\Student;
use App\Repositories\Contracts\GradeRepositoryInterface;
use App\Services\StudentManagementService;

class SectionController extends Controller
{
    public function __construct(
        protected SectionService $sectionService,
        public StudentManagementService $studentmanegmant,
        protected TeacherService $teachers,
        protected GradeRepositoryInterface $grades
    ) {}

    /**
     * عرض جميع الشعب للمدرسة مع عدد الطلاب لكل شعبة.
     */
    public function index(): Response
    {
        $school_id = Auth::user()->school_id;

        $sections = $this->sectionService->getAllWithStatsBySchool($school_id);

        $totalSections = $sections->count();
        $totalStudents = $sections->sum('students_count');
        $totalGrades   = $sections->pluck('grade_id')->unique()->count();
        return Inertia::render('Sections/index', [
            'sections'      => $sections,
            'totalSections' => $totalSections,
            'totalStudents' => $totalStudents,
            'totalGrades'   => $totalGrades,
        ]);
    }


    /**
     * عرض الشعب لمدرسة + صف معيّن.
     */
    public function byGrade(School $school, Grade $grade): Response
    {
        $sections = $this->sectionService
            ->getAllWithStatsBySchoolAndGrade($school->id, $grade->id);

        return Inertia::render('Sections/ByGrade', [
            'school'   => $school,
            'grade'    => $grade,
            'sections' => $sections,
        ]);
    }

    /**
     * فورم إنشاء شعبة جديدة.
     */
    public function create()
    {

        // $school_id = 1;
        $grades = $this->grades->getAllGradeBySchool(Auth::user()->school_id);
        $teachers = $this->teachers->getBySchool();
        // dd($grades);

        return Inertia::render('Sections/create', [
            'grades'   => $grades,
            'teachers' => $teachers,
        ]);
    }

    /**
     * تخزين شعبة جديدة مرتبطة بمدرسة + صف + مشرف.
     */
    public function store(SectionRequest $request)
    {
        $school_id = 1;
        $dto = SectionDTO::fromRequest($request, $school_id);

        $this->sectionService->create($dto);
        $request->session()->flash('flash.banner', 'تم إنشاء الشعبة بنجاح');
        $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ

        return redirect()->route('sections.index');
    }

    /**
     * عرض تفاصيل شعبة مع طلابها.
     */
    public function show($id)
    {
        return $this->studentmanegmant->getStudentBySection($id,Auth::user()->school_id);
        // $section = $this->sectionService->getSectionWithStudents($section->id);
        $students=Student::where('section_id',$id)
        ->where('school_id',Auth::user()->school_id)
         ->with([
                'user:id,name,email,phone,gender,address,photo',
                'grade:id,name',
                'section:id,name',
                'bus:id,plate_number',
                'guardians.user:id,phone',
                // 'monthlymarks'
            ])
            ->orderBy('created_at', 'desc')
            ->get();
        //  return $students;
        return Inertia::render('Students/index', [
            'students'=>$students
            
        ]);
    }

    /**
     * فورم تعديل شعبة.
     */
    public function edit(School $school, Section $section): Response
    {
        $stages = Stage::select('id', 'name')->get();
        $grades = Grade::select('id', 'name', 'stage_id')->get();

        $teachers = Teacher::where('school_id', $school->id)
            ->select('id', 'name')
            ->get();

        return Inertia::render('Sections/Edit', [
            'school'   => $school,
            'section'  => $section->load(['grade', 'supervisor']),
            'stages'   => $stages,
            'grades'   => $grades,
            'teachers' => $teachers,
        ]);
    }

    /**
     * تحديث شعبة.
     */
    // public function update(SectionRequest $request, School $school, Section $section)
    // {
    //     $dto = SectionDTO::fromRequest($request);

    //     $this->sectionService->update($section, $dto);

    //     return redirect()
    //         ->route('sections.index', $school)
    //         ->with('success', 'تم تحديث الشعبة بنجاح.');
    // }

    /**
     * حذف شعبة.
     */
    public function destroy(School $school, Section $section)
    {
        $this->sectionService->delete($section);

        return redirect()
            ->route('sections.index', $school)
            ->with('success', 'تم حذف الشعبة بنجاح.');
    }
     public function sectionAdmins(){
        $Admins=Section::with(['supervisor.user','grade'])
        ->where('school_id','=',1)
        ->get();
        return inertia::render('Sections/sectionAdmins',[
            'Admins'=>$Admins
        ]);

    }
}
