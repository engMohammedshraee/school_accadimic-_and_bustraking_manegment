<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Services\MarkService;
use App\DTOs\MarkDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MarkController extends Controller
{
    public function __construct(private MarkService $markService) {}

    public function index(Request $request): JsonResponse
    {
        try {
            $schoolId = $request->user()->school_id;
            $perPage = $request->get('per_page', 15);

            // سيتم استكمال هذا مع service الدرجات
            $marks = []; // $this->markService->getMarksBySchool($schoolId, $perPage);

            return response()->json([
                'message' => 'تم جلب الدرجات بنجاح',
                'marks' => $marks
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب الدرجات',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'student_id' => 'required|exists:students,id',
                'subject_id' => 'required|exists:subjects,id',
                'exam_id' => 'required|exists:exams,id',
                'tca' => 'nullable|integer|min:0|max:100',
                'exm' => 'nullable|integer|min:0|max:100',
                'cum_ave' => 'nullable|numeric'
            ]);

            $data['school_id'] = $request->user()->school_id;

            $markDTO = MarkDTO::fromArray($data);
            $mark = $this->markService->createMark($markDTO->toArray());

            return response()->json([
                'message' => 'تم إنشاء الدرجة بنجاح',
                'mark' => $mark
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في إنشاء الدرجة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function bulkUpdate(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'marks' => 'required|array',
                'marks.*.student_id' => 'required|exists:students,id',
                'marks.*.subject_id' => 'required|exists:subjects,id',
                'marks.*.exam_id' => 'required|exists:exams,id',
                'marks.*.tca' => 'nullable|integer|min:0|max:100',
                'marks.*.exm' => 'nullable|integer|min:0|max:100',
            ]);

            $results = $this->markService->bulkUpdateMarks($request->marks);

            return response()->json([
                'message' => 'تم تحديث الدرجات بنجاح',
                'results' => $results
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في تحديث الدرجات',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getStudentMarks(int $studentId): JsonResponse
    {
        try {
            $marks = $this->markService->getMarksByStudent($studentId);

            return response()->json([
                'message' => 'تم جلب درجات الطالب بنجاح',
                'marks' => $marks
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب درجات الطالب',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getExamMarks(int $examId): JsonResponse
    {
        try {
            $marks = $this->markService->getMarksByExam($examId);

            return response()->json([
                'message' => 'تم جلب درجات الامتحان بنجاح',
                'marks' => $marks
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب درجات الامتحان',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
