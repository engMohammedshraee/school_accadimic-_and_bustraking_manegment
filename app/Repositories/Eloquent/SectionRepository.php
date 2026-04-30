<?php

namespace App\Repositories\Eloquent;

use inertia\Inertia;
use App\Models\Section;
use App\DTOs\SectionDTO;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Contracts\SectionRepositoryInterface;

class SectionRepository implements SectionRepositoryInterface
{
    public function allBySchool(): Collection
    {
        return Section::with(['grade', 'supervisor'])
            ->where('school_id',Auth::user()->school_id)
            ->orderBy('grade_id')
            ->orderBy('name')
            ->get();
    }

    public function allWithStatsBySchool(int $schoolId): Collection
    {
        return Section::where('school_id', $schoolId)
            ->with(['grade', 'supervisor.user:id,name'])
             ->withCount(['students' => function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            }])
            ->orderBy('grade_id')
            ->orderBy('name')
            ->get();
    }

    public function allWithStatsBySchoolAndGrade(int $schoolId, int $gradeId): Collection
    {
        return Section::where('school_id', $schoolId)
            ->where('grade_id', $gradeId)
            ->with(['grade', 'supervisor'])
            ->withCount('students')
            ->orderBy('name')
            ->get();
    }

    public function find(int $id): ?Section
    {
        return Section::with(['grade', 'supervisor', 'school'])->find($id);
    }

    public function findWithStudents(int $sectionId): ?Section
    {
        return Section::with([
                'grade',
                'supervisor',
                'school',
                'students.user',
            ])
            ->find($sectionId);
    }

    public function create(SectionDTO $dto): Section
    {
        return Section::create($dto->toArray());
    }

    public function update(Section $section, SectionDTO $dto): Section
    {
        $section->update($dto->toArray());

        return $section;
    }

    public function delete(Section $section): void
    {
        $section->delete();
    }
    public function getsectionsBygrade(int $gradeId)
    {
        $sections= Section::where('grade_id', $gradeId)
        ->where('school_id',Auth::user()->school_id)
        ->get(['id', 'name']);
         return response()->json($sections);

    }
}
