<?php

namespace App\Repositories\Eloquent;

use App\Models\Stage;
use App\Models\Student;
use App\Repositories\Contracts\StudentGraduatedRepositoryInterface;
use Illuminate\Support\Collection;

class StudentGraduatedRepository implements StudentGraduatedRepositoryInterface
{

    public function getGraduatedStudentsForSchool(int $schoolId): Collection
    {
        return Student::onlyTrashed()
            ->where('school_id', $schoolId)
            ->with(['user:id,name,email,phone', 'grade:id,name', 'section:id,name','stage:id,name'])
            ->get();
    }

    public function getStagesForSchool(int $schoolId): Collection
    {
        return Stage::where('school_id', $schoolId)->get();
    }

    public function getStudentsByFilter(
        int $schoolId,
        int $stageId,
        int $gradeId,
        ?int $sectionId
    ): Collection {
        $query = Student::where('school_id', $schoolId)
            ->where('stage_id', $stageId)
            ->where('grade_id', $gradeId);

        if ($sectionId !== null) {
            $query->where('section_id', $sectionId);
        }

        return $query->get();
    }

    public function softDeleteMany(Collection $students): void
    {
        foreach ($students as $student) {
            $student->delete(); // Soft delete
        }
    }

    public function restore(Student $student): void
    {
        Student::onlyTrashed()
            ->where('id', $student->id)
            ->firstOrFail()
            ->restore();
    }

    public function forceDelete(Student $student): void
    {
        Student::onlyTrashed()
            ->where('id', $student->id)
            ->firstOrFail()
            ->forceDelete();
    }
}
