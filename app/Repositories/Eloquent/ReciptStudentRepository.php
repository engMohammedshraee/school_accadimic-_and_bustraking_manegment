<?php

namespace App\Repositories\Eloquent;

use App\Models\FundAccount;
use Illuminate\Support\Facades\DB;
use App\Repositories\Contracts\ReciptStudentInterface;
use App\Models\ReceiptStudent;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentAccount;
use Illuminate\Support\Facades\Auth;

class ReciptStudentRepository implements ReciptStudentInterface
{
    public function index()
    {
        $reciptstudent = School::with(['receiptStudents.student.user'])
            ->where('id', Auth::user()->school_id)
            ->get();
        return $reciptstudent;
    }

    public function show($id)
    {
        $student = Student::with('user')->findOrFail($id);
        return $student;
    }

    public function edit($id)
    {
        $reciptstudent = ReceiptStudent::with('student.user')->findOrFail($id);
        return $reciptstudent;
    }

    public function store($request)
    {
        DB::beginTransaction();
        try {
            $reciptstudent = ReceiptStudent::create([
                'date' => $request->date,
                'student_id' => $request->student_id,
                'debit' => $request->debit,
                'description' => $request->description,
            ]);
            $fun_account = FundAccount::create([
                'receipt_id' => $reciptstudent->id,
                'debit' => $request->debit,
                'credit' => 0,
                'description' => $request->description,
            ]);


            $student_account = StudentAccount::create([
                'student_id' => $request->student_id,
                'stage_id' => 1,
                'grade_id' => 37,
                'type' => 'receipt',
                'debit' => 0,
                'receipt_student_id' => $reciptstudent->id,
                'credit' => $request->debit,
                'description' => $request->description ?? null,



            ]);



            DB::commit();
            return [
                'success' => true
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => true
            ];
        }
    }

    public function update($request,$id) {
        DB::beginTransaction();
        try {
            $reciptstudent = ReceiptStudent::findOrFail($id);
            $reciptstudent->update([
                'date' => $request->date,
                'student_id' => $request->student_id,
                'debit' => $request->debit,
                'description' => $request->description,
            ]);

            $fun_account = FundAccount::where('receipt_id', $id)->first();
            $fun_account->update([
                'debit' => $request->debit,
                'credit' => 0,
                'description' => $request->description,
            ]);

            $student_account = StudentAccount::where('receipt_student_id', $id)->first();
            $student_account->update([
                'debit' => 0,
                'credit' => $request->debit,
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

    public function destroy($id) {

    // try{

    // }catch(){


    // }

    }
}
