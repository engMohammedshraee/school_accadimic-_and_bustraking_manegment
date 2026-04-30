<?php

namespace App\Services;

use App\DTOs\ExamDTO;
use App\Repositories\Contracts\ExamRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Contracts\MarkRepositoryInterface;
use App\Models\Exam;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ExamService
{
    public function __construct(
        private ExamRepositoryInterface $examRepository,
        private StudentRepositoryInterface $studentRepository,
        private MarkRepositoryInterface $markRepository
    ) {}

    public function createExam(ExamDTO $examDTO): Exam
    {
        return $this->examRepository->create($examDTO->toArray());
    }

    public function updateExam(Exam $exam, ExamDTO $examDTO): bool
    {
        return $this->examRepository->update($exam, $examDTO->toArray());
    }

    public function deleteExam(Exam $exam): bool
    {
        return $this->examRepository->delete($exam);
    }

    public function findExamById(int $id): ?Exam
    {
        return $this->examRepository->findById($id);
    }

    public function getExamsBySchool(int $schoolId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->examRepository->getPaginatedBySchool($schoolId, $perPage);
    }

    public function getExamsByTerm(int $schoolId, int $term): Collection
    {
        return $this->examRepository->getExamsByTerm($schoolId, $term);
    }

    public function getExamsByYear(int $schoolId, string $year): Collection
    {
        return $this->examRepository->getExamsByYear($schoolId, $year);
    }

    public function getExamStatistics(int $examId): array
    {
        return $this->examRepository->calculateExamStatistics($examId);
    }

    public function getStudentExamResults(int $studentId, int $examId): array
    {
        $marks = $this->markRepository->getMarksByStudentAndExam($studentId, $examId);
        $totalMarks = $marks->sum('total');
        $average = $this->markRepository->calculateStudentAverage($studentId, $examId);

        return [
            'student' => $this->studentRepository->findById($studentId),
            'exam' => $this->examRepository->findById($examId),
            'marks' => $marks,
            'total_marks' => $totalMarks,
            'average' => $average,
            'subject_count' => $marks->count()
        ];
    }

    public function calculateClassRanking(int $examId, int $sectionId): Collection
    {
        $students = $this->studentRepository->getStudentsBySection($sectionId);

        $rankings = $students->map(function($student) use ($examId) {
            $average = $this->markRepository->calculateStudentAverage($student->id, $examId);

            return [
                'student' => $student,
                'average' => $average,
                'total_marks' => $this->markRepository->getTotalMarksByStudentAndExam($student->id, $examId)
            ];
        })->sortByDesc('average')->values();

        // إضافة الترتيب
        return $rankings->map(function($item, $index) {
            $item['rank'] = $index + 1;
            return $item;
        });
    }

    public function generateExamReport(int $examId): array
    {
        $exam = $this->examRepository->findById($examId);
        $statistics = $this->getExamStatistics($examId);
        $topStudents = $this->getTopStudents($examId, 10);

        return [
            'exam_details' => $exam,
            'statistics' => $statistics,
            'top_students' => $topStudents,
            'total_participants' => $statistics['total_students'],
            'performance_summary' => $this->getPerformanceSummary($examId)
        ];
    }

    private function getTopStudents(int $examId, int $limit = 10): Collection
    {
        // تنفيذ منطق الحصول على أفضل الطلاب
        return collect([]); // مؤقت - يحتاج تنفيذ كامل
    }

    private function getPerformanceSummary(int $examId): array
    {
        // تنفيذ منطق ملخص الأداء
        return []; // مؤقت - يحتاج تنفيذ كامل
    }
}
