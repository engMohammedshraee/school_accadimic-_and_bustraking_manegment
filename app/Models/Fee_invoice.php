<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fee_invoice extends Model
{
    /** @use HasFactory<\Database\Factories\FeeInvoiceFactory> */
    use HasFactory;

    protected $fillable = [
        'invoice_date',
        'fee_id',
        'amount',
        'student_id',
        'stage_id',
        'grade_id',
        'description',
    ];

    public function fees()
    {
        return $this->belongsTo(Fee::class);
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

    public function school()
    {
        return $this->hasOneThrough(
            School::class,     // النموذج المستهدف
            Stage::class,       // النموذج الوسيط
            'stage_id',               // المفتاح المحلي على جدول fees
            'school_id',                // المفتاح المحلي على جدول stages
            'id',        // المفتاح الخارجي على جدول stages
            'id',          // المفتاح الخارجي على جدول schools
        );
    }
}
