<?php 
namespace App\Repositories\Contracts;
interface ParentInterface{
    public function index();
    public function create();
    public function store($request);
    public function update($request,$id);
    public function destroy($id);
    public function edit($id);
    public function chelderns($parent_id);

}