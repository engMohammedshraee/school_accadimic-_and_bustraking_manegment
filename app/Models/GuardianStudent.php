<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuardianStudent extends Model
{
    use HasFactory;

    protected $table = 'guardian_students';

    protected $fillable = [
        'guardian_id',
        'student_id',
        'relation'
    ];

    protected $casts = [
        'relation' => 'string'
    ];

    // العلاقات
    public function guardian()
    {
        return $this->belongsTo(Guardian::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
