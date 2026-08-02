<?php
// app/Services/Contracts/MonthlyGradeServiceInterface.php

namespace App\Services\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface MonthlyGradeServiceInterface
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function bulkCreate(array $grades): Collection;
    public function submitForApproval(int $id, int $userId): array;
    public function approveGrade(int $id, int $userId, ?string $remarks = null): array;
    public function rejectGrade(int $id, int $userId, string $remarks): array;
    public function getTeacherPendingApprovals(int $teacherId, int $schoolId): LengthAwarePaginator;
    public function calculateCourseworkTotal(int $studentId, int $subjectAssignmentId, string $academicYear, int $termId): float;
}