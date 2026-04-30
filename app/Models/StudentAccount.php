<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAccount extends Model
{
    /** @use HasFactory<\Database\Factories\StudentAccountFactory> */
    use HasFactory;

    protected $fillable = [
        'student_id',
        'stage_id',
        'grade_id',
        'fees_invoice_id',
        'receipt_student_id',
        'processing_fee_id',
        'expenses_student_id',
        'debit',
        'credit',
        'description',
        'type'
    ];
    public function processingfees(){
        return $this->hasMany(ProcessingFee::class);
    }
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }
    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }
    public function feeInvoice()
    {
        return $this->belongsTo(Fee_invoice::class, 'fees_invoice_id');
    }
    public function receiptStudent()
    {
        return $this->belongsTo(ReceiptStudent::class, 'receipt_student_id');
    }
    

}
