<?php

namespace App\Services;

use App\Models\School;
use App\DTOs\SchoolDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\SchoolRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;

class SchoolService
{
    public function __construct(
        private SchoolRepositoryInterface $schoolRepository,
        private UserRepositoryInterface $userRepository,
        private StudentRepositoryInterface $studentRepository
    ) {}

    public function createSchool(SchoolDTO $schoolDTO): School
    {
        return $this->schoolRepository->create($schoolDTO->toArray());
    }

    public function updateSchool(School $school, SchoolDTO $schoolDTO): bool
    {
        return $this->schoolRepository->update($school, $schoolDTO->toArray());
    }

    public function deleteSchool(School $school): bool
    {
        return $this->schoolRepository->delete($school);
    }

    public function findSchoolById(int $id): ?School
    {
        return $this->schoolRepository->findById($id);
    }

    public function getAllSchools(int $perPage = 15): LengthAwarePaginator
    {
        return $this->schoolRepository->getPaginated($perPage);
    }

    // public function getSchoolDetailedStats(int $schoolId): array
    // {
    //     $basicStats = $this->schoolRepository->getSchoolStats($schoolId);

    //     $usersByType = [
    //         'parents' => $this->userRepository->getParentsBySchool($schoolId)->count(),
    //         'drivers' => $this->userRepository->getDriversBySchool($schoolId)->count(),
    //         'students_with_transport' => $this->studentRepository->getStudentsWithTransport($schoolId)->count(),
    //     ];

    //     return array_merge($basicStats, $usersByType);
    // }

    public function activateSchool(int $schoolId): bool
    {
        $school = $this->schoolRepository->findById($schoolId);

        if (!$school) {
            return false;
        }

        return $this->schoolRepository->activateSchool($school);
    }

    public function suspendSchool(int $schoolId): bool
    {
        $school = $this->schoolRepository->findById($schoolId);

        if (!$school) {
            return false;
        }

        return $this->schoolRepository->suspendSchool($school);
    }

    // public function getSchoolUsers(int $schoolId, string $userType): Collection
    // {
    //     $users = $this->userRepository->getAllBySchool($schoolId);

    //     if ($userType) {
    //         $users = $users->filter(function($user) use ($userType) {
    //             return $user->user_type === $userType;
    //         });
    //     }

    //     return $users;
    // }
}
