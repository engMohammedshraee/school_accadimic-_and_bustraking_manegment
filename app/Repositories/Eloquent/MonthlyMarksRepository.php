<?php

namespace App\Repositories\Eloquent;

use App\Models\MonthlyGrade;
use App\Models\MonthlyMark;
use App\Models\School;
use App\Models\Stage;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SubjectAssignment;
use App\Repositories\Contracts\MonthlyMarksinterface;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class MonthlyMarksRepository implements MonthlyMarksinterface
{
    public function index( array $filter)
    {
        $monthlymarks=MonthlyGrade::with(['student.user:id,name','assignment.subject:id,name','assignment.section:id,name','assignment.grade:id,name'])
        ->filter($filter)->where('school_id',Auth::user()->school_id)->paginate(15);
    return $monthlymarks;
    }
    public function show($id)
    {

        $subject = SubjectAssignment::with([

            'section',
            'subject'
        ])
            ->where('section_id', $id)
            ->first();
        // dd($subject->section->students);
        $students = $subject->section->students->map(fn($student) => [
            'id'   => $student->id,
            'name' => $student->user->name,
            'stage_id' => $student->stage_id
        ]);
        $data['subject'] = $subject;
        $data['students'] = $students;
        return $data;
    }
    public function store1($request)
    {
        try {
            foreach ($request->grades as $student_id => $grade) {

                MonthlyMark::create([
                    'student_id' => $grade['student_id'],
                    'stage_id' => $grade['stage_id'],
                    'grade_id' => $request->grade_id,
                    'section_id' => $request->section_id,
                    'subject_id' => $grade['subject_id'],
                    'month_number' => $request->month_number,
                    'month_name' => 'سبتمبر',
                    'academic_year' => 2026,
                    'written' => $grade['written'],
                    'oral' => $grade['oral'],
                    'homework' => $grade['homework'],
                    'attendance' => $grade['attendance'],
                    'total' => $grade['total'],
                    'term' => $request->term,
                    'teacher_id' => 2,


                ]);
            }
            return [
                'success' => true
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    public function store($request)
    {
        try {
            foreach ($request->grades as $student_id => $grade) {
     
                MonthlyGrade::create([
                    'student_id' => $grade['student_id'],
                    'school_id' => 1,
                    'subject_assignment_id' => $request->subject_assignment_id,
                    'month_number' => $request->month_number,
                    'academic_year' => $request->academic_year,
                    'term_id' => $request->term,
                    'written' => $grade['written'],
                    'oral' => $grade['oral'],
                    'homework' => $grade['homework'],
                    'attendance' => $grade['attendance'],
                    'total' => $grade['total'],

                ]);

             
            }
            return [
                'success' => true
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    public function update($request, $id)
    {
        throw new \Exception('Not implemented');
    }
    public function destroy($id)
    {
        throw new \Exception('Not implemented');
    }
    public function studentmonthlymarks($request, $id)
    {

        $studentmonthlymarks = Student::with([
            'user',
            'section',
            'grade',
            'monthlymarks' => function ($query) use ($request) {
                $query->where('section_id', $request->section_id)
                    ->where('grade_id', $request->grade_id)
                    ->where('stage_id', $request->stage_id)
                    ->where('academic_year', $request->academic_year)
                    ->where('month_number', $request->month_number)
                    ->with('subject');
            }
        ])->findOrFail($id);
        return $studentmonthlymarks;
    }
}
