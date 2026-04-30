<?php

namespace App\Services;

use App\DTOs\SectionDTO;
use App\Models\Section;
use App\Repositories\Contracts\SectionRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SectionService
{
    public function __construct(
        protected SectionRepositoryInterface $sectionRepository
    ) {}

    /**
     * جميع الشعب لمدرسة معيّنة (بدون إحصائيات).
     */
    public function getAllBySchool(): Collection
    {
        return $this->sectionRepository->allBySchool();
    }

    /**
     * جميع الشعب لمدرسة مع عدد الطلاب لكل شعبة.
     */
    public function getAllWithStatsBySchool(int $schoolId): Collection
    {
        return $this->sectionRepository->allWithStatsBySchool($schoolId);
    }

    /**
     * جميع الشعب لمدرسة + صف معيّن مع عدد الطلاب لكل شعبة.
     */
    public function getAllWithStatsBySchoolAndGrade(int $schoolId, int $gradeId): Collection
    {
        return $this->sectionRepository->allWithStatsBySchoolAndGrade($schoolId, $gradeId);
    }

    /**
     * شعبة مع جميع طلابها.
     */
    public function getSectionWithStudents(int $sectionId): ?Section
    {
        return $this->sectionRepository->findWithStudents($sectionId);
    }

    /**
     * إنشاء شعبة جديدة.
     */
    public function create(SectionDTO $dto): Section
    {
        return DB::transaction(function () use ($dto) {
            return $this->sectionRepository->create($dto);
        });
    }

    /**
     * تحديث شعبة.
     */
    public function update(Section $section, SectionDTO $dto): Section
    {
        return DB::transaction(function () use ($section, $dto) {
            return $this->sectionRepository->update($section, $dto);
        });
    }

    /**
     * حذف شعبة.
     */
    public function delete(Section $section): void
    {
        DB::transaction(function () use ($section) {
            $this->sectionRepository->delete($section);
        });
    }
}
