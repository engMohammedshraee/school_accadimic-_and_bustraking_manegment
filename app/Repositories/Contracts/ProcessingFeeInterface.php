<?php
namespace App\Repositories\Contracts;
interface ProcessingFeeInterface
{
   public function index();

    public function show($id);

    public function edit($id);

    public function store($request);

    public function update($request,$id);

    public function destroy($request);
}