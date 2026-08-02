<?php
// app/Services/MonthlyGradeService.php

namespace App\Services;

use App\Services\Contracts\MonthlyGradeServiceInterface;
use App\Repositories\Contracts\MonthlyGradeRepositoryInterface;
use App\Repositories\Contracts\TermResultRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MonthlyGradeService implements MonthlyGradeServiceInterface
{

    public function __construct(
        protected  MonthlyGradeRepositoryInterface $monthlyGradeRepository,

        protected  TermResultRepositoryInterface $termResultRepository
    ) {
       
    }

    /**
     * Get all monthly grades with filters
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->monthlyGradeRepository->getFiltered($filters, $perPage);
    }

    /**
     * Find monthly grade by ID
     */
    public function findById(int $id)
    {
        $grade = $this->monthlyGradeRepository->findById($id);

        if (!$grade) {
            throw new \Exception('Monthly grade not found');
        }

        return $grade;
    }

    /**
     * Create new monthly grade
     */
    public function create(array $data)
    {
        // Validate max marks
        $this->validateGradeComponents($data);

        // Check if grade already exists
        $existing = $this->checkExistingGrade(
            $data['student_id'],
            $data['subject_assignment_id'],
            $data['academic_year'],
            $data['term_id'],
            $data['month_number']
        );

        if ($existing) {
            throw new \Exception('Grade already exists for this student, subject, month, and term');
        }

        // Set default status
        $data['status'] = 'draft';
        $data['school_id'] = $data['school_id'] ?? Auth::user()->school_id;

        return DB::transaction(function () use ($data) {
            $grade = $this->monthlyGradeRepository->create($data);

            // Recalculate term result if needed
            $this->updateTermResult(
                $data['student_id'],
                $data['subject_assignment_id'],
                $data['academic_year'],
                $data['term_id']
            );

            return $grade;
        });
    }

    /**
     * Update monthly grade
     */
    public function update(int $id, array $data)
    {
        $grade = $this->findById($id);

        // Check if grade is locked
        if (in_array($grade->status, ['approved'])) {
            throw new \Exception('Cannot update approved or submitted grade');
        }

        // Validate max marks
        $this->validateGradeComponents($data, $grade);

        return DB::transaction(function () use ($grade, $data) {
            $updated = $this->monthlyGradeRepository->update($grade, $data);

            if ($updated) {
                // Update term result
                $this->updateTermResult(
                    $grade->student_id,
                    $grade->subject_assignment_id,
                    $grade->academic_year,
                    $grade->term_id
                );
            }

            return $updated;
        });
    }

    /**
     * Delete monthly grade
     */
    public function delete(int $id)
    {
        $grade = $this->findById($id);

        // Check if grade is locked
        if (in_array($grade->status, ['submitted', 'approved'])) {
            throw new \Exception('Cannot delete submitted or approved grade');
        }

        return DB::transaction(function () use ($grade) {
            $deleted = $this->monthlyGradeRepository->delete($grade);

            // Update term result
            $this->updateTermResult(
                $grade->student_id,
                $grade->subject_assignment_id,
                $grade->academic_year,
                $grade->term_id
            );

            return $deleted;
        });
    }

    /**
     * Bulk create monthly grades
     */
    public function bulkCreate(array $grades): Collection
    {
        $validatedGrades = [];

        foreach ($grades as $grade) {
            $this->validateGradeComponents($grade);
            $grade['status'] = 'draft';
            $grade['school_id'] = $grade['school_id'] ?? Auth::user()->school_id;
            $validatedGrades[] = $grade;
        }

        return DB::transaction(function () use ($validatedGrades) {
            $created = $this->monthlyGradeRepository->bulkCreate($validatedGrades);

            // Update term results for affected students
            $affectedStudents = collect($validatedGrades)->groupBy(function ($grade) {
                return $grade['student_id'] . '_' . $grade['subject_assignment_id'] . '_' . $grade['academic_year'] . '_' . $grade['term_id'];
            });

            foreach ($affectedStudents as $key => $group) {
                $parts = explode('_', $key);
                $this->updateTermResult($parts[0], $parts[1], $parts[2], $parts[3]);
            }

            return $created;
        });
    }

    /**
     * Submit grade for approval
     */
    public function submitForApproval(int $id, int $userId): array
    {
        $grade = $this->findById($id);

        if ($grade->status !== 'draft') {
            throw new \Exception('Only draft grades can be submitted');
        }

        $result = $this->monthlyGradeRepository->updateStatus($grade, 'submitted', $userId);

        if ($result) {
            // Trigger notification event (will implement later)
            // event(new GradeSubmittedEvent($grade));

            return [
                'success' => true,
                'message' => 'Grade submitted for approval successfully',
                'grade' => $grade->fresh()
            ];
        }

        throw new \Exception('Failed to submit grade for approval');
    }

    /**
     * Approve grade
     */
    public function approveGrade(int $id, int $userId, ?string $remarks = null): array
    {
        $grade = $this->findById($id);

        if ($grade->status !== 'submitted') {
            throw new \Exception('Only submitted grades can be approved');
        }

        $result = DB::transaction(function () use ($grade, $userId, $remarks) {
            $updateData = ['status' => 'approved', 'approval_remarks' => $remarks];
            $updated = $grade->update($updateData);
            $this->monthlyGradeRepository->updateStatus($grade, 'approved', $userId);

            // Update term result
            $this->updateTermResult(
                $grade->student_id,
                $grade->subject_assignment_id,
                $grade->academic_year,
                $grade->term_id
            );

            return $updated;
        });

        if ($result) {
            // event(new GradeApprovedEvent($grade));

            return [
                'success' => true,
                'message' => 'Grade approved successfully',
                'grade' => $grade->fresh()
            ];
        }

        throw new \Exception('Failed to approve grade');
    }

    /**
     * Reject grade
     */
    public function rejectGrade(int $id, int $userId, string $remarks): array
    {
        $grade = $this->findById($id);

        if ($grade->status !== 'submitted') {
            throw new \Exception('Only submitted grades can be rejected');
        }

        $result = $this->monthlyGradeRepository->updateStatus($grade, 'rejected', $userId);

        if ($result) {
            $grade->update(['approval_remarks' => $remarks]);

            // event(new GradeRejectedEvent($grade, $remarks));

            return [
                'success' => true,
                'message' => 'Grade rejected successfully',
                'grade' => $grade->fresh()
            ];
        }

        throw new \Exception('Failed to reject grade');
    }

    /**
     * Get teacher's pending approvals
     */
    public function getTeacherPendingApprovals(int $teacherId, int $schoolId): LengthAwarePaginator
    {
        return $this->monthlyGradeRepository->getPendingApprovals($teacherId, $schoolId);
    }

    /**
     * Calculate total coursework score for a student in a term
     */
    public function calculateCourseworkTotal(int $studentId, int $subjectAssignmentId, string $academicYear, int $termId): float
    {
        $grades = $this->monthlyGradeRepository->getStudentTermGrades(
            $studentId,
            $subjectAssignmentId,
            $academicYear,
            $termId
        );

        if ($grades->isEmpty()) {
            return 0;
        }

        // Average of all monthly grades
        $total = $grades->sum('total');
        $average = $total / $grades->count();

        // Convert to coursework score (max 20)
        // Assuming monthly total max is 100, coursework max is 20
        $courseworkScore = ($average / 100) * 20;

        return round($courseworkScore, 2);
    }

    /**
     * Validate grade components don't exceed max marks
     */
    private function validateGradeComponents(array $data, $existing = null): void
    {
        $maxWritten = 50;
        $maxOral = 20;
        $maxHomework = 20;
        $maxAttendance = 10;

        if (($data['written'] ?? 0) > $maxWritten) {
            throw new \Exception("Written score cannot exceed {$maxWritten}");
        }

        if (($data['oral'] ?? 0) > $maxOral) {
            throw new \Exception("Oral score cannot exceed {$maxOral}");
        }

        if (($data['homework'] ?? 0) > $maxHomework) {
            throw new \Exception("Homework score cannot exceed {$maxHomework}");
        }

        if (($data['attendance'] ?? 0) > $maxAttendance) {
            throw new \Exception("Attendance score cannot exceed {$maxAttendance}");
        }
    }

    /**
     * Check if grade already exists
     */
    private function checkExistingGrade(int $studentId, int $subjectAssignmentId, string $academicYear, int $termId, int $monthNumber): bool
    {
        return $this->monthlyGradeRepository->getFiltered([
            'student_id' => $studentId,
            'subject_assignment_id' => $subjectAssignmentId,
            'academic_year' => $academicYear,
            'term_id' => $termId,
            'month_number' => $monthNumber
        ], 1)->total() > 0;
    }

    /**
     * Update or create term result
     */
    private function updateTermResult(int $studentId, int $subjectAssignmentId, string $academicYear, int $termId): void
    {
        // Calculate coursework total from monthly grades
        $courseworkTotal = $this->calculateCourseworkTotal(
            $studentId,
            $subjectAssignmentId,
            $academicYear,
            $termId
        );

        // Find or create term result
        $termResult = $this->termResultRepository->findOrCreate(
            [
                'student_id' => $studentId,
                'subject_assignment_id' => $subjectAssignmentId,
                'academic_year' => $academicYear,
                'term_id' => $termId,
            ],
            [
                'school_id' => Auth::user()->school_id ?? null,
                'coursework_score' => $courseworkTotal,
                'final_exam_score' => 0, // Will be updated when final exam is added
                'total' => $courseworkTotal,
                'status' => 'failed'
            ]
        );

        // Update only coursework score
        if ($termResult) {
            $this->termResultRepository->update($termResult, [
                'coursework_score' => $courseworkTotal,
                'total' => $courseworkTotal + $termResult->final_exam_score,
            ]);
        }
    }
}
