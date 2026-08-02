<?php

namespace App\Repositories\Eloquent;

use App\Models\Timetable;
use App\Models\TimetableSlot;
use App\Repositories\Contracts\TimetableRepositoryInterface;
use Illuminate\Support\Facades\DB;

class TimetableRepository implements TimetableRepositoryInterface
{
    public function getAllTimetables(array $filters = [])
    {
        $query = Timetable::with(['grade', 'section']);
        
        if (isset($filters['grade_id'])) {
            $query->where('grade_id', $filters['grade_id']);
        }
        
        if (isset($filters['section_id'])) {
            $query->where('section_id', $filters['section_id']);
        }
        
        return $query->paginate($filters['per_page'] ?? 10);
    }
    
    public function findTimetableById(int $id)
    {
        return Timetable::with(['grade', 'section', 'slots.subject', 'slots.teacher'])
            ->findOrFail($id);
    }
    
    public function findTimetableByGradeSection(int $gradeId, int $sectionId, ?string $academicYear = null)
    {
        $query = Timetable::where('grade_id', $gradeId)
            ->where('section_id', $sectionId);
        
        if ($academicYear) {
            $query->where('academic_year', $academicYear);
        }
        
        return $query->with(['slots.subject', 'slots.teacher'])->first();
    }
    
    public function createTimetable(array $data)
    {
        return Timetable::create($data);
    }
    
    public function updateTimetable(int $id, array $data)
    {
        $timetable = Timetable::findOrFail($id);
        $timetable->update($data);
        return $timetable;
    }
    
    public function deleteTimetable(int $id)
    {
        $timetable = Timetable::findOrFail($id);
        return $timetable->delete();
    }
    
    public function getTimetableSlots(int $timetableId)
    {
        return TimetableSlot::with(['subject', 'teacher'])
            ->where('timetable_id', $timetableId)
            ->orderBy('day')
            ->orderBy('order')
            ->get();
    }
    
    public function createSlot(array $data)
    {
        return TimetableSlot::create($data);
    }
    
    public function updateSlot(int $slotId, array $data)
    {
        $slot = TimetableSlot::findOrFail($slotId);
        $slot->update($data);
        return $slot;
    }
    
    public function deleteSlot(int $slotId)
    {
        $slot = TimetableSlot::findOrFail($slotId);
        return $slot->delete();
    }
    
    public function checkTeacherAvailability(int $teacherId, string $day, string $startTime, string $endTime, ?int $excludeSlotId = null)
    {
        $query = TimetableSlot::where('teacher_id', $teacherId)
            ->where('day', $day)
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                  ->orWhereBetween('end_time', [$startTime, $endTime])
                  ->orWhere(function ($q) use ($startTime, $endTime) {
                      $q->where('start_time', '<=', $startTime)
                        ->where('end_time', '>=', $endTime);
                  });
            });
        
        if ($excludeSlotId) {
            $query->where('id', '!=', $excludeSlotId);
        }
        
        return $query->exists();
    }
    
    public function checkSlotOverlap(int $timetableId, string $day, string $startTime, string $endTime, ?int $excludeSlotId = null)
    {
        $query = TimetableSlot::where('timetable_id', $timetableId)
            ->where('day', $day)
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                  ->orWhereBetween('end_time', [$startTime, $endTime])
                  ->orWhere(function ($q) use ($startTime, $endTime) {
                      $q->where('start_time', '<=', $startTime)
                        ->where('end_time', '>=', $endTime);
                  });
            });
        
        if ($excludeSlotId) {
            $query->where('id', '!=', $excludeSlotId);
        }
        
        return $query->exists();
    }
}