<?php
// app/Services/Contracts/TermResultServiceInterface.php

namespace App\Services\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface TermResultServiceInterface
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function findById(int $id);
    public function generateTermResult(int $studentId, int $subjectAssignmentId, string $academicYear, int $termId): array;
    public function generateAllTermResults(int $subjectAssignmentId, string $academicYear, int $termId): Collection;
    public function approveTermResult(int $id, int $userId): array;
    public function getStudentReportCard(int $studentId, string $academicYear, int $termId): array;
    public function getClassPerformance(int $subjectAssignmentId, string $academicYear, int $termId): array;
    public function generateRankings(int $subjectAssignmentId, string $academicYear, int $termId): Collection;
}