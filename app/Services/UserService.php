<?php

namespace App\Services;

use App\DTOs\UserDTO;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function createUser(UserDTO $userDTO): User
    {
        return $this->userRepository->create($userDTO->toArray());
    }

    public function updateUser(User $user, UserDTO $userDTO): bool
    {
        return $this->userRepository->update($user, $userDTO->toArray());
    }

    public function deleteUser(User $user): bool
    {
        return $this->userRepository->delete($user);
    }

    public function findUserById(int $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    public function findUserByEmail(string $email): ?User
    {
        return $this->userRepository->findByEmail($email);
    }

    // public function getUsersBySchool(int $schoolId, int $perPage = 15): LengthAwarePaginator
    // {
    //     return $this->userRepository->getPaginatedBySchool($schoolId, $perPage);
    // }

    // public function getDriversBySchool(int $schoolId): Collection
    // {
    //     return $this->userRepository->getDriversBySchool($schoolId);
    // }

    // public function getParentsBySchool(int $schoolId): Collection
    // {
    //     return $this->userRepository->getParentsBySchool($schoolId);
    // }

    // public function assignUserToSchool(User $user, int $schoolId): bool
    // {
    //     return $this->userRepository->assignToSchool($user, $schoolId);
    // }

    public function generateUserCode(int $schoolId): string
    {
        $schoolPrefix = strtoupper(substr($schoolId, -3));
        $random = \Illuminate\Support\Str::random(6);
        return "USR-{$schoolPrefix}-{$random}";
    }
}
