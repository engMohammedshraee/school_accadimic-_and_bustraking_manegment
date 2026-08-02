<?php
// app/Services/TermResultService.php

namespace App\Services;

use App\Services\Contracts\TermResultServiceInterface;
use App\Repositories\Contracts\TermResultRepositoryInterface;
use App\Repositories\Contracts\MonthlyGradeRepositoryInterface;
use App\Repositories\Contracts\FinalExamRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TermResultService implements TermResultServiceInterface
{
    protected TermResultRepositoryInterface $termResultRepository;
    protected MonthlyGradeRepositoryInterface $monthlyGradeRepository;
    protected FinalExamRepositoryInterface $finalExamRepository;
    
    public function __construct(
        TermResultRepositoryInterface $termResultRepository,
        MonthlyGradeRepositoryInterface $monthlyGradeRepository,
        FinalExamRepositoryInterface $finalExamRepository
    ) {
        $this->termResultRepository = $termResultRepository;
        $this->monthlyGradeRepository = $monthlyGradeRepository;
        $this->finalExamRepository = $finalExamRepository;
    }
    
    /**
     * Get all term results with filters
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->termResultRepository->getFiltered($filters, $perPage);
    }
    
    /**
     * Find term result by ID
     */
    public function findById(int $id)
    {
        $result = $this->termResultRepository->findById($id);
        
        if (!$result) {
            throw new \Exception('Term result not found');
        }
        
        return $result;
    }
    
    /**
     * Generate term result for a single student
     */
    public function generateTermResult(int $studentId, int $subjectAssignmentId, string $academicYear, int $termId): array
    {
        // Get monthly grades total (coursework)
        $courseworkScore = $this->calculateCourseworkScore(
            $studentId,
            $subjectAssignmentId,
            $academicYear,
            $termId
        );
        
        // Get final exam score
        $finalExam = $this->finalExamRepository->getStudentExam(
            $studentId,
            $subjectAssignmentId,
            $academicYear,
            $termId
        );
        
        $finalExamScore = $finalExam ? $finalExam->score : 0;
        
        // Calculate total
        $total = $courseworkScore + $finalExamScore;
        
        // Determine status
        $status = $this->determineStatus($total);
        
        // Create or update term result
        $termResult = $this->termResultRepository->findOrCreate(
            [
                'student_id' => $studentId,
                'subject_assignment_id' => $subjectAssignmentId,
                'academic_year' => $academicYear,
                'term_id' => $termId,
            ],
            [
                'school_id' => Auth::user()->school_id ?? null,
                'coursework_score' => $courseworkScore,
                'final_exam_score' => $finalExamScore,
                'total' => $total,
                'status' => $status,
                'is_approved' => false
            ]
        );
        
        // Update if exists
        if ($termResult->wasRecentlyCreated === false) {
            $this->termResultRepository->update($termResult, [
                'coursework_score' => $courseworkScore,
                'final_exam_score' => $finalExamScore,
                'total' => $total,
                'status' => $status,
            ]);
        }
        
        return [
            'success' => true,
            'message' => 'Term result generated successfully',
            'data' => [
                'student_id' => $studentId,
                'subject_assignment_id' => $subjectAssignmentId,
                'coursework_score' => $courseworkScore,
                'final_exam_score' => $finalExamScore,
                'total' => $total,
                'status' => $status,
                'percentage' => ($total / 50) * 100,
                'grade' => $this->getLetterGrade($total)
            ]
        ];
    }
    
    /**
     * Generate term results for all students in a subject assignment
     */
    public function generateAllTermResults(int $subjectAssignmentId, string $academicYear, int $termId): Collection
    {
        // Get all students for this subject assignment
        // Note: You need to implement getting students by subject assignment
        // For now, we'll assume you have a method to get students
        
        $results = collect();
        
        // This should be replaced with actual student IDs from the assignment
        $studentIds = $this->getStudentIdsByAssignment($subjectAssignmentId);
        
        foreach ($studentIds as $studentId) {
            $result = $this->generateTermResult(
                $studentId,
                $subjectAssignmentId,
                $academicYear,
                $termId
            );
            $results->push($result);
        }
        
        return $results;
    }
    
    /**
     * Approve term result
     */
    public function approveTermResult(int $id, int $userId): array
    {
        $termResult = $this->findById($id);
        
        if ($termResult->is_approved) {
            throw new \Exception('Term result is already approved');
        }
        
        $result = $this->termResultRepository->approve($termResult, $userId);
        
        if ($result) {
            return [
                'success' => true,
                'message' => 'Term result approved successfully',
                'term_result' => $termResult->fresh()
            ];
        }
        
        throw new \Exception('Failed to approve term result');
    }
    
    /**
     * Get student report card
     */
    public function getStudentReportCard(int $studentId, string $academicYear, int $termId): array
    {
        $results = $this->termResultRepository->getStudentReportCard(
            $studentId,
            $academicYear,
            $termId
        );
        
        $totalMarks = $results->sum('total');
        $totalSubjects = $results->count();
        $percentage = $totalSubjects > 0 ? ($totalMarks / ($totalSubjects * 50)) * 100 : 0;
        $gpa = $this->termResultRepository->calculateTermGPA($studentId, $academicYear, $termId);
        
        $passedSubjects = $results->where('status', 'passed')->count();
        $failedSubjects = $results->where('status', 'failed')->count();
        $supplementSubjects = $results->where('status', 'supplement')->count();
        
        return [
            'student_id' => $studentId,
            'academic_year' => $academicYear,
            'term_id' => $termId,
            'subjects' => $results,
            'summary' => [
                'total_marks' => $totalMarks,
                'total_subjects' => $totalSubjects,
                'percentage' => round($percentage, 2),
                'gpa' => $gpa,
                'passed_subjects' => $passedSubjects,
                'failed_subjects' => $failedSubjects,
                'supplement_subjects' => $supplementSubjects,
                'overall_status' => $failedSubjects === 0 ? 'Passed' : 'Failed'
            ]
        ];
    }
    
    /**
     * Get class performance
     */
    public function getClassPerformance(int $subjectAssignmentId, string $academicYear, int $termId): array
    {
        return $this->termResultRepository->getClassPerformanceSummary(
            $subjectAssignmentId,
            $academicYear,
            $termId
        );
    }
    
    /**
     * Generate rankings for class
     */
    public function generateRankings(int $subjectAssignmentId, string $academicYear, int $termId): Collection
    {
        return $this->termResultRepository->generateClassRank(
            $subjectAssignmentId,
            $academicYear,
            $termId
        );
    }
    
    /**
     * Calculate coursework score from monthly grades
     */
    private function calculateCourseworkScore(int $studentId, int $subjectAssignmentId, string $academicYear, int $termId): float
    {
        $grades = $this->monthlyGradeRepository->getStudentTermGrades(
            $studentId,
            $subjectAssignmentId,
            $academicYear,
            $termId
        );
        
        if ($grades->isEmpty()) {
            return 0;
        }
        
        // Calculate average of monthly grades
        $average = $grades->avg('total');
        
        // Convert to coursework score (max 20)
        // Monthly total max is 100, coursework max is 20
        $courseworkScore = ($average / 100) * 20;
        
        return round($courseworkScore, 2);
    }
    
    /**
     * Determine status based on total score (max 50)
     */
    private function determineStatus(float $total): string
    {
        if ($total >= 25) { // 50% of 50
            return 'passed';
        } elseif ($total >= 20) { // 40% - supplement range
            return 'supplement';
        } else {
            return 'failed';
        }
    }
    
    /**
     * Get letter grade
     */
    private function getLetterGrade(float $total): string
    {
        $percentage = ($total / 50) * 100;
        
        if ($percentage >= 90) return 'A+';
        if ($percentage >= 80) return 'A';
        if ($percentage >= 70) return 'B+';
        if ($percentage >= 60) return 'B';
        if ($percentage >= 50) return 'C';
        if ($percentage >= 40) return 'D';
        return 'F';
    }
    
    /**
     * Get student IDs by subject assignment
     * You need to implement this based on your Student model and relationships
     */
    private function getStudentIdsByAssignment(int $subjectAssignmentId): array
    {
        // This is a placeholder - implement based on your actual relationship
        // For example: Get all students in the grade and section of this assignment
        return []; // Return array of student IDs
    }
}