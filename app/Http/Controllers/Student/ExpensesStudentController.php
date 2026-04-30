<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Expenses\storeExpensesRequest;
use App\Http\Requests\Expenses\updateExpensesRequest;
use App\Services\ExpensesStudentService;
use Illuminate\Http\Request;

class ExpensesStudentController extends Controller
{

    public function __construct(
        protected ExpensesStudentService $expenses_student
    ) {
    }
    public function index()
    {
        return $this->expenses_student->getallExpenses();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(storeExpensesRequest $request)
    {
        return $this->expenses_student->storeExpenses($request);
    }

    /**
     * Display the specified resource.
     */
    public function show($student_id) {
        //we use show to create becuse we need student_id to send  it
        return $this->expenses_student->createExpenses($student_id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
        return $this->expenses_student->editExpenses($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateExpensesRequest $request,  $id)
    {
        return $this->expenses_student->updatExpenses($request, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return $this->expenses_student->destroyExpenses($id);
    }
}
