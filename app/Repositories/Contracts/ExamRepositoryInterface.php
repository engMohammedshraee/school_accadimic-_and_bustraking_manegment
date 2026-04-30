<?php

namespace App\Repositories\Contracts;

use App\Models\Exam;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ExamRepositoryInterface
{
    public function findById(int $id): ?Exam;
    public function getAllBySchool(int $schoolId): Collection;
    public function getPaginatedBySchool(int $schoolId, int $perPage = 15): LengthAwarePaginator;
    public function create(array $data): Exam;
    public function update(Exam $exam, array $data): bool;
    public function delete(Exam $exam): bool;
    public function getExamsByTerm(int $schoolId, int $term): Collection;
    public function getExamsByYear(int $schoolId, string $year): Collection;
    public function calculateExamStatistics(int $examId): array;
}
