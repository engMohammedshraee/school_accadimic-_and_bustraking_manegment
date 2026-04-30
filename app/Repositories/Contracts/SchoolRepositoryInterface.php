<?php

namespace App\Repositories\Contracts;

use App\Models\School;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface SchoolRepositoryInterface
{
    public function findById(int $id): ?School;
    public function findByEmail(string $email): ?School;
    public function getAll(): Collection;
    public function getPaginated(int $perPage = 15): LengthAwarePaginator;
    public function create(array $data): School;
    public function update(School $school, array $data): bool;
    public function delete(School $school): bool;
    public function getSchoolStats(int $schoolId): array;
    public function activateSchool(School $school): bool;
    public function suspendSchool(School $school): bool;
}
