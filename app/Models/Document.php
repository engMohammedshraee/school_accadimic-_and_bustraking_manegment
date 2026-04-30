<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
          'documentable_id',
        'documentable_type',
        'document_type',
        'file_path',
        'file_name'
    ];
   
       

    public function documentable()
    {
        return $this->morphTo();
    }
}
