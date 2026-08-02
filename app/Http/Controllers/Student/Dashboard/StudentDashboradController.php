<?php

namespace App\Http\Controllers\Student\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Services\StudentManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class StudentDashboradController extends Controller
{
    public function __construct(
        protected StudentManagementService $student
    )
    {
   
    }
    public function dashboard(){
        $id=null;
        //we make id =null becuse user is student and will take his id in repository from Auth
        return $this->student->getStudentMonthlyDegrees($id);
        $student=Student::with(['user','section','stage','grade','monthlymarks.subject'])   
         ->where('user_id',$id??Auth::user()->id)
         ->orWhere('id', $id)->first();
        // dd($student);
        return Inertia::render('Students/Dashboard/dashboard',[
            'student'=>$student
        ]);
    }
    public function showmonthlydegrees(int $student_id){
        return $this->student->getStudentMonthlyDegrees($student_id);
    }
}
