<?php

namespace App\Providers;

use App\Services\BusService;
use Illuminate\Support\Facades\Event;
use App\Events\BuslocationUpdateEvent;
use Illuminate\Support\ServiceProvider;
use App\Services\StudentManagementService;
use App\Repositories\Eloquent\BusRepository;
use App\Services\StudentRegistrationService;

use App\Repositories\Eloquent\FeesRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Listeners\SendBusLocationNotification;
use App\Listeners\updatebuslocationListener;
use App\Repositories\Eloquent\GradeRepository;
use App\Repositories\Eloquent\StageRepository;
use App\Repositories\Eloquent\SchoolRepository;
use App\Repositories\Eloquent\SectionRepository;
use App\Repositories\Eloquent\StudentRepository;
use App\Repositories\Eloquent\SubjectRepository;
use App\Repositories\Eloquent\TeacherRepository;
use App\Repositories\Eloquent\GuardianRepository;
use App\Repositories\Eloquent\FeeInvoicesRepository;
use App\Repositories\Eloquent\HomeLocationRepository;
use App\Repositories\Eloquent\ReciptStudentRepository;
use App\Repositories\Eloquent\ProcessingFeeRepository;
use App\Repositories\Eloquent\StudentGraduatedRepository;
use App\Repositories\Eloquent\StudentPromotionRepository;
use App\Repositories\Eloquent\ExpensesStudentRepository;
use App\Repositories\Eloquent\LibraryRepository;
use App\Repositories\Eloquent\AttendanceRepository;
use App\Repositories\Eloquent\MonthlyGradeRepository;
use App\Repositories\Eloquent\FinalExamRepository;
use App\Repositories\Eloquent\TermResultRepository;
use App\Repositories\Eloquent\MonthlyMarksRepository;
use App\Repositories\Eloquent\ParentRepository;
use App\Repositories\Eloquent\TimetableRepository;

use App\Repositories\Contracts\MonthlyGradeRepositoryInterface;
use App\Repositories\Contracts\FinalExamRepositoryInterface;
use App\Repositories\Contracts\TermResultRepositoryInterface;
use App\Repositories\Contracts\AttendanceInterface;
use App\Repositories\Contracts\BusRepositoryInterface;
use App\Repositories\Contracts\ClassworkRepositoryInterface;
use App\Repositories\Contracts\ExpensesStudentInterface;
use App\Repositories\Contracts\FeesRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\GradeRepositoryInterface;
use App\Repositories\Contracts\StageRepositoryInterface;
use App\Repositories\Contracts\SchoolRepositoryInterface;
use App\Repositories\Contracts\SectionRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Contracts\SubjectRepositoryInterface;
use App\Repositories\Contracts\TeacherRepositoryInterface;
use App\Repositories\Contracts\GuardianRepositoryInterface;
use App\Repositories\Contracts\FeeInvoicesRepositoryInterface;
use App\Repositories\Contracts\HomeLocationRepositoryInterface;
use App\Repositories\Contracts\LibraryRepositoryInterface;
use App\Repositories\Contracts\MonthlyMarksinterface;
use App\Repositories\Contracts\ParentInterface;
use App\Repositories\Contracts\ProcessingFeeInterface;
use App\Repositories\Contracts\ReciptStudentInterface;
use App\Repositories\Contracts\StudentGraduatedRepositoryInterface;
use App\Repositories\Contracts\StudentPromotionRepositoryInterface;
use App\Repositories\Contracts\TimetableRepositoryInterface;
use App\Repositories\Eloquent\ClassworkRepository;
use App\Services\Contracts\MonthlyGradeServiceInterface;
use App\Services\MonthlyGradeService;
use App\Services\Contracts\FinalExamServiceInterface;
use App\Services\FinalExamService;
use App\Services\Contracts\TermResultServiceInterface;
use App\Services\TermResultService;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {

        // Bind Interfaces to Implementations
        $this->app->bind(GradeRepositoryInterface::class, GradeRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(ParentInterface::class, ParentRepository::class);
        $this->app->bind(StudentRepositoryInterface::class, StudentRepository::class);
        $this->app->bind(GuardianRepositoryInterface::class, GuardianRepository::class);
        $this->app->bind(HomeLocationRepositoryInterface::class, HomeLocationRepository::class);
        $this->app->bind(BusRepositoryInterface::class, BusRepository::class);
        $this->app->bind(SchoolRepositoryInterface::class, SchoolRepository::class);
        $this->app->bind(SectionRepositoryInterface::class, SectionRepository::class);
        $this->app->bind(SubjectRepositoryInterface::class, SubjectRepository::class);
        $this->app->bind(StageRepositoryInterface::class, StageRepository::class);
        $this->app->bind(StudentPromotionRepositoryInterface::class, StudentPromotionRepository::class);
        $this->app->bind(TimetableRepositoryInterface::class, TimetableRepository::class);
        $this->app->bind(
            StudentGraduatedRepositoryInterface::class,
            StudentGraduatedRepository::class
        );
        $this->app->bind(ProcessingFeeInterface::class, ProcessingFeeRepository::class);
        $this->app->bind(FeeInvoicesRepositoryInterface::class, FeeInvoicesRepository::class);
        $this->app->bind(FeesRepositoryInterface::class, FeesRepository::class);
        $this->app->bind(ReciptStudentInterface::class, ReciptStudentRepository::class);
        $this->app->bind(ExpensesStudentInterface::class, ExpensesStudentRepository::class);
        $this->app->bind(AttendanceInterface::class, AttendanceRepository::class);
        $this->app->bind(LibraryRepositoryInterface::class, LibraryRepository::class);
        $this->app->bind(MonthlyMarksinterface::class, MonthlyMarksRepository::class);
        // $this->app->bind(StudentAccountRepositoryInterface::class, StudentAccountRepository::class);
        // Register Services
        $this->app->singleton(StudentRegistrationService::class, function ($app) {
            return new StudentRegistrationService(
                $app->make(UserRepositoryInterface::class),
                $app->make(StudentRepositoryInterface::class),
                $app->make(GuardianRepositoryInterface::class),
                $app->make(HomeLocationRepositoryInterface::class)
            );
        });
        $this->app->bind(BusService::class, BusService::class);
        $this->app->bind(TeacherRepositoryInterface::class, TeacherRepository::class);
        // $this->app->singleton(BusService::class, function ($app) {
        //     return new BusService(
        //         $app->make(UserRepositoryInterface::class),
        //         $app->make(BusRepositoryInterface::class),
        //         $app->make(StudentRepositoryInterface::class)
        //     );
        // });
        $this->app->bind(MonthlyGradeRepositoryInterface::class, MonthlyGradeRepository::class);

        // $this->app->bind(MonthlyGradeRepositoryInterface::class, MonthlyGradeRepository::class);

        $this->app->bind(FinalExamRepositoryInterface::class, FinalExamRepository::class);
        $this->app->bind(MonthlyGradeServiceInterface::class, MonthlyGradeService::class);
        $this->app->bind(FinalExamServiceInterface::class, FinalExamService::class);
        $this->app->bind(TermResultServiceInterface::class, TermResultService::class);

        $this->app->bind(
            TermResultRepositoryInterface::class,
            TermResultRepository::class
        );
        $this->app->bind(ClassworkRepositoryInterface::class,ClassworkRepository::class);
        $this->app->singleton(StudentManagementService::class, function ($app) {
            return new StudentManagementService(
                $app->make(StudentRepositoryInterface::class),
                $app->make(UserRepositoryInterface::class),
                $app->make(GuardianRepositoryInterface::class)
            );
        });
    }
    

    public function boot(): void
    {
        Event::listen(BusLocationUpdateEvent::class, updatebuslocationListener::class);
    }
}
