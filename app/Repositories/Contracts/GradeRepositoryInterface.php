<?php

namespace App\Repositories\Contracts;

use App\Models\Grade;
use Illuminate\Database\Eloquent\Collection;
use App\DTOs\GradeDTO;

interface GradeRepositoryInterface
{
    public function findById(int $id): ?Grade;
    public function getAllBySchool(int $schoolId): Collection;
    public function getAllGradeBySchool(int $schoolId): Collection;

    public function create(GradeDTO $data): Grade;
    public function getGradeByMark(int $schoolId, int $mark): ?Grade;
    public function getgradesBystage(int $stageId, int $schoolId): Collection;
}
