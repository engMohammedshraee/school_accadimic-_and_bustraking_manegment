<?php

namespace App\Services;

use App\DTOs\GradeDTO;
use App\Models\Grade;
use App\Models\School;
use App\Models\Student;
use App\Repositories\Contracts\GradeRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class GradeService
{
    public function __construct(
        protected GradeRepositoryInterface $gradeRepository
    ) {}



    /**
     * إنشاء (أو إيجاد) فصل وربطه بالمدرسة.
     */
    public function createOrAttachToSchoolMany($request)
    {
        $schoolId = Auth::user()->school_id; // أو auth()->user()->school_id
        // المصفوفة القادمة من الفورم: classrooms: [ { name, stage_id }, ... ]
        $classroomsData = $request->validated()['classrooms'];
        // تحويل كل عنصر إلى GradeDTO
        $dtos = array_map(
            fn(array $classroom) => GradeDTO::fromArray($classroom),
            $classroomsData
        );
        $gradenames = DB::transaction(function () use ($dtos, $schoolId) {
            $school = School::findOrFail($schoolId);
            $createdGrades = [];
            foreach ($dtos as $dto) {
                /** @var GradeDTO $dto */
                // 1) إنشاء الصف
                $grade = $this->gradeRepository->create($dto);
                // 2) ربطه بالمدرسة في pivot بدون تكرار
                $school->grades()->syncWithoutDetaching([$grade->id]);
                $createdGrades[] = $grade;
            }
            return $createdGrades;
        });
        $names = collect($gradenames)->pluck('name')->implode('، ');
        $request->session()->flash('flash.banner', "تم إنشا الصفء {$names} بنجاح");
        $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ

        return redirect()
            ->route('grades.index');
    }

    public function getAllBySchool()
    {
        $schoolid = Auth::user()->school_id;
        $grades = $this->gradeRepository->getAllGradeBySchool($schoolid);
        $attendance = Student::getTodayAttendanceStats("school_id", $schoolid);
        return Inertia::render('Grades/index', [
            'grades' => $grades,
            'attendance' => $attendance,
        ]);
    }
    public function getgradesBystage(int $stageId, int $schoolId)
    {
        return $this->gradeRepository->getgradesBystage($stageId, $schoolId);
    }
}
