<?php

namespace App\Services;

use App\Models\Attendance;
use App\Repositories\Contracts\AttendanceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Exception;
use Inertia\Inertia;

class AttendanceService
{
    public function __construct(
        private AttendanceInterface $attendanceRepository
    ) {}

    public function index()
    {
        $stages = $this->attendanceRepository->index();
        return Inertia::render('Attendance/index', [
            'stages' => $stages
        ]);

    }
    public function show($sectionid)
    {
        //send section_id to get student in this section
        //this return student to page to attendance them
        $students = $this->attendanceRepository->show($sectionid);
        return Inertia::render('Attendance/create', [
            'students' => $students
        ]);
    }
    public function storeattendance($request)
    {
        // return $this->attendanceRepository->store($request);

        $storeattendance = $this->attendanceRepository->store($request);
        if ($storeattendance['success']) {
            $request->session()->flash('flash.banner', '  تم رفع التحضير اليومي ');
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ
            return redirect()->back();
        } else {
            $request->session()->flash('flash.banner', '   لم يتم رفع التحضير'.$storeattendance['message']);
            $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ
            return redirect()->back();
        }
    }

    // public function createAttendance(array $data): Attendance
    // {
    //     try {
    //         DB::beginTransaction();
    //         $attendance = $this->attendanceRepository->create($data);
    //         DB::commit();
    //         return $attendance;
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         throw $e;
    //     }
    // }

    // public function updateAttendance(int $attendanceId, array $data): bool
    // {
    //     try {
    //         DB::beginTransaction();
    //         $attendance = $this->attendanceRepository->findById($attendanceId);
    //         if (!$attendance) {
    //             return false;
    //         }
    //         $updated = $this->attendanceRepository->update($attendance, $data);
    //         DB::commit();
    //         return $updated;
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         throw $e;
    //     }
    // }

    // public function deleteAttendance(int $attendanceId): bool
    // {
    //     try {
    //         DB::beginTransaction();
    //         $attendance = $this->attendanceRepository->findById($attendanceId);
    //         if (!$attendance) {
    //             return false;
    //         }
    //         $deleted = $this->attendanceRepository->delete($attendance);
    //         DB::commit();
    //         return $deleted;
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         throw $e;
    //     }
    // }

    // public function getAttendanceById(int $id): ?Attendance
    // {
    //     return $this->attendanceRepository->findById($id);
    // }

    // public function getAttendancesByStudent(int $studentId): Collection
    // {
    //     return $this->attendanceRepository->getByStudent($studentId);
    // }

    // public function getAttendancesByDate(string $date): Collection
    // {
    //     return $this->attendanceRepository->getByDate($date);
    // }

    // public function getAttendanceByStudentAndDate(int $studentId, string $date): ?Attendance
    // {
    //     return $this->attendanceRepository->getByStudentAndDate($studentId, $date);
    // }

    // public function getAttendancesBySection(int $sectionId): Collection
    // {
    //     return $this->attendanceRepository->getBySection($sectionId);
    // }

    // public function getAttendancesByGrade(int $gradeId): Collection
    // {
    //     return $this->attendanceRepository->getByGrade($gradeId);
    // }

    // public function getAttendancesByStage(int $stageId): Collection
    // {
    //     return $this->attendanceRepository->getByStage($stageId);
    // }

    // public function markAttendance(int $studentId, string $date, bool $status, array $additionalData = []): Attendance
    // {
    //     $existing = $this->attendanceRepository->getByStudentAndDate($studentId, $date);
    //     if ($existing) {
    //         $this->attendanceRepository->update($existing, array_merge($additionalData, [
    //             'attendance_status' => $status
    //         ]));
    //         return $existing->fresh();
    //     } else {
    //         return $this->createAttendance(array_merge($additionalData, [
    //             'student_id' => $studentId,
    //             'attendance_date' => $date,
    //             'attendance_status' => $status
    //         ]));
    //     }
    // }
}
