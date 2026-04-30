<?php

namespace App\Repositories\Contracts;

use App\DTOs\SubjectDTO;
use App\Models\Subject;
use Illuminate\Support\Collection;

interface SubjectRepositoryInterface
{
    public function index();

    public function create();

    public function store($request);

    public function edit($id);

    public function update($request,$id);

    public function destroy($request);
}
