<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReceiptStudent extends Model
{
    protected $fillable = [
        
        'student_id',
        'description',
        'date',
        'debit',
        'credit',
    ];
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function fundAccount()
    {
        return $this->hasOne(FundAccount::class, 'receipt_id');
    }
    public function studentAccount()
    {
        return $this->hasOne(StudentAccount::class, 'receipt_id');
    }
   
    
}
