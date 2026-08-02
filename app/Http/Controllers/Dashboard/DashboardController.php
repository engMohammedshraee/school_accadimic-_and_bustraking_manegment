<?php

namespace App\Http\Controllers\Dashboard;

use inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Contracts\BusRepositoryInterface;
use App\Repositories\Contracts\SchoolRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Contracts\GuardianRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function __construct(
        private SchoolRepositoryInterface $schoolrepositry,
        // private StudentRepositoryInterface $studentrepositry,
        // private GuardianRepositoryInterface $parentrepositry,
        // private BusRepositoryInterface $busrepositry
    ) {}

    public function dashboard( Request $request){
        
   
        
        // $users=User::Select('id')->get();
        $schoolid=Auth::user()->school_id;

        $school =$this->schoolrepositry->getSchoolStats($schoolid);

        // $students=$this->studentrepositry->findBySchool($schoolid);
        // $parents=$this->parentrepositry->findBySchool($schoolid);
        // $buses=$this->busrepositry->getAllBySchool($schoolid);
         // 'students'=>$students,
            // 'parents'=>$parents,
            // 'buses'=>$buses,
        // $teache=School::find(1);
        // $mm=$teache->teachers()->count();
        return inertia::render('Dashboard',[
           
            'school'=>$school
        ]);


    }

}
