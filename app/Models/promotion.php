<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class promotion extends Model
{
    /** @use HasFactory<\Database\Factories\PromotionFactory> */
    use HasFactory;
    protected $fillable = [
        'school_id',
        'student_id',
        'from_stage_id',
        'from_grade_id',
        'from_section_id',
        'academic_year',
        'to_stage_id',
        'to_grade_id',
        'to_section_id',
        'academic_year_new'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class)->withTrashed();
    }
    public function fromStage()
    {
        return $this->belongsTo(Stage::class, 'from_stage_id');
    }

    public function fromGrade()
    {
        return $this->belongsTo(Grade::class, 'from_grade_id');
    }
    public function fromSection()
    {
        return $this->belongsTo(Section::class, 'from_section_id');
    }
    public function toStage()
    {
        return $this->belongsTo(Stage::class, 'to_stage_id');
    }
    public function toGrade()
    {
        return $this->belongsTo(Grade::class, 'to_grade_id');
    }
    public function toSection()
    {
        return $this->belongsTo(Section::class, 'to_section_id');
    }
}
