<?php

namespace App\Repositories\Contracts;

use App\Models\Stage;
use Illuminate\Database\Eloquent\Collection;

interface StageRepositoryInterface
{
    public function all(int $schoolId): Collection;

    public function paginate(int $schoolId, int $perPage = 15);

    public function find(int $id): ?Stage;

    public function create(array $data): Stage;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function canDelete(int $id): bool;
}
