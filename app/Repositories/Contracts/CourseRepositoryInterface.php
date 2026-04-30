<?php

namespace App\Repositories\Contracts;

use App\Models\Course;
use Illuminate\Database\Eloquent\Collection;

interface CourseRepositoryInterface
{
    public function findById(int $id): ?Course;
    public function getAll(): Collection;
    public function create(array $data): Course;
}
