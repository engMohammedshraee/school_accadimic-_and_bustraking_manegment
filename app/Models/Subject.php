<?php

namespace App\Models;

use App\Models\Grade;
use App\Models\Section;
use App\Models\Teacher;
use App\Models\SubjectAssignment;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    use HasFactory;
    protected $table = 'subjects';

    protected $fillable = [
        'name',
        'school_id',
        'description',
        'status',
    ];


    public function assignments()
    {
        return $this->hasMany(SubjectAssignment::class);
    }
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function timetableSlots(): HasMany
    {
        return $this->hasMany(TimetableSlot::class);
    }
    // ارتباط بالشعب والمدرسين
    public function sectionSubjectTeachers()
    {
        return $this->hasMany(SectionSubjectTeacher::class);
    }

    // protected static function booted(): void
    // {
    //     static::creating(function (Subject $subject) {
    //         $subject->slug = $subject->slug ?: Str::slug($subject->name, '-');
    //     });

    //     static::updating(function (Subject $subject) {
    //         if ($subject->isDirty('name') && !$subject->isDirty('slug')) {
    //             $subject->slug = Str::slug($subject->name, '-');
    //         }
    //     });
    // }

}
