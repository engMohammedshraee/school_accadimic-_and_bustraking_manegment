<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\ClassworkRepositoryInterface;
use App\Models\Student;
use App\Models\MonthlyGrade;
use App\Models\TermResult;
use App\Models\SubjectAssignment;
use App\Models\Grade;
use App\Models\Section;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ClassworkRepository implements ClassworkRepositoryInterface
{
    /**
     * جلب جميع الطلاب مع درجاتهم الشهرية بناءً على الفلاتر
     */
    public function getStudentsWithMonthlyGrades(array $filters): Collection
    {
        $students = Student::with(['user:id,name'])
            ->where('section_id', $filters['section_id'])
            ->with([
                'monthlyGrades' => function ($q) use ($filters) {

                    $q->where('subject_assignment_id', $filters['subject_assignment_id'])
                        ->where('term_id', $filters['term_id'])

                        ->select([
                            'id',
                            'student_id',
                            'total'
                        ]);
                }
            ])

            ->get();

        return $students;
    }

    /**
     * حساب إجمالي الدرجات الشهرية لكل طالب في مادة معينة
     */
    public function calculateMonthlyGradesTotal(int $studentId, int $subjectAssignmentId, string $academicYear, int $termId): float
    {
        $monthlyGrades = MonthlyGrade::where('student_id', $studentId)
            ->where('subject_assignment_id', $subjectAssignmentId)
            ->where('academic_year', $academicYear)
            ->where('term_id', $termId)
            ->get();

        $total = 0;
        foreach ($monthlyGrades as $grade) {
            $total += $grade->written + $grade->oral + $grade->homework + $grade->attendance;
        }

        return $total;
    }

    /**
     * جلب درجة أعمال الفصل الحالية للطالب
     */
    public function getExistingCourseworkScore(int $studentId, int $subjectAssignmentId, string $academicYear, int $termId): ?float
    {
        $termResult = TermResult::where('student_id', $studentId)
            ->where('subject_assignment_id', $subjectAssignmentId)
            ->where('academic_year', $academicYear)
            ->where('term_id', $termId)
            ->first();

        return $termResult?->coursework_score;
    }

    /**
     * حفظ أو تحديث درجات أعمال الفصل
     */
    public function saveCourseworkScores(Request $request)
    {
        DB::beginTransaction();

        try {

            foreach ($request->students as $student) {

                $termResult = TermResult::updateOrCreate(
                    [
                        'student_id' => $student['student_id'],
                        'subject_assignment_id' => $request->subject_assignment_id,
                        'school_id' => Auth::user()->school_id,
                        'academic_year' => $request->academic_year,
                        'term_id' => $request->term,
                    ],
                    []
                );

                /*
            |--------------------------------------------------------------------------
            | Save Coursework Score
            |--------------------------------------------------------------------------
            */
                if (isset($student['coursework_score'])) {

                    $termResult->coursework_score =
                        $student['coursework_score'];
                }

                /*
            |--------------------------------------------------------------------------
            | Save Final Exam Score
            |--------------------------------------------------------------------------
            */
                if (isset($student['final_exam_score'])) {

                    $termResult->final_exam_score =
                        $student['final_exam_score'];
                }

                /*
            |--------------------------------------------------------------------------
            | Calculate Total
            |--------------------------------------------------------------------------
            */
                $coursework =
                    $termResult->coursework_score ?? 0;

                $final =
                    $termResult->final_exam_score ?? 0;

                $termResult->total = $coursework + $final;

                /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */
                $termResult->status =
                    $termResult->total >= 25
                    ? 'passed'
                    : 'failed';

                $termResult->save();
            }

            DB::commit();

            return [
                'message' => true
            ];
        } catch (\Exception $e) {

            DB::rollBack();

            return [
                'message' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * جلب الفلاتر اللازمة للصفحة (المواد، الصفوف، الأقسام)
     */
    public function getFilters(int $schoolId): array
    {
        // جلب المواد (Subject Assignments) للمدرسة
        $subjects = SubjectAssignment::with(['subject', 'stage', 'grade', 'teacher.user'])
            ->where('school_id', $schoolId)
            ->where('is_active', true)
            ->get()
            ->map(function ($assignment) {
                return [
                    'id' => $assignment->id,
                    'name' => $assignment->subject->name . ' - ' . ($assignment->grade->name ?? '') . ' (' . ($assignment->teacher->user->name ?? '') . ')',
                ];
            });

        // جلب الصفوف (Grades)
        $grades = Grade::where('school_id', $schoolId)
            ->where('is_active', true)
            ->get(['id', 'name']);

        // جلب الأقسام (Sections)
        $sections = Section::where('school_id', $schoolId)
            ->where('is_active', true)
            ->get(['id', 'name']);

        // جلب المراحل (Stages)
        $stages = \App\Models\Stage::where('school_id', $schoolId)
            ->get(['id', 'name']);

        return [
            'subjects' => $subjects,
            'grades' => $grades,
            'sections' => $sections,
            'stages' => $stages,
        ];
    }
}
