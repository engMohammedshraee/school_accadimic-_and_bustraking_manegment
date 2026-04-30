<?php

namespace App\Services;

use Exception;
use Throwable;
use App\DTOs\StudentData;
use App\Models\Guardian;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use App\Notifications\StudentRegisterationNotification;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\RedirectResponse;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Contracts\GuardianRepositoryInterface;
use App\Repositories\Contracts\HomeLocationRepositoryInterface;
use App\Notifications\StudentRegisteredNotification;
use Error;
use MessageFormatter;

class StudentRegistrationService
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private StudentRepositoryInterface $studentRepository,
        private GuardianRepositoryInterface $guardianRepository,
        private HomeLocationRepositoryInterface $homeLocationRepository
    ) {}


    public function registerStudent($request)
    {
        DB::beginTransaction();

        try {
            // 1) إنشاء مستخدم الطالب


            $studentUser = $this->userRepository->create(
                $request
            );


            // 5) إنشاء سجل الطالب
            $studentdata = $request->merge([
                'user_id' => $studentUser->id,

            ]);
            $student = $this->studentRepository->create($studentdata);
        

            // 6) ربط ولي الأمر بالطالب
            // $student->guardians()->sync([
            //     $request->parents_ids

            // ], false);

            $student->guardians()->sync($request->parents_ids);
            $parent = Guardian::whereIn('id', $request->parents_ids)->first();

            // foreach ($parents as $parent) {
            //     // بفضل ShouldQueue، هذا السطر لن يؤخر استجابة السيرفر
            //     $parent->notify(new StudentRegisterationNotification($student));
            // }
            $parent->notify(new StudentRegisterationNotification($student));

            DB::commit();

            $request->session()->flash('flash.banner', 'تم تسجيل الطالب    بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ


            return redirect()
                ->route('students.index');
        } catch (Throwable $e) {
            // dd($e);

            DB::rollBack();

            $message = 'فشل في تسجيل الطالب.';

            if (config('app.debug')) {
                $message .= ' السبب: ' . $e->getMessage();
            }
            $request->session()->flash('flash.banner', 'فشل تسجيل الطالب    ');
            $request->session()->flash('flash.bannerStyle', 'يشىلثق'); // أو 'danger' في حالة الخطأ


            return redirect()
                ->back();
        }
    }
    public function updatestudent($request, $id)
    {
        $student = Student::where('id', $id)->first();

        DB::beginTransaction();
        try {
            // dd('mm');
            $user_data = $this->userRepository->update($request, $student->user_id);
            // dd($user_data);

            $student_data = $this->studentRepository->update($request, $id);
            // dd($user_data, $student_data);
            $student_data->guardians()->sync(
                $request->parent_ids,
                false
            );
            // dd($mm);


            DB::commit();
            $request->session()->flash('flash.banner', 'تم   تحديث البيانات بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ

            return redirect()->route('student.grade', $student->grade_id);
        } catch (Exception $e) {
            DB::rollBack();
            $message = $e->getMessage();
            $request->session()->flash('flash.banner', $message);
            $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ
            return redirect()->back();
        }
    }

    // private function createHomeLocation(StudentData $studentData): ?int
    // {
    //     if ($homeLocationData = $studentData->getHomeLocationData()) {
    //         $homeLocation = $this->homeLocationRepository->create($homeLocationData);
    //         return $homeLocation->id;
    //     }
    //     return null;
    // }

    private function attachAdditionalParents(array $parentIds, int $studentId): void
    {
        foreach ($parentIds as $parentId) {
            $guardian = $this->guardianRepository->findByUserId($parentId);

            if ($guardian) {
                $this->guardianRepository->createStudentRelation([
                    'guardian_id' => $guardian->id,
                    'student_id' => $studentId,
                    'relation' => 'guardian',
                ]);
            }
        }
    }

    private function createSuccessResponse($student, $studentUser, $parentUser): array
    {
        return [
            'success' => true,
            'message' => 'تم تسجيل الطالب وولي الأمر بنجاح',
            'data' => [
                'student' => [
                    'id' => $student->id,
                    'name' => $studentUser->name,
                    'email' => $studentUser->email,
                    'student_id' => $student->id,
                ],
                'parent' => [
                    'id' => $parentUser->id,
                    'name' => $parentUser->name,
                    'email' => $parentUser->email,
                ]
            ]
        ];
    }

    private function createErrorResponse(Exception $e): array
    {
        return [
            'success' => false,
            'message' => 'فشل في تسجيل الطالب',
            'error' => config('app.debug') ? $e->getMessage() : null
        ];
    }
}
