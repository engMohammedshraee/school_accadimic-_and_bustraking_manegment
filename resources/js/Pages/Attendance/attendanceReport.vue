<template>
    <Head title="تقرير الحضور" />

    <DashboardLayouts>
        <div dir="rtl" class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-6 px-4 sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <!-- Breadcrumb -->
                    <div class="flex items-center gap-2 text-sm text-gray-500">
                        <span class="font-mono">الرئيسية</span>
                        <ChevronLeftIcon class="w-4 h-4" />
                        <span class="font-mono">التقارير</span>
                        <ChevronLeftIcon class="w-4 h-4" />
                        <span class="text-indigo-600 font-semibold">تقرير الحضور</span>
                    </div>

                    <!-- Quick Actions -->
                    <div class="flex items-center gap-3">
                        <button @click="exportPDF" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-all duration-200 shadow-sm">
                            <DocumentArrowDownIcon class="w-4 h-4 text-red-600" />
                            <span class="text-sm font-medium text-gray-700">تصدير PDF</span>
                        </button>
                    </div>
                </div>

                <!-- Title Card -->
                <div class="mt-6 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl shadow-xl p-6 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-16 translate-x-16"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full translate-y-12 -translate-x-12"></div>
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="p-2 bg-white/20 rounded-xl backdrop-blur-sm">
                                <CalendarDaysIcon class="w-5 h-5" />
                            </div>
                            <span class="text-indigo-100 text-sm font-mono">تقرير الحضور والغياب</span>
                        </div>
                        <h1 class="text-3xl font-bold mb-2">تقرير الحضور</h1>
                        <p class="text-indigo-100 text-sm max-w-lg">تحليل شامل لنسب الحضور والغياب للطلاب</p>
                    </div>
                </div>
            </div>

            <!-- Filters Card -->
            <div class="bg-white rounded-2xl shadow-xl mb-8 border border-gray-100 overflow-hidden">
                <div class="bg-gray-50/80 px-6 py-3 border-b border-gray-100">
                    <div class="flex items-center gap-2 text-gray-700">
                        <FunnelIcon class="w-4 h-4" />
                        <span class="font-medium">فلتر التقرير</span>
                        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">اختر الطالب والفترة الزمنية</span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <!-- Student Filter -->
                        <div>
                            <label class="block mb-1.5 text-sm font-semibold text-gray-700">
                                <span class="flex items-center gap-1">
                                    <UserIcon class="w-4 h-4 text-indigo-500" />
                                    الطالب
                                </span>
                            </label>
                            <el-select
                                v-model="filterForm.student_id"
                                filterable
                                placeholder="اختر الطالب"
                                class="w-full"
                                popper-class="modern-select-dropdown"
                            >
                                <el-option value="0" label="جميع الطلاب" />
                                <el-option
                                    v-for="student in props.students"
                                    :key="student.id"
                                    :value="student.id"
                                    :label="student.user.name"
                                />
                            </el-select>
                        </div>

                        <!-- Date From -->
                        <div>
                            <label class="block mb-1.5 text-sm font-semibold text-gray-700">
                                <span class="flex items-center gap-1">
                                    <CalendarIcon class="w-4 h-4 text-indigo-500" />
                                    من تاريخ
                                </span>
                            </label>
                            <el-date-picker
                                v-model="filterForm.date_from"
                                type="date"
                                placeholder="اختر تاريخ البداية"
                                format="YYYY/MM/DD"
                                value-format="YYYY-MM-DD"
                                class="w-full"
                            />
                        </div>

                        <!-- Date To -->
                        <div>
                            <label class="block mb-1.5 text-sm font-semibold text-gray-700">
                                <span class="flex items-center gap-1">
                                    <CalendarIcon class="w-4 h-4 text-indigo-500" />
                                    إلى تاريخ
                                </span>
                            </label>
                            <el-date-picker
                                v-model="filterForm.date_to"
                                type="date"
                                placeholder="اختر تاريخ النهاية"
                                format="YYYY/MM/DD"
                                value-format="YYYY-MM-DD"
                                class="w-full"
                            />
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button
                            @click="generateReport"
                            :disabled="loading"
                            class="px-8 py-2.5 rounded-xl font-semibold transition-all duration-200 flex items-center gap-2 shadow-md bg-gradient-to-r from-indigo-500 to-purple-600 text-white hover:shadow-lg transform hover:scale-[1.02] disabled:opacity-50 disabled:hover:scale-100"
                        >
                            <MagnifyingGlassIcon v-if="!loading" class="w-4 h-4" />
                            <ArrowPathIcon v-else class="w-4 h-4 animate-spin" />
                            {{ loading ? 'جاري التحميل...' : 'عرض التقرير' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Report Content -->
            <div v-if="showReport" id="reportArea">
                <!-- Summary Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                    <div class="bg-white rounded-2xl shadow-lg p-5 border border-gray-100 hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm mb-1">الطلاب</p>
                                <p class="text-2xl font-bold text-gray-800">{{ reports.length }}</p>
                            </div>
                            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                                <UsersIcon class="w-6 h-6 text-indigo-600" />
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg p-5 border border-gray-100 hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm mb-1">إجمالي أيام الحضور</p>
                                <p class="text-2xl font-bold text-green-600">{{ totalPresent }}</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                <CheckCircleIcon class="w-6 h-6 text-green-600" />
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg p-5 border border-gray-100 hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm mb-1">إجمالي أيام الغياب</p>
                                <p class="text-2xl font-bold text-red-600">{{ totalAbsent }}</p>
                            </div>
                            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                                <XCircleIcon class="w-6 h-6 text-red-600" />
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg p-5 border border-gray-100 hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm mb-1">نسبة الحضور الإجمالية</p>
                                <p class="text-2xl font-bold text-purple-600">{{ overallAttendanceRate }}%</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                                <ChartBarIcon class="w-6 h-6 text-purple-600" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chart Section -->
                <div class="bg-white rounded-2xl shadow-xl mb-8 p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                                <ChartBarIcon class="w-5 h-5 text-indigo-500" />
                                نسب الحضور للطلاب
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">نسبة حضور كل طالب خلال الفترة المحددة</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="flex items-center gap-1">
                                <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                                <span class="text-xs text-gray-600">نسبة الحضور</span>
                            </div>
                        </div>
                    </div>
                    <div class="relative" style="height: 400px;">
                        <canvas ref="chartRef"></canvas>
                    </div>
                </div>

                <!-- Table Section -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-gray-50 to-white border-b border-gray-200 px-6 py-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                                    <TableCellsIcon class="w-5 h-5 text-indigo-500" />
                                    تفاصيل الحضور والغياب
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    عرض تفصيلي لسجلات الحضور لكل طالب
                                </p>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                    <span class="text-sm text-gray-600">حاضر</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                    <span class="text-sm text-gray-600">غائب</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="py-4 px-5 text-right font-bold text-gray-700">#</th>
                                    <th class="py-4 px-5 text-right font-bold text-gray-700">الطالب</th>
                                    <th class="py-4 px-5 text-center font-bold text-gray-700">
                                        <div class="flex items-center justify-center gap-2">
                                            <CheckCircleIcon class="w-4 h-4 text-green-500" />
                                            حاضر
                                        </div>
                                    </th>
                                    <th class="py-4 px-5 text-center font-bold text-gray-700">
                                        <div class="flex items-center justify-center gap-2">
                                            <XCircleIcon class="w-4 h-4 text-red-500" />
                                            غائب
                                        </div>
                                    </th>
                                    <th class="py-4 px-5 text-center font-bold text-gray-700">
                                        <div class="flex items-center justify-center gap-2">
                                            <ChartBarIcon class="w-4 h-4 text-purple-500" />
                                            نسبة الحضور
                                        </div>
                                    </th>
                                    <th class="py-4 px-5 text-center font-bold text-gray-700">التقييم</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="(report, index) in reports"
                                    :key="report.id"
                                    class="border-b border-gray-100 hover:bg-indigo-50/30 transition-all duration-150"
                                >
                                    <td class="py-4 px-5 text-gray-500">{{ index + 1 }}</td>
                                    <td class="py-4 px-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-indigo-100 to-purple-100 flex items-center justify-center text-indigo-600 font-bold text-sm">
                                                {{ report.name.charAt(0).toUpperCase() }}
                                            </div>
                                            <div class="font-semibold text-gray-800">{{ report.name }}</div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-5 text-center">
                                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700">
                                            {{ report.present }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-5 text-center">
                                        <span class="px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700">
                                            {{ report.absent }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-5 text-center">
                                        <div class="flex items-center gap-2 justify-center">
                                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                                <div 
                                                    class="h-2 rounded-full transition-all duration-500"
                                                    :class="getProgressBarColor(report.rate)"
                                                    :style="{ width: `${report.rate}%` }"
                                                ></div>
                                            </div>
                                            <span class="font-bold" :class="getRateColor(report.rate)">{{ report.rate }}%</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-5 text-center">
                                        <span :class="getRatingBadgeClass(report.rate)">
                                            {{ getRatingText(report.rate) }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Table Footer -->
                    <div class="bg-gray-50 border-t border-gray-200 px-6 py-4">
                        <div class="flex items-center justify-between flex-wrap gap-4">
                            <div class="text-sm text-gray-600">
                                إجمالي الطلاب المعروضين: <span class="font-bold text-gray-800">{{ reports.length }}</span>
                            </div>
                            <div class="text-sm text-gray-600">
 آخر تحديث: <span class="font-mono">{{ new Date().toLocaleString('ar-EG') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else-if="!loading" class="bg-white rounded-2xl shadow-xl p-12 text-center border border-gray-100">
                <div class="max-w-md mx-auto">
                    <div class="w-28 h-28 mx-auto mb-6 rounded-full bg-gradient-to-br from-indigo-100 to-indigo-200 flex items-center justify-center shadow-inner">
                        <ChartBarIcon class="w-12 h-12 text-indigo-400" />
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">لا توجد بيانات للعرض</h3>
                    <p class="text-gray-500 mb-6 leading-relaxed">
                        يرجى اختيار الطالب والفترة الزمنية<br>
                        ثم الضغط على زر "عرض التقرير" لعرض إحصائيات الحضور
                    </p>
                </div>
            </div>

            <!-- Loading State -->
            <div v-if="loading" class="bg-white rounded-2xl shadow-xl p-12 text-center">
                <div class="flex flex-col items-center justify-center">
                    <div class="animate-spin rounded-full h-16 w-16 border-b-2 border-indigo-600 mb-4"></div>
                    <p class="text-gray-600">جاري تحميل بيانات التقرير...</p>
                </div>
            </div>

        </div>
    </DashboardLayouts>
</template>

<script setup>
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import { ref, computed, watch, nextTick, onUnmounted } from "vue";
import { useForm, Head } from "@inertiajs/vue3";
import axios from "axios";
import { Chart, registerables } from "chart.js";
import jsPDF from "jspdf";
import html2canvas from "html2canvas";

Chart.register(...registerables);

const props = defineProps({
    students: Array,
    section_id: Number,
});

// ===================== STATE =====================
const Studentswithattendance = ref([]);
const showReport = ref(false);
const loading = ref(false);
const chartRef = ref(null);
let chartInstance = null;

// ===================== FORM =====================
const filterForm = useForm({
    student_id: "0",
    section_id: props.section_id,
    date_from: new Date().toISOString().split("T")[0],
    date_to: new Date().toISOString().split("T")[0],
});

// ===================== API CALL =====================
const generateReport = async () => {
    console.log(filterForm);
    loading.value = true;
    Studentswithattendance.value = [];
    showReport.value = false;

    try {
        const response = await axios.get(route("attendance.search"), {
            params: filterForm,
        });

        Studentswithattendance.value = response.data;
        showReport.value = true;

        await nextTick();
        renderChart();

    } catch (e) {
        console.error(e);
    } finally {
        loading.value = false;
    }
};

// ===================== REPORT LOGIC =====================
const reports = computed(() => {
    return Studentswithattendance.value.map((student) => {
        const attendance = student.attendance || [];

        const present = attendance.filter(a => a.attendence_status == 1).length;
        const absent = attendance.filter(a => a.attendence_status == 0).length;

        const rate = attendance.length
            ? ((present / attendance.length) * 100).toFixed(1)
            : 0;

        return {
            id: student.id,
            name: student.user?.name || "غير محدد",
            present,
            absent,
            rate: parseFloat(rate),
        };
    });
});

const totalPresent = computed(() => {
    return reports.value.reduce((sum, r) => sum + r.present, 0);
});

const totalAbsent = computed(() => {
    return reports.value.reduce((sum, r) => sum + r.absent, 0);
});

const overallAttendanceRate = computed(() => {
    const totalDays = totalPresent.value + totalAbsent.value;
    if (totalDays === 0) return "0";
    return ((totalPresent.value / totalDays) * 100).toFixed(1);
});

// ===================== HELPER FUNCTIONS =====================
const getProgressBarColor = (rate) => {
    if (rate >= 90) return "bg-green-500";
    if (rate >= 75) return "bg-blue-500";
    if (rate >= 60) return "bg-yellow-500";
    return "bg-red-500";
};

const getRateColor = (rate) => {
    if (rate >= 90) return "text-green-600";
    if (rate >= 75) return "text-blue-600";
    if (rate >= 60) return "text-yellow-600";
    return "text-red-600";
};

const getRatingBadgeClass = (rate) => {
    if (rate >= 90) return "px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700";
    if (rate >= 75) return "px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700";
    if (rate >= 60) return "px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700";
    return "px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700";
};

const getRatingText = (rate) => {
    if (rate >= 90) return "ممتاز";
    if (rate >= 75) return "جيد جداً";
    if (rate >= 60) return "جيد";
    if (rate >= 50) return "مقبول";
    return "ضعيف";
};

// ===================== CHART =====================
const renderChart = () => {
    if (!reports.value.length) return;

    const labels = reports.value.map(s => s.name);
    const data = reports.value.map(s => s.rate);

    if (chartInstance) chartInstance.destroy();

    const ctx = chartRef.value?.getContext("2d");
    if (!ctx) return;

    chartInstance = new Chart(ctx, {
        type: "bar",
        data: {
            labels,
            datasets: [{
                label: "نسبة الحضور (%)",
                data,
                backgroundColor: "rgba(99, 102, 241, 0.7)",
                borderColor: "rgba(99, 102, 241, 1)",
                borderWidth: 2,
                borderRadius: 8,
                barPercentage: 0.7,
                categoryPercentage: 0.8,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    rtl: true,
                    labels: {
                        font: { family: 'Tahoma', size: 12 },
                        usePointStyle: true,
                        boxWidth: 10,
                    }
                },
                tooltip: {
                    callbacks: {
                        label: (context) => `${context.raw}%`,
                    },
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    titleFont: { family: 'Tahoma', size: 12 },
                    bodyFont: { family: 'Tahoma', size: 11 },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    title: {
                        display: true,
                        text: 'النسبة المئوية (%)',
                        font: { family: 'Tahoma', size: 12 },
                    }
                },
                x: {
                    ticks: {
                        font: { family: 'Tahoma', size: 11 },
                    },
                    grid: { display: false },
                },
            },
        },
    });
};

watch(reports, () => {
    nextTick(() => renderChart());
});

// ===================== PDF EXPORT =====================
const exportPDF = async () => {
    const element = document.getElementById("reportArea");
    if (!element) return;

    const originalTitle = document.title;
    document.title = "تقرير الحضور";

    const canvas = await html2canvas(element, {
        scale: 2,
        backgroundColor: '#ffffff',
        logging: false,
    });
    
    const imgData = canvas.toDataURL("image/png");
    const pdf = new jsPDF("p", "mm", "a4");
    
    const pageWidth = pdf.internal.pageSize.getWidth();
    const pageHeight = pdf.internal.pageSize.getHeight();
    const imgWidth = pageWidth - 20;
    const imgHeight = (canvas.height * imgWidth) / canvas.width;
    
    let position = 10;
    
    pdf.addImage(imgData, "PNG", 10, position, imgWidth, imgHeight);
    
    if (imgHeight + position > pageHeight) {
        // Add new page if needed
        const remainingHeight = imgHeight + position - pageHeight;
        pdf.addPage();
        pdf.addImage(imgData, "PNG", 10, -pageHeight + position + 10, imgWidth, imgHeight);
    }
    
    pdf.save(`attendance-report-${new Date().toISOString().split("T")[0]}.pdf`);
    document.title = originalTitle;
};

// ===================== CLEANUP =====================
onUnmounted(() => {
    if (chartInstance) chartInstance.destroy();
});
</script>

<style scoped>
/* Custom Scrollbar */
.overflow-x-auto::-webkit-scrollbar {
    height: 8px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: #c7d2fe;
    border-radius: 10px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #a5b4fc;
}

/* Element Plus Overrides */
:deep(.el-select) {
    width: 100%;
}

:deep(.el-input__wrapper) {
    border-radius: 0.75rem;
    background-color: #f9fafb;
    transition: all 0.2s ease;
    box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
}

:deep(.el-input__wrapper:hover) {
    background-color: #ffffff;
    box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
}

:deep(.el-input__wrapper.is-focus) {
    box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2), 0 1px 2px 0 rgb(0 0 0 / 0.05);
}

:deep(.el-date-editor) {
    width: 100%;
}

:deep(.el-date-editor .el-input__wrapper) {
    border-radius: 0.75rem;
}
</style>