<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProcessingFees\storeProcessingfeesRequest;
use App\Http\Requests\ProcessingFees\updateProcessingfeesRequest;
use App\Services\ProcessingFeeService;
use Illuminate\Http\Request;

class ProcessingFeeController extends Controller
{

   public function __construct(
    protected ProcessingFeeService $processingfees
   )
   {
   }
    
    public function index()
    {
        return $this->processingfees->getallprocessingfees();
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
    public function store(storeProcessingfeesRequest $request)
    {
       
        return $this->processingfees->storeprocessingfees($request);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return $this->processingfees->createprocessingfees($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
       return $this->processingfees->editprocessingfees($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateProcessingfeesRequest $request, $id)
    {
       return $this->processingfees->updateprocessingfees($request,$id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
