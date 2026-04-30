<?php
namespace App\Facades;

use App\Repositories\Eloquent\GradeRepository;
use Illuminate\Support\Facades\Facade;

class Grade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return GradeRepository::class;
    }
}
