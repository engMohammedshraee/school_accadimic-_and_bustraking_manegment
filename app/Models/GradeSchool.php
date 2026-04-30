<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeSchool extends Model
{

    protected $table='grade_school';
    protected $fillable = [
        'school_id',
        'grade_id'
    ];
    public function schools()
{
    return $this->belongsToMany(School::class, 'grade_school')
                ->withTimestamps();
}
}
