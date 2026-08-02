<?php
// app/Http/Controllers/TermResultController.php

namespace App\Http\Controllers\marks;

use App\Services\Contracts\TermResultServiceInterface;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class TermResultController extends Controller
{
    protected TermResultServiceInterface $resultService;
    
    public function __construct(TermResultServiceInterface $resultService)
    {
        $this->resultService = $resultService;
    }
    
    /**
     * عرض قائمة النتائج النهائية
     */
    public function index(Request $request): Response
    {
        $filters = $request->only([
            'student_id', 
            'subject_assignment_id', 
            'academic_year', 
            'term_id', 
            'status', 
            'is_approved'
        ]);
        
        $results = $this->resultService->getAll($filters, 15);
        
        return Inertia::render('TermResults/Index', [
            'results' => $results,
            'filters' => $filters,
        ]);
    }
    
    /**
     * عرض تفاصيل نتيجة
     */
    public function show(int $id)
    {
        try {
            $result = $this->resultService->findById($id);
            
            return Inertia::render('TermResults/Show', [
                'result' => $result,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('term-results.index')
                ->with('error', 'النتيجة غير موجودة');
        }
    }
    
    /**
     * توليد نتيجة لطالب واحد
     */
    public function generate(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'student_id' => ['required', 'exists:students,id'],
                'subject_assignment_id' => ['required', 'exists:subject_assignments,id'],
                'academic_year' => ['required', 'string'],
                'term_id' => ['required', 'integer', 'in:1,2'],
            ]);
            
            $this->resultService->generateTermResult(
                $request->student_id,
                $request->subject_assignment_id,
                $request->academic_year,
                $request->term_id
            );
            
            return back()->with('success', 'تم توليد النتيجة بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * توليد النتائج لجميع الطلاب
     */
    public function generateAll(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'subject_assignment_id' => ['required', 'exists:subject_assignments,id'],
                'academic_year' => ['required', 'string'],
                'term_id' => ['required', 'integer', 'in:1,2'],
            ]);
            
            $this->resultService->generateAllTermResults(
                $request->subject_assignment_id,
                $request->academic_year,
                $request->term_id
            );
            
            return back()->with('success', 'تم توليد النتائج لجميع الطلاب بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * الموافقة على النتيجة
     */
    public function approve(int $id): RedirectResponse
    {
        try {
            $this->resultService->approveTermResult($id, Auth::user()->id);
            
            return back()->with('success', 'تم اعتماد النتيجة بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * عرض بطاقة تقارير الطالب
     */
    public function reportCard(Request $request)
    {
        try {
            $request->validate([
                'student_id' => ['required', 'exists:students,id'],
                'academic_year' => ['required', 'string'],
                'term_id' => ['required', 'integer', 'in:1,2'],
            ]);
            
            $reportCard = $this->resultService->getStudentReportCard(
                $request->student_id,
                $request->academic_year,
                $request->term_id
            );
            
            return Inertia::render('TermResults/ReportCard', [
                'reportCard' => $reportCard,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('term-results.index')
                ->with('error', $e->getMessage());
        }
    }
    
    /**
     * عرض أداء الفصل
     */
    public function classPerformance(Request $request)
    {
        try {
            $request->validate([
                'subject_assignment_id' => ['required', 'exists:subject_assignments,id'],
                'academic_year' => ['required', 'string'],
                'term_id' => ['required', 'integer', 'in:1,2'],
            ]);
            
            $performance = $this->resultService->getClassPerformance(
                $request->subject_assignment_id,
                $request->academic_year,
                $request->term_id
            );
            
            $rankings = $this->resultService->generateRankings(
                $request->subject_assignment_id,
                $request->academic_year,
                $request->term_id
            );
            
            return Inertia::render('TermResults/ClassPerformance', [
                'performance' => $performance,
                'rankings' => $rankings,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('term-results.index')
                ->with('error', $e->getMessage());
        }
    }
}