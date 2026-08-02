<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Timetable extends Model
{
    protected $fillable = ['grade_id', 'section_id', 'academic_year', 'is_active'];
    
    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }
    
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }
    
    public function slots(): HasMany
    {
        return $this->hasMany(TimetableSlot::class)->orderBy('day')->orderBy('order');
    }
}