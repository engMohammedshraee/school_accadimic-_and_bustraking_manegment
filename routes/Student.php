<?php

use App\Http\Controllers\Student\Dashboard\StudentDashboradController;
use Illuminate\Support\Facades\Route;

Route::get('/student/dashboard',[StudentDashboradController::class,'dashboard'])->name('student.dashboard');  
Route::get('/student/dashboard/{student_id}',[StudentDashboradController::class,'showmonthlydegrees'])->name('student.showmonthlydegrees');  
