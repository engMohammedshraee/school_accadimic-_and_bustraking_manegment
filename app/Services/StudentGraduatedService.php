<?php

namespace App\Services;

use App\Models\Student;
use App\Repositories\Contracts\StudentGraduatedRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class StudentGraduatedService
{
    public function __construct(
        private StudentGraduatedRepositoryInterface $repository
    ) {}

    /**
     * صفحة قائمة الخريجين.
     */
    public function index(): Response
    {
        $schoolId = Auth::user()->school_id;

        $students = $this->repository->getGraduatedStudentsForSchool($schoolId);

        return Inertia::render('Students/Graduated/Index', [
            'students' => $students,
            'status'   => session('status'),
        ]);
    }

    /**
     * صفحة إنشاء (تخريج) الطلاب.
     * ترجع المراحل فقط، والصفوف/الشعب تُجلب عبر راوتات الترقية (promotions.getgrades / promotions.getsections).
     */
    public function create(): Response
    {
        $schoolId = Auth::user()->school_id;

        $stages = $this->repository->getStagesForSchool($schoolId);

        return Inertia::render('Students/Graduated/Create', [
            'stages' => $stages,
            'status' => session('status'),
        ]);
    }

    /**
     * تنفيذ عملية التخرج (soft delete) حسب stage/grade/section.
     */
    public function graduateByFilter(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'stage_id'   => 'required|exists:stages,id',
            'grade_id'   => 'required|exists:grades,id',
            'section_id' => 'nullable|exists:sections,id',
        ]);

        $schoolId = Auth::user()->school_id;

        return DB::transaction(function () use ($data, $schoolId) {
            $students = $this->repository->getStudentsByFilter(
                $schoolId,
                $data['stage_id'],
                $data['grade_id'],
                $data['section_id'] ?? null
            );

            if ($students->isEmpty()) {
                return redirect()
                    ->back()
                    ->with('status', 'لا توجد بيانات في جدول الطلاب');
            }

            $this->repository->softDeleteMany($students);

            return redirect()
                ->route('graduated.index')
                ->with('status', 'تم نقل الطلاب إلى قائمة الخريجين بنجاح');
        });
    }

    public function restore(Student $student): RedirectResponse
    {
        $this->repository->restore($student);

        return redirect()
            ->back()
            ->with('status', 'تم استرجاع الطالب بنجاح');
    }

    public function forceDelete(Student $student): RedirectResponse
    {
        $this->repository->forceDelete($student);

        return redirect()
            ->back()
            ->with('status', 'تم حذف الطالب نهائيًا');
    }

}
