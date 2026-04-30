<?php

namespace App\Repositories\Contracts;

use App\Models\Mark;
use Illuminate\Database\Eloquent\Collection;

interface MarkRepositoryInterface
{
    public function findById(int $id): ?Mark;
    public function getMarksByStudent(int $studentId): Collection;
    public function getMarksByExam(int $examId): Collection;
    public function getMarksByStudentAndExam(int $studentId, int $examId): Collection;
    public function create(array $data): Mark;
    public function update(Mark $mark, array $data): bool;
    public function delete(Mark $mark): bool;
    public function calculateStudentAverage(int $studentId, int $examId): float;
    public function findByCompositeKey(int $studentId, int $subjectId, int $examId): ?Mark;
    public function getTotalMarksByStudentAndExam(int $studentId, int $examId): int;
}
