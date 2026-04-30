<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\CreateStudentRequest;
use App\Http\Requests\Student\AssignStudentTransportRequest;
use App\Services\StudentService;
use App\DTOs\StudentDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct(private StudentService $studentService) {}

    public function index(Request $request): JsonResponse
    {
        try {
            $schoolId = $request->user()->school_id;
            $perPage = $request->get('per_page', 15);

            $students = $this->studentService->getStudentsBySchool($schoolId, $perPage);

            return response()->json([
                'message' => 'تم جلب الطلاب بنجاح',
                'students' => $students
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب الطلاب',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(CreateStudentRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();
            $data['school_id'] = $request->user()->school_id;

            $studentDTO = StudentDTO::fromArray($data);
            $student = $this->studentService->createStudent($studentDTO);

            return response()->json([
                'message' => 'تم إنشاء الطالب بنجاح',
                'student' => $student
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في إنشاء الطالب',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $student = $this->studentService->findStudentById($id);

            if (!$student) {
                return response()->json([
                    'message' => 'الطالب غير موجود'
                ], 404);
            }

            if ($student->school_id !== request()->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بالوصول إلى هذا الطالب'
                ], 403);
            }

            return response()->json([
                'message' => 'تم جلب بيانات الطالب بنجاح',
                'student' => $student->load(['user', 'course', 'section', 'bus', 'homeStop', 'parents'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب بيانات الطالب',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function assignTransport(AssignStudentTransportRequest $request, int $id): JsonResponse
    {
        try {
            $student = $this->studentService->findStudentById($id);

            if (!$student) {
                return response()->json([
                    'message' => 'الطالب غير موجود'
                ], 404);
            }

            if ($student->school_id !== $request->user()->school_id) {
                return response()->json([
                    'message' => 'غير مصرح بتعيين النقل لهذا الطالب'
                ], 403);
            }

            $success = $this->studentService->assignStudentToBus($id, $request->bus_id);
            $success &= $this->studentService->assignStudentToStop($id, $request->home_stop_id);

            if ($success) {
                return response()->json([
                    'message' => 'تم تعيين النقل للطالب بنجاح',
                    'student' => $student->fresh()
                ]);
            }

            return response()->json([
                'message' => 'فشل في تعيين النقل للطالب'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في تعيين النقل للطالب',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getByBus(int $busId, Request $request): JsonResponse
    {
        try {
            $students = $this->studentService->getStudentsByBus($busId);

            return response()->json([
                'message' => 'تم جلب طلاب الحافلة بنجاح',
                'students' => $students
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب طلاب الحافلة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getWithTransport(Request $request): JsonResponse
    {
        try {
            $schoolId = $request->user()->school_id;
            $students = $this->studentService->getStudentsWithTransport($schoolId);

            return response()->json([
                'message' => 'تم جلب الطلاب المستخدمين للنقل بنجاح',
                'students' => $students
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'فشل في جلب الطلاب المستخدمين للنقل',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
