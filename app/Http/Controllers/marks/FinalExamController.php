<?php

namespace App\Http\Controllers\marks;
use App\Http\Controllers\Controller;

// app/Http/Controllers/FinalExamController.php


use App\Http\Requests\marks\StoreFinalExamRequest;
use App\Http\Requests\marks\UpdateFinalExamRequest;
use App\Services\Contracts\FinalExamServiceInterface;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinalExamController extends Controller
{
    protected FinalExamServiceInterface $examService;
    
    public function __construct(FinalExamServiceInterface $examService)
    {
        $this->examService = $examService;
    }
    
    /**
     * عرض قائمة الامتحانات النهائية
     */
    public function index(Request $request): Response
    {
        $filters = $request->only([
            'student_id', 
            'subject_assignment_id', 
            'academic_year', 
            'term_id', 
            'status'
        ]);
        
        $exams = $this->examService->getAll($filters, 15);
        
        return Inertia::render('FinalExams/Index', [
            'exams' => $exams,
            'filters' => $filters,
        ]);
    }
    
    /**
     * عرض نموذج إضافة امتحان جديد
     */
    public function create(): Response
    {
        return Inertia::render('FinalExams/Create', [
            'students' => [],
            'subjects' => [],
        ]);
    }
    
    /**
     * حفظ امتحان جديد
     */
    public function store(StoreFinalExamRequest $request): RedirectResponse
    {
        try {
            $this->examService->create($request->validated());
            
            return redirect()->route('final-exams.index')
                ->with('success', 'تم إضافة الامتحان بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * عرض تفاصيل امتحان
     */
    public function show(int $id)
    {
        try {
            $exam = $this->examService->findById($id);
            
            return Inertia::render('FinalExams/Show', [
                'exam' => $exam,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('final-exams.index')
                ->with('error', 'الامتحان غير موجود');
        }
    }
    
    /**
     * عرض نموذج تعديل امتحان
     */
    public function edit(int $id)
    {
        try {
            $exam = $this->examService->findById($id);
            
            return Inertia::render('FinalExams/Edit', [
                'exam' => $exam,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('final-exams.index')
                ->with('error', 'الامتحان غير موجود');
        }
    }
    
    /**
     * تحديث امتحان
     */
    public function update(int $id, UpdateFinalExamRequest $request): RedirectResponse
    {
        try {
            $this->examService->update($id, $request->validated());
            
            return redirect()->route('final-exams.index')
                ->with('success', 'تم تحديث الامتحان بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * حذف امتحان
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->examService->delete($id);
            
            return redirect()->route('final-exams.index')
                ->with('success', 'تم حذف الامتحان بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * إدخال درجات امتحانات جماعية
     */
    public function bulkCreate(Request $request): Response
    {
        return Inertia::render('FinalExams/BulkCreate', [
            'subject_assignment_id' => $request->subject_assignment_id,
            'students' => [],
        ]);
    }
    
    /**
     * حفظ درجات امتحانات جماعية
     */
    public function bulkStore(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'exams' => ['required', 'array'],
                'exams.*.student_id' => ['required', 'exists:students,id'],
                'exams.*.subject_assignment_id' => ['required', 'exists:subject_assignments,id'],
                'exams.*.academic_year' => ['required', 'string'],
                'exams.*.term_id' => ['required', 'integer', 'in:1,2'],
                'exams.*.score' => ['required', 'numeric', 'min:0', 'max:30'],
            ]);
            
            $this->examService->bulkUpsert($request->exams);
            
            return redirect()->route('final-exams.index')
                ->with('success', 'تم إضافة الامتحانات بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * إرسال الامتحان للموافقة
     */
    public function submitForApproval(int $id): RedirectResponse
    {
        try {
            $this->examService->submitForApproval($id, Auth::user()->id);
            
            return back()->with('success', 'تم إرسال الامتحان للموافقة');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * الموافقة على الامتحان
     */
    public function approve(int $id, Request $request): RedirectResponse
    {
        try {
            $this->examService->approveExam($id, Auth::user()->id, $request->remarks);
            
            return back()->with('success', 'تم اعتماد الامتحان بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * رفض الامتحان
     */
    public function reject(int $id, Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'remarks' => ['required', 'string', 'min:10'],
            ]);
            
            $this->examService->rejectExam($id, Auth::user()->id, $request->remarks);
            
            return back()->with('success', 'تم رفض الامتحان');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
