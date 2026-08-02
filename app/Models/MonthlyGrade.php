<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MonthlyGrade extends Model
{
    protected $table = 'monthly_grades';
    protected $fillable = [
        'student_id',
        'subject_assignment_id',
        'school_id',
        'academic_year',
        'term_id',
        'month_number',
        'written',
        'oral',
        'homework',
        'attendance',
        'total',
        'status'
    ];

    // العلاقات

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function assignment()
    {
        return $this->belongsTo(SubjectAssignment::class, 'subject_assignment_id');
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }
  public function scopeFilter(Builder $builder, array $filters)
{
    $builder->when(!empty($filters['month_number']), function ($q) use ($filters) {
        $q->where('month_number', $filters['month_number']);
    });

    $builder->when(!empty($filters['grade_id']), function ($q) use ($filters) {
        $q->whereHas('assignment', function ($q) use ($filters) {
            $q->where('grade_id', $filters['grade_id']);
        });
    });

    $builder->when(!empty($filters['section_id']), function ($q) use ($filters) {
        $q->whereHas('assignment', function ($q) use ($filters) {
            $q->where('section_id', $filters['section_id']);
        });
    });

    $builder->when(!empty($filters['subject_assignment_id']), function ($q) use ($filters) {
        $q->where('subject_assignment_id', $filters['subject_assignment_id']);
    });
}
}
