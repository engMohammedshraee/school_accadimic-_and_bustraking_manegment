<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Stage;
use App\Models\Section;
use App\Models\School;
use App\Models\Fee;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'stage_id'
    ];
    public function timetables(): HasMany
    {
        return $this->hasMany(Timetable::class);
    }
    // العلاقات
    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }
 // علاقة One-to-Many مع School عبر Stage
    public function schools()
    {
       return $this->hasOneThrough(
            School::class,         // النموذج المستهدف
            Stage::class,        // النموذج الوسيط
            'id',        // المفتاح الخارجي على جدول stages
            'id',          // المفتاح الخارجي على جدول schools
            'stage_id',               // المفتاح المحلي على جدول grades
            'school_id'                // المفتاح المحلي على جدول stages
        );
    }

    // علاقة Many-to-Many مع Section
    public function sections()
    {
        return $this->hasMany(Section::class);
    }
     public function Libraries(){
        return $this->hasMany(Library::class);
    }

    public function fees()
    {
        return $this->hasMany(Fee::class);
    }
    // نطاق البحث بالاسم
    public function scopeByName($query, $name)
    {
        return $query->where('name', 'like', "%{$name}%");
    }

    // نطاق بالمرحلة الدراسية
    public function scopeByStage($query, $stageId)
    {
        return $query->where('stage_id', $stageId);
    }
}
