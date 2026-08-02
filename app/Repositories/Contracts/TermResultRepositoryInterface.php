<?php
// app/Repositories/Contracts/TermResultRepositoryInterface.php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\TermResult;

interface TermResultRepositoryInterface
{
    /**
     * Get filtered term results with pagination
     */
    public function getFiltered(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    
    /**
     * Find term result by ID
     */
    public function findById(int $id): ?TermResult;
    public function getStudentsWithTermResult(array $filters): Collection;
    /**
     * Find or create term result
     */
    public function findOrCreate(array $criteria, array $data = []): TermResult;
    
    /**
     * Create term result
     */
    public function create(array $data): TermResult;
    
    /**
     * Update term result
     */
    public function update(TermResult $termResult, array $data): bool;
    
    /**
     * Delete term result
     */
    public function delete(TermResult $termResult): bool;
    
    /**
     * Get student's results for a term
     */
    public function getStudentTermResults(
        int $studentId,
        string $academicYear,
        int $termId
    ): Collection;
    
    /**
     * Calculate student's GPA for a term
     */
    public function calculateTermGPA(int $studentId, string $academicYear, int $termId): float;
    
    /**
     * Approve term result
     */
    public function approve(TermResult $termResult, int $approvedBy): bool;
    
    /**
     * Get class performance summary
     */
    public function getClassPerformanceSummary(
        int $subjectAssignmentId,
        string $academicYear,
        int $termId
    ): array;
    
    /**
     * Generate rank for students in class
     */
    public function generateClassRank(
        int $subjectAssignmentId,
        string $academicYear,
        int $termId
    ): Collection;
    
    /**
     * Get student report card (all subjects for a term)
     */
    public function getStudentReportCard(int $studentId, string $academicYear, int $termId): Collection;
    
    /**
     * Calculate class average for a subject
     */
    public function calculateClassAverage(int $subjectAssignmentId, string $academicYear, int $termId): float;
}