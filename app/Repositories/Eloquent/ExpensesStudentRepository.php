<?php

namespace App\Repositories\Eloquent;

use App\Models\ExpensesStudent;
use Illuminate\Support\Facades\DB;

use App\Models\Student;
use App\Models\StudentAccount;
use App\Models\FundAccount;


use App\Repositories\Contracts\ExpensesStudentInterface;

class ExpensesStudentRepository implements ExpensesStudentInterface
{

    public function index()
    {
        $expenses = ExpensesStudent::with('student.user')->get();
        return $expenses;
    }
    public function create()
    {
        throw new \Exception('Not implemented');
    }
    public function show($id)
    {
        $student = Student::findorfail($id);
        return $student;
    }
    public function store($request)
    {
        DB::beginTransaction();
        try {
            
            $expenses_student = ExpensesStudent::create([
                'date' => $request->date,
                'student_id' => $request->student_id,
                'amount' => $request->amount,
                'description' => $request->description

            ]);


            $fun_account = FundAccount::create([
                'expenses_id' => $expenses_student->id,
                'debit' => 0.00,
                'credit' => $request->amount,
                'description' => $request->description,
            ]);



            $student_account = StudentAccount::create([
                'student_id' => $request->student_id,
                'stage_id' => $request->stage_id,
                'grade_id' => $request->grade_id,
                'type' => 'expenses',
                'debit' => $request->amount,
                'expenses_student_id' => $expenses_student->id,
                'credit' => 0.00,
                'description' => $request->description ?? null,

            ]);

            DB::commit();
            return [
                'success' => true
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false
            ];
        }
    }
    public function edit($id)
    {
        $expenses = ExpensesStudent::with('student.user')->findorfail($id);
        return $expenses;
    }
    public function update($request, $id)
    {
        DB::beginTransaction();
        try {
            $expenses_student = ExpensesStudent::where('id', $id)->get();
            $expenses_student->update([
                'date' => date('Y-m-d'),
                'amount' => $request->amount,
                'description' => $request->description

            ]);

            $fun_account = FundAccount::where('expenses_id', $id)->get();
            $fun_account->update([
                'debit' => 0.00,
                'credit' => $request->amount,
                'description' => $request->description,
            ]);


            $student_account = StudentAccount::where('expenses_student_id', $id)->get();
            $student_account->update([
                'debit' => $request->amount,
                'credit' => 0.00,
                'description' => $request->description ?? null,
            ]);



            DB::commit();
            return [
                'success' => true
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false
            ];
        }
    }
    public function destroy($id)
    {
        throw new \Exception('Not implemented');
    }
}
