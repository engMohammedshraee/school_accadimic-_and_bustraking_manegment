<?php

namespace App\Services;

use App\Repositories\Contracts\MarkRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Contracts\ExamRepositoryInterface;
use App\Repositories\Contracts\SubjectRepositoryInterface;
use App\Models\Mark;
use Illuminate\Database\Eloquent\Collection;

class MarkService
{
    public function __construct(
        private MarkRepositoryInterface $markRepository,
        private StudentRepositoryInterface $studentRepository,
        private ExamRepositoryInterface $examRepository,
        private SubjectRepositoryInterface $subjectRepository
    ) {}

    public function createMark(array $markData): Mark
    {
        return $this->markRepository->create($markData);
    }

    public function updateMark(Mark $mark, array $markData): bool
    {
        return $this->markRepository->update($mark, $markData);
    }

    public function deleteMark(Mark $mark): bool
    {
        return $this->markRepository->delete($mark);
    }

    public function findMarkById(int $id): ?Mark
    {
        return $this->markRepository->findById($id);
    }

    public function getMarksByStudent(int $studentId): Collection
    {
        return $this->markRepository->getMarksByStudent($studentId);
    }

    public function getMarksByExam(int $examId): Collection
    {
        return $this->markRepository->getMarksByExam($examId);
    }

    public function getMarksByStudentAndExam(int $studentId, int $examId): Collection
    {
        return $this->markRepository->getMarksByStudentAndExam($studentId, $examId);
    }

    public function calculateStudentAverage(int $studentId, int $examId): float
    {
        return $this->markRepository->calculateStudentAverage($studentId, $examId);
    }

    public function bulkUpdateMarks(array $marksData): array
    {
        $results = [
            'successful' => 0,
            'failed' => 0,
            'errors' => []
        ];

        foreach ($marksData as $markData) {
            try {
                $mark = $this->markRepository->findByCompositeKey(
                    $markData['student_id'],
                    $markData['subject_id'],
                    $markData['exam_id']
                );

                if ($mark) {
                    $this->markRepository->update($mark, $markData);
                } else {
                    $this->markRepository->create($markData);
                }
                $results['successful']++;
            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = $e->getMessage();
            }
        }

        return $results;
    }

    public function getStudentProgress(int $studentId): array
    {
        $marks = $this->markRepository->getMarksByStudent($studentId);
        $exams = $marks->groupBy('exam_id');

        $progress = [];
        foreach ($exams as $examId => $examMarks) {
            $exam = $this->examRepository->findById($examId);
            $average = $this->calculateStudentAverage($studentId, $examId);

            $progress[] = [
                'exam' => $exam,
                'average' => $average,
                'total_subjects' => $examMarks->count(),
                'marks' => $examMarks
            ];
        }

        return $progress;
    }

    public function validateMarkData(array $markData): array
    {
        $errors = [];

        // التحقق من وجود الطالب
        if (!$this->studentRepository->findById($markData['student_id'])) {
            $errors[] = 'الطالب غير موجود';
        }

        // التحقق من وجود المادة
        if (!$this->subjectRepository->findById($markData['subject_id'])) {
            $errors[] = 'المادة غير موجودة';
        }

        // التحقق من وجود الامتحان
        if (!$this->examRepository->findById($markData['exam_id'])) {
            $errors[] = 'الامتحان غير موجود';
        }

        // التحقق من صحة الدرجات
        if (isset($markData['tca']) && ($markData['tca'] < 0 || $markData['tca'] > 100)) {
            $errors[] = 'درجة العمل الفصلي يجب أن تكون بين 0 و 100';
        }

        if (isset($markData['exm']) && ($markData['exm'] < 0 || $markData['exm'] > 100)) {
            $errors[] = 'درجة الاختبار النهائي يجب أن تكون بين 0 و 100';
        }

        return $errors;
    }
}
