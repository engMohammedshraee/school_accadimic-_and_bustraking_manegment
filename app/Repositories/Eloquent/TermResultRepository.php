<?php
// app/Repositories/TermResultRepository.php

namespace App\Repositories\Eloquent;

use App\Models\Student;
use App\Models\TermResult;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Repositories\Contracts\TermResultRepositoryInterface;

class TermResultRepository implements TermResultRepositoryInterface
{
    /**
     * Get filtered term results with pagination
     */
    public function getFiltered(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = TermResult::with(['student', 'assignment.subject', 'assignment.grade', 'assignment.section']);

        if (!empty($filters['school_id'])) {
            $query->where('school_id', $filters['school_id']);
        }

        if (!empty($filters['subject_assignment_id'])) {
            $query->where('subject_assignment_id', $filters['subject_assignment_id']);
        }

        if (!empty($filters['student_id'])) {
            $query->where('student_id', $filters['student_id']);
        }

        if (!empty($filters['academic_year'])) {
            $query->where('academic_year', $filters['academic_year']);
        }

        if (!empty($filters['term_id'])) {
            $query->where('term_id', $filters['term_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['is_approved'])) {
            $query->where('is_approved', $filters['is_approved']);
        }

        if (!empty($filters['grade_id'])) {
            $query->whereHas('assignment', function ($q) use ($filters) {
                $q->where('grade_id', $filters['grade_id']);
            });
        }

        if (!empty($filters['section_id'])) {
            $query->whereHas('assignment', function ($q) use ($filters) {
                $q->where('section_id', $filters['section_id']);
            });
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Find term result by ID
     */
    public function findById(int $id): ?TermResult
    {
        return TermResult::with(['student', 'assignment.subject', 'assignment.teacher'])
            ->find($id);
    }

    /**
     * Find or create term result
     */
    public function findOrCreate(array $criteria, array $data = []): TermResult
    {
        $result = TermResult::where($criteria)->first();

        if (!$result) {
            $result = $this->create(array_merge($criteria, $data));
        }

        return $result;
    }

    /**
     * Create term result
     */
    public function create(array $data): TermResult
    {
        // Calculate total before saving
        if (isset($data['coursework_score']) && isset($data['final_exam_score'])) {
            $data['total'] = $data['coursework_score'] + $data['final_exam_score'];
            $data['status'] = $this->determineStatus($data['total']);
        }

        return TermResult::create($data);
    }

    /**
     * Update term result
     */
    public function update(TermResult $termResult, array $data): bool
    {
        // Recalculate total if scores changed
        if (isset($data['coursework_score']) || isset($data['final_exam_score'])) {
            $coursework = $data['coursework_score'] ?? $termResult->coursework_score;
            $finalExam = $data['final_exam_score'] ?? $termResult->final_exam_score;
            $data['total'] = $coursework + $finalExam;
            $data['status'] = $this->determineStatus($data['total']);
        }

        return $termResult->update($data);
    }

    /**
     * Delete term result
     */
    public function delete(TermResult $termResult): bool
    {
        return $termResult->delete();
    }

    /**
     * Determine pass/fail status based on total score
     * Assuming passing mark is 50% of total (25/50)
     */
    private function determineStatus(float $total): string
    {
        if ($total >= 25) { // 50% of 50
            return 'passed';
        } elseif ($total >= 20) { // 40% - supplement range
            return 'supplement';
        } else {
            return 'failed';
        }
    }

    /**
     * Get student's results for a term
     */
    public function getStudentTermResults(
        int $studentId,
        string $academicYear,
        int $termId
    ): Collection {
        return TermResult::where('student_id', $studentId)
            ->where('academic_year', $academicYear)
            ->where('term_id', $termId)
            ->with(['assignment.subject'])
            ->get();
    }

    /**
     * Calculate student's GPA for a term
     */
    public function calculateTermGPA(int $studentId, string $academicYear, int $termId): float
    {
        $results = $this->getStudentTermResults($studentId, $academicYear, $termId);

        if ($results->isEmpty()) {
            return 0.0;
        }

        $totalPoints = 0;
        $totalSubjects = $results->count();

        foreach ($results as $result) {
            $totalPoints += $this->scoreToGPA($result->total);
        }

        return round($totalPoints / $totalSubjects, 2);
    }

    /**
     * Convert score to GPA (4.0 scale)
     */
    private function scoreToGPA(float $score): float
    {
        $percentage = ($score / 50) * 100;

        if ($percentage >= 90) return 4.0;
        if ($percentage >= 85) return 3.7;
        if ($percentage >= 80) return 3.3;
        if ($percentage >= 75) return 3.0;
        if ($percentage >= 70) return 2.7;
        if ($percentage >= 65) return 2.3;
        if ($percentage >= 60) return 2.0;
        if ($percentage >= 55) return 1.7;
        if ($percentage >= 50) return 1.0;
        return 0.0;
    }

    /**
     * Approve term result
     */
    public function approve(TermResult $termResult, int $approvedBy): bool
    {
        return $termResult->update([
            'is_approved' => true,
            'approved_by' => $approvedBy,
            'approved_at' => now()
        ]);
    }

    /**
     * Get class performance summary
     */
    public function getClassPerformanceSummary(
        int $subjectAssignmentId,
        string $academicYear,
        int $termId
    ): array {
        $results = TermResult::where('subject_assignment_id', $subjectAssignmentId)
            ->where('academic_year', $academicYear)
            ->where('term_id', $termId)
            ->get();

        if ($results->isEmpty()) {
            return [
                'average' => 0,
                'highest' => 0,
                'lowest' => 0,
                'passed' => 0,
                'failed' => 0,
                'supplement' => 0,
                'total_students' => 0
            ];
        }

        return [
            'average' => round($results->avg('total'), 2),
            'highest' => $results->max('total'),
            'lowest' => $results->min('total'),
            'passed' => $results->where('status', 'passed')->count(),
            'failed' => $results->where('status', 'failed')->count(),
            'supplement' => $results->where('status', 'supplement')->count(),
            'total_students' => $results->count()
        ];
    }

    /**
     * Generate rank for students in class
     */
    public function generateClassRank(
        int $subjectAssignmentId,
        string $academicYear,
        int $termId
    ): Collection {
        $results = TermResult::where('subject_assignment_id', $subjectAssignmentId)
            ->where('academic_year', $academicYear)
            ->where('term_id', $termId)
            ->orderBy('total', 'desc')
            ->get();

        $rank = 1;
        foreach ($results as $key => $result) {
            if ($key > 0 && $result->total < $results[$key - 1]->total) {
                $rank = $key + 1;
            }
            $result->rank = $rank;
            $result->saveQuietly();
        }

        return $results;
    }

    /**
     * Get student report card (all subjects for a term)
     */
    public function getStudentReportCard(int $studentId, string $academicYear, int $termId): Collection
    {
        return TermResult::where('student_id', $studentId)
            ->where('academic_year', $academicYear)
            ->where('term_id', $termId)
            ->with(['assignment.subject', 'assignment.teacher'])
            ->orderBy('total', 'desc')
            ->get();
    }

    /**
     * Calculate class average for a subject
     */
    public function calculateClassAverage(int $subjectAssignmentId, string $academicYear, int $termId): float
    {
        $average = TermResult::where('subject_assignment_id', $subjectAssignmentId)
            ->where('academic_year', $academicYear)
            ->where('term_id', $termId)
            ->avg('total');

        return round($average ?? 0, 2);
    }
    public function getStudentsWithTermResult(array $filters): Collection
    {
        $students = Student::with(['user:id,name'])
            ->where('section_id', $filters['section_id'])
            ->with([
                'termResults' => function ($q) use ($filters) {

                    $q->where('subject_assignment_id', $filters['subject_assignment_id'])
                        ->where('term_id', $filters['term_id'])

                        ->select([
                            'id',
                            'student_id',
                            'coursework_score',
                            'final_exam_score',
                            'total'
                        ]);
                }
            ])

            ->get();

        return $students;
    }
}
