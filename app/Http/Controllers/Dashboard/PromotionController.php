<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Services\PromtionStudentService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Contracts\SectionRepositoryInterface;
use App\Repositories\Contracts\StudentPromotionRepositoryInterface;

class PromotionController extends Controller
{
    public function __construct(
        private PromtionStudentService $student_promotion,
         
    )
    {

    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->student_promotion->index();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return $this->student_promotion->create();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        return $this->student_promotion->store($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( int $id)
    {
        return $this->student_promotion->destroy($id);
    }
    //   public function getsections($grade_id)
    // {
    //     return $this->sectionRepository->getsectionsBygrade($grade_id);
    // }
    // public function getgrades($stage_id)
    // {
    //     return $this->grades->getgradesBystage($stage_id,Auth::user()->school_id);
    // }
    public function rollbackAll()
    {
        return $this->student_promotion->rollbackAll();
    }

    public function RollbackstudentPromtion($student_id){

    }
}
