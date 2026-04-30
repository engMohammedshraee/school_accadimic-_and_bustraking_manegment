<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\Section;
use App\Models\Teacher;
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
}
