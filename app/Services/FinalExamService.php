<?php
// app/Services/FinalExamService.php

namespace App\Services;

use App\Services\Contracts\FinalExamServiceInterface;
use App\Repositories\Contracts\FinalExamRepositoryInterface;
use App\Repositories\Contracts\TermResultRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FinalExamService implements FinalExamServiceInterface
{
    protected FinalExamRepositoryInterface $finalExamRepository;
    protected TermResultRepositoryInterface $termResultRepository;
    
    public function __construct(
        FinalExamRepositoryInterface $finalExamRepository,
        TermResultRepositoryInterface $termResultRepository
    ) {
        $this->finalExamRepository = $finalExamRepository;
        $this->termResultRepository = $termResultRepository;
    }
    
    /**
     * Get all final exams with filters
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->finalExamRepository->getFiltered($filters, $perPage);
    }
    
    /**
     * Find final exam by ID
     */
    public function findById(int $id)
    {
        $exam = $this->finalExamRepository->findById($id);
        
        if (!$exam) {
            throw new \Exception('Final exam not found');
        }
        
        return $exam;
    }
    
    /**
     * Create final exam
     */
    public function create(array $data)
    {
        // Validate score
        $this->validateExamScore($data['score'] ?? 0, 30);
        
        // Check if exam already exists
        $existing = $this->finalExamRepository->getStudentExam(
            $data['student_id'],
            $data['subject_assignment_id'],
            $data['academic_year'],
            $data['term_id']
        );
        
        if ($existing) {
            throw new \Exception('Final exam already exists for this student, subject, and term');
        }
        
        // Set default values
        $data['status'] = 'draft';
        $data['school_id'] = $data['school_id'] ?? Auth::user()->school_id;
        
        return DB::transaction(function () use ($data) {
            $exam = $this->finalExamRepository->create($data);
            
            // Update term result
            $this->updateTermResult(
                $data['student_id'],
                $data['subject_assignment_id'],
                $data['academic_year'],
                $data['term_id']
            );
            
            return $exam;
        });
    }
    
    /**
     * Update final exam
     */
    public function update(int $id, array $data)
    {
        $exam = $this->findById($id);
        
        // Check if exam is locked
        if (in_array($exam->status, ['approved'])) {
            throw new \Exception('Cannot update approved exam');
        }
        
        // Validate score if provided
        if (isset($data['score'])) {
            $this->validateExamScore($data['score'], 30);
        }
        
        return DB::transaction(function () use ($exam, $data) {
            $updated = $this->finalExamRepository->update($exam, $data);
            
            if ($updated) {
                // Update term result
                $this->updateTermResult(
                    $exam->student_id,
                    $exam->subject_assignment_id,
                    $exam->academic_year,
                    $exam->term_id
                );
            }
            
            return $updated;
        });
    }
    
    /**
     * Delete final exam
     */
    public function delete(int $id)
    {
        $exam = $this->findById($id);
        
        // Check if exam is locked
        if (in_array($exam->status, ['submitted', 'approved'])) {
            throw new \Exception('Cannot delete submitted or approved exam');
        }
        
        return DB::transaction(function () use ($exam) {
            $deleted = $this->finalExamRepository->delete($exam);
            
            // Update term result
            $this->updateTermResult(
                $exam->student_id,
                $exam->subject_assignment_id,
                $exam->academic_year,
                $exam->term_id
            );
            
            return $deleted;
        });
    }
    
    /**
     * Bulk upsert final exams
     */
    public function bulkUpsert(array $exams): Collection
    {
        $validatedExams = [];
        
        foreach ($exams as $exam) {
            $this->validateExamScore($exam['score'] ?? 0, 30);
            $exam['status'] = $exam['status'] ?? 'draft';
            $exam['school_id'] = $exam['school_id'] ?? Auth::user()->school_id;
            $validatedExams[] = $exam;
        }
        
        return DB::transaction(function () use ($validatedExams) {
            $results = $this->finalExamRepository->bulkUpsert($validatedExams);
            
            // Update term results for affected students
            $affectedStudents = collect($validatedExams)->groupBy(function ($exam) {
                return $exam['student_id'] . '_' . $exam['subject_assignment_id'] . '_' . $exam['academic_year'] . '_' . $exam['term_id'];
            });
            
            foreach ($affectedStudents as $key => $group) {
                $parts = explode('_', $key);
                $this->updateTermResult($parts[0], $parts[1], $parts[2], $parts[3]);
            }
            
            return $results;
        });
    }
    
    /**
     * Submit exam for approval
     */
    public function submitForApproval(int $id, int $userId): array
    {
        $exam = $this->findById($id);
        
        if ($exam->status !== 'draft') {
            throw new \Exception('Only draft exams can be submitted');
        }
        
        $result = $this->finalExamRepository->updateStatus($exam, 'submitted', $userId);
        
        if ($result) {
            return [
                'success' => true,
                'message' => 'Exam submitted for approval successfully',
                'exam' => $exam->fresh()
            ];
        }
        
        throw new \Exception('Failed to submit exam for approval');
    }
    
    /**
     * Approve exam
     */
    public function approveExam(int $id, int $userId, ?string $remarks = null): array
    {
        $exam = $this->findById($id);
        
        if ($exam->status !== 'submitted') {
            throw new \Exception('Only submitted exams can be approved');
        }
        
        $result = DB::transaction(function () use ($exam, $userId, $remarks) {
            $exam->update(['approval_remarks' => $remarks]);
            $updated = $this->finalExamRepository->updateStatus($exam, 'approved', $userId);
            
            // Update term result
            $this->updateTermResult(
                $exam->student_id,
                $exam->subject_assignment_id,
                $exam->academic_year,
                $exam->term_id
            );
            
            return $updated;
        });
        
        if ($result) {
            return [
                'success' => true,
                'message' => 'Exam approved successfully',
                'exam' => $exam->fresh()
            ];
        }
        
        throw new \Exception('Failed to approve exam');
    }
    
    /**
     * Reject exam
     */
    public function rejectExam(int $id, int $userId, string $remarks): array
    {
        $exam = $this->findById($id);
        
        if ($exam->status !== 'submitted') {
            throw new \Exception('Only submitted exams can be rejected');
        }
        
        $result = $this->finalExamRepository->updateStatus($exam, 'rejected', $userId);
        
        if ($result) {
            $exam->update(['approval_remarks' => $remarks]);
            
            return [
                'success' => true,
                'message' => 'Exam rejected successfully',
                'exam' => $exam->fresh()
            ];
        }
        
        throw new \Exception('Failed to reject exam');
    }
    
    /**
     * Validate exam score against max score
     */
    public function validateExamScore(float $score, float $maxScore = 30): bool
    {
        if ($score < 0) {
            throw new \Exception('Exam score cannot be negative');
        }
        
        if ($score > $maxScore) {
            throw new \Exception("Exam score cannot exceed {$maxScore}");
        }
        
        return true;
    }
    
    /**
     * Update or create term result
     */
    private function updateTermResult(int $studentId, int $subjectAssignmentId, string $academicYear, int $termId): void
    {
        $termResult = $this->termResultRepository->findOrCreate(
            [
                'student_id' => $studentId,
                'subject_assignment_id' => $subjectAssignmentId,
                'academic_year' => $academicYear,
                'term_id' => $termId,
            ],
            [
                'school_id' => Auth::user()->school_id ?? null,
                'coursework_score' => 0,
                'final_exam_score' => 0,
                'total' => 0,
                'status' => 'failed'
            ]
        );
        
        // Get final exam score
        $exam = $this->finalExamRepository->getStudentExam(
            $studentId,
            $subjectAssignmentId,
            $academicYear,
            $termId
        );
        
        $finalExamScore = $exam ? $exam->score : 0;
        
        // Update term result with final exam score
        $this->termResultRepository->update($termResult, [
            'final_exam_score' => $finalExamScore,
            'total' => $termResult->coursework_score + $finalExamScore,
        ]);
    }
}