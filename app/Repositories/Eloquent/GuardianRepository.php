<?php

namespace App\Repositories\Eloquent;

use App\Models\Guardian;
use App\Models\GuardianStudent;
use App\Repositories\Contracts\GuardianRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class GuardianRepository implements GuardianRepositoryInterface
{
    public function create(array $data): Guardian
    {
        return Guardian::create($data);
    }

    public function update(Guardian $guardian, array $data): bool
    {
        return $guardian->update($data);
    }

    public function delete(Guardian $guardian): bool
    {
        return $guardian->delete();
    }

    public function findById(int $id): ?Guardian
    {
        return Guardian::with(['user', 'homeLocation'])->find($id);
    }

    public function findByUserId(int $userId): ?Guardian
    {
        return Guardian::where('user_id', $userId)->first();
    }

    public function findBySchool(int $schoolId): Collection
    {
        return Guardian::where('school_id', $schoolId)
            ->with(['user:id,name,email,phone'])
            ->get();
    }

    public function createStudentRelation(array $data): GuardianStudent
    {
        return GuardianStudent::create($data);
    }

    public function deleteStudentRelation(int $guardianId, int $studentId): bool
    {
        return GuardianStudent::where('guardian_id', $guardianId)
            ->where('student_id', $studentId)
            ->delete();
    }

    public function getStudentsByGuardian(int $guardianId): Collection
    {
        return GuardianStudent::where('guardian_id', $guardianId)
            ->with(['student.user:id,name'])
            ->get()
            ->pluck('student');
    }

    public function getGuardiansByStudent(int $studentId): Collection
    {
        return GuardianStudent::where('student_id', $studentId)
            ->with(['guardian.user:id,name,email,phone'])
            ->get()
            ->pluck('guardian');
    }
}
