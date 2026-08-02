<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TermResult extends Model
{
    protected $fillable = [
        'student_id',
        'subject_assignment_id',
        'school_id',
        'academic_year',
        'term_id',
        'coursework_score',
        'final_exam_score',
        'total',
        'status',
        'is_approved'
    ];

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
}
