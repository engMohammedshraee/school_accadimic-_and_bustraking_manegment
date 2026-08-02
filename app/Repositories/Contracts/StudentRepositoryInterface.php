<?php

namespace App\Repositories\Contracts;

use App\Models\Student;
use Illuminate\Database\Eloquent\Collection;

interface StudentRepositoryInterface
{
    public function create(array $data): Student;
    public function getallstudents(array $filters);
    public function update($request,int $id);
    public function delete(Student $student): bool;
    public function findById(int $id): ?Student;
    public function findByUserId(int $userId): ?Student;
    // public function findBySchool(int $schoolId): Collection;
    public function getStudentsByBus(int $busId): Collection;
    public function getStudents( string $field_name,int $field_value): Collection;
    // public function getStudentsBySection(int $sectionId): Collection;
    public function getStudentMonthlyDegrees($id);
}
