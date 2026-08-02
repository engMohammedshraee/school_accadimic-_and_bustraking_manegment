<?php

namespace App\Services;

class GradeCalculatorService
{
    /**
     * حساب الدرجة الشهرية (من 100)
     */
    public function calculateMonthlyTotal($written, $oral, $homework, $attendance)
    {
        return $written + $oral + $homework + $attendance;
    }

    /**
     * حساب أعمال الفصل (من 20)
     * rule:
     * - 3 شهور → average
     * - إذا شهرين فقط → الثالث = الثاني
     */
    public function calculateCoursework($months)
    {
        // إذا شهرين فقط
        if (count($months) == 2) {
            $months[] = $months[1]; // تكرار الشهر الثاني
        }

        $average = array_sum($months) / count($months);

        // تحويل من 100 إلى 20
        return round(($average / 100) * 20, 2);
    }

    /**
     * حساب الدرجة النهائية (من 50)
     */
    public function calculateFinalTotal($coursework, $finalExam)
    {
        return $coursework + $finalExam;
    }

    /**
     * تحديد حالة الطالب
     */
    public function getStatus($total)
    {
        if ($total < 25) {
            return 'failed';
        }

        // تقدر تضيف شرط مكمل لاحقًا
        return 'passed';
    }
}
