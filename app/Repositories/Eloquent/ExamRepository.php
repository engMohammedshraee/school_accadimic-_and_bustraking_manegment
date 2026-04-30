<?php

namespace App\Repositories\Eloquent;

use App\Models\Exam;
use App\Repositories\Contracts\ExamRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ExamRepository implements ExamRepositoryInterface
{
    public function findById(int $id): ?Exam
    {
        return Exam::with(['school', 'marks', 'examRecords'])->find($id);
    }

    public function getAllBySchool(int $schoolId): Collection
    {
        return Exam::where('school_id', $schoolId)->get();
    }

    public function getPaginatedBySchool(int $schoolId, int $perPage = 15): LengthAwarePaginator
    {
        return Exam::where('school_id', $schoolId)->paginate($perPage);
    }

    public function create(array $data): Exam
    {
        return Exam::create($data);
    }

    public function update(Exam $exam, array $data): bool
    {
        return $exam->update($data);
    }

    public function delete(Exam $exam): bool
    {
        return $exam->delete();
    }

    public function getExamsByTerm(int $schoolId, int $term): Collection
    {
        return Exam::where('school_id', $schoolId)
                 ->where('term', $term)
                 ->get();
    }

    public function getExamsByYear(int $schoolId, string $year): Collection
    {
        return Exam::where('school_id', $schoolId)
                 ->where('year', $year)
                 ->get();
    }

    public function calculateExamStatistics(int $examId): array
    {
        $exam = $this->findById($examId);

        $stats = DB::table('marks')
                  ->where('exam_id', $examId)
                  ->selectRaw('
                      COUNT(*) as total_students,
                      AVG(tca + exm) as average_score,
                      MAX(tca + exm) as highest_score,
                      MIN(tca + exm) as lowest_score
                  ')
                  ->first();

        return [
            'total_students' => $stats->total_students ?? 0,
            'average_score' => round($stats->average_score ?? 0, 2),
            'highest_score' => $stats->highest_score ?? 0,
            'lowest_score' => $stats->lowest_score ?? 0,
        ];
    }
}
