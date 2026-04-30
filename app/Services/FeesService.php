<?php

namespace App\Services;

use App\Repositories\Contracts\FeesRepositoryInterface;
use Inertia\Inertia;

class FeesService
{
    public function __construct(
        protected FeesRepositoryInterface $feesRepository
    ) {}
    public function getAllFees()
    {
        $fees = $this->feesRepository->index();
        return inertia::render('Fees/index', [
            'fees' => $fees
        ]);
    }
    public function createFee()
    {
        $stages = $this->feesRepository->create();
        return inertia::render('Fees/create', [
            'stages' => $stages
        ]);
    }
    public function storeFee($request)
    {
        $data = $request->validated();
        try {
            $fees = $this->feesRepository->store($data);
            $request->session()->flash('flash.banner', 'تم إنشاء الباص بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); // أو 'danger' في حالة الخطأ

            return redirect()->route('fees.index');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function editFee($id)
    {
        $editfee = $this->feesRepository->edit($id);
        return inertia::render('Fees/edit', [
            'editfee' => $editfee
        ]);
    }
    public function updateFee($request, $id)
    {
        $updatedfee = $this->feesRepository->update($request, $id);
        return redirect()->route('fees.index');
    }
    public function destroyFee($id)
    {
        $this->feesRepository->destroy($id);
        return redirect()->route('fees.index');
    }
}
