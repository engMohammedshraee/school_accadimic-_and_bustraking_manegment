<?php

namespace App\Services;

use App\DTOs\SubjectDTO;
use App\Models\School;
use App\Models\Subject;
use App\Models\SubjectAssignment;
use App\Repositories\Contracts\SubjectRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class SubjectService
{
    public function __construct(
        private readonly SubjectRepositoryInterface $subjects,

    ) {}
    //
    public function getallsubjects()
    {
        
        $subjects = $this->subjects->index();
        return Inertia::render('Subjects/Index', [
            'subjects' => $subjects
        ]);
    }
    // public function getsubjectsBysection($section_id){
    //     $subjectsSection= SubjectAssignment::with([
    //         'subject:id,name',
    //         'teacher.user:id,name',
    //         'section:id,name',
    //         'grade:id,name'])
    //     ->where('section_id',$section_id)
    //     ->get();
    //     return Inertia::render('Sections/sectionsubject',[
    //         'subjectsSection'=>$subjectsSection
    //     ]);
    // }
    public function getsubjectsBysection($section_id){
    $subjectsSection = SubjectAssignment::with([
        'subject:id,name',  // تصحيح: nsme -> name
        'teacher.user:id,name',
        'section:id,name',
        'grade:id,name'
    ])
    ->where('section_id', $section_id)
    ->get()
    ->map(function($assignment) {
        return [
            'id' => $assignment->id,
            'name' => $assignment->subject->name ?? 'غير محدد',
            'description' => $assignment->subject->description ?? '',
            'grade' => $assignment->grade ? [
                'id' => $assignment->grade->id,
                'name' => $assignment->grade->name
            ] : null,
            'section' => $assignment->section ? [
                'id' => $assignment->section->id,
                'name' => $assignment->section->name
            ] : null,
            'teacher' => $assignment->teacher ? [
                'id' => $assignment->teacher->id,
                'user' => $assignment->teacher->user ? [
                    'id' => $assignment->teacher->user->id,
                    'name' => $assignment->teacher->user->name
                ] : null
            ] : null,
            'weekly_hours' => $assignment->periods_per_week,
            'status' => $assignment->status,
            'created_at' => $assignment->created_at,
        ];
    });
    
    return Inertia::render('Sections/sectionsubject', [
        'subjectsSection' => $subjectsSection
    ]);
}
    public function createsubject()
    {
        $school = $this->subjects->create();
        return Inertia::render('Subjects/create', [
            'school' => $school // إرسال المدرسة ككائن واحد، وليس مجموعة
        ]);
    }
    public function storesubject($request)
    {
        // dd($request->all());
        $storemessage = $this->subjects->store($request);
        if ($storemessage['success']) {
            $request->session()->flash('flash.banner', 'تم إنشاء المادة بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ

            return redirect()->route('subjects.index');
        } else {
            $request->session()->flash('flash.banner', 'حدث خطا اثناء الانشاء تاكد من جميع البيانتا   ');
            $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ

            return redirect()->back();
        }
    }
    public function editsubject($subjectid)
    {
        $data = $this->subjects->edit($subjectid);
        return Inertia::render('Subjects/edit', [
            'data' => $data
        ]);
    }


    public function updatesubject($request, $id)
    {
        $storemessage = $this->subjects->update($request, $id);
        if ($storemessage['success']) {
            $request->session()->flash('flash.banner', 'تم تعديل المادة بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ

            return redirect()->route('subjects.index');
        } else {
            $request->session()->flash('flash.banner', 'حدث خطا اثناء التعديل تاكد من جميع البيانتا   ');
            $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ

            return redirect()->back();
        }
    }
    public function destroysubject($id)
    {
        return $this->subjects->destroy($id);
    }



    public function create(SubjectDTO $dto): Subject
    {
        return $this->subjects->create($dto);
    }

    public function update(Subject $subject, SubjectDTO $dto): Subject
    {
        return $this->subjects->update($subject, $dto);
    }

    public function subjectAssignments($request)
    {

            
        try {

            foreach ($request->subjectAssignments as $assignment) {
                    SubjectAssignment::create([
                        'subject_id' => $assignment['subject_id'],
                        'grade_id' => $assignment['grade_id'],
                        'section_id' => $assignment['section_id'],
                        'teacher_id' => $assignment['teacher_id'],
                        'periods_per_week' => $assignment['weekly_hours'],
                        'status' => 'active'
                    ]);
            }
            return redirect()->route('sections.index');
            return ['success' => true];
        } catch (\Exception $e) {
            dd($e->getMessage());
            return ['success' => false];
        }
    }

    public function insertsubjecttosection()
    {
        // dd("welcom mm");


        try {
            $school = $this->subjects->create();
        // dd("welcom mm");

            $subjects = Subject::get();
            return Inertia::render('Subjects/subjectAssigment', [
                'school' => $school, // إرسال المدرسة ككائن واحد، وليس مجموعة
                'subjects' => $subjects
            ]);
        } catch (\Exception $e) {
            // dd($e->getMessage());
            return [
                'success' => false
            ];
        }
    }
}
