<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\MonthlyMarks\StoreMonthlyMarksRequest;
use App\Models\MonthlyMark;
use App\Models\School;
use App\Models\Stage;
use App\Models\Student;
use App\Models\Subject;
use App\Services\MonthlyMarksService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class MonthlyMarksController extends Controller
{

    public function __construct(
        protected MonthlyMarksService $monthly_marks
    ) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->monthly_marks->getallmontlymarks();
    }
    public function studentmonthlymarks(Request $request,$id)
    {
        // dd($request);

        
        // $studentmonthlymarks = Student::with([
        //     'user',
        //     'section',
        //     'grade',
        //     'monthlymarks' => function ($query){
        //         $query->where('section_id', $query->section_id)
        //             ->where('grade_id', $query->grade_id)
        //             ->where('stage_id', $query->stage_id)
        //             ->where('academic_year', $query->academic_year)
        //             ->where('month_number', $query->month_number)
        //             ->with('subject.teacher.user');
        //     }
        // ])->findOrFail($id);
        // dd($studentmonthlymarks);
        return $this->monthly_marks->studentmonthlymarks($request,$id);
       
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
    public function store(StoreMonthlyMarksRequest $request)
    {
        // dd($request);
        return $this->monthly_marks->storemonthlymarks($request);
    }

    /**
     * Display the specified resource.
     */
    public function show($section_id)
    {
        // dd($subject_id);
        //this return to create page with subject
        return $this->monthly_marks->teachermarksinpts($section_id);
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
