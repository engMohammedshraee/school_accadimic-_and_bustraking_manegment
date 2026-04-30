<?php

namespace App\Repositories\Eloquent;

use App\Models\Student;
use App\Models\ProcessingFee;
use Illuminate\Support\Facades\DB;
use App\Models\StudentAccount;


use App\Repositories\Contracts\ProcessingFeeInterface;

class ProcessingFeeRepository implements ProcessingFeeInterface
{
    public function index()
    {
        $ProcessingFees = ProcessingFee::with('student.user')->get();
        return $ProcessingFees;
    }

    public function show($id)
    {
        $student = Student::with('user')->findorfail($id);
        $totaldebit = $student->studentAccounts()->sum('debit') - $student->studentAccounts()->sum('credit');
        return [
            'student' => $student,
            'totaldebit' => $totaldebit

        ];
    }

    

    public function store($request)
    {
        DB::beginTransaction();

        try {

            // حفظ البيانات في جدول معالجة الرسوم
            $ProcessingFee =  ProcessingFee::create([
                'date' => date('Y-m-d'),
                'student_id' => $request->student_id,
                'amount' => $request->amount,
                'description' => $request->description,
            ]);



            // حفظ البيانات في جدول حساب الطلاب
            $students_accounts = StudentAccount::create([
                'student_id' => $request->student_id,
                'stage_id' => $request->stage_id,
                'grade_id' => $request->grade_id,
                'debit' => 0.00,
                'credit' => $request->amount,
                'processing_fee_id' => $ProcessingFee->id,
                'description' => $request->description,
                'type' => 'processingfees'

            ]);


            DB::commit();
            return [
                'success' => true
            ];
        } catch (\Exception $e) {
            DB::rollback();
            return [
                'success' => false
            ];
        }
    }
public function edit($id)
    {
        $ProcessingFee = ProcessingFee::with('student.user')->findorfail($id);
        return $ProcessingFee;
    }
    public function update($request, $id)
    {
        DB::beginTransaction();

        try {
            // تعديل البيانات في جدول معالجة الرسوم
            $ProcessingFee = ProcessingFee::findorfail($id);;
            $ProcessingFee->update([
                'date' => date('Y-m-d'),
                // 'student_id' => $request->student_id,
                'amount' => $request->amount,
                'description' => $request->description,
            ]);

            // تعديل البيانات في جدول حساب الطلاب
            $students_accounts = StudentAccount::where('processing_fee_id', $id)->first();;
            $students_accounts->update([
                // 'student_id' => $request->student_id,
                // 'stage_id' => $request->stage_id,
                // 'grade_id' => $request->grade_id,
                'debit' => 0.00,
                'credit' => $request->amount,
                'processing_fee_id' => $ProcessingFee->id,
                'description' => $request->description,
                // 'type' => 'processingfees'

            ]);


            DB::commit();
            return [
                'success' => true
            ];
        } catch (\Exception $e) {
            DB::rollback();
           return [
                'success' => false
            ];
        }
    }

    public function destroy($request)
    {
        try {
            ProcessingFee::destroy($request->id);
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
