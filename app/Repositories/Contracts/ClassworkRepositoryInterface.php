<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

interface ClassworkRepositoryInterface
{
    /**
     * جلب جميع الطلاب مع درجاتهم الشهرية بناءً على الفلاتر
     */
    public function getStudentsWithMonthlyGrades(array $filters): Collection;
    
    /**
     * حساب إجمالي الدرجات الشهرية لكل طالب في مادة معينة
     */
    public function calculateMonthlyGradesTotal(int $studentId, int $subjectAssignmentId, string $academicYear, int $termId): float;
    
    /**
     * جلب درجة أعمال الفصل الحالية للطالب
     */
    public function getExistingCourseworkScore(int $studentId, int $subjectAssignmentId, string $academicYear, int $termId): ?float;
    
    /**
     * حفظ أو تحديث درجات أعمال الفصل
     */
    public function saveCourseworkScores( Request $request);
    
    /**
     * جلب الفلاتر اللازمة للصفحة (المواد، الصفوف، الأقسام)
     */
    public function getFilters(int $schoolId): array;
}