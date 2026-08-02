<?php
// app/Http/Controllers/MonthlyGradeController.php
 namespace App\Http\Controllers\marks;
use App\Http\Requests\marks\StoreMonthlyGradeRequest;
use App\Http\Requests\marks\UpdateMonthlyGradeRequest;
use App\Services\Contracts\MonthlyGradeServiceInterface;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Student;

class MonthlyGradeController extends Controller
{
    
    public function __construct(protected MonthlyGradeServiceInterface $gradeService)
    {
    }
    
    /**
     * عرض قائمة الدرجات الشهرية
     */
    public function index(Request $request)
    {
        // dd("m");
        $filters = $request->only([
            'student_id', 
            'subject_assignment_id', 
            'academic_year', 
            'term_id', 
            'month_number', 
            'status'
        ]);
        
        $grades = $this->gradeService->getAll($filters, 15);
        
        return Inertia::render('MonthlyGrades/Index', [
            'grades' => $grades,
            'filters' => $filters,
        ]);
    }
    
    /**
     * عرض نموذج إضافة درجة جديدة
     */
    public function create()
    {
        $students=Student::with('user')->find(11);
        // $students=Student::with('user')->where('id',11)->get();
        // dd($students);
        return Inertia::render('MonthlyGrades/Create', [
            'students' => $students, // ستجلب من service آخر
            'subjects' => [], // ستجلب من service آخر
        ]);
    }
    
    /**
     * حفظ درجة جديدة
     */
    public function store(StoreMonthlyGradeRequest $request): RedirectResponse
    {
        try {
            $this->gradeService->create($request->validated());
            
            return redirect()->route('monthly-grades.index')
                ->with('success', 'تم إضافة الدرجة بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * عرض تفاصيل درجة معينة
     */
    public function show(int $id)
    {
        try {
            $grade = $this->gradeService->findById($id);
            
            return Inertia::render('MonthlyGrades/Show', [
                'grade' => $grade,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('monthly-grades.index')
                ->with('error', 'الدرجة غير موجودة');
        }
    }
    
    /**
     * عرض نموذج تعديل درجة
     */
    public function edit(int $id)
    {
        try {
            $grade = $this->gradeService->findById($id);
            
            return Inertia::render('MonthlyGrades/Edit', [
                'grade' => $grade,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('monthly-grades.index')
                ->with('error', 'الدرجة غير موجودة');
        }
    }
    
    /**
     * تحديث درجة
     */
    public function update(int $id, UpdateMonthlyGradeRequest $request): RedirectResponse
    {
        try {
            $this->gradeService->update($id, $request->validated());
            
            return redirect()->route('monthly-grades.index')
                ->with('success', 'تم تحديث الدرجة بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * حذف درجة
     */
    public function destroy(int $id)
    {
        try {
            $this->gradeService->delete($id);
            
            return redirect()->route('monthly-grades.index')
                ->with('success', 'تم حذف الدرجة بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * إرسال الدرجة للموافقة
     */
    public function submitForApproval(int $id)
    {
        try {
            $this->gradeService->submitForApproval($id, Auth::user()->id);
            
            return back()->with('success', 'تم إرسال الدرجة للموافقة');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * الموافقة على الدرجة
     */
    public function approve(int $id, Request $request)
    {
        try {
            $this->gradeService->approveGrade($id, Auth::user()->id, $request->remarks);
            
            return back()->with('success', 'تم اعتماد الدرجة بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * رفض الدرجة
     */
    public function reject(int $id, Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'remarks' => ['required', 'string', 'min:10'],
            ]);
            
            $this->gradeService->rejectGrade($id, Auth::user()->id, $request->remarks);
            
            return back()->with('success', 'تم رفض الدرجة');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * الدرجات المنتظرة الموافقة
     */
    public function pendingApprovals(Request $request)
    {
        $teacherId = Auth::user()->teacher?->id;
        $schoolId = Auth::user()->school_id;
        
        $grades = $this->gradeService->getTeacherPendingApprovals($teacherId, $schoolId);
        
        return Inertia::render('MonthlyGrades/PendingApprovals', [
            'grades' => $grades,
        ]);
    }
}