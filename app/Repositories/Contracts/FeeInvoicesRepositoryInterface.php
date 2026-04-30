<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use App\Models\Fee_invoice;

interface FeeInvoicesRepositoryInterface
{
    public function index();
    public function create($studentid);
    public function edit($id);
    public function store($request);
    public function update($request, $id);
    public function destroy($request);
    // public function createInvoicesForStudents(array $fees, int $gradeId, int $stageId): void;
    // public function updateInvoice(int $id, array $data): bool;
    // public function getFeesForStudent(int $studentId): Collection;
    // public function getGrades(): Collection;
}
