<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\FinalExam;
use App\Models\SubjectAssignment;
use App\Models\MonthlyGrade;
use App\Models\Student;
use App\Services\GradeApprovalService;
use App\Services\GradeCalculatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    protected GradeCalculatorService $calculator;
    
    public function __construct(GradeCalculatorService $calculator)
    {
        $this->calculator = $calculator;
    }
    
    /**
     * Show teacher's dashboard with assigned subjects
     */
    public function dashboard()
    {
        $teacherId = Auth::id();
        $academicYear = Auth::user()->school->academic_year;
        
        $assignments = SubjectAssignment::with(['subject', 'grade', 'section'])
            ->where('teacher_id', $teacherId)
            ->where('status', 'active')
            ->get();
            
        $stats = [
            'total_students' => $this->getTotalStudentsCount($assignments),
            'pending_approvals' => $this->getPendingApprovalsCount($teacherId, $academicYear),
            'submitted_grades' => $this->getSubmittedGradesCount($teacherId, $academicYear)
        ];
        
        return inertia('Teacher/Dashboard', [
            'assignments' => $assignments,
            'stats' => $stats,
            'academicYear' => $academicYear
        ]);
    }
    
    /**
     * Show grade entry form for a specific subject assignment
     */
    public function gradeEntry(SubjectAssignment $assignment)
    {
        $this->authorize('access', $assignment);
        
        $academicYear = Auth::user()->school->academic_year;
        $currentTerm = $this->getCurrentTerm();
        
        $students = Student::with(['user'])
            ->where('grade_id', $assignment->grade_id)
            ->where('section_id', $assignment->section_id)
            ->get();
            
        // Get existing grades for these students
        $existingGrades = MonthlyGrade::where('subject_assignment_id', $assignment->id)
            ->where('academic_year', $academicYear)
            ->where('term_id', $currentTerm)
            ->get()
            ->keyBy('student_id');
            
        return inertia('Teacher/GradeEntry', [
            'assignment' => $assignment->load(['subject', 'grade', 'section']),
            'students' => $students,
            'existingGrades' => $existingGrades,
            'currentTerm' => $currentTerm,
            'academicYear' => $academicYear,
            'months' => $this->getMonthsForTerm($currentTerm)
        ]);
    }
    
    /**
     * Save or update monthly grades
     */
    public function storeGrades(Request $request, SubjectAssignment $assignment)
    {
        $this->authorize('access', $assignment);
        
        $validated = $request->validate([
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.month_number' => 'required|integer|between:1,6',
            'grades.*.written' => 'required|numeric|min:0|max:100',
            'grades.*.oral' => 'required|numeric|min:0|max:100',
            'grades.*.homework' => 'required|numeric|min:0|max:100',
            'grades.*.attendance' => 'required|numeric|min:0|max:100',
            'term_id' => 'required|integer|in:1,2',
            'status' => 'sometimes|in:draft,submitted'
        ]);
        
        $academicYear = Auth::user()->school->academic_year;
        
        foreach ($validated['grades'] as $gradeData) {
            $grade = MonthlyGrade::updateOrCreate(
                [
                    'student_id' => $gradeData['student_id'],
                    'subject_assignment_id' => $assignment->id,
                    'academic_year' => $academicYear,
                    'term_id' => $validated['term_id'],
                    'month_number' => $gradeData['month_number']
                ],
                [
                    'written' => $gradeData['written'],
                    'oral' => $gradeData['oral'],
                    'homework' => $gradeData['homework'],
                    'attendance' => $gradeData['attendance'],
                    'total' => $this->calculateMonthlyTotal($gradeData),
                    'status' => $validated['status'] ?? 'draft',
                    'teacher_notes' => $gradeData['notes'] ?? null
                ]
            );
            
            if (($validated['status'] ?? 'draft') === 'submitted') {
                $grade->submitted_at = now();
                $grade->save();
            }
        }
        
        return redirect()->back()->with('success', 'Grades saved successfully');
    }
    
    /**
     * Show grade approval queue for admin
     */
    public function approvalQueue()
    {
        $this->authorize('approve-grades');
        
        $academicYear = Auth::user()->school->academic_year;
        
        $pendingMonthlyGrades = MonthlyGrade::with(['student.user', 'subjectAssignment.subject'])
            ->where('status', 'submitted')
            ->where('academic_year', $academicYear)
            ->get();
            
        $pendingFinalExams = FinalExam::with(['student.user', 'subjectAssignment.subject'])
            ->where('status', 'submitted')
            ->where('academic_year', $academicYear)
            ->get();
            
        return inertia('Admin/ApprovalQueue', [
            'pendingMonthlyGrades' => $pendingMonthlyGrades,
            'pendingFinalExams' => $pendingFinalExams
        ]);
    }
    
    /**
     * Approve a monthly grade
     */
    public function approveGrade(MonthlyGrade $grade, GradeApprovalService $approvalService)
    {
        $this->authorize('approve-grades');
        
        $approvalService->approveMonthlyGrade($grade, Auth::id());
        
        return redirect()->back()->with('success', 'Grade approved successfully');
    }
    
    protected function getTotalStudentsCount($assignments): int
    {
        $count = 0;
        foreach ($assignments as $assignment) {
            $count += Student::where('grade_id', $assignment->grade_id)
                ->where('section_id', $assignment->section_id)
                ->count();
        }
        return $count;
    }
    
    protected function getPendingApprovalsCount($teacherId, $academicYear): int
    {
        return MonthlyGrade::whereHas('subjectAssignment', function($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })
            ->where('status', 'submitted')
            ->where('academic_year', $academicYear)
            ->count();
    }
    
    protected function getSubmittedGradesCount($teacherId, $academicYear): int
    {
        return MonthlyGrade::whereHas('subjectAssignment', function($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })
            ->where('status', 'submitted')
            ->where('academic_year', $academicYear)
            ->count();
    }
    
    protected function getCurrentTerm(): int
    {
        $currentDate = now();
        $school = Auth::user()->school;
        
        if ($currentDate->between($school->term1_start_date, $school->term1_end_date)) {
            return 1;
        }
        
        return 2;
    }
    
    protected function getMonthsForTerm(int $termId): array
    {
        return $termId == 1 ? [1, 2, 3] : [4, 5, 6];
    }
    
    protected function calculateMonthlyTotal(array $gradeData): float
    {
        return ($gradeData['written'] * 0.4) + 
               ($gradeData['oral'] * 0.2) + 
               ($gradeData['homework'] * 0.2) + 
               ($gradeData['attendance'] * 0.2);
    }
}