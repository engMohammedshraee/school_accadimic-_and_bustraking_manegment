<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'stage_id',
        'grade_id',
        'section_id',
        'teacher_id',
        'attendence_date',
        'attendence_status',
    ];
     
    // protected $casts = [
    //     'attendance_date' => 'date',
    //     'attendance_status' => 'boolean',
    // ];

    // Relations
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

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
    public function school()
    {
        return $this->hasManyThrough(
            School::class,
            Stage::class,
            'stage_id',               // المفتاح المحلي على جدول Attendance
            'school_id',                // المفتاح المحلي على جدول stages
            'id',        // المفتاح الخارجي على جدول stages
            'id',          // المفتاح الخارجي على جدول schools
        );
    }
}
