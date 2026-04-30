<?php

namespace App\Repositories\Contracts;

interface AttendanceInterface
{
    public function index();

    public function show($id);

    public function store($request);

    public function update($request);

    public function destroy($id);
}