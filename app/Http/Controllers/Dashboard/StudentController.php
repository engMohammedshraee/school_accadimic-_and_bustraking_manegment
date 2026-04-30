<?php

namespace App\Http\Controllers\Dashboard;

use inertia\Inertia;
use App\Models\Grade;
use App\Models\Guardian;
use App\DTOs\StudentData;
use App\Models\BloodGroup;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\UpdateStudentRequest;
use Illuminate\Support\Facades\Auth;
// use App\Http\Requests\StudentStoreRequest;
use Symfony\Component\Intl\Countries;
// use Illuminate\Support\Facades\Request;
use App\Http\Requests\Student\StudentRequest;
use App\Services\StudentManagementService;
use App\Http\Requests\StudentStoreRequest1;
use App\Models\Bus;
use App\Models\School;
use App\Models\Stage;
use App\Models\Student;
use App\Models\Subject;
use App\Repositories\Contracts\SectionRepositoryInterface;
use App\Services\StudentRegistrationService;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Services\GradeService;
use App\Traits\FilesTrait;
use Illuminate\Http\Request as HttpRequest;

class StudentController extends Controller
{
    use FilesTrait;

    public $schoolid;
    public function __construct(
        private StudentRegistrationService $registrationService,
        private StudentManagementService $managementService,
        private StudentRepositoryInterface $studentRepositry,
        private GradeService $grades,
        private SectionRepositoryInterface $sectionRepositry,

    ) {
        $this->schoolid = Auth::user()->school_id ?? null;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        return $this->managementService->getStudentsBySchool($this->schoolid);
    }
    public function getStudentsByGrade($gradeid)
    {
        return $this->managementService->getStudentsByGrade($gradeid, Auth::user()->school_id);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $stages = Stage::where('school_id', $this->schoolid)->get();
        
        // $school=School::with('parents.user')->findOrFail($this->schoolid);

        // $parents=$school->parents;
        $parents = Guardian::where('school_id', $this->schoolid)
            ->select('id', 'user_id') // Get the Guardian ID and the link to the user
            ->with('user:id,name')    // Get the User ID (required for linking) and the Name
            ->get();
        return inertia::render('Students/Create', [
            'stages' => $stages,
            'countries' => Countries::getNames("ar"),
            'parents' => $parents,
            'bloods' => BloodGroup::all(),
            'status' => session('status')

        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StudentRequest $request)
    {
        // dd($request->all());

        return $this->registrationService->registerStudent($request);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::with([
            'user.bloodGroup',
            'stage',
            'section',
            'grade',
            'bus',
            'guardians.user',
        ])->findOrFail($id);

        return inertia::render('Students/show', [
            'student' => $student,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $student = $this->studentRepositry->findById((int) $id);
        $ids = $student->guardians->pluck('id')->toArray();
        // dd($ids);

        if (!$student || $student->school_id !== $this->schoolid) {
            abort(404);
        }

        $stages = Stage::where('school_id', $this->schoolid)->get();
        $parents = Guardian::where('school_id', $this->schoolid)
            ->select('id', 'user_id')
            ->with('user:id,name')
            ->get();
        $buses = Bus::where('school_id', $this->schoolid)
            ->with('driver')
            ->get();
        // dd($buses);

        return inertia::render('Students/edit', [
            'student' => $student,
            'stages' => $stages,
            'countries' => Countries::getNames('ar'),
            'parents' => $parents,
            'bloods' => BloodGroup::all(),
            'status' => session('status'),
            'buses' => $buses
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StudentRequest $request, $id)
    {
        return $this->registrationService->updateStudent($request, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $student = Student::findorFail($id);
        $student->delete();
        return redirect()->back();

    }
   

    public function getgradesections($grade_id)
    {
        return $this->sectionRepositry->getsectionsBygrade($grade_id);
    }
    public function getstagegrades($stage_id)
    {
        return $this->grades->getgradesBystage($stage_id, $this->schoolid);
    }
    public function getsectionSubjects($section_id)
    {
        // dd($section_id);
        $subjects = Subject::where('section_id', $section_id)->get();
        return $subjects;
    }
}
