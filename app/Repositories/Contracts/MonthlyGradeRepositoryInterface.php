<?php
// app/Repositories/Contracts/MonthlyGradeRepositoryInterface.php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\MonthlyGrade;

interface MonthlyGradeRepositoryInterface
{
    /**
     * Get filtered monthly grades with pagination
     */
    public function getFiltered(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    
    /**
     * Find monthly grade by ID with relationships
     */
    public function findById(int $id): ?MonthlyGrade;
    
    /**
     * Create new monthly grade
     */
    public function create(array $data): MonthlyGrade;
    
    /**
     * Update monthly grade
     */
    public function update(MonthlyGrade $monthlyGrade, array $data): bool;
    
    /**
     * Delete monthly grade
     */
    public function delete(MonthlyGrade $monthlyGrade): bool;
    
    /**
     * Bulk create monthly grades for multiple students
     */
    public function bulkCreate(array $grades);
    
    /**
     * Get student monthly grades for a term
     */
    public function getStudentTermGrades(
        int $studentId,
        int $subjectAssignmentId,
        string $academicYear,
        int $termId
    ): Collection;
    
    /**
     * Calculate total score from components
     */
    public function calculateTotal(array $data): float;
    
    /**
     * Update status with tracking
     */
    public function updateStatus(MonthlyGrade $monthlyGrade, string $status, ?int $userId = null): bool;
    
    /**
     * Get pending approvals for teacher
     */
    public function getPendingApprovals(int $teacherId, int $schoolId, int $perPage = 15): LengthAwarePaginator;
    
    /**
     * Get monthly grades by student for entire academic year
     */
    public function getStudentYearGrades(int $studentId, string $academicYear): Collection;
}