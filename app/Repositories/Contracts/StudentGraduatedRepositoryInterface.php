<?php

namespace App\Repositories\Contracts;

use App\Models\Student;
use Illuminate\Support\Collection;

interface StudentGraduatedRepositoryInterface
{
    // خريجون (طلاب soft-deleted) لمدرسة معينة
    public function getGraduatedStudentsForSchool(int $schoolId): Collection;

    // المراحل لمدرسة معينة
    public function getStagesForSchool(int $schoolId): Collection;

    // الطلاب حسب فلترة (مدرسة/مرحلة/صف/شعبة)
    public function getStudentsByFilter(
        int $schoolId,
        int $stageId,
        int $gradeId,
        ?int $sectionId
    ): Collection;

    // soft delete لمجموعة طلاب
    public function softDeleteMany(Collection $students): void;

    // استرجاع طالب خريج
    public function restore(Student $student): void;

    // حذف نهائي لطالب خريج
    public function forceDelete(Student $student): void;
}
