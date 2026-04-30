<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;

class Guardian extends Model
{
    use Notifiable;
    use HasFactory;
//this model is rather parent becuse convention name 
    protected $fillable = [
        'user_id',
        'school_id',
        'home_location_id'
    ];

    // العلاقات
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 public function routeNotificationForVonage()
    {
        // $user=User::find($this->user_id);
        // $phone=$user->phone;
        // سيعيد الرقم المخزن في قاعدة البيانات لولي الأمر
        return $this->user?->phone;
    }
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function homelocation()
    {
        return $this->belongsTo(HomeLocation::class,'home_location_id');
    }
    

    public function cheldrens():BelongsToMany
    {
        return $this->belongsToMany(
            Student::class,
            'guardian_students',   // اسم جدول pivot
            'guardian_id',         // FK في pivot
            'student_id'  ,         // FK المقابل
             'id',
             'id'
            )
        ->withPivot('relation')    // father / mother
        ->withTimestamps();
    }

    public function getRelationWithStudent($studentId)
    {
        return $this->students()
            ->where('student_id', $studentId)
            ->first()
            ?->pivot
            ?->relation;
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
}
