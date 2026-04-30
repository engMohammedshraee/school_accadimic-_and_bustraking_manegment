<?php

namespace App\Repositories\Eloquent;

use App\Models\Fee;
use App\Models\Grade;
use App\Models\Student;
use Inertia\Inertia;
use App\Models\Fee_invoice;
use App\Models\StudentAccount;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Contracts\FeeInvoicesRepositoryInterface;

class FeeInvoicesRepository implements FeeInvoicesRepositoryInterface
{
    public function index()
    {
        $Fee_invoices = Fee_invoice::with(['student.user', 'stage', 'grade'])
        ->whereHas('stage', function ($query) {
                $query->where('school_id', Auth::user()->school_id);
            })
        ->get();
        return $Fee_invoices;
    }

    public function create($studentid)
    {
        $student = Student::with(['user', 'grade', 'stage'])->findOrFail($studentid);
        $fees = Fee::where('grade_id', $student->grade_id)->get();
        $invices['student'] = $student;
        $invices['fees'] = $fees;
        return $invices;
    }

    public function store($request)
    {
        $validated = $request->validated();
        // $List_Fees = $request->List_Fees;

        DB::beginTransaction();

        try {

            //  $createdInvoices = [];

            foreach ($validated['fees'] as $feeData) {
                $invoice = Fee_invoice::create([
                    'invoice_date' => $validated['invoice_date'],
                    'fee_id' => $feeData['fee_id'],
                    'amount' => $feeData['amount'],
                    'student_id' => $validated['student_id'],
                    'stage_id' => $validated['stage_id'],
                    'grade_id' => $validated['grade_id'],
                    'description' => $feeData['description'] ?? null,
                ]);

                $StudentAccount = StudentAccount::create([
                    'student_id' => $validated['student_id'],
                    'stage_id' => $validated['stage_id'],
                    'grade_id' => $validated['grade_id'],
                    'fees_invoice_id' => $invoice->id,
                    'type' => 'invoice',
                    'debit' => $invoice['amount'],
                    'credit' => 0.00,
                    'description' => $invoice['description'] ?? null,
                ]);
            }




            DB::commit();
            return [
                'success' => true,
            ];


            // return redirect()->route('Fees_Invoices.index');
        } catch (\Exception $e) {
            DB::rollback();
            return [
                'success' => false,
            ];
        }
    }

    public function edit($id)
    {
        $fee_invoices = Fee_invoice::with(['student.user', 'stage', 'grade'])->findorfail($id);
        $fees = Fee::all();
        $data['fee_invoices'] = $fee_invoices;
        $data['fees'] = $fees;
        return $data;
    }


    public function update($request, $id)
    {
        DB::beginTransaction();
        try {
            // تعديل البيانات في جدول فواتير الرسوم الدراسية
            $Fee_invoice = Fee_invoice::findorfail($id);
            $Fee_invoice->update([
                'fee_id' => $request->fee_id,
                'amount' => $request->amount,
                'description' => $request->description,
                'invoice_date' => $request->invoice_date,
            ]);


            // تعديل البيانات في جدول حسابات الطلاب
            $StudentAccount = StudentAccount::where('fees_invoice_id', $id)->first();

            $StudentAccount->update([
                'debit' => $request->amount,
                'fees_invoice_id' => $id,
                'fee_id' => $request->fee_id,
                'description' => $request->description ?? null,
            ]);

            DB::commit();
            return [
                'success' => true,
            ];
        } catch (\Exception $e) {
            DB::rollback();
            return [
                'success' => true,
            ];
        }
    }

    public function destroy($id)
    {
        try {
            Fee_invoice::destroy($id);
            return [
                'success' => true
            ];
        } catch (\Exception $e) {
            return [
                'success' => false
            ];
        }
    }
}
