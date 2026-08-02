<?php
// app/Repositories/Contracts/FinalExamRepositoryInterface.php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\FinalExam;

interface FinalExamRepositoryInterface
{
    /**
     * Get filtered final exams with pagination
     */
    public function getFiltered(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    
    /**
     * Find final exam by ID
     */
    public function findById(int $id): ?FinalExam;
    
    /**
     * Find or create final exam
     */
    public function findOrCreate(array $criteria, array $data = []): FinalExam;
    
    /**
     * Create final exam
     */
    public function create(array $data): FinalExam;
    
    /**
     * Update final exam
     */
    public function update(FinalExam $finalExam, array $data): bool;
    
    /**
     * Delete final exam
     */
    public function delete(FinalExam $finalExam): bool;
    
    /**
     * Bulk create/update final exams
     */
    public function bulkUpsert(array $exams): Collection;
    
    /**
     * Get student's final exam for specific subject
     */
    public function getStudentExam(
        int $studentId,
        int $subjectAssignmentId,
        string $academicYear,
        int $termId
    ): ?FinalExam;
    
    /**
     * Update status with tracking
     */
    public function updateStatus(FinalExam $finalExam, string $status, ?int $userId = null): bool;
    
    /**
     * Get exams by student for term
     */
    public function getStudentTermExams(int $studentId, string $academicYear, int $termId): Collection;
    
    /**
     * Get exams by subject assignment for term
     */
    public function getExamsByAssignment(int $subjectAssignmentId, string $academicYear, int $termId): Collection;
}