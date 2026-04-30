<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\Exam\CreateExamRequest;
use App\Services\ExamService;
use App\DTOs\ExamDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function __construct(private ExamService $examService) {}

    public function index(Request $request): JsonResponse
    {
        try {
            $schoolId = $request->user()->school_id;
            $perPage = $request->get('per_page', 15);

            $exams = $this->examService->getExamsBySchool($schoolId, $perPage);

            return response()->json([
                'message' => 'تم جلب الامتحانات بنجاح',
                'exams' => $exams
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب الامتحانات',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(CreateExamRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $data['school_id'] = $request->user()->school_id;

            $examDTO = ExamDTO::fromArray($data);
            $exam = $this->examService->createExam($examDTO);

            return response()->json([
                'message' => 'تم إنشاء الامتحان بنجاح',
                'exam' => $exam
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في إنشاء الامتحان',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $exam = $this->examService->findExamById($id);

            if (!$exam) {
                return response()->json([
                    'message' => 'الامتحان غير موجود'
                ], 404);
            }

            if ($exam->school_id !== request()->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بالوصول إلى هذا الامتحان'
                ], 403);
            }

            return response()->json([
                'message' => 'تم جلب بيانات الامتحان بنجاح',
                'exam' => $exam
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب بيانات الامتحان',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getStatistics(int $id): JsonResponse
    {
        try {
            $exam = $this->examService->findExamById($id);

            if (!$exam) {
                return response()->json([
                    'message' => 'الامتحان غير موجود'
                ], 404);
            }

            if ($exam->school_id !== request()->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بالوصول إلى إحصائيات هذا الامتحان'
                ], 403);
            }

            $stats = $this->examService->getExamStatistics($id);

            return response()->json([
                'message' => 'تم جلب إحصائيات الامتحان بنجاح',
                'statistics' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب إحصائيات الامتحان',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getStudentResults(int $examId, int $studentId): JsonResponse
    {
        try {
            $results = $this->examService->getStudentExamResults($studentId, $examId);

            return response()->json([
                'message' => 'تم جلب نتائج الطالب بنجاح',
                'results' => $results
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب نتائج الطالب',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function generateReport(int $id): JsonResponse
    {
        try {
            $exam = $this->examService->findExamById($id);

            if (!$exam) {
                return response()->json([
                    'message' => 'الامتحان غير موجود'
                ], 404);
            }

            if ($exam->school_id !== request()->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بتوليد تقرير لهذا الامتحان'
                ], 403);
            }

            $report = $this->examService->generateExamReport($id);

            return response()->json([
                'message' => 'تم توليد التقرير بنجاح',
                'report' => $report
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في توليد التقرير',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getExamsByTerm(Request $request, int $term): JsonResponse
    {
        try {
            $schoolId = $request->user()->school_id;
            $exams = $this->examService->getExamsByTerm($schoolId, $term);

            return response()->json([
                'message' => 'تم جلب امتحانات الفصل بنجاح',
                'exams' => $exams
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب امتحانات الفصل',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getExamsByYear(Request $request, string $year): JsonResponse
    {
        try {
            $schoolId = $request->user()->school_id;
            $exams = $this->examService->getExamsByYear($schoolId, $year);

            return response()->json([
                'message' => 'تم جلب امتحانات العام بنجاح',
                'exams' => $exams
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب امتحانات العام',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
