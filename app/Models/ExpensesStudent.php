<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpensesStudent extends Model
{
    /** @use HasFactory<\Database\Factories\ExpensesStudentFactory> */
    use HasFactory;

    protected $fillable = [
        'date',
        'student_id',
        'amount',
        'description'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
