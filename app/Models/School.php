<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class School extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        // 'password',
        'phone',
        'address',
        'longitude',
        'latitude',
        'logo_image',
        'current_session',
        'accadimic_year',
        'start_first_term',
        'end_first_term',
        'start_second_term',
        'end_second_term',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        // 'longitude' => 'decimal:11,8',
        // 'latitude' => 'decimal:11,8',
        'status' => 'string'
    ];

    // العلاقات
    public function students()
    {
        return $this->hasMany(Student::class);
    }
    public function teachers()
    {
        return $this->hasManyThrough(
            Teacher::class,     // النموذج المستهدف
            User::class,        // النموذج الوسيط
            'school_id',        // المفتاح الخارجي على جدول users
            'user_id',          // المفتاح الخارجي على جدول teachers
            'id',               // المفتاح المحلي على جدول schools
            'id'                // المفتاح المحلي على جدول users
        );
    }

    public function parents()
    {
        //  return $this->hasManyThrough(
        //     Guardian::class,     // النموذج المستهدف
        //     User::class,        // النموذج الوسيط
        //     'school_id',        // المفتاح الخارجي على جدول users
        //     'user_id',          // المفتاح الخارجي على جدول teachers
        //     'id',               // المفتاح المحلي على جدول schools
        //     'id'                // المفتاح المحلي على جدول users
        // );
        return $this->hasMany(Guardian::class);
    }

    public function buses()
    {
        return $this->hasMany(Bus::class);
    }
    public function stages()
    {
        return $this->hasMany(Stage::class);
    }
     public function monthlymarks(){
        return $this->hasManyThrough(
            MonthlyMark::class,
            Stage::class,
            'school_id',
            'stage_id',
            'id',
            'id'
        );
     }

    public function grades()
    {
        //  return $this->belongsToMany(Grade::class, 'grade_school')
        //         ->withTimestamps();
        return $this->hasManyThrough(
            Grade::class,     // النموذج المستهدف
            Stage::class,       // النموذج الوسيط
            'school_id',        // المفتاح الخارجي على جدول stages
            'stage_id',          // المفتاح الخارجي على جدول grades
            'id',               // المفتاح المحلي على جدول schools
            'id'                // المفتاح المحلي على جدول stages
        );
    }

    // علاقة Many-to-Many مع Section (من خلال Grade)
    public function sections()
    {
        // هذه علاقة متعددة المستويات
        return $this->hasMany(Section::class);
    }

    public function fees()
    {
        return $this->hasManyThrough(
            Fee::class,
            Stage::class,
            'school_id',
            'stage_id',
            'id',
            'id'
        );
    }
    public function feeInvoices()
    {
        return $this->hasManyThrough(
            Fee_invoice::class,
            Stage::class,
            'school_id',
            'stage_id',
            'id',
            'id'
        );
    }

    public function receiptStudents()
    {
        return $this->hasManyThrough(
            ReceiptStudent::class,
            Student::class,
            'school_id',
            'student_id',
            'id',
            'id'
        );
    }
    public function attendances()
    {
        return $this->hasManyThrough(
            Attendance::class,
            Stage::class,
            'school_id',
            'stage_id',
            'id',
            'id'
        );
    }
    public function subjects()
    {
        return $this->hasMany(Subject::class);
        // return $this->hasManyThrough(
        //     Subject::class,
        //     Section::class,
        //     'school_id',
        //     'section_id',
        //     'id',
        //     'id'
        // );
    }


    // النطاق للحالة النشطة
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // النطاق للحالة غير النشطة
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    // النطاق للمعلقة
    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
    }

    // التحقق من الحالة
    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isInactive()
    {
        return $this->status === 'inactive';
    }

    public function isSuspended()
    {
        return $this->status === 'suspended';
    }
    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function settings(){
        return $this->hasMany(Setting::class);
    }
}
