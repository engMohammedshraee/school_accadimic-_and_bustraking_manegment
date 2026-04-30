<?php

namespace App\Repositories\Contracts;

use App\Models\Teacher;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface TeacherRepositoryInterface
{
    // CRUD أساسي
    public function create($request);
   public function show($id);
    public function findById(int $id);

    public function update(int $id, $request);

    public function delete(int $id);

    // استعلامات متكررة
    public function getBySchool(): Collection;

    public function paginateBySchool(
        int $schoolId,
        int $perPage = 15,
        ?string $search = null
    ): LengthAwarePaginator;

    public function countBySchool(int $schoolId): int;

    public function countMastersBySchool(int $schoolId): int;

    public function avgExperienceBySchool(int $schoolId): float;

    public function countSchoolBusAdmin(int $schoolId): int;
}
