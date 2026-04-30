<?php

namespace App\Repositories\Contracts;

use App\Models\Guardian;
use App\Models\GuardianStudent;
use Illuminate\Database\Eloquent\Collection;

interface GuardianRepositoryInterface
{
    public function create(array $data): Guardian;
    public function update(Guardian $guardian, array $data): bool;
    public function delete(Guardian $guardian): bool;
    public function findById(int $id): ?Guardian;
    public function findByUserId(int $userId): ?Guardian;
    public function findBySchool(int $schoolId): Collection;
    public function createStudentRelation(array $data): GuardianStudent;
    public function deleteStudentRelation(int $guardianId, int $studentId): bool;
    public function getStudentsByGuardian(int $guardianId): Collection;
    public function getGuardiansByStudent(int $studentId): Collection;
}
