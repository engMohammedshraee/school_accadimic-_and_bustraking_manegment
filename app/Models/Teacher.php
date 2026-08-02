<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Subject;
use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Teacher extends Model
{
    /** @use HasFactory<\Database\Factories\TeacherFactory> */
    use HasFactory;
    protected $fillable = [
        'user_id',
        // 'school_id',
        'degree',
        'expirt_years',
        'specilaiz',
        // 'salary'

    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
     public function timetableSlots(): HasMany
    {
        return $this->hasMany(TimetableSlot::class);
    }
    public function teacherSubjects(){
        return $this->hasMany(SubjectAssignment::class);
    }
    // public function sections()
    // {
    //     return $this->hasManyThrough(
    //         Section::class,      // النموذج النهائي
    //         Subject::class,      // النموذج الوسيط
    //         'teacher_id',        // Foreign key في subjects table
    //         'id',                // Foreign key في sections table
    //         'id',                // Local key في teachers table
    //         'section_id'         // Foreign key في subjects table
    //     );
    // }
    public function sections()
    {
        return $this->belongsToMany(
            Section::class,
            Subject::class,
            'teacher_id',   // Foreign key في subjects table
            'section_id'    // Foreign key في subjects table
        )->distinct();
    }
    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }
    public function school()
    {
        return $this->hasOneThrough(
            School::class,     // النموذج المستهدف
            User::class,        // النموذج الوسيط
            'id',        // المفتاح الخارجي على جدول users
            'id',          // المفتاح الخارجي على جدول schools
            'user_id',               // المفتاح المحلي على جدول teachers
            'school_id'                // المفتاح المحلي على جدول users
        );
    }

    public function adminfor()
    {
        //الشعبة المسؤول عنها او الرائد عليها
        return $this->belongsTo(Section::class, 'supervisor_id');
    }



    public function bus()
    {
        return $this->hasOne(Bus::class, 'busAdmin_id');
    }
    public function scopeSearch(Builder $query, ?string $search = null): Builder
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('specilaiz', 'LIKE', "%{$search}%")
                ->orWhere('degre', 'LIKE', "%{$search}%")
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                });
        });
    }
    public function Libraries()
    {
        return $this->hasMany(Library::class);
    }
    // protected static function booted()
    // {
    //     static::creating(function ($model) {
    //         // تأكد من وجود مستخدم مسجل دخول
    //         if (Auth::check()) {
    //             $model->school_id = Auth::user()->school_id;
    //         }
    //     });
    // }
}
