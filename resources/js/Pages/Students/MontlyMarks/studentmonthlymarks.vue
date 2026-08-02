<!-- resources/js/Pages/Students/MonthlyMarks.vue -->
<script setup>
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import { Head } from "@inertiajs/vue3";
import { computed } from "vue";
import { 
    ElButton, ElCard, ElProgress, ElTag, ElTable, ElTableColumn, 
    ElStatistic, ElRow, ElCol, ElAlert 
} from "element-plus";

// استقبال البيانات
const props = defineProps({
    studentmonthlymarks: Object
});

// --- الحسابات (Computed) ---

// استخدام جميع الدرجات مباشرة بدون تصفية
const allMarks = computed(() => {
    return props.studentmonthlymarks.monthlymarks;
});

// إحصائيات سريعة
const stats = computed(() => {
    const data = allMarks.value;
    if (!data.length) return { 
        avg: 0, 
        passed: 0, 
        failed: 0, 
        total: 0,
        highest: 0,
        lowest: 100
    };

    const totalMarks = data.reduce((sum, m) => sum + m.total, 0);
    const marks = data.map(m => m.total);
    
    return {
        total: data.length,
        avg: (totalMarks / data.length).toFixed(1),
        highest: Math.max(...marks),
        lowest: Math.min(...marks),
        passed: data.filter(m => m.total >= 50).length,
        failed: data.filter(m => m.total < 50).length,
        totalWritten: data.reduce((sum, m) => sum + m.written, 0),
        totalOral: data.reduce((sum, m) => sum + m.oral, 0),
        totalHomework: data.reduce((sum, m) => sum + m.homework, 0),
        totalAttendance: data.reduce((sum, m) => sum + m.attendance, 0),
    };
});

// حساب النسبة المئوية للدرجة
const calculatePercentage = (mark) => {
    return Math.round((mark / 100) * 100);
};

// --- دوال مساعدة للألوان ---
const getStatusColor = (percentage) => {
    if (percentage >= 90) return '#10B981'; // Green
    if (percentage >= 80) return '#3B82F6'; // Blue
    if (percentage >= 70) return '#8B5CF6'; // Purple
    if (percentage >= 60) return '#F59E0B'; // Orange
    if (percentage >= 50) return '#F97316'; // Dark Orange
    return '#EF4444'; // Red
};

const getStatusLabel = (percentage) => {
    if (percentage >= 90) return 'ممتاز';
    if (percentage >= 80) return 'جيد جداً';
    if (percentage >= 70) return 'جيد';
    if (percentage >= 60) return 'مقبول';
    if (percentage >= 50) return 'ضعيف';
    return 'راسب';
};
const students=ref([]);
const getstudent = async (section_id) => {

  students.value = [];


  try {
    const { data } = await axios.get(route("students.getgrades", section_id));
    students.value = data;
  } catch (e) {
    console.error("Failed to load grades (to)", e);
  }
};
const getStatusIcon = (percentage) => {
    if (percentage >= 70) return '⭐';
    if (percentage >= 50) return '✓';
    return '⚠️';
};
</script>

<template>
    <Head title="درجات الطالب الشهرية" />

    <DashboardLayouts>
        <div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 p-4 md:p-6 font-sans" dir="rtl">
            
            <!-- كارد بيانات الطالب -->
            <ElCard class="mb-6 border-0 shadow-lg rounded-2xl overflow-hidden" shadow="never">
                <div class="p-6 bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
                    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
                        <div class="flex-1">
                            <h1 class="text-2xl font-bold mb-2">
                                📊 سجل الدرجات الشهرية - جميع المواد
                            </h1>
                            <p class="text-blue-100">عرض كامل لجميع درجات الطالب بدون تصفية</p>
                        </div>
                        
                        <div class="flex items-center gap-3">
                            <ElButton 
                                type="primary" 
                                class="bg-white text-blue-600 hover:bg-blue-50 border-0"
                                @click="window.print()"
                            >
                                🖨️ طباعة التقرير
                            </ElButton>
                            
                            <ElButton 
                                type="success" 
                                class="bg-emerald-500 hover:bg-emerald-600 text-white border-0"
                            >
                                📥 تصدير PDF
                            </ElButton>
                        </div>
                    </div>
                </div>
                
                <div class="p-6 bg-white">
                    <ElRow :gutter="24">
                        <ElCol :xs="24" :sm="12" :md="6" class="mb-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                    <span class="text-2xl">👤</span>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">اسم الطالب</p>
                                    <p class="font-bold text-gray-900 text-lg">
                                        {{ studentmonthlymarks.user?.name || 'غير معروف' }}
                                    </p>
                                </div>
                            </div>
                        </ElCol>
                        
                        <ElCol :xs="24" :sm="12" :md="6" class="mb-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                    <span class="text-2xl">🏫</span>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">الصف / الشعبة</p>
                                    <p class="font-bold text-gray-900 text-lg">
                                        {{ studentmonthlymarks.grade.name }} / {{ studentmonthlymarks.section.name }}
                                    </p>
                                </div>
                            </div>
                        </ElCol>
                        
                        <ElCol :xs="24" :sm="12" :md="6" class="mb-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                                    <span class="text-2xl">📅</span>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">العام الدراسي</p>
                                    <p class="font-bold text-gray-900 text-lg">2026</p>
                                </div>
                            </div>
                        </ElCol>
                        
                        <ElCol :xs="24" :sm="12" :md="6" class="mb-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                                    <span class="text-2xl">📈</span>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">المعدل العام</p>
                                    <p class="font-bold text-gray-900 text-lg">{{ stats.avg }}%</p>
                                </div>
                            </div>
                        </ElCol>
                    </ElRow>
                </div>
            </ElCard>

            <!-- بطاقات الإحصائيات السريعة -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- بطاقة المعدل العام -->
                <ElCard class="border-0 shadow-lg rounded-2xl" shadow="never">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-gray-800">المعدل العام</h3>
                            <span class="text-2xl">📊</span>
                        </div>
                        <ElStatistic 
                            :value="stats.avg" 
                            :value-style="{ 
                                color: getStatusColor(stats.avg),
                                fontSize: '36px',
                                fontWeight: 'bold'
                            }"
                        >
                            <template #suffix>
                                <span class="text-gray-500 text-lg">%</span>
                            </template>
                        </ElStatistic>
                        <div class="mt-4">
                            <ElProgress 
                                :percentage="Number(stats.avg)" 
                                :color="getStatusColor(stats.avg)"
                                :stroke-width="8"
                                :show-text="false"
                            />
                        </div>
                    </div>
                </ElCard>

                <!-- بطاقة عدد المواد -->
                <ElCard class="border-0 shadow-lg rounded-2xl" shadow="never">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-gray-800">عدد المواد</h3>
                            <span class="text-2xl">📚</span>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-blue-600 mb-2">
                                {{ stats.total }}
                            </div>
                            <div class="text-sm text-gray-600">
                                مادة دراسية
                            </div>
                        </div>
                        <div class="mt-6 grid grid-cols-2 gap-2">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600">{{ stats.passed }}</div>
                                <div class="text-xs text-gray-500">ناجحة</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-red-600">{{ stats.failed }}</div>
                                <div class="text-xs text-gray-500">متعثرة</div>
                            </div>
                        </div>
                    </div>
                </ElCard>

                <!-- بطاقة أعلى وأقل درجة -->
                <ElCard class="border-0 shadow-lg rounded-2xl" shadow="never">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-gray-800">أعلى / أقل درجة</h3>
                            <span class="text-2xl">🏆</span>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">أعلى درجة:</span>
                                <span class="text-xl font-bold" :style="{ color: getStatusColor(stats.highest) }">
                                    {{ stats.highest }}%
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">أقل درجة:</span>
                                <span class="text-xl font-bold" :style="{ color: getStatusColor(stats.lowest) }">
                                    {{ stats.lowest }}%
                                </span>
                            </div>
                        </div>
                        <div class="mt-6">
                            <div class="text-sm text-gray-500 mb-2">نطاق الدرجات</div>
                            <ElProgress 
                                :percentage="stats.highest" 
                                :color="getStatusColor(stats.highest)"
                                :stroke-width="6"
                                :show-text="false"
                            />
                            <div class="flex justify-between text-xs text-gray-500 mt-1">
                                <span>{{ stats.lowest }}%</span>
                                <span>{{ stats.highest }}%</span>
                            </div>
                        </div>
                    </div>
                </ElCard>

                <!-- بطاقة الملخص -->
                <ElCard class="border-0 shadow-lg rounded-2xl" shadow="never">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-gray-800">ملخص الأداء</h3>
                            <span class="text-2xl">✅</span>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">نسبة النجاح:</span>
                                <span class="font-bold text-green-600">
                                    {{ ((stats.passed / stats.total) * 100).toFixed(1) }}%
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">متوسط التحريري:</span>
                                <span class="font-bold text-blue-600">
                                    {{ (stats.totalWritten / stats.total).toFixed(1) }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">متوسط الشفهي:</span>
                                <span class="font-bold text-green-600">
                                    {{ (stats.totalOral / stats.total).toFixed(1) }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">متوسط الحضور:</span>
                                <span class="font-bold text-purple-600">
                                    {{ (stats.totalAttendance / stats.total).toFixed(1) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </ElCard>
            </div>

            <!-- إشعار يوضح عرض جميع البيانات -->
            <ElAlert 
                class="mb-6"
                title="عرض كافة الدرجات"
                type="info"
                :closable="false"
                show-icon
            >
                يتم عرض جميع درجات الطالب بدون أي تصفية. إجمالي {{ stats.total }} مادة دراسية.
            </ElAlert>

            <!-- جدول جميع الدرجات -->
            <ElCard class="border-0 shadow-lg rounded-2xl mb-6" shadow="never">
                <template #header>
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">
                                📋 جدول جميع الدرجات الشهرية
                            </h3>
                            <p class="text-gray-500 text-sm mt-1">
                                عرض كافة المواد ({{ allMarks.length }} مادة)
                            </p>
                        </div>
                        <div class="text-sm text-gray-500 bg-gray-100 px-3 py-1.5 rounded-full">
                            معدل العام: <span class="font-bold">{{ stats.avg }}%</span>
                        </div>
                    </div>
                </template>

                <div class="overflow-x-auto">
                    <ElTable 
                        :data="allMarks" 
                        class="w-full"
                        stripe
                        :border="true"
                        size="large"
                        :empty-text="'لا توجد درجات متاحة'"
                    >
                        <!-- عمود رقم المادة -->
                        <ElTableColumn label="#" width="60" align="center">
                            <template #default="{ $index }">
                                <div class="font-bold text-gray-700">
                                    {{ $index + 1 }}
                                </div>
                            </template>
                        </ElTableColumn>

                        <!-- عمود المادة والشهر -->
                        <ElTableColumn label="المادة والشهر" width="250" align="center">
                            <template #default="{ row }">
                                <div class="text-right">
                                    <div class="font-bold text-gray-900 text-base mb-1">
                                        {{ row.subject?.name || 'غير معروف' }}
                                    </div>
                                    <div class="flex items-center justify-center gap-2">
                                        <span class="text-xs bg-gray-100 px-2 py-0.5 rounded-full">
                                            {{ row.month_name }}
                                        </span>
                                        <span class="text-xs text-gray-500">
                                            ({{ row.month_number }})
                                        </span>
                                    </div>
                                </div>
                            </template>
                        </ElTableColumn>

                        <!-- عمود درجات التقييم -->
                        <ElTableColumn label="درجات التقييم" width="350" align="center">
                            <template #default="{ row }">
                                <div class="grid grid-cols-4 gap-3">
                                    <div class="text-center">
                                        <div class="text-xs text-gray-500 mb-1">تحريري</div>
                                        <div class="inline-flex flex-col items-center">
                                            <div class="w-12 h-12 bg-blue-50 text-blue-700 text-lg font-bold rounded-lg border-2 border-blue-200 flex items-center justify-center">
                                                {{ row.written }}
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ calculatePercentage(row.written) }}%
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-xs text-gray-500 mb-1">شفهي</div>
                                        <div class="inline-flex flex-col items-center">
                                            <div class="w-12 h-12 bg-green-50 text-green-700 text-lg font-bold rounded-lg border-2 border-green-200 flex items-center justify-center">
                                                {{ row.oral }}
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ calculatePercentage(row.oral) }}%
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-xs text-gray-500 mb-1">واجبات</div>
                                        <div class="inline-flex flex-col items-center">
                                            <div class="w-12 h-12 bg-amber-50 text-amber-700 text-lg font-bold rounded-lg border-2 border-amber-200 flex items-center justify-center">
                                                {{ row.homework }}
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ calculatePercentage(row.homework) }}%
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-xs text-gray-500 mb-1">حضور</div>
                                        <div class="inline-flex flex-col items-center">
                                            <div class="w-12 h-12 bg-purple-50 text-purple-700 text-lg font-bold rounded-lg border-2 border-purple-200 flex items-center justify-center">
                                                {{ row.attendance }}
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ calculatePercentage(row.attendance) }}%
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </ElTableColumn>

                        <!-- عمود الدرجة الإجمالية -->
                        <ElTableColumn label="الدرجة الإجمالية" width="200" align="center">
                            <template #default="{ row }">
                                <div class="flex flex-col items-center">
                                    <div class="text-3xl font-bold mb-2" :style="{ color: getStatusColor(row.total) }">
                                        {{ row.total }}
                                    </div>
                                    <div class="w-full">
                                        <ElProgress 
                                            :percentage="row.total" 
                                            :color="getStatusColor(row.total)"
                                            :stroke-width="12"
                                            :show-text="false"
                                            class="rounded-full"
                                        />
                                    </div>
                                    <div class="text-sm text-gray-600 mt-2">
                                        {{ calculatePercentage(row.total) }}%
                                    </div>
                                </div>
                            </template>
                        </ElTableColumn>

                        <!-- عمود التقييم -->
                        <ElTableColumn label="التقييم" width="180" align="center">
                            <template #default="{ row }">
                                <div class="flex flex-col items-center gap-3">
                                    <ElTag 
                                        :color="getStatusColor(row.total)" 
                                        effect="dark"
                                        class="px-4 py-2 text-base font-bold rounded-full w-full text-center"
                                    >
                                        {{ getStatusIcon(row.total) }} {{ getStatusLabel(row.total) }}
                                    </ElTag>
                                    <div class="text-sm font-medium text-gray-700">
                                        النسبة: {{ calculatePercentage(row.total) }}%
                                    </div>
                                </div>
                            </template>
                        </ElTableColumn>

                        <!-- عمود الملاحظات -->
                        <ElTableColumn label="ملاحظات" width="250" align="center">
                            <template #default="{ row }">
                                <div class="text-center p-2">
                                    <div class="text-sm font-medium text-gray-700 mb-2">
                                        تقييم المعلم
                                    </div>
                                    <div class="text-xs text-gray-600 bg-gray-50 p-3 rounded-lg border border-gray-200">
                                        <template v-if="row.total >= 90">
                                            <span class="text-green-600 font-bold">ممتاز:</span> أداء استثنائي، حافظ على هذا المستوى الرائع.
                                        </template>
                                        <template v-else-if="row.total >= 80">
                                            <span class="text-blue-600 font-bold">جيد جداً:</span> أداء متميز، يمكنك التحسن قليلاً للوصول للامتياز.
                                        </template>
                                        <template v-else-if="row.total >= 70">
                                            <span class="text-purple-600 font-bold">جيد:</span> أداء مقبول، يحتاج لمزيد من الجهد للتحسن.
                                        </template>
                                        <template v-else-if="row.total >= 60">
                                            <span class="text-amber-600 font-bold">مقبول:</span> مستوى مقبول، التركيز أكثر يحسن النتائج.
                                        </template>
                                        <template v-else-if="row.total >= 50">
                                            <span class="text-orange-600 font-bold">ضعيف:</span> يحتاج لمتابعة وتدريب إضافي.
                                        </template>
                                        <template v-else>
                                            <span class="text-red-600 font-bold">غير مقبول:</span> ضرورة التواصل مع المعلم للإرشاد.
                                        </template>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-2">
                                        المعلم: {{ row.teacher_id }}
                                    </div>
                                </div>
                            </template>
                        </ElTableColumn>
                    </ElTable>
                </div>
            </ElCard>

            <!-- ملخص عام -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- ملخص التقييمات -->
                <ElCard class="border-0 shadow-lg rounded-2xl" shadow="never">
                    <template #header>
                        <h3 class="text-xl font-bold text-gray-800">
                            📊 ملخص التقييمات
                        </h3>
                    </template>
                    
                    <div class="space-y-6">
                        <div v-for="mark in allMarks" :key="mark.id" class="border-b border-gray-100 pb-4 last:border-0">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-medium text-gray-700">{{ mark.subject?.name }}</span>
                                <span class="font-bold" :style="{ color: getStatusColor(mark.total) }">
                                    {{ mark.total }}%
                                </span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="flex-1">
                                    <ElProgress 
                                        :percentage="mark.total" 
                                        :color="getStatusColor(mark.total)"
                                        :stroke-width="8"
                                        :show-text="false"
                                    />
                                </div>
                                <span class="text-sm text-gray-500">
                                    {{ getStatusLabel(mark.total) }}
                                </span>
                            </div>
                            <div class="text-xs text-gray-500 mt-2">
                                الشهر: {{ mark.month_name }} | المعلم: {{ mark.teacher_id }}
                            </div>
                        </div>
                    </div>
                </ElCard>

                <!-- إحصائيات عامة -->
                <ElCard class="border-0 shadow-lg rounded-2xl" shadow="never">
                    <template #header>
                        <h3 class="text-xl font-bold text-gray-800">
                            📈 إحصائيات عامة
                        </h3>
                    </template>
                    
                    <div class="space-y-6">
                        <!-- مؤشر النجاح -->
                        <div class="bg-gradient-to-r from-green-50 to-white p-4 rounded-xl border border-green-200">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-bold text-gray-800">معدل النجاح</h4>
                                <span class="text-2xl">✅</span>
                            </div>
                            <div class="text-3xl font-bold text-green-700 mb-2 text-center">
                                {{ ((stats.passed / stats.total) * 100).toFixed(1) }}%
                            </div>
                            <div class="text-sm text-gray-600 text-center">
                                {{ stats.passed }} من {{ stats.total }} مادة ناجحة
                            </div>
                            <ElProgress 
                                :percentage="(stats.passed / stats.total) * 100" 
                                color="#10B981"
                                :stroke-width="10"
                                class="mt-3"
                            />
                        </div>

                        <!-- توزيع التقييمات -->
                        <div class="bg-gradient-to-r from-blue-50 to-white p-4 rounded-xl border border-blue-200">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-bold text-gray-800">توزيع التقييمات</h4>
                                <span class="text-2xl">📊</span>
                            </div>
                            <div class="space-y-3">
                                <div v-for="(label, index) in ['ممتاز', 'جيد جداً', 'جيد', 'مقبول', 'ضعيف', 'راسب']" :key="index">
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-sm text-gray-700">{{ label }}</span>
                                        <span class="text-sm font-bold">
                                            {{ allMarks.filter(m => {
                                                const p = calculatePercentage(m.total);
                                                if (label === 'ممتاز') return p >= 90;
                                                if (label === 'جيد جداً') return p >= 80 && p < 90;
                                                if (label === 'جيد') return p >= 70 && p < 80;
                                                if (label === 'مقبول') return p >= 60 && p < 70;
                                                if (label === 'ضعيف') return p >= 50 && p < 60;
                                                return p < 50;
                                            }).length }}
                                        </span>
                                    </div>
                                    <ElProgress 
                                        :percentage="(allMarks.filter(m => {
                                            const p = calculatePercentage(m.total);
                                            if (label === 'ممتاز') return p >= 90;
                                            if (label === 'جيد جداً') return p >= 80 && p < 90;
                                            if (label === 'جيد') return p >= 70 && p < 80;
                                            if (label === 'مقبول') return p >= 60 && p < 70;
                                            if (label === 'ضعيف') return p >= 50 && p < 60;
                                            return p < 50;
                                        }).length / stats.total) * 100" 
                                        :color="getStatusColor(
                                            label === 'ممتاز' ? 95 : 
                                            label === 'جيد جداً' ? 85 : 
                                            label === 'جيد' ? 75 : 
                                            label === 'مقبول' ? 65 : 
                                            label === 'ضعيف' ? 55 : 45
                                        )"
                                        :stroke-width="6"
                                        :show-text="false"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- متوسطات التقييم -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <div class="text-center">
                                    <div class="text-lg font-bold text-blue-600">
                                        {{ (stats.totalWritten / stats.total).toFixed(1) }}
                                    </div>
                                    <div class="text-xs text-gray-500">متوسط التحريري</div>
                                </div>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <div class="text-center">
                                    <div class="text-lg font-bold text-green-600">
                                        {{ (stats.totalOral / stats.total).toFixed(1) }}
                                    </div>
                                    <div class="text-xs text-gray-500">متوسط الشفهي</div>
                                </div>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <div class="text-center">
                                    <div class="text-lg font-bold text-amber-600">
                                        {{ (stats.totalHomework / stats.total).toFixed(1) }}
                                    </div>
                                    <div class="text-xs text-gray-500">متوسط الواجبات</div>
                                </div>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-lg">
                                <div class="text-center">
                                    <div class="text-lg font-bold text-purple-600">
                                        {{ (stats.totalAttendance / stats.total).toFixed(1) }}
                                    </div>
                                    <div class="text-xs text-gray-500">متوسط الحضور</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </ElCard>
            </div>

            <!-- تقرير ختامي -->
            <ElCard class="border-0 shadow-lg rounded-2xl mt-6" shadow="never">
                <template #header>
                    <h3 class="text-xl font-bold text-gray-800">
                        📝 تقرير أداء الطالب
                    </h3>
                </template>
                
                <div class="p-4">
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-6 rounded-xl border border-blue-200">
                        <div class="text-center mb-6">
                            <div class="text-2xl font-bold text-gray-800 mb-2">
                                التقييم النهائي
                            </div>
                            <div class="text-lg" :style="{ color: getStatusColor(stats.avg) }">
                                {{ getStatusLabel(stats.avg) }}
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <div class="text-center">
                                <div class="text-3xl font-bold" :style="{ color: getStatusColor(stats.avg) }">
                                    {{ stats.avg }}%
                                </div>
                                <div class="text-sm text-gray-600">المعدل العام</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-green-600">{{ stats.passed }}</div>
                                <div class="text-sm text-gray-600">مواد ناجحة</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-red-600">{{ stats.failed }}</div>
                                <div class="text-sm text-gray-600">مواد متعثرة</div>
                            </div>
                        </div>
                        
                        <div class="text-center text-gray-600">
                            <p class="mb-2">الطالب <span class="font-bold">{{ studentmonthlymarks.user?.name }}</span></p>
                            <p>الصف <span class="font-bold">{{ studentmonthlymarks.grade.name }}</span> - الشعبة <span class="font-bold">{{ studentmonthlymarks.section.name }}</span></p>
                            <p class="mt-2">العام الدراسي: 2026</p>
                        </div>
                    </div>
                </div>
            </ElCard>
        </div>
    </DashboardLayouts>
</template>

<style scoped>
/* تخصيص التمرير */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #2563eb, #7c3aed);
}

/* أنيميشن للبطاقات */
.el-card {
    transition: all 0.3s ease;
}

.el-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
}

/* تنسيق خاص للطباعة */
@media print {
    body {
        background: white !important;
    }
    
    .no-print,
    button,
    .el-alert,
    .el-card__header,
    .el-button {
        display: none !important;
    }
    
    .shadow-lg,
    .shadow-sm {
        box-shadow: none !important;
    }
    
    .border,
    .el-table--border {
        border: 1px solid #000 !important;
    }
    
    .bg-gradient-to-br {
        background: white !important;
    }
    
    .el-table {
        border-collapse: collapse !important;
    }
    
    .el-table th,
    .el-table td {
        border: 1px solid #000 !important;
        padding: 8px !important;
    }
    
    .grid {
        display: block !important;
    }
    
    .el-row {
        display: block !important;
    }
    
    .el-col {
        width: 100% !important;
        margin-bottom: 10px !important;
    }
}
</style>