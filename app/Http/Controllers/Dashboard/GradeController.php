<?php

namespace App\Http\Controllers\Dashboard;

use inertia\Inertia;
use App\Models\Stage;
use App\DTOs\GradeDTO;
use Illuminate\Http\Request;
use App\Services\GradeService;
use App\Http\Requests\GradeRequest;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    public function __construct(
        protected GradeService $gradeService
    ) {}

    /**
     * تخزين فصل جديد (أو ربط فصل موجود بالمدرسة).
     */
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->gradeService->getAllBySchool();
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $schoolid = Auth::user()->school_id;
        $stages = Stage::where('school_id', '=', $schoolid)->get();

        return inertia::render('Grades/create', [
            'stages' => $stages
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(GradeRequest $request)
    {
        
        // حفظ وربط جميع الصفوف
        return  $this->gradeService->createOrAttachToSchoolMany($request);
   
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
    public function destroy(string $id)
    {
        //
    }
}
