<?php

namespace App\Repositories\Eloquent;

use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StudentRepository implements StudentRepositoryInterface
{
    public function create(array $data): Student
    {

        return Student::create($data);
    }

    public function update($request, $id)
    {
        $student = Student::find($id);
        $student->update([
            "stage_id" => $request->stage_id,
            "grade_id" => $request->grade_id,
            "section_id" => $request->section_id,
            "year_admitted" => $request->year_admitted,
            "password"=>Hash::make($request->password),
            "bus_id" => $request->bus_number
        ]);
        return $student;
    }

    public function delete(Student $student): bool
    {
        return $student->delete();
    }

    public function findById(int $id): ?Student
    {
        return Student::with([
            'user:id,name,email,phone,gender,birthdate,photo,blood_id,country,state,city,address',
            'grade:id,name',
            'section:id,name',
            'bus:id,bus_number',
            'guardians.user:id,name,email,phone,photo'
        ])->find($id);
    }

    public function findByUserId(int $userId): ?Student
    {
        return Student::where('user_id', $userId)->first();
    }

    // public function findBySchool(int $schoolId): Collection
    // {
    //     return Student::where('school_id', $schoolId)
    //         ->with([
    //             'user:id,name,email,phone,gender,address,photo',
    //             'grade:id,name',
    //             'section:id,name',
    //             'bus:id,plate_number',
    //             'guardians.user:id,phone'
    //         ])
    //         ->orderBy('created_at', 'desc')
    //         ->get();
    // }

    public function getStudentsByBus(int $busId): Collection
    {
        return Student::where('bus_id', $busId)
            ->with(['user:id,name', 'grade:id,name'])
            ->get();
    }
    // this use to get student by any field in table student recive id and
    public function getStudents(string $name, int $value): Collection
    {

        return Student::query()
            ->where('students.' . $name, $value)
            // ->where('students.grade_id', $gradeId)
            // ->orwhere('students.section_id', $gradeId)
            ->join('sections', 'students.section_id', '=', 'sections.id')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->with([
                'user:id,name,email,phone,gender,address,photo',
                'grade:id,name',
                'section:id,name',
                'bus:id,bus_number,plate_number',
                'guardians.user:id,phone'
            ])
            ->orderBy('sections.name', 'asc')
            ->orderBy('users.name', 'asc')
            ->select('students.*')  // لمنع تضارب الأعمدة
            ->get();
    }
    public function getallstudents(array $filters){
       return Student::filter($filters)  ->with([
                'user:id,name,email,phone,gender,address,photo',
                'grade:id,name',
                'section:id,name',
                'bus:id,bus_number,plate_number',
                'guardians.user:id,phone'
            ])->get();
    }

    // public function getStudentsBySection(int $sectionId): Collection
    // {
    //     return Student::where('section_id', $sectionId)
    //         ->with(['user:id,name,email', 'grade:id,name'])
    //         ->get();
    // }
    //if user is student take take id from Auth and if user is parent or school send id with route
    public function getStudentMonthlyDegrees($student_id)
    {
        if ($student_id != null) {
            $student = Student::with(['user', 'section', 'stage', 'grade', 'monthlyGrades.assignment.subject'])
                ->where('id', $student_id)
                ->first();
                // dd($student);
        } else {
            $student = Student::with(['user', 'section', 'stage', 'grade', 'monthlyGrades.assignment.subject'])
                ->where('user_id', Auth::user()->id)
                ->first();
        }


        return $student;
    }
}
