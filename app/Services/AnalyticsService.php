<?php

namespace App\Services;

use App\Repositories\Contracts\SchoolRepositoryInterface;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Contracts\BusRepositoryInterface;
use App\Repositories\Contracts\ExamRepositoryInterface;
use Carbon\Carbon;

class AnalyticsService
{
    public function __construct(
        private SchoolRepositoryInterface $schoolRepository,
        private StudentRepositoryInterface $studentRepository,
        private BusRepositoryInterface $busRepository,
        private ExamRepositoryInterface $examRepository
    ) {}

    public function getSchoolDashboardStats(int $schoolId): array
    {
        $basicStats = $this->schoolRepository->getSchoolStats($schoolId);

        return array_merge($basicStats, [
            'attendance_rate' => $this->calculateAttendanceRate($schoolId),
            'transport_utilization' => $this->calculateTransportUtilization($schoolId),
            'academic_performance' => $this->getAcademicPerformance($schoolId),
            'recent_activity' => $this->getRecentActivity($schoolId)
        ]);
    }

    public function getTransportAnalytics(int $schoolId): array
    {
        $buses = $this->busRepository->getAllBySchool($schoolId);

        $analytics = [
            'total_buses' => $buses->count(),
            'active_buses' => $buses->where('status', 'active')->count(),
            'total_capacity' => $buses->sum('capacity'),
            'utilized_capacity' => $buses->sum(function($bus) {
                return $bus->students->count();
            }),
            'utilization_rate' => 0,
            'bus_breakdown' => []
        ];

        if ($analytics['total_capacity'] > 0) {
            $analytics['utilization_rate'] = round(
                ($analytics['utilized_capacity'] / $analytics['total_capacity']) * 100, 2
            );
        }

        foreach ($buses as $bus) {
            $analytics['bus_breakdown'][] = [
                'bus_id' => $bus->id,
                'plate_number' => $bus->plate_number,
                'capacity' => $bus->capacity,
                'utilized' => $bus->students->count(),
                'utilization_rate' => round(($bus->students->count() / $bus->capacity) * 100, 2),
                'status' => $bus->status
            ];
        }

        return $analytics;
    }

    public function getAcademicAnalytics(int $schoolId, string $period = 'monthly'): array
    {
        $exams = $this->examRepository->getAllBySchool($schoolId);

        $analytics = [
            'total_exams' => $exams->count(),
            'average_scores' => [],
            'top_performers' => [],
            'subject_performance' => []
        ];

        // تحليل الأداء حسب الفصول
        $terms = [1, 2, 3];
        foreach ($terms as $term) {
            $termExams = $exams->where('term', $term);
            if ($termExams->isNotEmpty()) {
                $analytics['average_scores']["term_{$term}"] = $this->calculateTermAverage($termExams);
            }
        }

        return $analytics;
    }

    public function generateMonthlyReport(int $schoolId, int $year, int $month): array
    {
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        return [
            'period' => "{$year}-{$month}",
            'summary' => $this->getSchoolDashboardStats($schoolId),
            'transport' => $this->getTransportAnalytics($schoolId),
            'academics' => $this->getAcademicAnalytics($schoolId),
            'financial' => $this->getFinancialSummary($schoolId, $startDate, $endDate),
            'recommendations' => $this->generateRecommendations($schoolId)
        ];
    }

    private function calculateAttendanceRate(int $schoolId): float
    {
        // تنفيذ حساب نسبة الحضور
        return 95.5; // دمية
    }

    private function calculateTransportUtilization(int $schoolId): float
    {
        $buses = $this->busRepository->getAllBySchool($schoolId);
        $totalCapacity = $buses->sum('capacity');
        $utilizedCapacity = $buses->sum(function($bus) {
            return $bus->students->count();
        });

        return $totalCapacity > 0 ? round(($utilizedCapacity / $totalCapacity) * 100, 2) : 0;
    }

    private function getAcademicPerformance(int $schoolId): array
    {
        // تنفيذ تحليل الأداء الأكاديمي
        return ['average' => 85.2, 'trend' => 'improving']; // دمية
    }

    private function getRecentActivity(int $schoolId): array
    {
        // تنفيذ الحصول على النشاط الحديث
        return []; // دمية
    }

    private function calculateTermAverage($exams): float
    {
        // حساب متوسط الفصل
        return 80.5; // دمية
    }

    private function getFinancialSummary(int $schoolId, $startDate, $endDate): array
    {
        // تنفيذ الملخص المالي
        return []; // دمية
    }

    private function generateRecommendations(int $schoolId): array
    {
        // توليد التوصيات
        return []; // دمية
    }
}
