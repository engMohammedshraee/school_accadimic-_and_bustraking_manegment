<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers\marks;

use App\Services\Contracts\MonthlyGradeServiceInterface;
use App\Services\Contracts\FinalExamServiceInterface;
use App\Services\Contracts\TermResultServiceInterface;
use Inertia\Inertia;
use Inertia\Response;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(
        MonthlyGradeServiceInterface $gradeService,
        // FinalExamServiceInterface $examService,
        TermResultServiceInterface $resultService
    ) {
        dd("mm");
        $user = Auth::user();

        $dashboardData = [];

        if ($user->role === 'teacher') {
            $teacherId = $user->teacher?->id;
            $dashboardData = [
                'pending_approvals' => $gradeService->getTeacherPendingApprovals($teacherId, $user->school_id),
                'recent_grades' => $gradeService->getAll(['teacher_id' => $teacherId], 5),
            ];
        } elseif ($user->role === 'student') {
            $studentId = $user->student?->id;
            $dashboardData = [
                'current_results' => $resultService->getStudentReportCard($studentId, now()->year, 1),
                // 'gpa' => $resultService->calculateTermGPA($studentId, now()->year, 1),
            ];
        } elseif ($user->role === 'admin') {
            $dashboardData = [
                'total_pending' => $gradeService->getAll(['status' => 'submitted'], 1)->total(),
                'total_approved' => $gradeService->getAll(['status' => 'approved'], 1)->total(),
            ];
        }

        return Inertia::render('MonthlyGrades/Dashboard', [
            'user' => $user,
            'dashboard' => $dashboardData,
        ]);
    }
}
