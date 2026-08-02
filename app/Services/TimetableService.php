<?php

namespace App\Services;

use App\Repositories\Contracts\TimetableRepositoryInterface;
use App\Services\Contracts\TimetableServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TimetableService
{
    
    public function __construct(protected TimetableRepositoryInterface $timetableRepository)
    {
    }
    
    public function getAllTimetables(array $filters = [])
    {
        return $this->timetableRepository->getAllTimetables($filters);
    }
    
    public function getTimetableById(int $id)
    {
        return $this->timetableRepository->findTimetableById($id);
    }
    
    public function createTimetable(array $data)
    {
        // Check if timetable already exists
        $existing = $this->timetableRepository->findTimetableByGradeSection(
            $data['grade_id'],
            $data['section_id'],
            $data['academic_year'] ?? null
        );
        
        if ($existing) {
            throw ValidationException::withMessages([
                'timetable' => 'A timetable already exists for this grade and section.'
            ]);
        }
        
        return DB::transaction(function () use ($data) {
            return $this->timetableRepository->createTimetable($data);
        });
    }
    
    public function updateTimetable(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            return $this->timetableRepository->updateTimetable($id, $data);
        });
    }
    
    public function deleteTimetable(int $id)
    {
        return DB::transaction(function () use ($id) {
            return $this->timetableRepository->deleteTimetable($id);
        });
    }
    
    public function addSlot(int $timetableId, array $slotData)
    {
        // Validate time range
        if ($slotData['start_time'] >= $slotData['end_time']) {
            throw ValidationException::withMessages([
                'time' => 'Start time must be before end time.'
            ]);
        }
        
        // Check for overlapping slots in same timetable
        $hasOverlap = $this->timetableRepository->checkSlotOverlap(
            $timetableId,
            $slotData['day'],
            $slotData['start_time'],
            $slotData['end_time']
        );
        
        if ($hasOverlap) {
            throw ValidationException::withMessages([
                'overlap' => 'This time slot overlaps with an existing slot.'
            ]);
        }
        
        // Check teacher availability
        $teacherUnavailable = $this->timetableRepository->checkTeacherAvailability(
            $slotData['teacher_id'],
            $slotData['day'],
            $slotData['start_time'],
            $slotData['end_time']
        );
        
        if ($teacherUnavailable) {
            throw ValidationException::withMessages([
                'teacher' => 'This teacher is already assigned to another class at this time.'
            ]);
        }
        
        return DB::transaction(function () use ($timetableId, $slotData) {
            $slotData['timetable_id'] = $timetableId;
            return $this->timetableRepository->createSlot($slotData);
        });
    }
    
    public function updateSlot(int $slotId, array $slotData)
    {
        $slot = $this->timetableRepository->updateSlot($slotId, $slotData);
        
        // Validate time range
        if ($slotData['start_time'] >= $slotData['end_time']) {
            throw ValidationException::withMessages([
                'time' => 'Start time must be before end time.'
            ]);
        }
        
        // Check for overlapping slots
        $hasOverlap = $this->timetableRepository->checkSlotOverlap(
            $slot->timetable_id,
            $slotData['day'],
            $slotData['start_time'],
            $slotData['end_time'],
            $slotId
        );
        
        if ($hasOverlap) {
            throw ValidationException::withMessages([
                'overlap' => 'This time slot overlaps with an existing slot.'
            ]);
        }
        
        // Check teacher availability
        $teacherUnavailable = $this->timetableRepository->checkTeacherAvailability(
            $slotData['teacher_id'],
            $slotData['day'],
            $slotData['start_time'],
            $slotData['end_time'],
            $slotId
        );
        
        if ($teacherUnavailable) {
            throw ValidationException::withMessages([
                'teacher' => 'This teacher is already assigned to another class at this time.'
            ]);
        }
        
        return $slot;
    }
    
    public function deleteSlot(int $slotId)
    {
        return DB::transaction(function () use ($slotId) {
            return $this->timetableRepository->deleteSlot($slotId);
        });
    }
    
    public function getStudentTimetable(int $gradeId, int $sectionId)
    {
        $timetable = $this->timetableRepository->findTimetableByGradeSection($gradeId, $sectionId);
        
        if (!$timetable) {
            return null;
        }
        
        $slots = $timetable->slots;
        $days = ['saturday', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday'];
        
        // Organize slots by day
        $organizedSlots = [];
        foreach ($days as $day) {
            $organizedSlots[$day] = $slots->filter(function ($slot) use ($day) {
                return $slot->day === $day;
            })->values();
        }
        
        return [
            'timetable' => $timetable,
            'slots' => $organizedSlots,
            'days' => $days
        ];
    }
    
    public function getAvailableData()
    {
        return [
            'grades' => \App\Models\Grade::with('sections')->get(),
            'subjects' => \App\Models\Subject::all(),
            'teachers' => \App\Models\Teacher::all(),
            'days' => [
                'saturday' => 'Saturday',
                'sunday' => 'Sunday',
                'monday' => 'Monday',
                'tuesday' => 'Tuesday',
                'wednesday' => 'Wednesday',
                'thursday' => 'Thursday'
            ]
        ];
    }
}