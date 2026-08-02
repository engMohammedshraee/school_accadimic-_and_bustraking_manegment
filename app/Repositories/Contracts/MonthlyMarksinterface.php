<?php 
namespace App\Repositories\Contracts;
interface MonthlyMarksinterface{
     public function index(array $filter);

    public function show(int $id);

    public function store($request);
    public function studentmonthlymarks($request,$id);

    public function update($request,$id);

    public function destroy($id);
}