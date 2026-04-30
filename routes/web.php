<?php

use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Dashboard\MonthlyMarksController;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use App\Http\Controllers\Dashboard\BusController;
use App\Http\Controllers\Dashboard\FeeController;
use App\Http\Controllers\Dashboard\GradeController;
use App\Http\Controllers\Dashboard\StageController;
use App\Http\Controllers\Dashboard\SectionController;
use App\Http\Controllers\Dashboard\StudentController;
use App\Http\Controllers\Dashboard\SubjectController;
use App\Http\Controllers\Dashboard\TeacherController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\PromotionController;
use App\Http\Controllers\Dashboard\FeesInvoiceController;
use App\Http\Controllers\Dashboard\StudentGraduatedController;
use App\Http\Controllers\Dashboard\subjectController as DashboardSubjectController;
use App\Http\Controllers\Student\AttendanceController;
use App\Http\Controllers\Student\ExpensesStudentController;
use App\Http\Controllers\Student\LibraryController;
use App\Http\Controllers\student\ProcessingFeeController;
use App\Http\Controllers\Student\ReciptStudentController;
use App\Http\Controllers\Superadmin\SchoolController;
use Illuminate\Http\Request;


Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get(
        '/dashboard',
        [DashboardController::class, 'dashboard']
    )->middleware('throttle:limit5')->name('dashboard');
});
Route::middleware(['auth'])->group(function () {
    Route::resource('schools', SchoolController::class);
Route::resource('settings',SettingsController::class);
Route::get('gradestudent/{gradeid}', [StudentController::class, 'getStudentsByGrade'])->name('student.grade');
Route::get('/students/getgrades/{stage_id}', [StudentController::class, 'getstagegrades'])->name('students.getgrades');
Route::get('/students/getsections/{grade_id}', [StudentController::class, 'getgradesections'])->name('students.getsections');
Route::get('/section/subject/{section_id}', [StudentController::class, 'getsectionSubjects'])->name('section.subject');

Route::resource('dashboard/students', StudentController::class);

});
// Route::resource('schools',SchoolController::class);


Route::resource('dashboard/promotions', PromotionController::class);
// Route::get('/promotions/getsections/{grade_id}', [PromotionController::class, 'getsections'])->name('promotions.getsections');
// Route::get('/promotions/getgrades/{stage_id}', [PromotionController::class, 'getgrades'])->name('promotions.getgrades');
Route::delete('promotions/rollback-all', [PromotionController::class, 'rollbackAll'])
    ->name('promotions.rollbackAll');


Route::resource('graduated', StudentGraduatedController::class);

// راوت خاص للاسترجاع (restore) خارج resource
// Route::put('graduated/{studentid}', [StudentGraduatedController::class, 'update'])
//     ->name('graduated.restore');

Route::resource('fees', FeeController::class);
Route::resource('Fees_Invoices', FeesInvoiceController::class);
Route::resource('receipt_fees', ReciptStudentController::class);
Route::resource('processing_fees', ProcessingFeeController::class);
Route::resource('expenses', ExpensesStudentController::class);
Route::get('attendancereport/{section_id}', [AttendanceController::class,'attendance_report'])->name('attendance.report');
Route::get('attendance_report',[AttendanceController::class,'attendanceSearch'])->name('attendance.search');
Route::resource('attendance', AttendanceController::class);
Route::resource('library', LibraryController::class);
Route::get('/download_file/{id}', [LibraryController::class, 'downloadAttachment'])->name('downloadAttachment');

//bus route//
Route::get('bus/students/{bus_id}',[BusController::class,'showstudent'])->name('bus.students');
Route::resource('buses', BusController::class);
Route::get('/school/buses/{bus}/map', [
    BusController::class,
    'map',
])->name('school.buses.map');
Route::resource('teachers', TeacherController::class);
Route::get('/busAdmins', [TeacherController::class, 'BusAdmin'])->name('bus.admins');
Route::resource('grades', GradeController::class);
Route::resource('sections', SectionController::class);
Route::get('/sectionAdmins', [SectionController::class, 'sectionAdmins'])->name('section.admins');
Route::get('subjects/subjectassigment', [SubjectController::class, 'insertsubjecttosection'])->name('subjects.subjectassigment');
Route::get('subjects/sectionsubjects/{section_id}',[DashboardSubjectController::class,'getsubjectBySectionid'])->name('subjects.sectionsubject');
Route::post('subjects/subjectassigment', [SubjectController::class, 'subjectassigment'])->name('subjects.storesubjectassigment');

Route::resource('subjects', SubjectController::class);
Route::get('monthlymarks/student/{student_id}',[MonthlyMarksController::class,'studentmonthlymarks'])->name('studentmontlymarks');
Route::resource('monthlymarks',MonthlyMarksController::class);
Route::middleware(['auth'])->group(function () {
    Route::resource('stages', StageController::class);
});
require __DIR__ . '/parent.php';
require __DIR__ . '/teacher.php';
require __DIR__ . '/Student.php';


