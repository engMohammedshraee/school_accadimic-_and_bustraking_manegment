<?php

namespace App\Repositories\Contracts;

use App\DTOs\SectionDTO;
use App\Models\Section;
use Illuminate\Support\Collection;

interface SectionRepositoryInterface
{
    public function allBySchool(): Collection;

    public function allWithStatsBySchool(int $schoolId): Collection;

    public function allWithStatsBySchoolAndGrade(int $schoolId, int $gradeId): Collection;

    public function find(int $id): ?Section;

    public function findWithStudents(int $sectionId): ?Section;

    public function create(SectionDTO $dto): Section;

    public function update(Section $section, SectionDTO $dto): Section;

    public function delete(Section $section): void;
    public function getsectionsBygrade(int $gradeId);
}
