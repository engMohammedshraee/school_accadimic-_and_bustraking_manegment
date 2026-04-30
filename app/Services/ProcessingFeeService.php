<?php

namespace App\Services;

use App\Repositories\Contracts\ProcessingFeeInterface;
use Inertia\Inertia;

class ProcessingFeeService
{

    public function __construct(
        protected ProcessingFeeInterface $processingfees
    ) {}


    public function getallprocessingfees()
    {
        $processingfees = $this->processingfees->index();
        return inertia::render('ProccessingFees/index',[
            'processingfees'=>$processingfees
        ]);
    }
    public function createprocessingfees($id)
    {
        $processingfees = $this->processingfees->show($id);
        //this will return srudent and totaldebit
        return inertia::render('ProccessingFees/create',[
            'processingfees'=>$processingfees
        ]);
    }
    public function storeprocessingfees($request)
    {
        $processingfee= $this->processingfees->store($request);
        if($processingfee['success']){
             $request->session()->flash('flash.banner', 'تم استبعاد الرسوم بنجاح');
            $request->session()->flash('flash.bannerStyle', 'success'); 
            return redirect()->route('processing_fees.index');
        }else{
             $request->session()->flash('flash.banner', 'خطا في استبعاد الرسوم   ');
            $request->session()->flash('flash.bannerStyle', 'danger');
            return redirect()->back();
        }

    }
    public function editprocessingfees($id){
        $processingfee= $this->processingfees->edit($id);
         return inertia::render('ProccessingFees/edit',[
            'processingFee'=>$processingfee
        ]);
    }
    public function updateprocessingfees($request,$id){
        $updated= $this->processingfees->update($request,$id);
        if($updated['success']){
             
           $request->session()->flash('flash.banner', 'تم تعديل الرسوم المستبعدة بنجاح   ');
            $request->session()->flash('flash.bannerStyle', 'success'); 
            return redirect()->route('processing_fees.index'); 
        }else{
            $request->session()->flash('flash.banner', 'تم تعديل الرسوم المستبعدة بنجاح لم  ');
            $request->session()->flash('flash.bannerStyle', 'success'); 
            return redirect()->back(); 
        }


    }
}
