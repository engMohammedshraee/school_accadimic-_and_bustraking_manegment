<?php

namespace App\Repositories\Contracts;

use App\Models\Dorm;
use Illuminate\Database\Eloquent\Collection;

interface DormRepositoryInterface
{
    public function findById(int $id): ?Dorm;
    public function getAllBySchool(int $schoolId): Collection;
    public function create(array $data): Dorm;
    public function update(Dorm $dorm, array $data): bool;
    public function getAvailableDorms(int $schoolId): Collection;
}
