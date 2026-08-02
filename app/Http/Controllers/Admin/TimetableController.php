<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Contracts\TimetableServiceInterface;
use App\Services\TimetableService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TimetableController extends Controller
{
    
    public function __construct( protected TimetableService $timetableService)
    {
    }
    
    public function index(Request $request)
    {
        $filters = $request->only(['grade_id', 'section_id', 'per_page']);
        $timetables = $this->timetableService->getAllTimetables($filters);
        $availableData = $this->timetableService->getAvailableData();
        $selectedTimetable = null;

        if (!empty($filters['grade_id']) && !empty($filters['section_id'])) {
            $selectedTimetable = $this->timetableService->getStudentTimetable(
                (int) $filters['grade_id'],
                (int) $filters['section_id']
            );
        }
        
        return Inertia::render('Admin/Timetables/Index', [
            'timetables' => $timetables,
            'filters' => $filters,
            'availableData' => $availableData,
            'selectedTimetable' => $selectedTimetable
        ]);
    }
    
    public function create()
    {
        $availableData = $this->timetableService->getAvailableData();
        
        return Inertia::render('Admin/Timetables/Create', [
            'availableData' => $availableData
        ]);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'grade_id' => 'required|exists:grades,id',
            'section_id' => 'required|exists:sections,id',
            'academic_year' => 'nullable|string',
            'is_active' => 'boolean'
        ]);
        
        $timetable = $this->timetableService->createTimetable($validated);
        
        return redirect()->route('admin.timetables.edit', $timetable->id)
            ->with('success', 'Timetable created successfully.');
    }
    
    public function edit($id)
    {
        $timetable = $this->timetableService->getTimetableById($id);
        $availableData = $this->timetableService->getAvailableData();
        
        // Organize slots by day for display
        $days = ['saturday', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday'];
        $slotsByDay = [];
        foreach ($days as $day) {
            $slotsByDay[$day] = $timetable->slots->filter(function ($slot) use ($day) {
                return $slot->day === $day;
            })->values();
        }
        
        return Inertia::render('Admin/Timetables/Edit', [
            'timetable' => $timetable,
            'slotsByDay' => $slotsByDay,
            'availableData' => $availableData,
            'days' => $days
        ]);
    }
    
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'academic_year' => 'nullable|string',
            'is_active' => 'boolean'
        ]);
        
        $this->timetableService->updateTimetable($id, $validated);
        
        return redirect()->back()->with('success', 'Timetable updated successfully.');
    }
    
    public function destroy($id)
    {
        $this->timetableService->deleteTimetable($id);
        
        return redirect()->route('admin.timetables.index')
            ->with('success', 'Timetable deleted successfully.');
    }
    
    public function storeSlot(Request $request, $timetableId)
    {
        $validated = $request->validate([
            'day' => 'required|in:saturday,sunday,monday,tuesday,wednesday,thursday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'order' => 'nullable|integer'
        ]);
        
        $slot = $this->timetableService->addSlot($timetableId, $validated);
        
        return redirect()->back()->with('success', 'Time slot added successfully.');
    }
    
    public function updateSlot(Request $request, $slotId)
    {
        $validated = $request->validate([
            'day' => 'required|in:saturday,sunday,monday,tuesday,wednesday,thursday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'order' => 'nullable|integer'
        ]);
        
        $this->timetableService->updateSlot($slotId, $validated);
        
        return redirect()->back()->with('success', 'Time slot updated successfully.');
    }
    
    public function destroySlot($slotId)
    {
        $this->timetableService->deleteSlot($slotId);
        
        return redirect()->back()->with('success', 'Time slot deleted successfully.');
    }
}