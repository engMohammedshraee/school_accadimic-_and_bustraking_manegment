<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\FeesInvoiceService;
use App\Http\Requests\FeesInvoice\storeFeesInvoiceRequest;
use App\Http\Requests\FeesInvoice\UpdateFeesInvoiceRequest;
use App\Models\Fee;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\Stage;
use App\Models\Student;

class FeesInvoiceController extends Controller
{
    protected $schoolid;
    public function __construct(
        private FeesInvoiceService $feesInvoiceService
    ) {
        $this->schoolid = Auth::user()->school_id ?? null;
    }

    /**
     * Display a listing of the fee invoices.
     */
    public function index()
    {
        
       
        return $this->feesInvoiceService->getAllInvoices();

       
    }

    /**
     * Show the form for creating a new fee invoice.
     */
    public function create(): \Inertia\Response
    {
        // $gradesResult = $this->feesInvoiceService->getAllGrades();
        $stages=Stage::where('school_id',$this->schoolid)->get();

        return Inertia::render('FeesInvoices/Create', [
            'stages' => $stages
        ]);
    }

    /**
     * Store a newly created fee invoice in storage.
     */
    public function store(storeFeesInvoiceRequest $request)
    {
       return $this->feesInvoiceService->storeInvoicesForStudents($request);

   }

    /**
     * Display the specified fee invoice.
     */
    public function show(string $id)
    {
        return $this->feesInvoiceService->createstudentfeesinvoice($id);
    }

    /**
     * Show the form for editing the specified fee invoice.
     */
    public function edit(int $id)
    {
        
        return $this->feesInvoiceService->editInvoice( $id);

        // if (!$invoiceResult['success']) {
        //     return redirect()->route('fees-invoices.index')->withErrors(['error' => $invoiceResult['message']]);
        // }

        // $gradesResult = $this->feesInvoiceService->getAllGrades();

        // return Inertia::render('FeesInvoices/Edit', [
        //     'invoice' => $invoiceResult['data'],
        //     'grades' => $gradesResult['success'] ? $gradesResult['data'] : []
        // ]);
    }

    /**
     * Update the specified fee invoice in storage.
     */
    public function update(UpdateFeesInvoiceRequest $request, $id)
    {
       

        return  $this->feesInvoiceService->updateInvoice($request,$id);

        if (!$result['success']) {
            return redirect()->back()->withErrors(['error' => $result['message']]);
        }

        return redirect()->route('fees-invoices.index')->with('success', $result['message']);
    }

    /**
     * Remove the specified fee invoice from storage.
     */
    public function destroy($id)
    {
        return $this->feesInvoiceService->deleteInvoice((int) $id);

        if (!$result['success']) {
            return redirect()->back()->withErrors(['error' => $result['message']]);
        }

        return redirect()->route('fees-invoices.index')->with('success', $result['message']);
    }

    /**
     * Get fees for a specific student (AJAX endpoint).
     */
    // public function getFeesForStudent(Request $request): JsonResponse
    // {
    //     $request->validate([
    //         'student_id' => 'required|integer|exists:students,id'
    //     ]);

    //     $result = $this->feesInvoiceService->getFeesForStudent($request->student_id);

    //     return response()->json($result);
    // }
}
