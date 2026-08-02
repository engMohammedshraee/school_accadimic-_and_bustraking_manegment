<script setup>
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue';
import { computed, ref, onMounted } from "vue";

const props = defineProps({
    student: Object
})

// تجهيز البيانات للعرض - التعامل مع هيكل البيانات الفعلي
const monthlyMarks = computed(() => {
    return props.student?.
monthly_grades || [];
});

// الحصول على اسم الشهر بالعربية
const getMonthName = (monthNumber) => {
    const months = [
        'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو',
        'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'
    ];
    return months[monthNumber - 1] || `الشهر ${monthNumber}`;
};

// تجميع العلامات حسب الشهر
const groupedByMonth = computed(() => {
    const groups = {};
    monthlyMarks.value.forEach((mark) => {
        if (!groups[mark.month_number]) {
            groups[mark.month_number] = {
                month_number: mark.month_number,
                month_name: getMonthName(mark.month_number),
                academic_year: mark.academic_year,
                marks: []
            };
        }
        groups[mark.month_number].marks.push(mark);
    });
    return Object.values(groups).sort((a, b) => a.month_number - b.month_number);
});

// الشهر المحدد
const selectedMonth = ref('all');

// دالة لحساب مجموع علامات شهر محدد
const getMonthTotalMarks = (monthNumber) => {
    const month = groupedByMonth.value.find((m) => m.month_number === monthNumber);
    if (!month) return 0;
    return month.marks.reduce((acc, mark) => acc + parseFloat(mark.total || 0), 0);
};

// دالة لحساب متوسط شهر محدد
const getMonthAverage = (monthNumber) => {
    const month = groupedByMonth.value.find((m) => m.month_number === monthNumber);
    if (!month || month.marks.length === 0) return 0;
    const total = month.marks.reduce((acc, mark) => acc + parseFloat(mark.total || 0), 0);
    return ((total / (month.marks.length * 100)) * 100).toFixed(1);
};

// دالة لحساب عدد مواد شهر محدد
const getMonthSubjectsCount = (monthNumber) => {
    const month = groupedByMonth.value.find((m) => m.month_number === monthNumber);
    return month?.marks.length || 0;
};

// حساب المجموع الكلي (حسب الشهر المحدد)
const totalMarks = computed(() => {
    if (selectedMonth.value === 'all') {
        return monthlyMarks.value.reduce((acc, mark) => acc + parseFloat(mark.total || 0), 0);
    } else {
        return getMonthTotalMarks(parseInt(selectedMonth.value));
    }
});

// حساب المتوسط (حسب الشهر المحدد)
const averageMarks = computed(() => {
    if (selectedMonth.value === 'all') {
        if (monthlyMarks.value.length === 0) return 0;
        const total = monthlyMarks.value.reduce((acc, mark) => acc + parseFloat(mark.total || 0), 0);
        return ((total / (monthlyMarks.value.length * 100)) * 100).toFixed(1);
    } else {
        return getMonthAverage(parseInt(selectedMonth.value));
    }
});

// عدد المواد (حسب الشهر المحدد)
const subjectsCount = computed(() => {
    if (selectedMonth.value === 'all') {
        return monthlyMarks.value.length;
    } else {
        return getMonthSubjectsCount(parseInt(selectedMonth.value));
    }
});

// معلومات الطالب - الوصول من خلال العلاقات
const studentInfo = computed(() => ({
    name: props.student?.user?.name || 'غير محدد',
    stage: props.student?.stage?.name || 'غير محدد',
    grade: props.student?.grade?.name || 'غير محدد',
    section: props.student?.section?.name || 'غير محدد',
    year: props.student?.year_admitted || 'غير محدد'
}));

// حساب تقييم المادة (من 5 نجوم)
const getRating = (total) => {
    return Math.round((total / 100) * 5) || 0;
};

// أفضل 5 مواد (حسب الشهر المحدد)
const topSubjects = computed(() => {
    let marks = [];
    
    if (selectedMonth.value === 'all') {
        marks = [...monthlyMarks.value];
    } else {
        const month = groupedByMonth.value.find((m) => m.month_number === parseInt(selectedMonth.value));
        marks = month?.marks ? [...month.marks] : [];
    }
    
    return marks
        .sort((a, b) => parseFloat(b.total) - parseFloat(a.total))
        .slice(0, 5)
        .map((mark) => ({
            ...mark,
            subject_name: mark.assignment?.subject?.name || 'مادة غير محددة'
        }));
});

// إحصائيات الدرجات (حسب الشهر المحدد)
const stats = computed(() => {
    let marks = [];
    
    if (selectedMonth.value === 'all') {
        marks = monthlyMarks.value;
    } else {
        const month = groupedByMonth.value.find((m) => m.month_number === parseInt(selectedMonth.value));
        marks = month?.marks || [];
    }
    
    const total = marks.length;
    if (total === 0) return { written: 0, oral: 0, homework: 0, attendance: 0 };

    return {
        written: Math.round((marks.reduce((acc, mark) => acc + parseFloat(mark.written || 0), 0) / (total * 50)) * 100),
        oral: Math.round((marks.reduce((acc, mark) => acc + parseFloat(mark.oral || 0), 0) / (total * 25)) * 100),
        homework: Math.round((marks.reduce((acc, mark) => acc + parseFloat(mark.homework || 0), 0) / (total * 25)) * 100),
        attendance: Math.round((marks.reduce((acc, mark) => acc + parseFloat(mark.attendance || 0), 0) / (total * 25)) * 100)
    };
});

// أعلى درجة (حسب الشهر المحدد)
const highestGrade = computed(() => {
    let marks = [];
    
    if (selectedMonth.value === 'all') {
        marks = monthlyMarks.value;
    } else {
        const month = groupedByMonth.value.find((m) => m.month_number === parseInt(selectedMonth.value));
        marks = month?.marks || [];
    }
    
    if (marks.length === 0) return 0;
    return Math.max(...marks.map((m) => parseFloat(m.total)));
});

// أقل درجة (حسب الشهر المحدد)
const lowestGrade = computed(() => {
    let marks = [];
    
    if (selectedMonth.value === 'all') {
        marks = monthlyMarks.value;
    } else {
        const month = groupedByMonth.value.find((m) => m.month_number === parseInt(selectedMonth.value));
        marks = month?.marks || [];
    }
    
    if (marks.length === 0) return 0;
    return Math.min(...marks.map((m) => parseFloat(m.total)));
});

// اسم الشهر المحدد للعرض
const selectedMonthName = computed(() => {
    if (selectedMonth.value === 'all') return 'العام الدراسي';
    const month = groupedByMonth.value.find((m) => m.month_number === parseInt(selectedMonth.value));
    return month?.month_name || selectedMonth.value;
});

onMounted(() => {
    console.log('Full Student Object:', props.student);
    console.log('Monthly Grades:', props.student?.monthlyGrades);
    console.log('First Monthly Grade:', props.student?.monthlyGrades?.[0]);
    
    if (props.student?.monthlyGrades?.length > 0) {
        const firstGrade = props.student.monthlyGrades[0];
        console.log('Subject assignment:', firstGrade.assignment);
        console.log('Subject name:', firstGrade.assignment?.subject?.name);
    }
});
</script>

<template>
    <DashboardLayouts>
        <div class="p-6 bg-gray-50 min-h-screen" dir="rtl">
            <!-- بطاقة معلومات الطالب -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="flex items-center space-x-4 space-x-reverse">
                        <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 rounded-xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">{{ studentInfo.name }}</h2>
                            <p class="text-gray-600">{{ studentInfo.stage }} - الصف {{ studentInfo.grade }} - شعبة {{
                                studentInfo.section }}</p>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-green-50 to-green-100 px-6 py-3 rounded-xl">
                        <p class="text-sm text-gray-600">العام الدراسي</p>
                        <p class="text-xl font-bold text-green-700">{{ studentInfo.year }}</p>
                    </div>
                </div>
            </div>

            <!-- بطاقات الإحصائيات -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white rounded-2xl shadow-lg p-6 border-r-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm mb-1">
                                عدد المواد
                                <span v-if="selectedMonth !== 'all'" class="text-xs text-blue-500 mr-1">
                                    ({{ selectedMonthName }})
                                </span>
                            </p>
                            <p class="text-3xl font-bold text-gray-800">{{ subjectsCount }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-xl">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 border-r-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm mb-1">
                                المجموع الكلي
                                <span v-if="selectedMonth !== 'all'" class="text-xs text-green-500 mr-1">
                                    ({{ selectedMonthName }})
                                </span>
                            </p>
                            <p class="text-3xl font-bold text-gray-800">{{ totalMarks }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-xl">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 border-r-4 border-purple-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm mb-1">
                                المعدل العام
                                <span v-if="selectedMonth !== 'all'" class="text-xs text-purple-500 mr-1">
                                    ({{ selectedMonthName }})
                                </span>
                            </p>
                            <div class="flex items-baseline gap-1">
                                <p class="text-3xl font-bold text-gray-800">{{ averageMarks }}</p>
                                <span class="text-sm text-gray-600">%</span>
                            </div>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-xl">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3">
                        <el-progress 
                            :percentage="Number(averageMarks)" 
                            :color="Number(averageMarks) >= 85 ? '#10b981' : Number(averageMarks) >= 70 ? '#f59e0b' : '#ef4444'"
                            :stroke-width="8"
                            striped
                            striped-flow
                        />
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 border-r-4 border-yellow-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm mb-1">عدد الأشهر</p>
                            <p class="text-3xl font-bold text-gray-800">{{ groupedByMonth.length }}</p>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-xl">
                            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 text-sm text-gray-600">
                        <span class="font-medium">المعروض:</span> 
                        <el-tag size="small" :type="selectedMonth === 'all' ? 'info' : 'primary'" effect="light">
                            {{ selectedMonthName }}
                        </el-tag>
                    </div>
                </div>
            </div>

            <!-- فلاتر العرض -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <h3 class="text-lg font-bold text-gray-800">العلامات الشهرية</h3>
                        <el-tag v-if="selectedMonth !== 'all'" type="success" effect="dark" size="large" round>
                            عرض نتائج شهر {{ selectedMonthName }}
                        </el-tag>
                    </div>
                    <div class="flex items-center gap-4">
                        <el-select v-model="selectedMonth" placeholder="تصفية حسب الشهر" class="w-48" clearable>
                            <el-option label="📊 كل الأشهر" value="all" />
                            <el-option 
                                v-for="month in groupedByMonth" 
                                :key="month.month_number" 
                                :label="`📅 ${month.month_name}`" 
                                :value="month.month_number" 
                            />
                        </el-select>
                        <el-button type="primary" plain>
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            تصدير
                        </el-button>
                    </div>
                </div>
            </div>

            <!-- جدول العلامات -->
            <div class="space-y-6">
                <div v-for="month in groupedByMonth" :key="month.month_number"
                    v-show="selectedMonth === 'all' || selectedMonth === month.month_number"
                    class="bg-white rounded-2xl shadow-lg overflow-hidden">

                    <!-- رأس الشهر -->
                    <div class="bg-gradient-to-l from-gray-50 to-white px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <span class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold text-sm">
                                    {{ month.month_name }}
                                </span>
                                <span class="text-gray-600 text-sm">
                                    العام الدراسي {{ month.academic_year }}
                                </span>
                            </div>
                            <div class="flex items-center gap-3">
                                <el-tag size="large" type="success" effect="light">
                                    {{ month.marks.length }} مواد
                                </el-tag>
                                <el-tag size="large" type="info" effect="light">
                                    المعدل: {{ getMonthAverage(month.month_number) }}%
                                </el-tag>
                            </div>
                        </div>
                    </div>

                    <!-- جدول مواد الشهر -->
                    <div class="overflow-x-auto">
                        <el-table :data="month.marks" style="width: 100%" stripe>
                            <el-table-column prop="assignment.subject.name" label="المادة" align="right">
                                <template #default="{ row }">
                                    <div class="flex items-center gap-2">
                                        <span class="font-medium text-gray-800">{{ row.assignment?.subject?.name || 'مادة غير محددة' }}</span>
                                    </div>
                                </template>
                            </el-table-column>

                            <el-table-column prop="written" label="تحريري" align="center">
                                <template #default="{ row }">
                                    <el-tag :type="parseFloat(row.written) >= 40 ? 'success' : 'warning'" effect="light" round
                                        class="grade-tag">
                                        <span class="text-lg text-black">{{ row.written }}</span>
                                    </el-tag>
                                </template>
                            </el-table-column>

                            <el-table-column prop="oral" label="شفوي" align="center">
                                <template #default="{ row }">
                                    <el-tag :type="parseFloat(row.oral) >= 20 ? 'success' : 'warning'" effect="light" round
                                        class="grade-tag">
                                        <span class="text-lg text-black">{{ row.oral }}</span>
                                    </el-tag>
                                </template>
                            </el-table-column>

                            <el-table-column prop="homework" label="واجبات" align="center">
                                <template #default="{ row }">
                                    <el-tag :type="parseFloat(row.homework) >= 20 ? 'success' : 'warning'" effect="light" round
                                        class="grade-tag">
                                        <span class="text-lg text-black">{{ row.homework }}</span>
                                    </el-tag>
                                </template>
                            </el-table-column>

                            <el-table-column prop="attendance" label="مواظبة" align="center">
                                <template #default="{ row }">
                                    <el-tag :type="parseFloat(row.attendance) >= 20 ? 'success' : 'warning'" effect="light" round
                                        class="grade-tag">
                                        <span class="text-lg text-black">{{ row.attendance }}</span>
                                    </el-tag>
                                </template>
                            </el-table-column>

                            <el-table-column prop="total" label="المجموع" align="center">
                                <template #default="{ row }">
                                    <span class="font-bold text-lg text-blue-600">{{ row.total }}</span>
                                </template>
                            </el-table-column>

                            <el-table-column label="النسبة" align="center">
                                <template #default="{ row }">
                                    <div class="flex items-center justify-center">
                                        <el-progress 
                                            :percentage="Math.round((parseFloat(row.total) / 100) * 100)"
                                            :status="parseFloat(row.total) >= 85 ? 'success' : parseFloat(row.total) >= 70 ? 'warning' : 'exception'"
                                            :stroke-width="10" 
                                            :width="60" 
                                            type="circle" 
                                        />
                                    </div>
                                </template>
                            </el-table-column>
                        </el-table>
                    </div>
                </div>

                <!-- عرض رسالة عند عدم وجود بيانات -->
                <el-empty v-if="!monthlyMarks.length" description="لا توجد علامات شهرية" class="py-12">
                    <el-button type="primary">إضافة علامات</el-button>
                </el-empty>
            </div>

            <!-- ملخص الأداء -->
            <div v-if="monthlyMarks.length" class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
                <!-- أفضل المواد -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="bg-yellow-100 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800">
                            أفضل المواد
                            <span v-if="selectedMonth !== 'all'" class="text-sm font-normal text-gray-500 mr-2">
                                ({{ selectedMonthName }})
                            </span>
                        </h4>
                    </div>

                    <div v-if="topSubjects.length > 0" class="space-y-4">
                        <div v-for="mark in topSubjects" :key="mark.id"
                            class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-xl transition-colors">
                            <div class="flex items-center gap-3">
                                <span class="text-gray-700 font-medium">{{ mark.subject_name }}</span>
                                <el-tag size="small" type="success" effect="light" round>
                                    {{ getMonthName(mark.month_number) }}
                                </el-tag>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="font-bold text-lg text-green-600">{{ mark.total }}</span>
                                <el-rate :model-value="getRating(parseFloat(mark.total))" disabled show-score text-color="#ff9900"
                                    score-template="{value} نجوم" class="min-w-[180px]" />
                            </div>
                        </div>
                    </div>
                    <div v-else class="text-center py-8 text-gray-500">
                        لا توجد مواد لعرضها
                    </div>
                </div>

                <!-- توزيع الدرجات -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="bg-blue-100 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800">
                            توزيع الدرجات
                            <span v-if="selectedMonth !== 'all'" class="text-sm font-normal text-gray-500 mr-2">
                                ({{ selectedMonthName }})
                            </span>
                        </h4>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-gray-700 font-medium">تحريري</span>
                                <span class="font-bold text-blue-600">{{ stats.written }}%</span>
                            </div>
                            <el-progress :percentage="stats.written"
                                :status="stats.written >= 80 ? 'success' : stats.written >= 60 ? 'warning' : 'exception'"
                                :stroke-width="12" striped striped-flow />
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-gray-700 font-medium">شفوي</span>
                                <span class="font-bold text-green-600">{{ stats.oral }}%</span>
                            </div>
                            <el-progress :percentage="stats.oral"
                                :status="stats.oral >= 80 ? 'success' : stats.oral >= 60 ? 'warning' : 'exception'"
                                :stroke-width="12" striped striped-flow />
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-gray-700 font-medium">واجبات</span>
                                <span class="font-bold text-yellow-600">{{ stats.homework }}%</span>
                            </div>
                            <el-progress :percentage="stats.homework"
                                :status="stats.homework >= 80 ? 'success' : stats.homework >= 60 ? 'warning' : 'exception'"
                                :stroke-width="12" striped striped-flow />
                        </div>
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-gray-700 font-medium">مواظبة</span>
                                <span class="font-bold text-purple-600">{{ stats.attendance }}%</span>
                            </div>
                            <el-progress :percentage="stats.attendance"
                                :status="stats.attendance >= 80 ? 'success' : stats.attendance >= 60 ? 'warning' : 'exception'"
                                :stroke-width="12" striped striped-flow />
                        </div>
                    </div>

                    <!-- ملخص سريع -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gray-50 p-4 rounded-xl text-center">
                                <p class="text-sm text-gray-600 mb-1">
                                    أعلى درجة
                                    <span v-if="selectedMonth !== 'all'" class="text-xs text-gray-500">
                                        ({{ selectedMonthName }})
                                    </span>
                                </p>
                                <p class="text-2xl font-bold text-green-600">
                                    {{ highestGrade }}
                                </p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-xl text-center">
                                <p class="text-sm text-gray-600 mb-1">
                                    أقل درجة
                                    <span v-if="selectedMonth !== 'all'" class="text-xs text-gray-500">
                                        ({{ selectedMonthName }})
                                    </span>
                                </p>
                                <p class="text-2xl font-bold text-red-600">
                                    {{ lowestGrade }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center text-gray-500 text-sm">
                <p>جميع الحقوق محفوظة © {{ new Date().getFullYear() }} - نظام مسار للتعليم</p>
            </div>
        </div>
    </DashboardLayouts>
</template>

<style scoped>
:deep(.el-table th) {
    background-color: #f8fafc;
    font-weight: 700;
    color: #1e293b;
    font-size: 0.95rem;
    padding: 16px 0;
}

:deep(.el-table td) {
    padding: 14px 0;
}

:deep(.el-progress-circle) {
    width: 60px;
    height: 60px;
}

:deep(.el-rate) {
    display: flex;
    align-items: center;
}

:deep(.el-rate__icon) {
    font-size: 18px;
}

:deep(.el-rate__text) {
    font-size: 14px;
    color: #64748b;
    margin-right: 8px;
}

.grade-tag {
    font-size: 16px !important;
    font-weight: 600 !important;
    padding: 6px 16px !important;
}

/* تخصيص شريط التمرير */
.overflow-x-auto::-webkit-scrollbar {
    height: 6px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>