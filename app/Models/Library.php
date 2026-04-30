<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Library extends Model
{
    protected $fillable = [
        'title',
        'file_name',
        'stage_id',
        'grade_id',
        'section_id',
        'teacher_id',
        'student_id'
    ];

    public function stage()
    {
        return $this->belongsTo(Stage::class);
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
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
