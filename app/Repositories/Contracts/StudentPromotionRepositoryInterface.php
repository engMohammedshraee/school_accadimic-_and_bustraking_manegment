<?php


namespace App\Repositories\Contracts;


interface StudentPromotionRepositoryInterface
{
    public function index();

    public function store($request);

    public function create();

    public function destroy($id);
    public function rollbackAll();

}
