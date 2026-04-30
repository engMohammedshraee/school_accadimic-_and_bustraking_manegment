<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class SectionSubjectTeacher extends Pivot
{
    use HasFactory;

    protected $table = 'section_subject_teachers';

    protected $fillable = [
        'section_id',
        'subject_id',
        'teacher_id',
        'weekly_lessons',
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
