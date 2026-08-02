<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Subject;
use App\Models\School;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'school_id',
        'supervisor_id',
        'created_at',
        'updated_at',
        'grade_id' // إضافة foreign key بناءً على العلاقات
    ];
    // public function teachers()
    // {
    //     return $this->hasManyThrough(
    //         Teacher::class,      // النموذج النهائي
    //         Subject::class,      // النموذج الوسيط
    //         'section_id',        // Foreign key في subjects table
    //         'id',                // Foreign key في teachers table
    //         'id',                // Local key في sections table
    //         'teacher_id'         // Foreign key في subjects table
    //     );
    // }
    public function teachers()
    {
        return $this->belongsToMany(
            Teacher::class,
            'subjects',     // الجدول الوسيط
            'section_id',   // Foreign key في subjects table
            'teacher_id'    // Foreign key في subjects table
        )->distinct();
    }
       public function timetables(): HasMany
    {
        return $this->hasMany(Timetable::class);
    }
    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    // العلاقات
    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }
    public function supervisor()
    {
        //رائد الشعبة
        return $this->belongsTo(Teacher::class, 'supervisor_id');
    }

    // للحصول على المدارس المرتبطة (من خلال Grade)
    public function school()
    {
        return $this->belongsTo(School::class);
    }
    public function stage()
    {
        return $this->hasOneThrough(
            Stage::class,
            Grade::class,
            'stage_id',
            'grade_id',
            'id',
            'id'
        );
    }
    public function Libraries()
    {
        return $this->hasMany(Library::class);
    }



    // نطاق البحث بالاسم
    public function scopeByName($query, $name)
    {
        return $query->where('name', 'like', "%{$name}%");
    }

    // نطاق بالصف الدراسي
    public function scopeByGrade($query, $gradeId)
    {
        return $query->where('grade_id', $gradeId);
    }
}
