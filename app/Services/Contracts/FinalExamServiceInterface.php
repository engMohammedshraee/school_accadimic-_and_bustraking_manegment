<?php
// app/Services/Contracts/FinalExamServiceInterface.php

namespace App\Services\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface FinalExamServiceInterface
{
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function bulkUpsert(array $exams): Collection;
    public function submitForApproval(int $id, int $userId): array;
    public function approveExam(int $id, int $userId, ?string $remarks = null): array;
    public function rejectExam(int $id, int $userId, string $remarks): array;
    public function validateExamScore(float $score, float $maxScore = 30): bool;
}