<?php

use App\Http\Controllers\Teacher\Dashboard\DashboardController;
use Illuminate\Support\Facades\Route;

Route::resource('teacher_dashboard',DashboardController::class);
