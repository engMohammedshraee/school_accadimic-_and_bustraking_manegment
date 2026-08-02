<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\Section;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubjectAssignment extends Model
{
    //
    protected $fillable = [
        'subject_id',
        'grade_id',
        'section_id',
        'teacher_id',
        'periods_per_week',
        'status'
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
    public function monthlyGrades(): HasMany
    {
        return $this->hasMany(MonthlyGrade::class);
    }

    public function finalExams(): HasMany
    {
        return $this->hasMany(FinalExam::class);
    }

    public function termResults(): HasMany
    {
        return $this->hasMany(TermResult::class);
    }
}
