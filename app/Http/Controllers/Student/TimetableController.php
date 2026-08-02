<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\Contracts\TimetableServiceInterface;
use App\Services\TimetableService;
use Inertia\Inertia;

class TimetableController extends Controller
{
    
    public function __construct( protected TimetableService $timetableService)
    {
    }
    
    public function index()
    {
        // For demo purposes, showing Grade 1, Section A
        // In real app, this would come from authenticated student
        $gradeId = request()->get('grade_id', 1);
        $sectionId = request()->get('section_id', 1);
        
        $timetableData = $this->timetableService->getStudentTimetable($gradeId, $sectionId);
        $availableData = $this->timetableService->getAvailableData();
        
        return Inertia::render('Students/Timetable/index', [
            'timetableData' => $timetableData,
            'selectedGrade' => $gradeId,
            'selectedSection' => $sectionId,
            'availableData' => $availableData
        ]);
    }
}