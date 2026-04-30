<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GradeSchoolSubject extends Model
{
    use HasFactory;

    protected $table = 'grade_school_subjects';

    protected $fillable = [
        'grade_school_id',
        'subject_id',
        'passing_mark',
        'weekly_lessons',
    ];

    public function gradeSchool()
    {
        return $this->belongsTo(GradeSchool::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }


}
