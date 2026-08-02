<!-- resources/js/Pages/Attendance/Index.vue -->
<script setup>
import { ref, onMounted, computed } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import Banner from "@/Components/Banner.vue";

const props = defineProps({
    students: {
        type: Array,
        required: true,
        default: () => [],
    },
});
// console.log(props.students);

// تاريخ اليوم
const today = ref(new Date().toISOString().split('T')[0]);

// حالة التحضير لكل طالب
const attendanceStatus = ref({});
const cameback=()=>{
    window.history.back();
}
// تحقق إذا تم رفع التحضير اليوم للقسم
const isAttendanceSubmitted = ref(false);

// دالة للتحقق إذا تم تحضير طالب معين اليوم
const hasStudentAttendanceToday = (student) => {
    if (!student.attendance || student.attendance.length === 0) return false;
    
    // تحقق من كل تحضير للطالب إذا كان لهذا اليوم
    return student.attendance.some(att => {
        // تأكد من تنسيق التاريخ
        const attendanceDate = new Date(att.attendence_date).toISOString().split('T')[0];
        return attendanceDate === today.value;
    });
};

// دالة للحصول على حالة الحضور للطالب اليوم
const getStudentAttendanceStatus = (student) => {
    if (!student.attendance || student.attendance.length === 0) return null;
    
    // ابحث عن تحضير اليوم
    const todayAttendance = student.attendance.find(att => {
        const attendanceDate = new Date(att.attendence_date).toISOString().split('T')[0];
        return attendanceDate === today.value;
    });
    
    if (!todayAttendance) return null;
    
    // تحويل حالة الحضور من قاعدة البيانات
    // تأكد من اسم الحقل: attendence_status
    const status = todayAttendance.attendence_status;
    
    if (status === true || status === 1 || status === 'presence') {
        return 'presence';
    } else if (status === false || status === 0 || status === 'absent') {
        return 'absent';
    } else if (status === 'late') {
        return 'late';
    } else if (status === 'excused') {
        return 'excused';
    }
    
    return null;
};

// تهيئة حالة التحضير
const initializeAttendance = () => {
    let hasAnyAttendance = false;
    
    props.students.forEach(student => {
        // التحقق إذا كان هناك تحضير سابق لهذا الطالب لهذا اليوم
        const existingStatus = getStudentAttendanceStatus(student);
        
        if (existingStatus) {
            // إذا وجد تحضير سابق، نستخدم حالته
            attendanceStatus.value[student.id] = existingStatus;
            hasAnyAttendance = true;
        } else {
            // إذا لم يكن هناك تحضير سابق، نستخدم الحالة الافتراضية
            attendanceStatus.value[student.id] = 'presence';
        }
    });
    
    // إذا كان هناك طالب واحد على الأقل تم تحضيره اليوم، نعتبر أن التحضير تم رفعه
    if (hasAnyAttendance) {
        isAttendanceSubmitted.value = true;
    }
};

// دالة لتغيير حالة طالب
const setAttendanceStatus = (studentId, status) => {
    if (!isAttendanceSubmitted.value && !hasStudentAttendanceToday(props.students.find(s => s.id === studentId))) {
        attendanceStatus.value[studentId] = status;
    }
};

// فورم إرسال التحضير
const attendanceForm = useForm({
    attendances: [],
    attendence_date: today.value, // تأكد من اسم الحقل: attendence_date
    teacher_id: 1,
    section_id: props.students[0]?.section_id || null,
});

// دالة إرسال التحضير
const submitAttendance = () => {
    if (isAttendanceSubmitted.value) {
        // alert('تم رفع تحضير اليوم مسبقاً!');
        return;
    }
    
    // تحضير بيانات التحضير
    const attendancesData = props.students.map(student => ({
        student_id: student.id,
        stage_id: student.stage_id || null,
        grade_id: student.grade_id || null,
        section_id: student.section_id || null,
        attendence_date: today.value, // تأكد من اسم الحقل
        attendence_status: attendanceStatus.value[student.id] || '',
    }));

    attendanceForm.attendances = attendancesData;

    // إرسال البيانات
    attendanceForm.post(route('attendance.store'), {
        preserveScroll: true,
        onSuccess: () => {
            isAttendanceSubmitted.value = true;
            // alert('تم حفظ التحضير بنجاح!');
            // إعادة تحميل الصفحة لعرض الحالة المحدثة
            // window.location.reload();
        },
        onError: (errors) => {
            // alert('حدث خطأ أثناء حفظ التحضير');
        }
    });
};

// تهيئة الصفحة
onMounted(() => {
    initializeAttendance();
});

// ترتيب الطلاب حسب الاسم
const sortedStudents = computed(() => {
    return [...props.students].sort((a, b) => {
        const nameA = a.user?.name?.toLowerCase() || '';
        const nameB = b.user?.name?.toLowerCase() || '';
        return nameA.localeCompare(nameB, 'ar');
    });
});
console.log(sortedStudents);

// حساب إحصائيات الحضور
const attendanceStats = computed(() => {
    const stats = {
        presence: 0,
        absent: 0,
        late: 0,
        excused: 0,
        total: props.students.length,
        submitted: 0
    };
    
    props.students.forEach(student => {
        const status = getStudentAttendanceStatus(student);
        if (status === 'presence') stats.presence++;
        else if (status === 'absent') stats.absent++;
        else if (status === 'late') stats.late++;
        else if (status === 'excused') stats.excused++;
        
        if (hasStudentAttendanceToday(student)) stats.submitted++;
    });
    
    return stats;
});
</script>

<template>
    <Head title="نظام التحضير" />

    <DashboardLayouts>
        <Banner></Banner>
        <div class="min-h-screen bg-gray-50">
            <!-- رسالة إذا تم رفع التحضير -->
            <div v-if="isAttendanceSubmitted" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mb-4 mt-4">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-blue-500 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <h3 class="text-sm font-medium text-blue-800">تم رفع تحضير اليوم</h3>
                            <p class="text-sm text-blue-700 mt-1">
                                تم تحضير {{ attendanceStats.submitted }} من {{ attendanceStats.total }} طالباً لهذا اليوم
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- رأس الصفحة -->
            <div class="bg-white shadow">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center py-4">
                        <div class="flex items-center">
                            <Link :href="route('grades.index')" class="text-gray-600 hover:text-blue-600 ml-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                
                            </Link>
                            <div>
                                <h2 class="font-bold text-xl text-gray-800">
                                    نظام التحضير اليومي
                                </h2>
                                <div class="text-gray-500 text-sm mt-1">
                                    <span>تاريخ اليوم: {{ new Date(today).toLocaleDateString('ar-SA') }}</span>
                                    <span v-if="isAttendanceSubmitted" class="mr-4 text-red-500 font-bold">• تم رفع التحضير</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex space-x-3 rtl:space-x-reverse">
                            <button v-if="!isAttendanceSubmitted" @click="initializeAttendance"
                                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-medium text-sm transition-colors duration-200"
                                :disabled="isAttendanceSubmitted"
                                :class="{ 'opacity-50 cursor-not-allowed': isAttendanceSubmitted }"
                                >
                              'اعادة تعيين 
                            </button>
                            <button v-else @click="cameback"
                                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-medium text-sm transition-colors duration-200"
                             >
                              رجوع 
                            </button>
                            
                            <button @click="submitAttendance" :disabled="attendanceForm.processing || isAttendanceSubmitted"
                                class="px-6 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-medium text-sm shadow hover:shadow-md transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                                :class="{ 'bg-gray-400 hover:bg-gray-400': isAttendanceSubmitted }">
                                <span v-if="attendanceForm.processing" class="flex items-center">
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    جاري الحفظ...
                                </span>
                                <span v-else class="flex items-center">
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    {{ isAttendanceSubmitted ? 'تم الرفع' : 'حفظ التحضير' }}
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- جدول التحضير -->
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="bg-white rounded-lg shadow">
                    <!-- عنوان الجدول -->
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">سجل التحضير</h3>
                        <p class="text-gray-600 text-sm mt-1">
                            <span v-if="!isAttendanceSubmitted">قم بتحديد حالة كل طالب ثم اضغط على حفظ التحضير</span>
                            <span v-else class="text-blue-600">تم رفع تحضير اليوم. للاطلاع فقط.</span>
                        </p>
                    </div>

                    <!-- جدول الطلاب -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-right text-sm font-bold text-gray-700">
                                        #
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-sm font-bold text-gray-700">
                                        اسم الطالب
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-sm font-bold text-gray-700">
                                        حالة التحضير
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="(student, index) in sortedStudents" :key="student.id"
                                    class="hover:bg-gray-50 transition-colors duration-150">
                                    <!-- رقم الطالب -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center justify-center">
                                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                                <span class="text-gray-700 font-bold">{{ index + 1 }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- اسم الطالب -->
                                    <td class="px-6 py-4">
                                        <div class="text-right">
                                            <div class="text-base font-medium text-gray-900">
                                                {{ student.user?.name || 'بدون اسم' }}
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- حالة التحضير -->
                                    <td class="px-6 py-4">
                                        <!-- التحقق إذا تم تحضير الطالب اليوم -->
                                        <template v-if="hasStudentAttendanceToday(student)">
                                            <!-- حالة: تم التحضير مسبقاً -->
                                            <div class="flex items-center justify-end space-x-4 rtl:space-x-reverse">
                                                <!-- حضور -->
                                                <label class="block text-gray-500 font-semibold sm:border-r sm:pr-4 opacity-50 cursor-not-allowed">
                                                    <input 
                                                        type="radio" 
                                                        
                                                        value="presence"
                                                        :checked="getStudentAttendanceStatus(student) === 'presence'"
                                                        disabled
                                                        class="leading-tight">
                                                    <span class="text-green-600 mr-2">حضور</span>
                                                </label>
                                                
                                                <!-- غياب -->
                                                <label class="ml-4 block text-gray-500 font-semibold opacity-50 cursor-not-allowed">
                                                    <input 
                                                        type="radio" 
                                                        value="absent"
                                                        :checked="getStudentAttendanceStatus(student) === 'absent'"
                                                        disabled
                                                        class="leading-tight">
                                                    <span class="text-red-600 mr-2">غياب</span>
                                                </label>
                                                
                                                <!-- متأخر -->
                                              
                                                
                                                <!-- معتذر -->
                                              
                                            </div>
                                            <div class="text-center mt-2">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    تم التحضير
                                                </span>
                                            </div>
                                        </template>
                                        <template v-else>
                                            <!-- حالة: لم يتم التحضير بعد -->
                                            <div class="flex items-center justify-end space-x-4 rtl:space-x-reverse">
                                                <!-- حضور -->
                                                <label class="block text-gray-500 font-semibold sm:border-r sm:pr-4">
                                                    <input 
                                                        type="radio" 
                                                        :name="'attendences[' + student.id + ']'" 
                                                         v-model="student.attendence_status"
                                                        value="presence"
                                                        :checked="attendanceStatus[student.id] === 'presence'"
                                                        @change="setAttendanceStatus(student.id, 'presence')"
                                                        :disabled="isAttendanceSubmitted"
                                                        class="leading-tight">
                                                    <span :class="isAttendanceSubmitted ? 'text-gray-400' : 'text-green-600'"
                                                        class="mr-2">حضور</span>
                                                </label>
                                                
                                                <!-- غياب -->
                                                <label class="ml-4 block text-gray-500 font-semibold">
                                                    <input 
                                                        type="radio" 
                                                        :name="'attendences[' + student.id + ']'" 
                                                        v-model="student.attendence_status"
                                                        :checked="attendanceStatus[student.id] === 0"
                                                        @change="setAttendanceStatus(student.id, 'absent')"
                                                        :disabled="isAttendanceSubmitted"
                                                        class="leading-tight">
                                                    <span :class="isAttendanceSubmitted ? 'text-gray-400' : 'text-red-600'"
                                                        class="mr-2">غياب</span>
                                                </label>
                                                
                                                <!-- متأخر -->
                                            
                                                
                                                <!-- معتذر -->
                                               
                                            </div>
                                            <div class="text-center mt-2">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium"
                                                    :class="{
                                                        'bg-green-100 text-green-800': attendanceStatus[student.id] === 'presence',
                                                        'bg-red-100 text-red-800': attendanceStatus[student.id] === 'absent',
                                                        'bg-yellow-100 text-yellow-800': attendanceStatus[student.id] === 'late',
                                                        'bg-purple-100 text-purple-800': attendanceStatus[student.id] === 'excused'
                                                    }">
                                                    <span class="w-2 h-2 rounded-full mr-2"
                                                        :class="{
                                                            'bg-green-500': attendanceStatus[student.id] === 'presence',
                                                            'bg-red-500': attendanceStatus[student.id] === 'absent',
                                                            'bg-yellow-500': attendanceStatus[student.id] === 'late',
                                                            'bg-purple-500': attendanceStatus[student.id] === 'excused'
                                                        }"></span>
                                                    {{ 
                                                        attendanceStatus[student.id] === 'presence' ? 'حاضر' :
                                                        attendanceStatus[student.id] === 'absent' ? 'غائب' :
                                                        attendanceStatus[student.id] === 'late' ? 'متأخر' :
                                                        attendanceStatus[student.id] === 'excused' ? 'معتذر' : 'لم يتم التحضير'
                                                    }}
                                                </span>
                                            </div>
                                        </template>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- إذا لم يكن هناك طلاب -->
                    <div v-if="!students.length" class="text-center py-12">
                        <div class="inline-block p-4 bg-gray-100 rounded-lg">
                            <span class="text-3xl">📭</span>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-700 mt-4">لا توجد طلاب في هذه الشعبة</h3>
                        <p class="text-gray-500 text-sm mt-1">لم يتم تسجيل أي طلاب في هذه الشعبة بعد</p>
                    </div>

                    <!-- إحصائيات -->
                    <div v-if="students.length" class="px-6 py-4 border-t border-gray-200">
                        <div class="flex justify-between items-center">
                            <div class="text-sm text-gray-500 flex items-center space-x-4 rtl:space-x-reverse">
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-green-500 rounded-full ml-1"></div>
                                    <span class="text-xs">حاضر: {{ attendanceStats.presence }}</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-red-500 rounded-full ml-1"></div>
                                    <span class="text-xs">غائب: {{ attendanceStats.absent }}</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-yellow-500 rounded-full ml-1"></div>
                                    <span class="text-xs">متأخر: {{ attendanceStats.late }}</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-purple-500 rounded-full ml-1"></div>
                                    <span class="text-xs">معتذر: {{ attendanceStats.excused }}</span>
                                </div>
                                <div v-if="isAttendanceSubmitted" class="flex items-center">
                                    <div class="w-2 h-2 bg-blue-500 rounded-full ml-1"></div>
                                    <span class="text-xs">تم التحضير: {{ attendanceStats.submitted }}/{{ attendanceStats.total }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<style scoped>
/* تأثيرات بسيطة */
tr:hover {
    background-color: #f9fafb;
}

/* تنسيق Radio Buttons */
input[type="radio"]:checked {
    border-color: transparent;
    background-color: currentColor;
}

/* تأثير focus على radio buttons */
input[type="radio"]:focus {
    outline: 2px solid transparent;
    outline-offset: 2px;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.5);
}

/* تخصيص scrollbar للجدول */
.overflow-x-auto::-webkit-scrollbar {
    height: 6px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>