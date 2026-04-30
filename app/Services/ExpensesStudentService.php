<?php

namespace App\Services;

use Inertia\Inertia;
use App\Repositories\Contracts\ExpensesStudentInterface;

class ExpensesStudentService
{

    public function __construct(
        protected ExpensesStudentInterface $expenses_student
    ) {}

    public function getallExpenses()
    {
        $expenses = $this->expenses_student->index();
        return inertia::render('Expenses/index', [
            'expenses' => $expenses
        ]);
    }
    public function createExpenses($student_id)
    {
        //this to creat expensesstudent with studen_id
        $student = $this->expenses_student->show($student_id);
        return inertia::render('Expenses/create', [
            'student' => $student
        ]);
    }
    public function storeExpenses($request)
    {
        $storemessage = $this->expenses_student->store($request);
        if ($storemessage['success']) {
            $request->session()->flash('flash.banner', 'تم انشاء سند الصرف بنجاح   ');
            $request->session()->flash('flash.bannerStyle', 'success');
            return redirect()->route('expenses.index');
        } else {
            $request->session()->flash('flash.banner', '   خطا في انشاء سند الصرف تاكد من البيانات  ');
            $request->session()->flash('flash.bannerStyle', 'danger');
            return redirect()->back();
        }
    }
    public function editExpenses($id)
    {
        $expense= $this->expenses_student->edit($id);
         return inertia::render('Expenses/edit', [
            'expenses' => $expense
        ]);
      
    }
    
    public function updatExpenses($request, $id)
    {
        $updatemessage= $this->expenses_student->update($request, $id);
        if ($updatemessage['success']) {
            $request->session()->flash('flash.banner', 'تم تعديل سند الصرف بنجاح   ');
            $request->session()->flash('flash.bannerStyle', 'success');
            return redirect()->route('expenses.index');
        } else {
            $request->session()->flash('flash.banner', '   خطا في تعديل سند الصرف تاكد من البيانات  ');
            $request->session()->flash('flash.bannerStyle', 'danger');
            return redirect()->back();
        }
    }

    public function destroyExpenses($id)
    {
        return $this->expenses_student->destroy($id);
    }
}
