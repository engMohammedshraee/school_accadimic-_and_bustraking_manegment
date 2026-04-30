<script setup>
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import Banner from "@/Components/Banner.vue";
import { ref, reactive, computed, watch } from "vue";
import { useForm } from "@inertiajs/vue3";

const props = defineProps({
    subject: Object,
});

// Initialize form with useForm
const form = useForm({
    month_number: "",
    month_name: "",
    academic_year:
        new Date().getFullYear() + "-" + (new Date().getFullYear() + 1),
    teacher_id: props.subject.teacher_id,
    stage_id: props.subject.section?.students[0]?.stage_id || "",
    grade_id: props.subject.section?.grade_id || props.subject.section_id,
    section_id: props.subject.section_id,
    term: "term1",
    grades: [],
});

const grades = ref({});
const isSubmitting = ref(false);
const searchQuery = ref("");
const highlightedColumn = ref(null);

// Initialize grades for all students
const initializeGrades = () => {
    grades.value = {};
    props.subject.section.students.forEach((student) => {
        grades.value[student.id] = {
            written: "",
            oral: "",
            homework: "",
            attendance: "",
            total: 0, // Initialize total to 0
            student_id: student.id,
            subject_id: props.subject.id,
        };
    });
};

// Calculate total for a student
const calculateStudentTotal = (studentId) => {
    const grade = grades.value[studentId];
    if (!grade) return 0;
    
    const total =
        (parseFloat(grade.written) || 0) +
        (parseFloat(grade.oral) || 0) +
        (parseFloat(grade.homework) || 0) +
        (parseFloat(grade.attendance) || 0);
    
    return Math.round(total * 10) / 10;
};

// Update total whenever any grade changes
const updateStudentTotal = (studentId) => {
    if (grades.value[studentId]) {
        grades.value[studentId].total = calculateStudentTotal(studentId);
    }
};

// Table headers with active state
const tableHeaders = reactive([
    { name: "تحريري", key: "written", max: 40, active: false },
    { name: "شفوي", key: "oral", max: 20, active: false },
    { name: "واجبات", key: "homework", max: 20, active: false },
    { name: "مواظبة", key: "attendance", max: 20, active: false },
]);

// Computed properties
const filteredStudents = computed(() => {
    if (!searchQuery.value.trim()) {
        return props.subject.section.students || [];
    }

    const query = searchQuery.value.toLowerCase();
    return (props.subject.section.students || []).filter((student) => {
        const name = student.user?.name || "";
        const email = student.user?.email || "";
        return (
            name.toLowerCase().includes(query) ||
            email.toLowerCase().includes(query) ||
            student.id.toString().includes(query)
        );
    });
});

const filledGradesCount = computed(() => {
    let count = 0;
    Object.values(grades.value).forEach((grade) => {
        if (grade.written !== "") count++;
        if (grade.oral !== "") count++;
        if (grade.homework !== "") count++;
        if (grade.attendance !== "") count++;
    });
    return count;
});

const completedStudentsCount = computed(() => {
    return Object.values(grades.value).filter(
        (grade) =>
            grade.written !== "" &&
            grade.oral !== "" &&
            grade.homework !== "" &&
            grade.attendance !== ""
    ).length;
});

const completionPercentage = computed(() => {
    const totalStudents = props.subject.section?.students?.length || 1;
    return Math.round((completedStudentsCount.value / totalStudents) * 100);
});

const isFormValid = computed(() => {
    return (
        form.month_number &&
        form.academic_year &&
        completedStudentsCount.value > 0
    );
});

const topPerformer = computed(() => {
    let topScore = 0;
    let topStudent = { name: "", score: 0 };

    Object.entries(grades.value).forEach(([studentId, grade]) => {
        if (grade.written && grade.oral && grade.homework && grade.attendance) {
            const total = calculateStudentTotal(studentId);
            if (total > topScore) {
                topScore = total;
                const student = props.subject.section.students.find(
                    (s) => s.id == studentId,
                );
                topStudent = {
                    name: student?.user?.name || `طالب ${studentId}`,
                    score: total,
                };
            }
        }
    });

    return topStudent;
});

// Methods
const updateMonthName = () => {
    const arabicMonths = {
        1: "سبتمبر",
        2: "أكتوبر",
        3: "نوفمبر",
        4: "ديسمبر",
        5: "يناير",
        6: "فبراير",
        7: "مارس",
        8: "أبريل",
        9: "مايو",
        10: "يونيو",
        11: "يوليو",
        12: "أغسطس",
    };
    form.month_name =
        arabicMonths[form.month_number] || `الشهر ${form.month_number}`;
};

const validateInput = (studentId, field) => {
    const value = grades.value[studentId][field];
    const maxValue = field === 'written' ? 40 : 20;
    
    if (value !== "" && (value < 0 || value > maxValue)) {
        grades.value[studentId][field] = Math.max(0, Math.min(maxValue, value));
    }
    
    // Update total after validation
    updateStudentTotal(studentId);
};

const highlightColumn = (column) => {
    highlightedColumn.value = column;
    tableHeaders.forEach((header) => {
        header.active = header.key === column;
    });
};

const unhighlightColumn = () => {
    highlightedColumn.value = null;
    tableHeaders.forEach((header) => {
        header.active = false;
    });
};

const getInputClass = (value, field) => {
    if (value === "")
        return "border-gray-300 hover:border-blue-400 focus:border-blue-500";

    const numValue = parseFloat(value);
    const maxValue = field === 'written' ? 40 : 20;
    
    if (numValue >= maxValue * 0.9) return "border-green-500 bg-green-50 text-green-700";
    if (numValue >= maxValue * 0.75) return "border-blue-500 bg-blue-50 text-blue-700";
    if (numValue >= maxValue * 0.5) return "border-yellow-500 bg-yellow-50 text-yellow-700";
    return "border-red-500 bg-red-50 text-red-700";
};

const getScoreBadgeClass = (value, field) => {
    const numValue = parseFloat(value);
    const maxValue = field === 'written' ? 40 : 20;
    
    if (numValue >= maxValue * 0.9) return "bg-green-100 text-green-800";
    if (numValue >= maxValue * 0.75) return "bg-blue-100 text-blue-800";
    if (numValue >= maxValue * 0.5) return "bg-yellow-100 text-yellow-800";
    return "bg-red-100 text-red-800";
};

const calculatePercentage = (value, field) => {
    if (!value) return 0;
    const maxValue = field === 'written' ? 40 : 20;
    return Math.round((parseFloat(value) / maxValue) * 100);
};

const calculateStudentPercentage = (studentId) => {
    const total = calculateStudentTotal(studentId);
    if (total === 0) return 0;
    return Math.round((total / 100) * 100);
};

const getTotalClass = (studentId) => {
    const percentage = calculateStudentPercentage(studentId);
    if (percentage >= 90) return "text-green-600";
    if (percentage >= 75) return "text-blue-600";
    if (percentage >= 50) return "text-yellow-600";
    return "text-red-600";
};

const getStudentStatus = (studentId) => {
    const percentage = calculateStudentPercentage(studentId);
    if (percentage >= 90) return "ممتاز";
    if (percentage >= 75) return "جيد جداً";
    if (percentage >= 50) return "جيد";
    return "مقبول";
};

const getStudentStatusClass = (studentId) => {
    const percentage = calculateStudentPercentage(studentId);
    if (percentage >= 90) return "bg-green-100 text-green-800";
    if (percentage >= 75) return "bg-blue-100 text-blue-800";
    if (percentage >= 50) return "bg-yellow-100 text-yellow-800";
    return "bg-red-100 text-red-800";
};

const isStudentComplete = (studentId) => {
    const grade = grades.value[studentId];
    return (
        grade &&
        grade.written !== "" &&
        grade.oral !== "" &&
        grade.homework !== "" &&
        grade.attendance !== ""
    );
};

const calculateClassAverage = () => {
    let totalSum = 0;
    let count = 0;

    Object.keys(grades.value).forEach((studentId) => {
        if (isStudentComplete(studentId)) {
            totalSum += calculateStudentTotal(studentId);
            count++;
        }
    });

    return count > 0 ? Math.round((totalSum / count) * 10) / 10 : 0;
};

const getInitials = (name) => {
    if (!name) return "ط";
    return name
        .split(" ")
        .map((word) => word[0])
        .join("")
        .toUpperCase()
        .substring(0, 2);
};

const clearAllGrades = () => {
    if (confirm("هل أنت متأكد من مسح جميع الدرجات؟")) {
        initializeGrades();
    }
};

const exportToExcel = () => {
    // Implementation for Excel export
    // alert('ميزة التصدير قيد التطوير');
};

const submitGrades = async () => {
    if (!form.month_number || !form.academic_year) {
        alert('يرجى إدخال الشهر والسنة الدراسية');
        return;
    }

    if (completedStudentsCount.value === 0) {
        alert('يرجى إدخال درجات على الأقل لطالب واحد');
        return;
    }

    isSubmitting.value = true;

    try {
        // Prepare grades array with calculated totals
        const gradesArray = Object.values(grades.value).map(grade => {
            // Calculate total for each grade
            const total = calculateStudentTotal(grade.student_id);
            return {
                ...grade,
                total: total,
                written: grade.written || 0,
                oral: grade.oral || 0,
                homework: grade.homework || 0,
                attendance: grade.attendance || 0
            };
        });

        // Filter out empty grades (students with no data)
        const validGrades = gradesArray.filter(grade => 
            grade.written !== 0 || 
            grade.oral !== 0 || 
            grade.homework !== 0 || 
            grade.attendance !== 0
        );

        if (validGrades.length === 0) {
            alert('يرجى إدخال درجات صالحة للطلاب');
            isSubmitting.value = false;
            return;
        }

        // Set form data
        form.grades = validGrades;
        form.month_name = form.month_name || `الشهر ${form.month_number}`;

        // Submit form
        form.post(route("monthlymarks.store"), {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                alert('تم حفظ الدرجات بنجاح');
                // Reset form
                form.reset();
                initializeGrades();
            },
            onError: (errors) => {
                console.error("Form Errors:", errors);
                let errorMessage = 'حدث خطأ أثناء حفظ الدرجات:\n';
                Object.entries(errors).forEach(([field, messages]) => {
                    errorMessage += `- ${messages}\n`;
                });
                alert(errorMessage);
            },
            onFinish: () => {
                isSubmitting.value = false;
            }
        });

    } catch (error) {
        console.error("Error:", error);
        alert("حدث خطأ غير متوقع أثناء حفظ الدرجات");
        isSubmitting.value = false;
    }
};

// Initialize grades on component mount
initializeGrades();

// Watch for month number changes
watch(() => form.month_number, updateMonthName);

// Initialize with current month if empty
if (!form.month_number) {
    const currentMonth = new Date().getMonth() + 1;
    form.month_number = currentMonth > 8 ? currentMonth - 8 : currentMonth + 4;
    updateMonthName();
}

// Watch for grade changes to update totals
watch(grades, () => {
    // Update totals for all students when grades change
    Object.keys(grades.value).forEach(studentId => {
        updateStudentTotal(studentId);
    });
}, { deep: true });
</script>

<template>
    <DashboardLayouts>
        <!-- Header Section -->
        <Banner />
        <div dir="rtl" class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 p-4 md:p-6">
            <!-- Page Header -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6 border border-gray-200">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">
                            📊 إدخال الدرجات الشهرية
                        </h1>
                        <div class="flex flex-wrap items-center gap-3 text-gray-600">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-medium">
                                {{ subject.name }}
                            </span>
                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                                {{ subject.section?.name || "قسم غير محدد" }}
                            </span>
                            <span class="text-sm text-gray-500">
                                عدد الطلاب:
                                {{ subject.section?.students?.length || 0 }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="relative group" title="مساعدة">
                            <button
                                class="w-10 h-10 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-all duration-200">
                                <span class="text-gray-600 text-lg">?</span>
                            </button>
                            <div
                                class="absolute left-0 top-full mt-2 w-64 p-3 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10">
                                <p class="text-sm text-gray-600">
                                    أدخل درجات جميع الطلاب ثم اضغط حفظ. يمكنك
                                    ترك الحقول فارغة.
                                </p>
                            </div>
                        </div>

                        <button @click="exportToExcel"
                            class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg flex items-center gap-2 transition-all duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            تصدير
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Sidebar - Input Configuration -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-200 sticky top-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-100">
                            ⚙️ إعدادات الإدخال
                        </h2>

                        <div class="space-y-4">
                            <!-- Month Input -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        الشهر الدراسي
                                    </span>
                                </label>
                                <div class="flex items-center gap-2">
                                    <input type="number" v-model="form.month_number" @input="updateMonthName" min="1"
                                        max="12"
                                        class="w-20 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-center"
                                        placeholder="رقم" />
                                    <div class="flex-1">
                                        <input type="text" v-model="form.month_name" readonly
                                            class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg text-gray-700"
                                            placeholder="اسم الشهر" />
                                    </div>
                                </div>
                            </div>

                            <!-- Academic Year -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                        السنة الدراسية
                                    </span>
                                </label>
                                <input type="text" v-model="form.academic_year"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                                    placeholder="مثال: 2024-2025" />
                            </div>

                            <!-- Term Selection -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                        </svg>
                                        الترم الدراسي
                                    </span>
                                </label>
                                <div class="flex gap-2">
                                    <button @click="form.term = 'term1'" :class="[
                                        'flex-1 px-4 py-3 rounded-lg transition-all duration-200 font-medium',
                                        form.term === 'term1'
                                            ? 'bg-blue-600 text-white shadow-md'
                                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                                    ]">
                                        الترم الأول
                                    </button>
                                    <button @click="form.term = 'term2'" :class="[
                                        'flex-1 px-4 py-3 rounded-lg transition-all duration-200 font-medium',
                                        form.term === 'term2'
                                            ? 'bg-blue-600 text-white shadow-md'
                                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                                    ]">
                                        الترم الثاني
                                    </button>
                                </div>
                            </div>

                            <!-- Stats Card -->
                            <div
                                class="bg-gradient-to-r from-blue-50 to-indigo-50 p-4 rounded-lg border border-blue-100">
                                <h3 class="text-sm font-medium text-blue-800 mb-2">
                                    📈 إحصائيات سريعة
                                </h3>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="text-center p-2 bg-white rounded-lg shadow-sm">
                                        <div class="text-lg font-bold text-blue-600">
                                            {{ filledGradesCount }}
                                        </div>
                                        <div class="text-xs text-gray-600">
                                            حقول مملوءة
                                        </div>
                                    </div>
                                    <div class="text-center p-2 bg-white rounded-lg shadow-sm">
                                        <div class="text-lg font-bold text-green-600">
                                            {{ completedStudentsCount }}
                                        </div>
                                        <div class="text-xs text-gray-600">
                                            طلاب مكتملين
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Table Area -->
                <div class="lg:col-span-2">
                    <!-- Table Card -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200">
                        <!-- Table Header -->
                        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-3 h-8 bg-blue-600 rounded-full"></div>
                                    <h2 class="text-xl font-bold text-gray-800">
                                        قائمة الطلاب والدرجات
                                    </h2>
                                </div>

                                <div class="flex items-center gap-3">
                                    <!-- Search Input -->
                                    <div class="relative">
                                        <input type="text" v-model="searchQuery" placeholder="ابحث عن طالب..."
                                            class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 w-48" />
                                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>

                                    <!-- Filter Menu -->
                                    <div class="relative group">
                                        <button
                                            class="p-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-all duration-200">
                                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Table Container -->
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
                                        <th
                                            class="py-4 px-6 text-right font-semibold text-gray-700 border-b border-gray-200 min-w-[200px]">
                                            <div class="flex items-center justify-between">
                                                <span>اسم الطالب</span>
                                                <span class="text-xs font-normal text-gray-500">({{
                                                    filteredStudents.length
                                                }})</span>
                                            </div>
                                        </th>
                                        <th v-for="(header, index) in tableHeaders" :key="index"
                                            class="py-4 px-6 text-right font-semibold text-gray-700 border-b border-gray-200"
                                            :class="{
                                                'bg-blue-50': header.active,
                                            }">
                                            <div class="flex flex-col items-center gap-1">
                                                <span>{{ header.name }}</span>
                                                <span class="text-xs font-normal text-gray-500">({{ header.max
                                                    }})</span>
                                            </div>
                                        </th>
                                        <th
                                            class="py-4 px-6 text-right font-semibold text-gray-700 border-b border-gray-200 min-w-[120px]">
                                            المجموع
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="student in filteredStudents" :key="student.id"
                                        class="hover:bg-gray-50 transition-all duration-200 group" :class="{
                                            'bg-blue-50/30': isStudentComplete(
                                                student.id,
                                            ),
                                        }">
                                        <!-- Student Name -->
                                        <td class="py-4 px-6 border-b border-gray-200">
                                            <div class="flex items-center gap-3">
                                                <div class="relative">
                                                    <div
                                                        class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold">
                                                        {{
                                                            getInitials(
                                                                student.user
                                                                    ?.name,
                                                            )
                                                        }}
                                                    </div>
                                                    <div v-if="
                                                        isStudentComplete(
                                                            student.id,
                                                        )
                                                    "
                                                        class="absolute -top-1 -right-1 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                                                        <svg class="w-3 h-3 text-white" fill="currentColor"
                                                            viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd"
                                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                clip-rule="evenodd" />
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="font-medium text-gray-800">
                                                        {{
                                                            student.user
                                                                ?.name ||
                                                            `طالب ${student.id}`
                                                        }}
                                                    </div>
                                                    <div class="text-xs text-gray-500">
                                                        {{
                                                            student.user
                                                                ?.email ||
                                                            "لا يوجد بريد"
                                                        }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Written Grade -->
                                        <td class="py-4 px-6 border-b border-gray-200">
                                            <div class="relative">
                                                <input type="number" 
                                                    v-model="grades[student.id].written" 
                                                    @input="validateInput(student.id, 'written')"
                                                    @focus="highlightColumn('written')" 
                                                    @blur="unhighlightColumn('written')"
                                                    min="0" max="40" step="0.5" 
                                                    :class="[
                                                        'w-full px-4 py-3 border rounded-lg transition-all duration-200 text-center font-medium',
                                                        getInputClass(grades[student.id].written, 'written'),
                                                    ]" />
                                                <div v-if="grades[student.id].written" 
                                                    class="absolute -top-2 -right-2 text-xs px-2 py-1 rounded-full"
                                                    :class="getScoreBadgeClass(grades[student.id].written, 'written')">
                                                    {{
                                                        calculatePercentage(
                                                            grades[student.id].written,
                                                            'written'
                                                        )
                                                    }}%
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Oral Grade -->
                                        <td class="py-4 px-6 border-b border-gray-200">
                                            <div class="relative">
                                                <input type="number" 
                                                    v-model="grades[student.id].oral" 
                                                    @input="validateInput(student.id, 'oral')"
                                                    @focus="highlightColumn('oral')" 
                                                    @blur="unhighlightColumn('oral')"
                                                    min="0" max="20" step="0.5" 
                                                    :class="[
                                                        'w-full px-4 py-3 border rounded-lg transition-all duration-200 text-center font-medium',
                                                        getInputClass(grades[student.id].oral, 'oral'),
                                                    ]" />
                                                <div v-if="grades[student.id].oral" 
                                                    class="absolute -top-2 -right-2 text-xs px-2 py-1 rounded-full"
                                                    :class="getScoreBadgeClass(grades[student.id].oral, 'oral')">
                                                    {{
                                                        calculatePercentage(
                                                            grades[student.id].oral,
                                                            'oral'
                                                        )
                                                    }}%
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Homework Grade -->
                                        <td class="py-4 px-6 border-b border-gray-200">
                                            <div class="relative">
                                                <input type="number" 
                                                    v-model="grades[student.id].homework" 
                                                    @input="validateInput(student.id, 'homework')"
                                                    @focus="highlightColumn('homework')" 
                                                    @blur="unhighlightColumn('homework')"
                                                    min="0" max="20" step="0.5" 
                                                    :class="[
                                                        'w-full px-4 py-3 border rounded-lg transition-all duration-200 text-center font-medium',
                                                        getInputClass(grades[student.id].homework, 'homework'),
                                                    ]" />
                                                <div v-if="grades[student.id].homework" 
                                                    class="absolute -top-2 -right-2 text-xs px-2 py-1 rounded-full"
                                                    :class="getScoreBadgeClass(grades[student.id].homework, 'homework')">
                                                    {{
                                                        calculatePercentage(
                                                            grades[student.id].homework,
                                                            'homework'
                                                        )
                                                    }}%
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Attendance Grade -->
                                        <td class="py-4 px-6 border-b border-gray-200">
                                            <div class="relative">
                                                <input type="number" 
                                                    v-model="grades[student.id].attendance" 
                                                    @input="validateInput(student.id, 'attendance')"
                                                    @focus="highlightColumn('attendance')" 
                                                    @blur="unhighlightColumn('attendance')"
                                                    min="0" max="20" step="0.5" 
                                                    :class="[
                                                        'w-full px-4 py-3 border rounded-lg transition-all duration-200 text-center font-medium',
                                                        getInputClass(grades[student.id].attendance, 'attendance'),
                                                    ]" />
                                                <div v-if="grades[student.id].attendance" 
                                                    class="absolute -top-2 -right-2 text-xs px-2 py-1 rounded-full"
                                                    :class="getScoreBadgeClass(grades[student.id].attendance, 'attendance')">
                                                    {{
                                                        calculatePercentage(
                                                            grades[student.id].attendance,
                                                            'attendance'
                                                        )
                                                    }}%
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Total Column -->
                                        <td class="py-4 px-6 border-b border-gray-200">
                                            <div class="text-center">
                                                <div class="text-2xl font-bold" :class="getTotalClass(student.id)">
                                                    {{ calculateStudentTotal(student.id) }}
                                                </div>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    {{ calculateStudentPercentage(student.id) }}%
                                                </div>
                                                <div v-if="isStudentComplete(student.id)" 
                                                    class="text-xs mt-2 px-2 py-1 rounded-full inline-block" 
                                                    :class="getStudentStatusClass(student.id)">
                                                    {{ getStudentStatus(student.id) }}
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Table Footer -->
                        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                            <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                                <div class="text-sm text-gray-600">
                                    عرض
                                    <span class="font-semibold text-gray-800">{{
                                        filteredStudents.length
                                        }}</span>
                                    من
                                    <span class="font-semibold text-gray-800">{{
                                        subject.section?.students?.length || 0
                                        }}</span>
                                    طالب
                                </div>

                                <div class="flex items-center gap-3">
                                    <button @click="clearAllGrades"
                                        class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-200 flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        مسح الكل
                                    </button>

                                    <button @click="submitGrades" :disabled="isSubmitting || !isFormValid" :class="[
                                        'px-6 py-3 rounded-lg font-semibold transition-all duration-200 flex items-center gap-2',
                                        isSubmitting || !isFormValid
                                            ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                                            : 'bg-gradient-to-r from-blue-600 to-blue-700 text-white hover:from-blue-700 hover:to-blue-800 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5',
                                    ]">
                                        <svg v-if="isSubmitting" class="animate-spin w-5 h-5" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        <svg v-else class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                        {{
                                            isSubmitting
                                                ? "جاري الحفظ..."
                                                : "حفظ جميع الدرجات"
                                        }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Summary Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                        <!-- Average Card -->
                        <div
                            class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-5 border border-green-100">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-medium text-green-800 mb-1">
                                        متوسط الدرجات
                                    </div>
                                    <div class="text-2xl font-bold text-green-900">
                                        {{ calculateClassAverage() }}
                                    </div>
                                    <div class="text-xs text-green-600 mt-1">
                                        من 100 درجة
                                    </div>
                                </div>
                                <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Completion Card -->
                        <div class="bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl p-5 border border-blue-100">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-medium text-blue-800 mb-1">
                                        اكتمال الإدخال
                                    </div>
                                    <div class="text-2xl font-bold text-blue-900">
                                        {{ completionPercentage }}%
                                    </div>
                                    <div class="text-xs text-blue-600 mt-1">
                                        {{ completedStudentsCount }} طالب مكتمل
                                    </div>
                                </div>
                                <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Top Performer Card -->
                        <div
                            class="bg-gradient-to-r from-purple-50 to-violet-50 rounded-xl p-5 border border-purple-100">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-medium text-purple-800 mb-1">
                                        أعلى طالب
                                    </div>
                                    <div class="text-lg font-bold text-purple-900 truncate">
                                        {{ topPerformer.name || "لا يوجد" }}
                                    </div>
                                    <div class="text-xs text-purple-600 mt-1">
                                        {{ topPerformer.score }} درجة
                                    </div>
                                </div>
                                <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                    </svg>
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
/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* Smooth transitions */
* {
    transition-property:
        background-color, border-color, color, fill, stroke, opacity,
        box-shadow, transform;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 200ms;
}

/* Input focus styles */
input:focus {
    outline: none;
    ring-width: 2px;
}

/* Table row hover effect */
tbody tr {
    transition: all 0.2s ease;
}

tbody tr:hover {
    transform: translateX(4px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* Gradient backgrounds */
.bg-gradient-to-br {
    background-image: linear-gradient(to bottom right,
            var(--tw-gradient-stops));
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .container {
        padding-left: 1rem;
        padding-right: 1rem;
    }

    table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }
}
</style>