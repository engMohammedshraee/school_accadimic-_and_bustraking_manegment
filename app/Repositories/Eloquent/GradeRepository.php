<?php

namespace App\Repositories\Eloquent;

use App\Models\Grade;
use App\DTOs\GradeDTO;
use App\Models\School;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Contracts\GradeRepositoryInterface;

class GradeRepository implements GradeRepositoryInterface
{
    /**
     * Find a grade by ID
     */
    public function findById(int $id): ?Grade
    {
        return Grade::with(['stage', 'schools', 'sections'])
            ->find($id);
    }

    /**
     * Get all grades by school ID
     */
    public function getAllBySchool(int $schoolId): Collection
    {
        $school=School::find($schoolId);
        // $grades=$school->grades()->get(); 
        // dd($grades);
        return $school->grades()->get();
       
    }
    public function getAllGradeBySchool(int $schoolId): Collection
    {
        return Grade::whereHas('schools', function ($query) use ($schoolId) {
            $query->where('school_id', $schoolId);
        })
            ->withCount(['students' => function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            }])
            ->withCount(['sections' => function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            }])
            ->with('stage')
            ->get();
    }

    /**
     * Create a new grade
     */
    public function create(GradeDTO $dto): Grade
    {
        return Grade::firstOrCreate(
            [
                'name'     => $dto->name,
                'stage_id' => $dto->stage_id,
            ],
            $dto->toArray()
        );
    }


    /**
     * Get grade by mark (للتقديرات أو الدرجات)
     */
    public function getGradeByMark(int $schoolId, int $mark): ?Grade
    {
        // هذا يعتمد على منطق التطبيق الخاص بك
        // مثال: إذا كان لديك نظام تقديرات بناءً على النقاط

        return Grade::whereHas('schools', function ($query) use ($schoolId) {
            $query->where('schools.id', $schoolId);
        })
            ->where(function ($query) use ($mark) {
                // افترض أن لديك حقول min_mark و max_mark في جدول grades
                if (isset($data['min_mark']) && isset($data['max_mark'])) {
                    $query->where('min_mark', '<=', $mark)
                        ->where('max_mark', '>=', $mark);
                }
            })
            ->first();
    }

    /**
     * Additional methods (اختيارية)
     */

    /**
     * Update a grade
     */
    public function update(int $id, array $data): bool
    {
        $grade = $this->findById($id);

        if (!$grade) {
            return false;
        }

        return $grade->update($data);
    }

    /**
     * Delete a grade
     */
    public function delete(int $id): bool
    {
        $grade = $this->findById($id);

        if (!$grade) {
            return false;
        }

        return $grade->delete();
    }

    /**
     * Attach grade to school
     */
    public function attachToSchool(int $gradeId, int $schoolId): void
    {
        $grade = $this->findById($gradeId);

        if ($grade) {
            $grade->schools()->syncWithoutDetaching([$schoolId]);
        }
    }

    /**
     * Detach grade from school
     */
    public function detachFromSchool(int $gradeId, int $schoolId): void
    {
        $grade = $this->findById($gradeId);

        if ($grade) {
            $grade->schools()->detach($schoolId);
        }
    }

    /**
     * Get grades with sections count
     */
    public function getWithSectionsCount(int $schoolId): Collection
    {
        return Grade::whereHas('schools', function ($query) use ($schoolId) {
            $query->where('schools.id', $schoolId);
        })
            ->withCount('sections')
            ->with('stage')
            ->orderBy('name')
            ->get();
    }

    /**
     * Search grades by name
     */
    public function search(string $searchTerm, int $schoolId): Collection
    {
        return Grade::whereHas('schools', function ($query) use ($schoolId) {
            $query->where('schools.id', $schoolId);
        })
            ->where('name', 'like', "%{$searchTerm}%")
            ->with('stage')
            ->orderBy('name')
            ->get();
    }
    public function getgradesBystage(int $stageId, int $schoolId): Collection
    {
        return Grade::whereHas('schools', function ($query) use ($schoolId) {
            $query->where('schools.id', $schoolId);
        })
        ->where('stage_id', $stageId)
        ->with('stage')
        ->orderBy('name')
        ->get();
    }
}
