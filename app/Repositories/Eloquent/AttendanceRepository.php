<?php

namespace App\Repositories\Eloquent;

use App\Models\Attendance;
use App\Models\Stage;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;

use App\Repositories\Contracts\AttendanceInterface;
use Illuminate\Database\Eloquent\Collection;

class AttendanceRepository implements AttendanceInterface
{

    public function index()
    {
        
        $stages = Stage::with([
            'grades',
            'grades.sections' => function ($query) {
                $query->select('id', 'name', 'grade_id')
                    ->orderBy('name'); // ترتيب الشعب حسب الاسم
            }
        ])
            ->where('school_id', Auth::user()->school_id)
            ->get();
        return $stages;
    }
    public function show($section_id)
    {

        // $date = date('Y');
        $students = Student::with(['user',  'attendance'])
            ->where('school_id', Auth::user()->school_id)
            ->where('section_id', $section_id)
            // ->where('year_admitted', $date)
            ->get();
        return $students;
    }
    public function store($request)
    { 
        $teacher_id=Teacher::find(Auth::user()->id)->id;
        try {
            foreach ($request->attendances as $attendanceData) {
                // تحويل حالة الحضور
                if ($attendanceData['attendence_status'] == 'presence') {
                    $attendance_status = 1;
                } else {
                    $attendance_status = 0;
                };

                // التأكد من أن البيانات الأساسية موجودة
                if (!isset($attendanceData['student_id'], $attendanceData['attendence_status'])) {
                    continue; // تخطي السجل إذا كانت البيانات ناقصة
                }


                $attendance = Attendance::updateorCreate([
                    'student_id' => $attendanceData['student_id'],
                    'attendence_date' => $attendanceData['attendance_date'] ?? now()->format('Y-m-d'),


                ], [
                    'student_id' => $attendanceData['student_id'],
                    'stage_id' => $attendanceData['stage_id'] ?? null,
                    'grade_id' => $attendanceData['grade_id'] ?? null,
                    'section_id' => $attendanceData['section_id'] ?? null,
                    'teacher_id' => 2 ?? null,
                    'attendence_date' => $attendanceData['attendance_date'] ?? now()->format('Y-m-d'),
                    'attendence_status' => $attendance_status
                ]);

        
            }

            return [
                'success' => true,
            ];
        } catch (\Exception $e) {
            // إرجاع رسالة الخطأ للمساعدة في التصحيح
            return [
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage(),
                // 'error' => $e->getMessage() // إضافة هذه السطر للمساعدة في التصحيح
            ];
            // return $e->getMessage();
            //     return redirect()->back()->withErrors($e->getMessage());

        }
    }
    public function update($request) {}
    public function destroy($id) {}





    // public function create(array $data): Attendance
    // {
    //     return Attendance::create($data);
    // }

    // public function update(Attendance $attendance, array $data): bool
    // {
    //     return $attendance->update($data);
    // }

    // public function delete(Attendance $attendance): bool
    // {
    //     return $attendance->delete();
    // }

    // public function findById(int $id): ?Attendance
    // {
    //     return Attendance::with([
    //         'student.user:id,name,email',
    //         'stage:id,name',
    //         'grade:id,name',
    //         'section:id,name',
    //         'teacher.user:id,name,email'
    //     ])->find($id);
    // }

    // public function getByStudent(int $studentId): Collection
    // {
    //     return Attendance::where('student_id', $studentId)
    //         ->with([
    //             'stage:id,name',
    //             'grade:id,name',
    //             'section:id,name',
    //             'teacher.user:id,name'
    //         ])
    //         ->orderBy('attendance_date', 'desc')
    //         ->get();
    // }

    // public function getByDate(string $date): Collection
    // {
    //     return Attendance::where('attendance_date', $date)
    //         ->with([
    //             'student.user:id,name,email',
    //             'stage:id,name',
    //             'grade:id,name',
    //             'section:id,name',
    //             'teacher.user:id,name'
    //         ])
    //         ->get();
    // }

    // public function getByStudentAndDate(int $studentId, string $date): ?Attendance
    // {
    //     return Attendance::where('student_id', $studentId)
    //         ->where('attendance_date', $date)
    //         ->with([
    //             'stage:id,name',
    //             'grade:id,name',
    //             'section:id,name',
    //             'teacher.user:id,name'
    //         ])
    //         ->first();
    // }

    // public function getBySection(int $sectionId): Collection
    // {
    //     return Attendance::where('section_id', $sectionId)
    //         ->with([
    //             'student.user:id,name,email',
    //             'stage:id,name',
    //             'grade:id,name',
    //             'teacher.user:id,name'
    //         ])
    //         ->orderBy('attendance_date', 'desc')
    //         ->get();
    // }

    // public function getByGrade(int $gradeId): Collection
    // {
    //     return Attendance::where('grade_id', $gradeId)
    //         ->with([
    //             'student.user:id,name,email',
    //             'stage:id,name',
    //             'section:id,name',
    //             'teacher.user:id,name'
    //         ])
    //         ->orderBy('attendance_date', 'desc')
    //         ->get();
    // }

    // public function getByStage(int $stageId): Collection
    // {
    //     return Attendance::where('stage_id', $stageId)
    //         ->with([
    //             'student.user:id,name,email',
    //             'grade:id,name',
    //             'section:id,name',
    //             'teacher.user:id,name'
    //         ])
    //         ->orderBy('attendance_date', 'desc')
    //         ->get();
    // }
}
