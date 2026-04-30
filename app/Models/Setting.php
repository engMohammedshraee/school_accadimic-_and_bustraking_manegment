<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'school_id',
        'accadimic_year'
    ];
    public function school(){
        return $this->belongsTo(School::class);
    }
}
