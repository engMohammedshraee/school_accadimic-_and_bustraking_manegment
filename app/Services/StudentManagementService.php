<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\GuardianRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class StudentManagementService
{
    public function __construct(
        private StudentRepositoryInterface $studentRepository,
        private UserRepositoryInterface $userRepository,
        private GuardianRepositoryInterface $guardianRepository
    ) {}

    public function getStudentDetails(int $id): ?array
    {
        $student = $this->studentRepository->findById($id);

        if (!$student) {
            return null;
        }

        return [
            'student' => $student,
            'academic_info' => [
                'grade' => $student->grade->name ?? null,
                'section' => $student->section->name ?? null,
                'bus' => $student->bus->bus_number ?? null,
            ],
            'guardians' => $student->guardians ?? []
        ];
    }


    // public function updateStudent(int $studentId, array $data): array
    // {
    //     try {
    //         $student = $this->studentRepository->findById($studentId);

    //         if (!$student) {
    //             return ['success' => false, 'message' => 'الطالب غير موجود'];
    //         }

    //         $updated = $this->studentRepository->update($student, $data);

    //         return [
    //             'success' => $updated,
    //             'message' => $updated ? 'تم تحديث بيانات الطالب' : 'فشل في التحديث',
    //             'student' => $student->fresh()
    //         ];
    //     } catch (Exception $e) {
    //         Log::error('Update student failed: ' . $e->getMessage());
    //         return ['success' => false, 'message' => 'حدث خطأ أثناء التحديث'];
    //     }
    // }

    public function updateStudentUser(int $studentId, array $userData): array
    {
        try {
            $student = $this->studentRepository->findById($studentId);

            if (!$student || !$student->user) {
                return ['success' => false, 'message' => 'الطالب غير موجود'];
            }

            $updated = $this->userRepository->update($student->user, $userData);

            return [
                'success' => $updated,
                'message' => $updated ? 'تم تحديث بيانات المستخدم' : 'فشل في التحديث',
            ];
        } catch (Exception $e) {
            Log::error('Update student user failed: ' . $e->getMessage());
            return ['success' => false, 'message' => 'حدث خطأ أثناء التحديث'];
        }
    }

    public function deleteStudent(int $studentId): array
    {
        try {
            DB::beginTransaction();

            $student = $this->studentRepository->findById($studentId);

            if (!$student) {
                return ['success' => false, 'message' => 'الطالب غير موجود'];
            }

            // حذف علاقات الأوصياء
            $this->deleteGuardianRelations($student->id);

            // حذف الطالب
            $deleted = $this->studentRepository->delete($student);

            DB::commit();

            return [
                'success' => $deleted,
                'message' => $deleted ? 'تم حذف الطالب بنجاح' : 'فشل في الحذف'
            ];
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Delete student failed: ' . $e->getMessage());
            return ['success' => false, 'message' => 'حدث خطأ أثناء الحذف'];
        }
    }

    private function deleteGuardianRelations(int $studentId): void
    {
        $guardians = $this->guardianRepository->getGuardiansByStudent($studentId);

        foreach ($guardians as $guardian) {
            $this->guardianRepository->deleteStudentRelation($guardian->id, $studentId);
        }
    }

    public function getStudentsByBus(int $busId)
    {
        try {
            $students = $this->studentRepository->getStudents( "bus_id",$busId);
            $attendance = Student::getTodayAttendanceStats( "bus_id",$busId,);
            return inertia::render('Students/index', [
                'students' => $students,
                'attendance' => $attendance
            ]);
        } catch (Exception $e) {
            Log::error('Get students by bus failed: ' . $e->getMessage());
            return ['success' => false, 'message' => 'حدث خطأ أثناء جلب البيانات'];
        }
    }
    public function getStudentMonthlyDegrees( $id=null)
    {

        $student = $this->studentRepository->getStudentMonthlyDegrees($id);
        // dd($student);
        return Inertia::render('Students/Dashboard/dashboard', [
            'student' => $student
        ]);
    }


    public function getStudentsBySchool(int $schoolId)
    {
        try {
            $students = $this->studentRepository->getStudents( "school_id",$schoolId,);
            $attendance = Student::getTodayAttendanceStats( "school_id",$schoolId);
            return inertia::render('Students/index', [
                'students' => $students,
                'attendance' => $attendance
            ]);
        } catch (Exception $e) {
            Log::error('Get students by school failed: ' . $e->getMessage());
            return ['success' => false, 'message' => 'حدث خطأ أثناء جلب البيانات'];
        }
    }

    public function getStudentsByGrade(int $gradeId)
    {
        

        try {

            $students = $this->studentRepository->getStudents("grade_id",$gradeId);
            // dd($students);
            $attendance = Student::getTodayAttendanceStats( "grade_id",$gradeId);
            // dd($attendance);
            return inertia::render('Students/index', [
                'students' => $students,
                'attendance' => $attendance,
                'grade' => true
            ]);
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء جلب بيانات الطلاب');
            Log::error('Get students by grade failed: ' . $e->getMessage());
            return ['success' => false, 'message' => 'حدث خطأ أثناء جلب البيانات'];
        }
    }
    public function getStudentBySection(int $sectionid)
    {
        try {

            $students = $this->studentRepository->getStudents( "section_id",$sectionid);
            $attendance = Student::getTodayAttendanceStats( "section_id",$sectionid);
            return inertia::render('Students/index', [
                'students' => $students,
                'attendance' => $attendance,
                'grade' => true
            ]);
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء جلب بيانات الطلاب');
            Log::error('Get students by grade failed: ' . $e->getMessage());
            return ['success' => false, 'message' => 'حدث خطأ أثناء جلب البيانات'];
        }
    }
}
