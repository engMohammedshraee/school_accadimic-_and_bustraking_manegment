<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Receipts\StoreReceiptStudentRequest;
use App\Http\Requests\Receipts\updateReciptRequest;
use Illuminate\Http\Request;
use App\Services\ReciptStudentService;
use Inertia\Inertia;

class ReciptStudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(
        private ReciptStudentService $receiptStudentService
    ) {}
    public function index()
    {

        return $this->receiptStudentService->getAllRecipts();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReceiptStudentRequest $request)
    {
        return $this->receiptStudentService->storeReciptfees($request);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return $this->receiptStudentService->createReciptfees($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return $this->receiptStudentService->editReciptfees($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateReciptRequest $request, $id)
    {
        // dd($request->all());
        return $this->receiptStudentService->updateReciptfees($request, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
