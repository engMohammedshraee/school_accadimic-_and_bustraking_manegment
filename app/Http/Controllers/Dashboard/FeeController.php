<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Fees\storeFeesRequest;
use App\Models\Fee;
use App\Repositories\Contracts\FeesRepositoryInterface;
use App\Services\FeesService;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(
        protected FeesService $fees
    ) {}
    public function index()
    {
        return  $this->fees->getAllFees();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return  $this->fees->createFee();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(storeFeesRequest $request)
    {
       return $this->fees->storeFee($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(Fee $fee)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Fee $fee)
    {
        dd($fee);
        return $this->fees->editFee($fee->id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Fee $fee)
    {
        return $this->fees->updateFee( $request,$fee->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fee $fee)
    {
        dd($fee);
    }
}
