<?php
// app/Providers/ServiceServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Contracts\MonthlyGradeServiceInterface;
use App\Services\MonthlyGradeService;
use App\Services\Contracts\FinalExamServiceInterface;
use App\Services\FinalExamService;
use App\Services\Contracts\TermResultServiceInterface;
use App\Services\TermResultService;

class ServiceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(MonthlyGradeServiceInterface::class, MonthlyGradeService::class);
        $this->app->bind(FinalExamServiceInterface::class, FinalExamService::class);
        $this->app->bind(TermResultServiceInterface::class, TermResultService::class);
    }
    
    public function boot(): void
    {
        //
    }
}