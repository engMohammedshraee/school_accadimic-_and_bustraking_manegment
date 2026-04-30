<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Student;
use Illuminate\Http\Request;
// use App\Services\GradeService;
use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Auth;
use App\Services\StudentGraduatedService;
// use App\Repositories\Contracts\SectionRepositoryInterface;

class StudentGraduatedController extends Controller
{
    public function __construct(
        private StudentGraduatedService $graduatedservice,
        //         private GradeService $grades,
        // private SectionRepositoryInterface $sectionRepository,
    ) {}

    /**
     * عرض قائمة الطلاب الخريجين (soft deleted).
     */
    public function index()
    {
        return $this->graduatedservice->index();
    }

    /**
     * عرض فورم اختيار المرحلة/الصف/الشعبة لتخريج الطلاب.
     */
    public function create()
    {
        return $this->graduatedservice->create();
    }

    /**
     * تنفيذ عملية تخريج الطلاب بناءً على الفلتر (soft delete).
     */
    public function store(Request $request)
    {
        return $this->graduatedservice->graduateByFilter($request);
    }

    /**
     * استرجاع طالب خريج واحد (إلغاء التخرج).
     * يعتمد على Route Model Binding لـ Student.
     */
    public function update(int $studentid)
    {
        // dd($studentid);
        $student=Student::onlyTrashed()->find($studentid);
        // dd($student);
        return $this->graduatedservice->restore($student);
    }

    /**
     * حذف نهائي لطالب خريج واحد.
     */
    public function destroy(Student $student)
    {
        return $this->graduatedservice->forceDelete($student);
    }
    //    public function getsections($grade_id)
    // {
    //     return $this->sectionRepository->getsectionsBygrade($grade_id);
    // }
    // public function getgrades($stage_id)
    // {
    //     return $this->grades->getgradesBystage($stage_id,Auth::user()->school_id);
    // }
}
