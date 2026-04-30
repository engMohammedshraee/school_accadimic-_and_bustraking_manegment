<?php 
namespace App\Repositories\Contracts;
interface MonthlyMarksinterface{
     public function index();

    public function show($id);

    public function store($request);
    public function studentmonthlymarks($request,$id);

    public function update($request,$id);

    public function destroy($id);
}