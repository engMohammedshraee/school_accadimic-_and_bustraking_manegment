<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
// use Spatie\Translatable\HasTranslations;

class Stage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id',
        'name',
        'code',
        'notes'
    ];



    // ========== العلاقات ==========

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
    public function students()
    {
        return $this->hasMany(Student::class);
    }
    public function fees(){
        return $this->hasMany(Fee::class);
    }
    public function sections(){
        return $this->hasManyThrough(
            Section::class,
            Grade::class,
            'stage_id',
            'grade_id',
            'id',
            'id'
        );
    }
    public function Libraries(){
        return $this->hasMany(Library::class);
    }

    // ========== Scopes ==========

    public function scopeForSchool($query, $schoolId)
    {
        return $query->where('school_id', $schoolId);
    }

    // public function scopeByName($query, $name)
    // {
    //     return $query->where('name', 'like', "%{$name}%");
    // }

    // // ========== Accessors ==========

    // public function getNameAttribute($value)
    // {
    //     $name = json_decode($value, true);
    //     return $name[app()->getLocale()] ?? $name['ar'] ?? '';
    // }

    // // ========== Methods ==========

    // public function hasGrades(): bool
    // {
    //     return $this->grades()->exists();
    // }
}
