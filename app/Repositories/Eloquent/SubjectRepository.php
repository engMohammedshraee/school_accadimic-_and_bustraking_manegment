<?php

namespace App\Repositories\Eloquent;

use App\DTOs\SubjectDTO;
use Inertia\Inertia;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\School;
use App\Models\SubjectAssignment;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;

use App\Repositories\Contracts\SubjectRepositoryInterface;
use Illuminate\Support\Collection;

class SubjectRepository implements SubjectRepositoryInterface
{
    public function index()
    {
        $subjects = Subject::with(['assignments.grade:id,name', 'assignments.section:id,name', 'assignments.teacher.user:id,name'])
     
        ->get();
        return $subjects;
    }

    public function create()
    {

        $school = School::with(['grades', 'teachers.user:id,name'])
            ->findOrFail(Auth::user()->school_id);
        return $school;
    }


    public function store($request)
    {

        try {
            $subjectInputs = $request->input('subjects', []);

            if (!is_array($subjectInputs) || empty($subjectInputs)) {
                $subjectInputs = [
                    [
                        'name' => $request->name,
                        'description' => $request->description,
                    ],
                ];

            }

            foreach ($subjectInputs as $subjectInput) {
                Subject::create([
                    'name' => $subjectInput['name'],
                    'school_id' => Auth::user()->id,
                    'description' => $subjectInput['description'] ?? null,
                ]);
            }

            return [
                'success' => true
            ];
        } catch (\Exception $e) {
            // dd($e->getMessage());
            return [
                'success' => false
            ];
        }
    }



    public function edit($id)
    {
        $subject = Subject::with([
            'grade:id,name',
            'section:id,name,grade_id',
            'teacher.user:id,name'
        ])
            ->findOrFail($id);

        // التحقق أن المادة تابعة لنفس المدرسة
        // if ($subject->section->school_id != Auth::user()->school_id) {
        //     abort(403, 'غير مصرح لك بتعديل هذه المادة');
        // }

        $school = School::with(['grades', 'teachers.user:id,name'])
            ->findOrFail(Auth::user()->school_id);

        return Inertia::render('Subjects/edit', [
            'subject' => $subject,
            'school' => $school,
            'currentSections' => $subject->section()->get(['id', 'name']) // إضافة الشعب الخاصة بالصف
        ]);
    }

    public function update($request,$id)
    {
        try {
            $subject =  Subject::findorfail($id);

            $subject->update($request->all());
              return [
                'success' => true
            ];
           
        } catch (\Exception $e) {
              return [
                'success' => false
            ];
            // return redirect()->back()->with(['error' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        try {
            Subject::destroy($id);
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

}
