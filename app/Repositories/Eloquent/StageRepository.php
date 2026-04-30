<?php

namespace App\Repositories\Eloquent;

use App\Models\Stage;
use App\Repositories\Contracts\StageRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class StageRepository implements StageRepositoryInterface
{
    public function all(int $schoolId): Collection
    {
        return Stage::forSchool($schoolId)
            ->orderBy('name->ar')
            ->get();
    }

    public function paginate(int $schoolId, int $perPage = 15)
    {
        return Stage::forSchool($schoolId)
            ->orderBy('name->ar')
            ->paginate($perPage);
    }

    public function find(int $id): ?Stage
    {
        return Stage::find($id);
    }

    public function create(array $data): Stage
    {
        return Stage::create($data);
    }

    public function update(int $id, array $data): bool
    {
        return Stage::where('id', $id)->update($data);
    }

    public function delete(int $id): bool
    {
        $stage = Stage::find($id);
        return $stage ? $stage->delete() : false;
    }

    public function canDelete(int $id): bool
    {
        $stage = Stage::find($id);
        return $stage ? !$stage->grades()->exists() : false;
    }
}
