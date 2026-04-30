<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'user_type',
        'birthdate',
        'gender',
        'photo',
        'phone',
        'blood_id',
        'country',
        'state',
        'city',
        'street',
        'neighborhood',
        'school_id',
        'address',
        'email_verified_at',
        'remember_token'
    ];
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    protected $hidden = [
        // 'password',
        'remember_token',
    ];



   public function documents()
{
    return $this->morphMany(Document::class, 'documentable');
}
     protected static function booted()
    {
        
         static::creating(function ($model) {
            // تأكد من وجود مستخدم مسجل دخول
            if (Auth::check()) {
                $model->school_id = Auth::user()->school_id;
            }
        });
    }
    // العلاقات
    public function bloodGroup()
    {
        return $this->belongsTo(BloodGroup::class, 'blood_id');
    }


    public function student()
    {
        return $this->hasOne(Student::class);
    }
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function guardian()
    {
        return $this->hasOne(Guardian::class);
    }
    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }


    // علاقة السائق
    public function drivenBuses()
    {
        return $this->belongsTo(Bus::class, 'driver_id');
    }

    // التحقق من أنواع المستخدمين
    public function isStudent()
    {
        return $this->user_type === 'student';
    }

    public function isParent()
    {
        return $this->user_type === 'parent';
    }

    public function isDriver()
    {
        return $this->user_type === 'driver';
    }

    public function isSchoolGuard()
    {
        return $this->user_type === 'school_guard';
    }
 
}
