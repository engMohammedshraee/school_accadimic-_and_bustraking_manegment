<?php

use App\Http\Controllers\AccadimicManegment\classWorkDegreeController;
use App\Http\Controllers\AccadimicManegment\ControllManegment;
use App\Http\Controllers\AccadimicManegment\FinalDegreesController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Dashboard\MonthlyMarksController;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use App\Http\Controllers\Dashboard\BusController;
use App\Http\Controllers\Admin\TimetableController as AdminTimetableController;
use App\Http\Controllers\Student\TimetableController as StudentTimetableController;

use App\Http\Controllers\marks\MonthlyGradeController;
use App\Http\Controllers\marks\FinalExamController;
use App\Http\Controllers\marks\TermResultController;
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
    Route::resource('settings', SettingsController::class);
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
Route::get('attendancereport/{section_id}', [AttendanceController::class, 'attendance_report'])->name('attendance.report');
Route::get('attendance_report', [AttendanceController::class, 'attendanceSearch'])->name('attendance.search');
Route::resource('attendance', AttendanceController::class);
Route::get('teacher/attendance', [TeacherController::class, 'teacherattendance'])->name('teacher.attendance');
Route::post('teacher/attendance/store', [TeacherController::class, 'teacherattendancestor'])->name('teacher.attendance.store');
Route::resource('library', LibraryController::class);

Route::get('/download_file/{id}', [LibraryController::class, 'downloadAttachment'])->name('downloadAttachment');

//bus route//
Route::get('bus/students/{bus_id}', [BusController::class, 'showstudent'])->name('bus.students');
Route::resource('buses', BusController::class);
Route::get('/school/buses/{bus}/map', [
    BusController::class,
    'map',
])->name('school.buses.map');
Route::resource('teachers', TeacherController::class);
Route::get('/busAdmins', [TeacherController::class, 'BusAdmin'])->name('bus.admins');
Route::get('teacher/subjects/{id}/', [TeacherController::class, 'teacherSubjects'])->name('teacher.subjects');
Route::resource('grades', GradeController::class);
Route::resource('sections', SectionController::class);
Route::get('/sectionAdmins', [SectionController::class, 'sectionAdmins'])->name('section.admins');
Route::get('subjects/subjectassigment', [SubjectController::class, 'insertsubjecttosection'])->name('subjects.subjectassigment');
Route::get('subjects/sectionsubjects/{section_id}', [DashboardSubjectController::class, 'getsubjectBySectionid'])->name('subjects.sectionsubject');
Route::post('subjects/subjectassigment', [SubjectController::class, 'subjectassigment'])->name('subjects.storesubjectassigment');

Route::resource('subjects', SubjectController::class);
Route::get('monthlymarks/student/{student_id}', [MonthlyMarksController::class, 'studentmonthlymarks'])->name('studentmontlymarks');
Route::resource('monthlymarks', MonthlyMarksController::class);
Route::middleware(['auth'])->group(function () {
    Route::resource('stages', StageController::class);
});

// Student routes
Route::get('/timetables', [StudentTimetableController::class, 'index'])->name('student.timetable');
Route::get('/student/timetable', [StudentTimetableController::class, 'index'])->name('student.timetable.index');

// Admin routes (with prefix)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('timetables', AdminTimetableController::class);
    Route::post('timetables/{timetableId}/slots', [AdminTimetableController::class, 'storeSlot'])->name('timetables.slots.store');
    Route::put('timetables/slots/{slotId}', [AdminTimetableController::class, 'updateSlot'])->name('timetables.slots.update');
    Route::delete('timetables/slots/{slotId}', [AdminTimetableController::class, 'destroySlot'])->name('timetables.slots.destroy');
});





Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    // Monthly Grades Routes
    Route::prefix('monthly-grades')->name('monthly-grades.')->group(function () {
        Route::get('/show', [MonthlyGradeController::class, 'index'])->name('index');
        Route::get('/create', [MonthlyGradeController::class, 'create'])->name('create');
        Route::get('/pending-approvals', [MonthlyGradeController::class, 'pendingApprovals'])->name('pending');
        Route::post('/', [MonthlyGradeController::class, 'store'])->name('store');
        Route::get('/{id}', [MonthlyGradeController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [MonthlyGradeController::class, 'edit'])->name('edit');
        Route::put('/{id}', [MonthlyGradeController::class, 'update'])->name('update');
        Route::delete('/{id}', [MonthlyGradeController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/submit', [MonthlyGradeController::class, 'submitForApproval'])->name('submit');
        Route::post('/{id}/approve', [MonthlyGradeController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [MonthlyGradeController::class, 'reject'])->name('reject');
    });

    // Final Exams Routes
    Route::prefix('final-exams')->name('final-exams.')->group(function () {
        Route::get('/', [FinalExamController::class, 'index'])->name('index');
        Route::get('/create', [FinalExamController::class, 'create'])->name('create');
        Route::get('/bulk-create', [FinalExamController::class, 'bulkCreate'])->name('bulk-create');
        Route::post('/', [FinalExamController::class, 'store'])->name('store');
        Route::post('/bulk', [FinalExamController::class, 'bulkStore'])->name('bulk-store');
        Route::get('/{id}', [FinalExamController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [FinalExamController::class, 'edit'])->name('edit');
        Route::put('/{id}', [FinalExamController::class, 'update'])->name('update');
        Route::delete('/{id}', [FinalExamController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/submit', [FinalExamController::class, 'submitForApproval'])->name('submit');
        Route::post('/{id}/approve', [FinalExamController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [FinalExamController::class, 'reject'])->name('reject');
    });

    // Term Results Routes
    Route::prefix('term-results')->name('term-results.')->group(function () {
        Route::get('/', [TermResultController::class, 'index'])->name('index');
        Route::get('/report-card', [TermResultController::class, 'reportCard'])->name('report-card');
        Route::get('/class-performance', [TermResultController::class, 'classPerformance'])->name('class-performance');
        Route::post('/generate', [TermResultController::class, 'generate'])->name('generate');
        Route::post('/generate-all', [TermResultController::class, 'generateAll'])->name('generate-all');
        Route::get('/{id}', [TermResultController::class, 'show'])->name('show');
        Route::post('/{id}/approve', [TermResultController::class, 'approve'])->name('approve');
    });
});
Route::prefix('controll')->name('controll.')->group(function () {

    // ✅ المسارات الثابتة أولاً
    Route::get('/monthlydegrees', [ControllManegment::class, 'create'])->name('create');
    Route::get('/sectionassiments/{section_id}', [ControllManegment::class, 'sectionassiment'])->name('sectionassiment');
    Route::post('/store', [ControllManegment::class, 'store'])->name('store');
    Route::get('/', [ControllManegment::class, 'index'])->name('index');
    Route::get('/show', [ControllManegment::class, 'showmarks'])->name('showmarks');

    // ✅ المسار الديناميكي في الآخر مع قيد
    Route::get('/students/{section_id}', [ControllManegment::class, 'getallstudent'])
        ->name('interdegres')
        ->where('section_id', '[0-9]+'); // فقط أرقام
});
// Route::prefix('classworkdegrees')->name('classwork.')->group(function () {
//     Route::get('/enterdegrees', [classWorkDegreeController::class, 'index'])->name('index');
//     Route::post('/store', [classWorkDegreeController::class, 'store'])->name('store');
// });
Route::prefix('academic/classwork')->name('classwork.')->group(function () {
    Route::get('/', [ClassWorkDegreeController::class, 'index'])->name('index');
    Route::get('/fetch-students', [ClassWorkDegreeController::class, 'fetchStudentswithdegrees'])->name('fetch');
    Route::post('/store', [ClassWorkDegreeController::class, 'store'])->name('store');
});
Route::prefix('academic/finaldegrees')->name('finaldegrees.')->group(function () {
    Route::get('/', [FinalDegreesController::class, 'index'])->name('index');
    Route::get('/create', [FinalDegreesController::class, 'create'])->name('create');
    Route::post('/store', [FinalDegreesController::class, 'store'])->name('store');
    Route::get('/fetch-students', [FinalDegreesController::class, 'fetchStudentswithTermResult'])->name('fetch');

    // Shows subjects final degrees page and data fetch
    Route::get('/showsubjects', [FinalDegreesController::class, 'showfinaldegrees'])->name('showsubjects');
    Route::get('/showsubjects/fetch', [FinalDegreesController::class, 'fetchSubjectsFinalDegrees'])->name('showsubjects.fetch');
});


require __DIR__ . '/parent.php';
require __DIR__ . '/teacher.php';
require __DIR__ . '/Student.php';
