<?php

namespace App\Repositories\Eloquent;

use App\Models\School;
use App\Repositories\Contracts\SchoolRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class SchoolRepository implements SchoolRepositoryInterface
{
    public function findById(int $id): ?School
    {
        return School::find($id);
    }

    public function findByEmail(string $email): ?School
    {
        return School::where('email', $email)->first();
    }

    public function getAll(): Collection
    {
        return School::all();
    }

    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return School::paginate($perPage);
    }

    public function create(array $data): School
    {
        return School::create($data);
    }

    public function update(School $school, array $data): bool
    {
        return $school->update($data);
    }

    public function delete(School $school): bool
    {
        return $school->delete();
    }

    public function getSchoolStats(int $schoolId): array
    {
        $school = $this->findById($schoolId);

        return [
            'students_count' => $school->students()->count(),
            'teachers_count' => $school->teachers()->count(),
            'buses_count' => $school->buses()->count(),
            'grades_count' => $school->grades()->count(),
            'guardians_count'=>$school->parents()->count()
            // 'sections_sount' => $school->sections()->count()
        ];
    }

    public function activateSchool(School $school): bool
    {
        return $school->update(['status' => 'active']);
    }

    public function suspendSchool(School $school): bool
    {
        return $school->update(['status' => 'suspended']);
    }
}
