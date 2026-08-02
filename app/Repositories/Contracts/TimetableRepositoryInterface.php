<?php

namespace App\Repositories\Contracts;

interface TimetableRepositoryInterface
{
    public function getAllTimetables(array $filters = []);
    public function findTimetableById(int $id);
    public function findTimetableByGradeSection(int $gradeId, int $sectionId, ?string $academicYear = null);
    public function createTimetable(array $data);
    public function updateTimetable(int $id, array $data);
    public function deleteTimetable(int $id);
    public function getTimetableSlots(int $timetableId);
    public function createSlot(array $data);
    public function updateSlot(int $slotId, array $data);
    public function deleteSlot(int $slotId);
    public function checkTeacherAvailability(int $teacherId, string $day, string $startTime, string $endTime, ?int $excludeSlotId = null);
    public function checkSlotOverlap(int $timetableId, string $day, string $startTime, string $endTime, ?int $excludeSlotId = null);
}