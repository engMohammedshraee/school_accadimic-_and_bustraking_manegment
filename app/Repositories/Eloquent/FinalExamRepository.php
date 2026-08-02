<?php
// app/Repositories/FinalExamRepository.php

namespace App\Repositories\Eloquent;

use App\Models\FinalExam;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Repositories\Contracts\FinalExamRepositoryInterface;

class FinalExamRepository implements FinalExamRepositoryInterface
{
    /**
     * Get filtered final exams with pagination
     */
    public function getFiltered(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = FinalExam::with(['student', 'assignment.subject', 'assignment.teacher']);
        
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
        
        if (!empty($filters['teacher_id'])) {
            $query->whereHas('assignment', function ($q) use ($filters) {
                $q->where('teacher_id', $filters['teacher_id']);
            });
        }
        
        return $query->latest()->paginate($perPage);
    }
    
    /**
     * Find final exam by ID
     */
    public function findById(int $id): ?FinalExam
    {
        return FinalExam::with(['student', 'assignment.subject', 'assignment.teacher'])
            ->find($id);
    }
    
    /**
     * Find or create final exam
     */
    public function findOrCreate(array $criteria, array $data = []): FinalExam
    {
        $exam = FinalExam::where($criteria)->first();
        
        if (!$exam) {
            $exam = $this->create(array_merge($criteria, $data));
        }
        
        return $exam;
    }
    
    /**
     * Create final exam
     */
    public function create(array $data): FinalExam
    {
        return FinalExam::create($data);
    }
    
    /**
     * Update final exam
     */
    public function update(FinalExam $finalExam, array $data): bool
    {
        return $finalExam->update($data);
    }
    
    /**
     * Delete final exam
     */
    public function delete(FinalExam $finalExam): bool
    {
        return $finalExam->delete();
    }
    
    /**
     * Bulk create/update final exams
     */
    public function bulkUpsert(array $exams): Collection
    {
        $results = [];
        
        foreach ($exams as $exam) {
            $result = FinalExam::updateOrCreate(
                [
                    'student_id' => $exam['student_id'],
                    'subject_assignment_id' => $exam['subject_assignment_id'],
                    'academic_year' => $exam['academic_year'],
                    'term_id' => $exam['term_id'],
                ],
                $exam
            );
            $results[] = $result;
        }
        
        return collect($results);
    }
    
    /**
     * Get student's final exam for specific subject
     */
    public function getStudentExam(
        int $studentId,
        int $subjectAssignmentId,
        string $academicYear,
        int $termId
    ): ?FinalExam {
        return FinalExam::where('student_id', $studentId)
            ->where('subject_assignment_id', $subjectAssignmentId)
            ->where('academic_year', $academicYear)
            ->where('term_id', $termId)
            ->first();
    }
    
    /**
     * Update status with tracking
     */
    public function updateStatus(FinalExam $finalExam, string $status, ?int $userId = null): bool
    {
        $data = ['status' => $status];
        
        if ($status === 'submitted') {
            $data['submitted_by'] = $userId;
            $data['submitted_at'] = now();
        } elseif ($status === 'approved') {
            $data['approved_by'] = $userId;
            $data['approved_at'] = now();
        } elseif ($status === 'rejected') {
            $data['rejected_by'] = $userId;
            $data['rejected_at'] = now();
        }
        
        return $finalExam->update($data);
    }
    
    /**
     * Get exams by student for term
     */
    public function getStudentTermExams(int $studentId, string $academicYear, int $termId): Collection
    {
        return FinalExam::where('student_id', $studentId)
            ->where('academic_year', $academicYear)
            ->where('term_id', $termId)
            ->with(['assignment.subject'])
            ->get();
    }
    
    /**
     * Get exams by subject assignment for term
     */
    public function getExamsByAssignment(int $subjectAssignmentId, string $academicYear, int $termId): Collection
    {
        return FinalExam::where('subject_assignment_id', $subjectAssignmentId)
            ->where('academic_year', $academicYear)
            ->where('term_id', $termId)
            ->with(['student'])
            ->get();
    }
}