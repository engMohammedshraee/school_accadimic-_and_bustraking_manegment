<?php
namespace App\Repositories\Eloquent;
use App\Models\MonthlyGrade;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Repositories\Contracts\MonthlyGradeRepositoryInterface;

class MonthlyGradeRepository implements MonthlyGradeRepositoryInterface
{
    /**
     * Get filtered monthly grades with pagination
     */
    public function getFiltered(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = MonthlyGrade::with(['student', 'assignment.subject', 'assignment.teacher']);
        
        // Apply filters
        if (!empty($filters['school_id'])) {
            $query->where('school_id', $filters['school_id']);
        }
        
        if (!empty($filters['subject_assignment_id'])) {
            $query->where('subject_assignment_id', $filters['subject_assignment_id']);
        }
        
        if (!empty($filters['student_id'])) {
            $query->where('student_id', $filters['student_id']);
        }
        
        if (!empty($filters['academic_year'])) {
            $query->where('academic_year', $filters['academic_year']);
        }
        
        if (!empty($filters['term_id'])) {
            $query->where('term_id', $filters['term_id']);
        }
        
        if (!empty($filters['month_number'])) {
            $query->where('month_number', $filters['month_number']);
        }
        
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        
        if (!empty($filters['teacher_id'])) {
            $query->whereHas('assignment', function ($q) use ($filters) {
                $q->where('teacher_id', $filters['teacher_id']);
            });
        }
        
        return $query->latest()->paginate($perPage);
    }
    
    /**
     * Find monthly grade by ID with relationships
     */
    public function findById(int $id): ?MonthlyGrade
    {
        return MonthlyGrade::with(['student', 'assignment.subject', 'assignment.teacher'])
            ->find($id);
    }
    
    /**
     * Create new monthly grade
     */
    public function create(array $data): MonthlyGrade
    {
        // Calculate total before saving
        $data['total'] = $this->calculateTotal($data);
        
        return MonthlyGrade::create($data);
    }
    
    /**
     * Update monthly grade
     */
    public function update(MonthlyGrade $monthlyGrade, array $data): bool
    {
        if (isset($data['written']) || isset($data['oral']) || 
            isset($data['homework']) || isset($data['attendance'])) {
            
            $updateData = array_merge($monthlyGrade->toArray(), $data);
            $data['total'] = $this->calculateTotal($updateData);
        }
        
        return $monthlyGrade->update($data);
    }
    
    /**
     * Delete monthly grade
     */
    public function delete(MonthlyGrade $monthlyGrade): bool
    {
        return $monthlyGrade->delete();
    }
    
    /**
     * Bulk create monthly grades for multiple students
     */
    public function bulkCreate(array $grades)
    {
        $created = [];
        
        foreach ($grades as $grade) {
            $grade['total'] = $this->calculateTotal($grade);
            $created[] = MonthlyGrade::create($grade);
        }
        
        return $created;
    }
    
    /**
     * Get student monthly grades for a term
     */
    public function getStudentTermGrades(
        int $studentId,
        int $subjectAssignmentId,
        string $academicYear,
        int $termId
    ): Collection {
        return MonthlyGrade::where('student_id', $studentId)
            ->where('subject_assignment_id', $subjectAssignmentId)
            ->where('academic_year', $academicYear)
            ->where('term_id', $termId)
            ->orderBy('month_number')
            ->get();
    }
    
    /**
     * Calculate total score from components
     */
    public function calculateTotal(array $data): float
    {
        $written = $data['written'] ?? 0;
        $oral = $data['oral'] ?? 0;
        $homework = $data['homework'] ?? 0;
        $attendance = $data['attendance'] ?? 0;
        
        return round($written + $oral + $homework + $attendance, 2);
    }
    
    /**
     * Update status with tracking
     */
    public function updateStatus(MonthlyGrade $monthlyGrade, string $status, ?int $userId = null): bool
    {
        $data = ['status' => $status];
        
        if ($status === 'submitted') {
            $data['submitted_by'] = $userId;
            $data['submitted_at'] = now();
        } elseif ($status === 'approved') {
            $data['approved_by'] = $userId;
            $data['approved_at'] = now();
        } elseif ($status === 'rejected') {
            $data['rejected_by'] = $userId;
            $data['rejected_at'] = now();
        }
        
        return $monthlyGrade->update($data);
    }
    
    /**
     * Get pending approvals for teacher
     */
    public function getPendingApprovals(int $teacherId, int $schoolId, int $perPage = 15): LengthAwarePaginator
    {
        return MonthlyGrade::where('status', 'submitted')
            ->where('school_id', $schoolId)
            ->whereHas('assignment', function ($q) use ($teacherId) {
                $q->where('teacher_id', $teacherId);
            })
            ->with(['student', 'assignment.subject'])
            ->latest()
            ->paginate($perPage);
    }
    
    /**
     * Get monthly grades by student for entire academic year
     */
    public function getStudentYearGrades(int $studentId, string $academicYear): Collection
    {
        return MonthlyGrade::where('student_id', $studentId)
            ->where('academic_year', $academicYear)
            ->with(['assignment.subject'])
            ->orderBy('term_id')
            ->orderBy('month_number')
            ->get();
    }
}