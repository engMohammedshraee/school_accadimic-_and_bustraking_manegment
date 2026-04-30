<?php

namespace App\Services;

use Inertia\Inertia;

use App\Repositories\Contracts\ReciptStudentInterface;

class ReciptStudentService
{

    public function __construct(
        private ReciptStudentInterface $receptfees
    ) {}
    public function getAllRecipts()
    {
        $recipts = $this->receptfees->index();

        return inertia::render('ReciptStudents/index', [
            'recipts' => $recipts
        ]);
    }

    public function createReciptfees($studentid)
    {

        $student = $this->receptfees->show($studentid);

        return inertia::render('ReciptStudents/create', [
            'student' => $student
        ]);
    }

    public function storeReciptfees($request)
    {

        $receptfees = $this->receptfees->store($request);
        if ($receptfees['success']) {
            $request->session()->flash('success', 'تم اضافة سند القبض بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ


            return redirect()->route('receipt_fees.index');
        } else {
            $request->session()->flash('success', ' لم يتم انشاء السند');
            $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ

            return redirect()->back();
        }
    }
    public function editReciptfees($id) {
        $reciptstudent = $this->receptfees->edit($id);
        return inertia::render('ReciptStudents/edit', [
            'reciptstudent' => $reciptstudent
        ]);
    }
    public function updateReciptfees($request,$id) {
        $receptfees = $this->receptfees->update($request,$id);
        if ($receptfees['success']) {
            $request->session()->flash('success', 'تم تعديل سند القبض بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); 
            return redirect()->route('receipt_fees.index');
        } else {
            $request->session()->flash('success', ' لم يتم تعديل السند');
            $request->session()->flash('flash.bannerStyle', 'danger'); 
            return redirect()->back();
        }
    }
    public function destroyReciptfees($id) {
        
    }
    
}
