<?php

namespace App\Services;

use App\Repositories\Contracts\FeeInvoicesRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;
use GrahamCampbell\ResultType\Success;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;

class FeesInvoiceService
{
    public function __construct(
        private FeeInvoicesRepositoryInterface $feeInvoicesRepository
    ) {}

    /**
     * Get all fee invoices with related data.
     */
    public function getAllInvoices()
    {
        $Fee_invoices = $this->feeInvoicesRepository->index();
        return inertia::render('FeesInvoices/index', [
            'Fee_invoices' => $Fee_invoices
        ]);
    }
    public function createstudentfeesinvoice(int $studentid)
    {
        $invoice = $this->feeInvoicesRepository->create($studentid);
        // dd($invoice);

        return inertia::render('FeesInvoices/Create', [
            'student' => $invoice['student'],
            'fees' => $invoice['fees'],
        ]);
    }
    public function storeInvoicesForStudents($request)
    {
        $creaeinvoice =  $this->feeInvoicesRepository->store($request);
        if ($creaeinvoice['success']) {
            $request->session()->flash('flash.banner', 'تم إنشاء فاتورة بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ


            return redirect()->route('Fees_Invoices.index');
        } else {
            $request->session()->flash('flash.banner', 'لم يتم إنشاء الفاتورة');
            $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ
            return redirect()->back();
        }
    }

    public function editInvoice(int $id)
    {
        $fee_invoices = $this->feeInvoicesRepository->edit($id);
        return inertia::render('FeesInvoices/edit', [
            'fee_invoice' => $fee_invoices['fee_invoices'],
            'fees' => $fee_invoices['fees']
        ]);
    }

    /**
     * Get a specific fee invoice by ID.
     */
    // public function getInvoiceById(int $id): array
    // {
    //     try {
    //         $invoice = $this->feeInvoicesRepository->index($id);
    //         if (!$invoice) {
    //             return [
    //                 'success' => false,
    //                 'message' => 'Invoice not found.'
    //             ];
    //         }
    //         return [
    //             'success' => true,
    //             'data' => $invoice,
    //             'message' => 'Invoice retrieved successfully.'
    //         ];
    //     } catch (Exception $e) {
    //         Log::error('Error retrieving invoice: ' . $e->getMessage());
    //         return [
    //             'success' => false,
    //             'message' => 'Failed to retrieve invoice.',
    //             'error' => $e->getMessage()
    //         ];
    //     }
    // }

    /**
     * Create multiple invoices for students.
     */
    // public function createInvoicesForStudents(array $fees, int $gradeId, int $stageId): array
    // {
    //     DB::beginTransaction();
    //     try {
    //         $this->feeInvoicesRepository->createInvoicesForStudents($fees, $gradeId, $stageId);
    //         DB::commit();
    //         return [
    //             'success' => true,
    //             'message' => 'Invoices created successfully.'
    //         ];
    //     } catch (Exception $e) {
    //         DB::rollback();
    //         Log::error('Error creating invoices: ' . $e->getMessage());
    //         return [
    //             'success' => false,
    //             'message' => 'Failed to create invoices.',
    //             'error' => $e->getMessage()
    //         ];
    //     }
    // }

    /**
     * Update a specific invoice.
     */


    public function updateInvoice($request, $id)
    {
        $updat = $this->feeInvoicesRepository->update($request, $id);
        if ($updat['success']) {
            $request->session()->flash('flash.banner', 'تم تعديل الفاتورة بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ
            return redirect()->route('Fees_Invoices.index');
        } else {
            $request->session()->flash('flash.banner', 'لم يتم تعديل الفاتورة');
            $request->session()->flash('flash.bannerStyle', 'danger'); // أو 'danger' في حالة الخطأ
            return redirect()->back();
        }
    }

    /**
     * Delete a specific invoice.
     */
    public function deleteInvoice(int $id)
    {
        try {
            $deleted = $this->feeInvoicesRepository->destroy($id);
            if ($deleted) {
                return redirect()->back();
               
            }
          
        } catch (Exception $e) {
                return redirect()->back();

           
        }
    }

    /**
     * Get fees available for a student.
     */
    // public function getFeesForStudent(int $studentId): array
    // {
    //     try {
    //         $fees = $this->feeInvoicesRepository->getFeesForStudent($studentId);
    //         return [
    //             'success' => true,
    //             'data' => $fees,
    //             'message' => 'Fees retrieved successfully.'
    //         ];
    //     } catch (Exception $e) {
    //         Log::error('Error retrieving fees for student: ' . $e->getMessage());
    //         return [
    //             'success' => false,
    //             'message' => 'Failed to retrieve fees.',
    //             'error' => $e->getMessage()
    //         ];
    //     }
    // }

    /**
 * Get all grades.
 */
    // public function getAllGrades(): array
    // {
    //     try {
    //         $grades = $this->feeInvoicesRepository->getGrades();
    //         return [
    //             'success' => true,
    //             'data' => $grades,
    //             'message' => 'Grades retrieved successfully.'
    //         ];
    //     } catch (Exception $e) {
    //         Log::error('Error retrieving grades: ' . $e->getMessage());
    //         return [
    //             'success' => false,
    //             'message' => 'Failed to retrieve grades.',
    //             'error' => $e->getMessage()
    //         ];
    //     }
    // }

}
