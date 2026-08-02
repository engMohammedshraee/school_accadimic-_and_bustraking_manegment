<?php

namespace App\Services;

use App\Models\MonthlyGrade;
use App\Models\FinalExam;
use App\Models\TermResult;
use App\Events\GradeApproved;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GradeApprovalService
{
    
    public function __construct(
       protected GradeCalculatorService $calculator,
        protected NotificationgradeService $notificationService
    ) {
    
    }
    
    /**
     * Approve monthly grade and trigger notifications
     */
    public function approveMonthlyGrade(MonthlyGrade $grade, int $approvedBy): MonthlyGrade
    {
        DB::beginTransaction();
        
        try {
            $grade->status = 'approved';
            $grade->approved_by = $approvedBy;
            $grade->approved_at = now();
            $grade->save();
            
            // Recalculate term result for this student-subject
            $this->calculator->saveTermResult(
                $grade->student,
                $grade->subjectAssignment,
                $grade->term_id,
                $grade->academic_year
            );
            
            // Send notification to parent
            $this->notificationService->sendGradeApprovedNotification($grade);
            
            DB::commit();
            
            return $grade;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to approve monthly grade: ' . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Approve final exam and trigger notifications
     */
    public function approveFinalExam(FinalExam $exam, int $approvedBy): FinalExam
    {
        DB::beginTransaction();
        
        try {
            $exam->status = 'approved';
            $exam->approved_by = $approvedBy;
            $exam->approved_at = now();
            $exam->save();
            
            // Recalculate term result
            $this->calculator->saveTermResult(
                $exam->student,
                $exam->subjectAssignment,
                $exam->term_id,
                $exam->academic_year
            );
            
            // Send notification to parent
            $this->notificationService->sendExamApprovedNotification($exam);
            
            DB::commit();
            
            return $exam;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to approve final exam: ' . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Reject grade with reason
     */
    public function rejectGrade(MonthlyGrade $grade, string $reason, int $rejectedBy): MonthlyGrade
    {
        $grade->status = 'rejected';
        $grade->rejection_reason = $reason;
        $grade->save();
        
        return $grade;
    }
}