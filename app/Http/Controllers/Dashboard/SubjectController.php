<?php

namespace App\Http\Controllers\Dashboard;

use Inertia\Inertia;
use Inertia\Response;
use App\Models\subject;
use App\DTOs\subjectDTO;
use App\Services\SubjectService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\UpdatesubjectRequest;
use Illuminate\Http\Request;

use App\Http\Requests\StoreSubjectRequest;
use App\Http\Requests\SubjectAssigment;
use App\Repositories\Contracts\SubjectRepositoryInterface;
use App\Services\SubjectService as ServicesSubjectService;

class subjectController extends Controller
{
    public function __construct(
        protected SubjectService $subject,
        protected SubjectRepositoryInterface $subjectinterface
    ) {}

    public function index()
    {
        return $this->subject->getallsubjects();
    }
    public function getsubjectBySectionid($sectionid){
        return $this->subject->getsubjectsBysection($sectionid);
    }


    public function create()
    {
        return $this->subject->createsubject();
    }


    public function store(StoreSubjectRequest $request)
    {
        return $this->subject->storesubject($request);
    }
    public function insertsubjecttosection()
    {
        return $this->subject->insertsubjecttosection();
    }
    public function subjectassigment(SubjectAssigment $request)
    {
        return $this->subject->subjectAssignments($request);
    }


    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        return $this->subjectinterface->edit($id);
    }

    public function update(UpdatesubjectRequest $request,$id)
    {
        return $this->subject->updatesubject($request,$id);
    }

    public function destroy($id)
    {
        return $this->subject->destroysubject($id);
    }
}
