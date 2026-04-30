<?php
namespace App\Repositories\Contracts;
interface ExpensesStudentInterface
{
    public function index();
    public function create();
    public function show($id);
    public function store($request);
    public function edit($id);
    public function update($request,$id);
    public function destroy($id);

}