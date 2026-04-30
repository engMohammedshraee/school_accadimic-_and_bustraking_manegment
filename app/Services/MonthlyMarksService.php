<?php

namespace App\Services;

use App\Repositories\Contracts\MonthlyMarksinterface;
use Inertia\Inertia;

class MonthlyMarksService
{

    public function __construct(
        protected MonthlyMarksinterface $monthlymarks
    ) {}
    public function getallmontlymarks()
    {
        $data = $this->monthlymarks->index();
        return Inertia::render('MonthlyMarks/index', [
            'stages' => $data['stages'],
            'schoolmonthlymarks' => $data['schoolmontlymarks']
        ]);
    }
    public function studentmonthlymarks($request,$id)
    {
        $studentmonthlymarks = $this->monthlymarks->studentmonthlymarks($request,$id);
        return Inertia::render('Students/MontlyMarks/studentmonthlymarks', [
            'studentmonthlymarks' => $studentmonthlymarks

        ]);
    }
    public function teachermarksinpts($id)
    {
        $data = $this->monthlymarks->show($id);
// dd($data['subject']);
        return Inertia::render('MonthlyMarks/create1', [
            'subject' => [
                'id'         => $data['subject']->subject->id,
                'name'       => $data['subject']->subject->name,
                'teacher_id' => $data['subject']->teacher_id,
                'grade_id'   => $data['subject']->grade_id,
                'section_id' => $data['subject']->section_id,
                'section_name' => $data['subject']->section->name,
                'grade_name' => $data['subject']->grade->name,

            ],

            'students' => $data['students']
        ]);
    }
    public function storemonthlymarks($request)
    {
        // dd($request);
        $message = $this->monthlymarks->store($request);
        if ($message['success']) {
            $request->session()->flash('flash.banner', 'تم إنشاء  الدرجات بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ

            return redirect()->route('monthlymarks.index');
        } else {
            $request->session()->flash('flash.banner', $message['message']);
            $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ
            return redirect()->back();

            //    dd($message['message']);
        }
    }
}
