<script setup>
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue';
import { ref, computed, onMounted } from 'vue';
import { useForm, router, Head } from '@inertiajs/vue3';

const props = defineProps({
    students: Object, // قائمة الطلاب لعرضها في السليكت
    Studentswithattendance: [Object, Array], // بيانات الحضور بعد البحث
    section_id: Number,
    errors: Object
});
console.log(props.section_id);



// نموذج الفلترة
const filterForm = useForm({
    student_id: '0', //او اذا اخترت طالب محدد تتغيرا لقيمة حسب رقم الاي دي للطالب 0 يعني جميع الطلاب
    section_id:props.section_id,
    date_from: new Date().toISOString().split('T')[0],
    date_to: new Date().toISOString().split('T')[0]
});

// تهيئة الفلاتر
onMounted(() => {
    if (props.Studentswithattendance) {
        showReport.value = true;
    }
});

// قائمة الطلاب للاختيار - مرتبة أبجدياً
const studentOptions = computed(() => {
    if (!props.students) return [];
    
    return [
        { id: 0, name: 'جميع الطلاب',full_info: 'جميع الطلاب' },
        ...props.students
            .sort((a, b) => {
                const nameA = a.user?.name || '';
                const nameB = b.user?.name || '';
                return nameA.localeCompare(nameB, 'ar');
            })
            .map(student => ({
                id: student.id,
                name: student.user?.name || 'غير محدد',
                student_number: student.student_number || '---',
                full_info: `${student.user?.name || 'غير محدد'} `
            }))
    ];
});

// حساب تقارير الحضور
const attendanceReports = computed(() => {
    if (!props.Studentswithattendance) return [];
    
    // إذا كان الطالب محدد (وليس جميع الطلاب)
    if (!Array.isArray(props.Studentswithattendance)) {
        const student = props.Studentswithattendance;
        const attendanceRecords = student.attendance || [];
        
        const totalDays = attendanceRecords.length;
        const presentDays = attendanceRecords.filter(a => a.attendence_status == 1).length;
        const absentDays = attendanceRecords.filter(a => a.attendence_status == 0).length;
        const attendanceRate = totalDays > 0 ? ((presentDays / totalDays) * 100).toFixed(1) : 0;

        return [{
            id: student.id,
            name: student.user?.name || 'غير محدد',
            student_number: student.student_number || '---',
            total_days: totalDays,
            present_days: presentDays,
            absent_days: absentDays,
            attendance_rate: attendanceRate,
            attendance_records: attendanceRecords
        }];
    }
    
    // إذا كان جميع الطلاب
    return props.Studentswithattendance.map(student => {
        const attendanceRecords = student.attendance || [];
        
        const totalDays = attendanceRecords.length;
        const presentDays = attendanceRecords.filter(a => a.attendence_status == 1).length;
        const absentDays = attendanceRecords.filter(a => a.attendence_status == 0).length;
        const attendanceRate = totalDays > 0 ? ((presentDays / totalDays) * 100).toFixed(1) : 0;

        return {
            id: student.id,
            name: student.user?.name || 'غير محدد',
            // student_number: student.student_number || '---',
            total_days: totalDays,
            present_days: presentDays,
            absent_days: absentDays,
            attendance_rate: attendanceRate,
            attendance_records: attendanceRecords
        };
    });
});

// تقرير الطالب المحدد (للعرض الفردي)
const selectedStudentReport = computed(() => {
    if (filterForm.student_id != '0' && attendanceReports.value.length > 0) {
        return attendanceReports.value[0];
    }
    return null;
});

// إحصائيات عامة
const generalStats = computed(() => {
    const reports = attendanceReports.value;
    
    return {
        total_students: reports.length,
        total_attendance_days: reports.reduce((sum, s) => sum + s.total_days, 0),
        total_present: reports.reduce((sum, s) => sum + s.present_days, 0),
        total_absent: reports.reduce((sum, s) => sum + s.absent_days, 0),
        average_attendance: reports.length > 0 
            ? (reports.reduce((sum, s) => sum + parseFloat(s.attendance_rate), 0) / reports.length).toFixed(1) 
            : 0
    };
});
// دالة لتحديث section_id عند اختيار طالب
const updateSectionId = () => {
    if (filterForm.student_id !== '0') {
        // البحث عن الطالب المختار وتحديث section_id
        const selectedStudent = props.students.find(
            student => student.id === parseInt(filterForm.student_id)
        );
        if (selectedStudent) {
            filterForm.section_id = selectedStudent.section_id;
        }
    } else {
        // إذا تم اختيار "جميع الطلاب"، نعيد section_id للقيمة الأصلية
        filterForm.section_id = props.section_id;
    }
}
// تنفيذ البحث وإرسال الـ request
const generateReport = () => {
    router.get(route('attendance.search'), {
        student_id: filterForm.student_id,
        section_id: filterForm.section_id,
        date_from: filterForm.date_from,
        date_to: filterForm.date_to
    }, {
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            showReport.value = true;
        }
    });
};

// تصدير التقرير
const exportReport = () => {
    const csv = convertToCSV(attendanceReports.value);
    downloadCSV(csv, `attendance_report_${filterForm.date_from}_to_${filterForm.date_to}.csv`);
};

// تحويل إلى CSV
const convertToCSV = (data) => {
    const headers = ['اسم الطالب', 'رقم الطالب', 'أيام الحضور', 'أيام الغياب', 'نسبة الحضور'];
    const rows = data.map(item => [
        item.name,
        item.student_number,
        item.present_days,
        item.absent_days,
        `${item.attendance_rate}%`
    ]);
    
    return [headers, ...rows].map(row => row.join(',')).join('\n');
};

const downloadCSV = (csv, filename) => {
    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
};

// حالة عرض التقرير
const showReport = ref(false);

// تنسيق التاريخ
const formatDate = (dateString) => {
    if (!dateString) return '-';
    const options = { year: 'numeric', month: 'numeric', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('ar-EG', options);
};

// رسائل الأخطاء
const hasErrors = computed(() => {
    return props.errors && Object.keys(props.errors).length > 0;
});
</script>

<template>
    <Head title="عرض تقارير الحضور والغياب"/>
    <DashboardLayouts>
        <div class="p-6 bg-gray-100 min-h-screen" dir="rtl">
            <!-- رأس الصفحة -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">📊 تقارير الحضور والغياب</h1>
                        <p class="text-gray-600 mt-1">عرض وتحليل إحصائيات حضور الطلاب</p>
                    </div>
                    <button 
                        @click="router.visit(route('sections.index'))"
                        class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition duration-200 flex items-center gap-2"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        عودة
                    </button>
                </div>
            </div>

            <!-- نموذج البحث -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">🔍 فلترة التقرير</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- اختيار الطالب -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            الطالب
                        </label>
                        <select 
                            v-model="filterForm.student_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        <option value="0">جميع الطلاب</option>
                            <option 
                                v-for="student in props.students" 
                                :key="student.id" 
                                :value="student.id"
                            >
                                {{ student.user.name }}
                            </option>
                        </select>
                        <div class="mt-1 text-xs text-gray-500">
                            إجمالي الطلاب: {{ props.students.length || 0 }}
                        </div>
                    </div>

                    <!-- تاريخ من -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            من تاريخ
                        </label>
                        <input 
                            type="date" 
                            v-model="filterForm.date_from"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            :class="{ 'border-red-500': errors?.date_from }"
                        />
                        <div v-if="errors?.date_from" class="mt-1 text-xs text-red-600">
                            {{ errors.date_from }}
                        </div>
                    </div>

                    <!-- تاريخ إلى -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            إلى تاريخ
                        </label>
                        <input 
                            type="date" 
                            v-model="filterForm.date_to"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            :class="{ 'border-red-500': errors?.date_to }"
                        />
                        <div v-if="errors?.date_to" class="mt-1 text-xs text-red-600">
                            {{ errors.date_to }}
                        </div>
                    </div>

                    <!-- زر البحث -->
                    <div class="flex items-end">
                        <button 
                            @click="generateReport"
                            class="w-full px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200 flex items-center justify-center gap-2"
                            :disabled="filterForm.processing"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            {{ filterForm.processing ? 'جاري البحث...' : 'عرض التقرير' }}
                        </button>
                    </div>
                </div>

                <!-- رسائل الخطأ العامة -->
                <div v-if="hasErrors" class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <p v-if="errors?.to" class="text-sm text-red-600">{{ errors.to }}</p>
                    <p v-if="errors?.from" class="text-sm text-red-600">{{ errors.from }}</p>
                </div>
            </div>

            <!-- محتوى التقرير -->
            <div v-if="showReport && attendanceReports.length > 0" class="space-y-6">
                <!-- معلومات التقرير -->
                <div class="bg-white rounded-xl shadow-md p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                {{ filterForm.student_id == 0 ? 'تقرير شامل' : 'تقرير طالب' }}
                            </span>
                            <span class="text-sm text-gray-600">
                                الفترة: {{ formatDate(filterForm.date_from) }} - {{ formatDate(filterForm.date_to) }}
                            </span>
                        </div>
                        <button 
                            @click="exportReport"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-200 flex items-center gap-2"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            تصدير CSV
                        </button>
                    </div>
                </div>

                <!-- بطاقات الإحصائيات السريعة (للتقرير الشامل) -->
                <div v-if="filterForm.student_id == 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-xl shadow-md p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">عدد الطلاب</p>
                                <p class="text-2xl font-bold text-gray-800">{{ generalStats.total_students }}</p>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">نسبة الحضور</p>
                                <p class="text-2xl font-bold text-green-600">{{ generalStats.average_attendance }}%</p>
                            </div>
                            <div class="bg-green-100 p-3 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">إجمالي الحضور</p>
                                <p class="text-2xl font-bold text-blue-600">{{ generalStats.total_present }}</p>
                            </div>
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">إجمالي الغياب</p>
                                <p class="text-2xl font-bold text-red-600">{{ generalStats.total_absent }}</p>
                            </div>
                            <div class="bg-red-100 p-3 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- بطاقات إحصائيات الطالب (للتقرير الفردي) -->
                <div v-else-if="selectedStudentReport" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl shadow-md p-5">
                        <p class="text-sm text-gray-600">إجمالي الأيام</p>
                        <p class="text-2xl font-bold text-blue-600">{{ selectedStudentReport.total_days }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl shadow-md p-5">
                        <p class="text-sm text-gray-600">أيام الحضور</p>
                        <p class="text-2xl font-bold text-green-600">{{ selectedStudentReport.present_days }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl shadow-md p-5">
                        <p class="text-sm text-gray-600">أيام الغياب</p>
                        <p class="text-2xl font-bold text-red-600">{{ selectedStudentReport.absent_days }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl shadow-md p-5">
                        <p class="text-sm text-gray-600">نسبة الحضور</p>
                        <p class="text-2xl font-bold text-purple-600">{{ selectedStudentReport.attendance_rate }}%</p>
                    </div>
                </div>

                <!-- جدول التقرير الشامل -->
                <div v-if="filterForm.student_id == 0" class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b">
                        <h3 class="text-lg font-semibold text-gray-800">📋 ملخص حضور الطلاب</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الطالب</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">أيام الحضور</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">أيام الغياب</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">نسبة الحضور</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="(student, index) in attendanceReports" :key="student.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ index + 1 }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ student.name }}</div>
                                    </td>
                                  
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-green-600 font-semibold">{{ student.present_days }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-red-600 font-semibold">{{ student.absent_days }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <span class="text-sm font-semibold"
                                                :class="{
                                                    'text-green-600': student.attendance_rate >= 75,
                                                    'text-yellow-600': student.attendance_rate >= 50 && student.attendance_rate < 75,
                                                    'text-red-600': student.attendance_rate < 50
                                                }">
                                                {{ student.attendance_rate }}%
                                            </span>
                                            <div class="w-16 bg-gray-200 rounded-full h-1.5">
                                                <div :style="`width: ${student.attendance_rate}%`" 
                                                    class="h-1.5 rounded-full"
                                                    :class="{
                                                        'bg-green-500': student.attendance_rate >= 75,
                                                        'bg-yellow-500': student.attendance_rate >= 50 && student.attendance_rate < 75,
                                                        'bg-red-500': student.attendance_rate < 50
                                                    }">
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- سجل الحضور التفصيلي للطالب -->
                <div v-else-if="selectedStudentReport" class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b">
                        <h3 class="text-lg font-semibold text-gray-800">📅 سجل الحضور التفصيلي</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            عرض تفاصيل حضور الطالب للفترة من {{ formatDate(filterForm.date_from) }} إلى {{ formatDate(filterForm.date_to) }}
                        </p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">التاريخ</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الحالة</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">اليوم</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="(record, index) in selectedStudentReport.attendance_records" :key="record.id">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ index + 1 }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ formatDate(record.attendence_date) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full"
                                            :class="record.attendence_status == 1 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'">
                                            {{ record.attendence_status == 1 ? 'حاضر' : 'غائب' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ new Date(record.attendence_date).toLocaleDateString('ar-EG', { weekday: 'long' }) }}
                                    </td>
                                </tr>
                                <tr v-if="selectedStudentReport.attendance_records.length === 0">
                                    <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        لا توجد سجلات حضور لهذه الفترة
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- رسالة عدم وجود بيانات -->
            <div v-else-if="showReport" class="bg-white rounded-xl shadow-md p-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">لا توجد بيانات</h3>
                <p class="text-gray-500">لا توجد سجلات حضور للفترة المحددة</p>
            </div>
        </div>
    </DashboardLayouts>
</template>