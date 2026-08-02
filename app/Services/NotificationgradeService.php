<?php

namespace App\Services;

use App\Models\MonthlyGrade;
use App\Models\FinalExam;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Queue;

class NotificationgradeService
{
    /**
     * Send grade approved notification to parent
     */
    public function sendGradeApprovedNotification(MonthlyGrade $grade): void
    {
        $student = $grade->student;
        $parent = $student->user; // Assuming student user record has parent relationship
        
        if ($parent) {
            $title = 'Grade Approved';
            $content = sprintf(
                'Your child %s has received a grade of %.2f in %s for month %d',
                $student->user->name,
                $grade->total,
                $grade->subjectAssignment->subject->name,
                $grade->month_number
            );
            
            $this->createNotification($parent->id, $student->id, $title, $content, 'grade_approved', [
                'grade_id' => $grade->id,
                'total' => $grade->total,
                'subject' => $grade->subjectAssignment->subject->name
            ]);
        }
    }
    
    /**
     * Send exam approved notification to parent
     */
    public function sendExamApprovedNotification(FinalExam $exam): void
    {
        $student = $exam->student;
        $parent = $student->user;
        
        if ($parent) {
            $title = 'Final Exam Grade Approved';
            $content = sprintf(
                'Your child %s has received a final exam score of %.2f in %s for term %d',
                $student->user->name,
                $exam->score,
                $exam->subjectAssignment->subject->name,
                $exam->term_id
            );
            
            $this->createNotification($parent->id, $student->id, $title, $content, 'exam_approved', [
                'exam_id' => $exam->id,
                'score' => $exam->score,
                'subject' => $exam->subjectAssignment->subject->name
            ]);
        }
    }
    
    /**
     * Create notification record
     */
    protected function createNotification(
        int $userId, 
        ?int $studentId, 
        string $title, 
        string $content, 
        string $type, 
        ?array $data = null
    ): Notification {
        return Notification::create([
            'user_id' => $userId,
            'student_id' => $studentId,
            'title' => $title,
            'content' => $content,
            'type' => $type,
            'data' => $data,
            'is_read' => false
        ]);
    }
}