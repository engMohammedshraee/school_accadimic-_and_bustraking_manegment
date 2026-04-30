<?php

namespace App\Services;

use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Contracts\BusRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use App\Notifications\BusArrivalNotification;
use App\Notifications\ExamResultNotification;
use App\Notifications\GeneralAnnouncementNotification;

class NotificationService
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private StudentRepositoryInterface $studentRepository,
        private BusRepositoryInterface $busRepository
    ) {}

    public function notifyBusArrival(int $busId, int $stopId): void
    {
        $bus = $this->busRepository->findById($busId);
        $stop = $this->studentRepository->getStudentsByStop($stopId);

        if (!$bus || $stop->isEmpty()) {
            return;
        }

        $parentUsers = $stop->flatMap(function($student) {
            return $student->parents;
        })->unique('id');

        $notificationData = [
            'bus' => $bus->plate_number,
            'stop' => $stop->first()->homeStop->name,
            'estimated_arrival' => now()->addMinutes(5)->format('H:i')
        ];

        Notification::send($parentUsers, new BusArrivalNotification($notificationData));
    }

    // public function notifyExamResults(int $examId, int $studentId): void
    // {
    //     $student = $this->studentRepository->findById($studentId);
    //     // $exam = $this->studentRepository->getStudentExamResults($studentId, $examId);

    //     if (!$student || !$exam) {
    //         return;
    //     }

    //     $parents = $student->parents;

    //     $notificationData = [
    //         'student_name' => $student->user->name,
    //         'exam_name' => $exam['exam']->name,
    //         'average' => $exam['average'],
    //         'total_marks' => $exam['total_marks']
    //     ];

    //     Notification::send($parents, new ExamResultNotification($notificationData));
    // }

    public function notifySchoolAnnouncement(int $schoolId, string $message, string $type = 'general'): void
    {
        $users = $this->userRepository->getAllBySchool($schoolId);

        $notificationData = [
            'message' => $message,
            'type' => $type,
            'school' => $users->first()->school->name ?? 'المدرسة'
        ];

        // Notification::send($users, new GeneralAnnouncementNotification($notificationData));
    }

    public function notifyParentsAboutStudent(int $studentId, string $message, array $data = []): void
    {
        $student = $this->studentRepository->findById($studentId);

        if (!$student) {
            return;
        }

        $parents = $student->parents;

        $notificationData = array_merge([
            'student_name' => $student->user->name,
            'message' => $message
        ], $data);

        // Notification::send($parents, new GeneralAnnouncementNotification($notificationData));
    }

    public function notifyDriverAboutRoute(int $driverId, string $routeInfo, array $additionalData = []): void
    {
        $driver = $this->userRepository->findById($driverId);

        if (!$driver) {
            return;
        }

        $notificationData = array_merge([
            'route_info' => $routeInfo,
            'driver_name' => $driver->name,
            'timestamp' => now()->format('Y-m-d H:i:s')
        ], $additionalData);

        // $driver->notify(new GeneralAnnouncementNotification($notificationData));
    }

    public function getUnreadNotificationsCount(int $userId): int
    {
        $user = $this->userRepository->findById($userId);

        if (!$user) {
            return 0;
        }

        return $user->unreadNotifications()->count();
    }

    public function markNotificationsAsRead(int $userId, array $notificationIds = []): void
    {
        $user = $this->userRepository->findById($userId);

        if (!$user) {
            return;
        }

        if (empty($notificationIds)) {
            $user->unreadNotifications->markAsRead();
        } else {
            $user->unreadNotifications()->whereIn('id', $notificationIds)->update(['read_at' => now()]);
        }
    }
}
