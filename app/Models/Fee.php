<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    /** @use HasFactory<\Database\Factories\FeeFactory> */
    use HasFactory;
    protected $fillable = [
        'title',
        'amount',
        'stage_id',
        'grade_id',
        'description',
        'year',

    ];
    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }
    public function stage()
    {
        return $this->belongsTo(Stage::class, 'stage_id');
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
