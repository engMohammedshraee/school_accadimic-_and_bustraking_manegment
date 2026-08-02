<!-- resources/js/Pages/MonthlyMarks/Create.vue -->
<template>
    <Head title="ادخال الدرجات الشهرية" />
    <DashboardLayouts>
        <Banner>
            <template #title>
                <div class="flex items-center gap-3">
                    <BookOpenIcon class="w-6 h-6" />
                    إدخال الدرجات الشهرية
                </div>
            </template>
        </Banner>

        <div dir="rtl" class="bg-purple-800 py-6 px-4 sm:px-6 lg:px-8">
            <!-- Header Card -->
            <div
                class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl shadow-lg p-6 mb-8 text-white"
            >
                <div class="flex items-center gap-3">
                    <BookOpenIcon class="w-6 h-6" />
                    إدخال الدرجات الشهرية
                </div>
            </div>

            <!-- Filters Card -->
            <div
                class="bg-white rounded-2xl shadow-lg p-6 mb-8 border border-gray-100"
            >
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                            <label class="block mb-1 text-sm font-medium text-gray-700">
                                الترم
                            </label>
                            <select   v-model="form.term" placeholder="اختر الفصل الدراسي" class="w-full">
                               <option value="1">الترم الاول</option>
                               <option value="2">الترم الثاني</option>

                            </select>

                        </div>
                    <div>
                        <label
                            class="block mb-1 text-sm font-medium text-gray-700"
                        >
                            الصف
                        </label>
                        <el-select
                            @change="loadSections(form.grade_id)"
                            v-model="form.grade_id"
                            placeholder="اختر الفصل"
                            class="w-full"
                        >
                            <el-option
                                v-for="clas in clases.grades"
                                :key="clas.id"
                                :value="clas.id"
                                :label="clas.name"
                            />
                        </el-select>
                    </div>

                    <div>
                        <label
                            class="block mb-1 text-sm font-medium text-gray-700"
                        >
                            الشعبة
                        </label>
                        <el-select
                            @change="loadsujects(form.section_id)"
                            v-model="form.section_id"
                            filterable
                            placeholder="اختر الشعبة"
                            class="w-full"
                        >
                            <el-option
                                v-for="section in sections"
                                :key="section.id"
                                :label="section.name"
                                :value="section.id"
                            />
                        </el-select>
                    </div>
                    <div>
                        <label
                            class="block mb-1 text-sm font-medium text-gray-700"
                        >
                            الماده
                        </label>
                        <el-select
                            @change="loadToGrades(form.section_id)"
                            v-model="form.subject_id"
                            filterable
                            placeholder="اختر الماده"
                            class="w-full"
                        >
                            <el-option
                                v-for="sectionsubject in subjects"
                                :key="sectionsubject.id"
                                :label="sectionsubject.subject.name"
                                :value="sectionsubject.id"
                            />
                        </el-select>
                    </div>
                    <div>
                        <label
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            <div class="flex items-center gap-2">
                                <CalendarDaysIcon
                                    class="w-4 h-4 text-gray-500"
                                />
                                رقم الشهر
                            </div>
                        </label>
                        <div class="relative">
                            <input
                                type="number"
                                v-model="form.month_number"
                                placeholder="مثال: 1"
                                min="1"
                                max="12"
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 pl-10 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                            />
                            <CalendarDaysIcon
                                class="absolute left-3 top-3 w-4 h-4 text-gray-400"
                            />
                        </div>
                    </div>

                    <div class="flex items-end">
                        <button
                            @click="validateAndShowTable"
                            :disabled="!isFormValid"
                            :class="[
                                'w-full px-6 py-2.5 rounded-lg font-medium transition duration-200',
                                isFormValid
                                    ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white hover:from-indigo-600 hover:to-purple-700 shadow-md hover:shadow-lg'
                                    : 'bg-gray-200 text-gray-500 cursor-not-allowed',
                            ]"
                        >
                            <div class="flex items-center justify-center gap-2">
                                <EyeIcon class="w-4 h-4" />
                                عرض الجدول
                            </div>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Grades Table Card -->
            <div
                v-if="showTable"
                class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100"
            >
                <!-- Table Header -->
                <div
                    class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200 px-6 py-4"
                >
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between"
                    >
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">
                                درجات الطلاب
                            </h3>
                            <p class="text-sm text-gray-600 mt-1">
                                أدخل درجات الطلاب في الحقول التالية
                            </p>
                        </div>
                        <div class="mt-3 sm:mt-0">
                            <div class="flex items-center gap-4">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-3 h-3 rounded-full bg-green-500"
                                    ></div>
                                    <span class="text-sm text-gray-600"
                                        >تم الإدخال</span
                                    >
                                </div>
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-3 h-3 rounded-full bg-yellow-500"
                                    ></div>
                                    <span class="text-sm text-gray-600"
                                        >غير مكتمل</span
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table Container -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th
                                    class="py-4 px-6 text-right font-semibold text-gray-700 border-b border-gray-200 min-w-[200px] sticky right-0 bg-gray-50 z-10"
                                >
                                    <div class="flex items-center gap-2">
                                        <UserIcon
                                            class="w-4 h-4 text-gray-500"
                                        />
                                        اسم الطالب
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[150px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <DocumentTextIcon
                                            class="w-5 h-5 text-blue-500"
                                        />
                                        <span>التحريري</span>
                                        <span
                                            class="text-xs text-gray-500 font-normal"
                                            >(40 درجة)</span
                                        >
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[150px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <MicrophoneIcon
                                            class="w-5 h-5 text-green-500"
                                        />
                                        <span>الشفوي</span>
                                        <span
                                            class="text-xs text-gray-500 font-normal"
                                            >(20 درجة)</span
                                        >
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[150px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <HomeIcon
                                            class="w-5 h-5 text-orange-500"
                                        />
                                        <span>الواجب</span>
                                        <span
                                            class="text-xs text-gray-500 font-normal"
                                            >(10 درجة)</span
                                        >
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[150px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <CheckCircleIcon
                                            class="w-5 h-5 text-purple-500"
                                        />
                                        <span>الحضور</span>
                                        <span
                                            class="text-xs text-gray-500 font-normal"
                                            >(10 درجة)</span
                                        >
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[120px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <CalculatorIcon
                                            class="w-5 h-5 text-red-500"
                                        />
                                        <span>المجموع</span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(student, index) in students"
                                :key="student.id"
                                :class="[
                                    'border-b border-gray-100 hover:bg-gray-50 transition duration-150',
                                    index % 2 === 0
                                        ? 'bg-white'
                                        : 'bg-gray-50/50',
                                ]"
                            >
                                <!-- Student Name -->
                                <td
                                    class="py-4 px-6 text-gray-800 font-medium sticky right-0 bg-inherit z-10"
                                >
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center"
                                        >
                                            <UserIcon
                                                class="w-4 h-4 text-indigo-600"
                                            />
                                        </div>
                                        <div>
                                            <div class="font-medium">
                                                {{ student.user.name }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                {{ student.id }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Written -->
                                <td class="py-4 px-6">
                                    <GradeInput
                                        v-model="grades[student.id].written"
                                        :max="40"
                                        color="blue"
                                        @change="calculateTotal(student.id)"
                                        :error="
                                            getGradeError(student.id, 'written')
                                        "
                                    />
                                </td>

                                <!-- Oral -->
                                <td class="py-4 px-6">
                                    <GradeInput
                                        v-model="grades[student.id].oral"
                                        :max="20"
                                        color="green"
                                        @change="calculateTotal(student.id)"
                                        :error="
                                            getGradeError(student.id, 'oral')
                                        "
                                    />
                                </td>

                                <!-- Homework -->
                                <td class="py-4 px-6">
                                    <GradeInput
                                        v-model="grades[student.id].homework"
                                        :max="20"
                                        color="orange"
                                        @change="calculateTotal(student.id)"
                                        :error="
                                            getGradeError(
                                                student.id,
                                                'homework',
                                            )
                                        "
                                    />
                                </td>

                                <!-- Attendance -->
                                <td class="py-4 px-6">
                                    <GradeInput
                                        v-model="grades[student.id].attendance"
                                        :max="20"
                                        color="purple"
                                        @change="calculateTotal(student.id)"
                                        :error="
                                            getGradeError(
                                                student.id,
                                                'attendance',
                                            )
                                        "
                                    />
                                </td>

                                <!-- Total -->
                                <td class="py-4 px-6">
                                    <div class="text-center">
                                        <div
                                            class="text-xl font-bold text-gray-800"
                                        >
                                            {{ calculateTotal(student.id) }}
                                        </div>
                                        <div
                                            :class="[
                                                'text-xs px-2 py-1 rounded-full inline-block mt-1',
                                                getTotalColor(student.id),
                                            ]"
                                        >
                                            {{
                                                getTotalPercentage(student.id)
                                            }}%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Table Footer -->
                <div class="bg-gray-50 border-t border-gray-200 px-6 py-4">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between"
                    >
                        <div class="text-sm text-gray-600 mb-4 sm:mb-0">
                            <div class="flex items-center gap-4">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-2 h-2 rounded-full bg-green-500"
                                    ></div>
                                    <span
                                        >إكمال: {{ completedStudents }}/{{
                                            students.length
                                        }}</span
                                    >
                                </div>
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-2 h-2 rounded-full bg-blue-500"
                                    ></div>
                                    <span>المجموع الكلي: {{ totalSum }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <button
                                @click="resetAll"
                                class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition duration-200 flex items-center gap-2"
                            >
                                <ArrowPathIcon class="w-4 h-4" />
                                إعادة تعيين
                            </button>
                            <button
                                @click="submit"
                                :disabled="!isGradesValid || submitting"
                                :class="[
                                    'px-8 py-2.5 rounded-lg font-medium transition duration-200 flex items-center gap-2',
                                    isGradesValid && !submitting
                                        ? 'bg-gradient-to-r from-emerald-500 to-green-600 text-white hover:from-emerald-600 hover:to-green-700 shadow-md hover:shadow-lg'
                                        : 'bg-gray-200 text-gray-500 cursor-not-allowed',
                                ]"
                            >
                                <template v-if="submitting">
                                    <ArrowPathIcon
                                        class="w-4 h-4 animate-spin"
                                    />
                                    جاري الحفظ...
                                </template>
                                <template v-else>
                                    <CheckIcon class="w-4 h-4" />
                                    حفظ الدرجات
                                </template>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div
                        class="w-24 h-24 mx-auto mb-6 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center"
                    >
                        <TableCellsIcon class="w-12 h-12 text-indigo-500" />
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">
                        أدخل بيانات الشهر أولاً
                    </h3>
                    <p class="text-gray-600 mb-8">
                        يرجى تعبئة بيانات الشهر والسنة والفصل الدراسي ثم الضغط
                        على "عرض الجدول"
                    </p>
                </div>
            </div>

            <!-- Success Notification -->
            <div
                v-if="showSuccess"
                class="fixed bottom-4 right-4 bg-gradient-to-r from-emerald-500 to-green-600 text-white p-4 rounded-xl shadow-xl max-w-sm transform transition-all duration-300 animate-slide-up"
            >
                <div class="flex items-center gap-3">
                    <CheckCircleIcon class="w-6 h-6" />
                    <div>
                        <div class="font-semibold">تم الحفظ بنجاح!</div>
                        <div class="text-sm opacity-90">
                            تم حفظ الدرجات الشهرية بنجاح
                        </div>
                    </div>
                    <button @click="showSuccess = false" class="ml-auto">
                        <XMarkIcon class="w-5 h-5" />
                    </button>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<script setup>
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import GradeInput from "@/Components/GradeInput.vue";
import Banner from "@/Components/Banner.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { reactive, ref, computed, onMounted, watch } from "vue";
import axios from "axios";

// props
const props = defineProps({
    clases: Object,
});

// state
const students = ref([]);
const sections = ref([]);
const subjects = ref([]);
const showTable = ref(false);
const submitting = ref(false);
const showSuccess = ref(false);
const totals = reactive({});
const grades = reactive({});
const loadSections = async (gradeId) => {
    form.section_id = "";
    sections.value = [];

    if (!gradeId) return;

    try {
        const { data } = await axios.get(
            route("students.getsections", gradeId),
        );
        sections.value = data;
    } catch (e) {
        console.error("Failed to load sections (from)", e);
    }
};
const loadsujects = async (sectionid) => {
    // form.section_id = "";
    subjects.value = [];

    if (!sectionid) return;

    try {
        const { data } = await axios.get(
            route("controll.sectionassiment", sectionid),
        );
        subjects.value = data;
        console.log(subjects.value);
    } catch (e) {
        console.error("Failed to load sections (from)", e);
    }
};

// form
const form = useForm({
    month_number: "",
    // academic_year: "",
    term: "",
    subject_id: "",
    subject_assignment_id:"",
    teacher_id: "",
    grade_id: "",
    section_id: "",
    grades: [],
});

// ✅ جلب الطلاب عند اختيار الصف
const loadToGrades = async (section_id) => {
    students.value = [];

    if (!section_id) return;

    try {
        const response = await axios.get(
            route("controll.interdegres", { section_id }),
        );

        // ✅ البيانات الصحيحة
        students.value = response.data;

        // ✅ تهيئة الدرجات لكل طالب
        students.value.forEach((student) => {
            grades[student.id] = {
                written: "",
                oral: "",
                homework: "",
                attendance: "",
                stage_id: student.stage_id,
                total: 0,
            };

            totals[student.id] = 0;
        });
    } catch (e) {
        console.error("Failed to load students", e);
    }
};

// 🔥 الأفضل: مراقبة تغيير الصف
watch(
    () => form.section_id,
    (val) => {
        loadToGrades(val);
    },
);

// computed
const isFormValid = computed(() => {
    return form.month_number && form.academic_year;
});

const completedStudents = computed(() => {
    return students.value.filter((student) => {
        const g = grades[student.id];
        return (
            g &&
            g.written !== "" &&
            g.oral !== "" &&
            g.homework !== "" &&
            g.attendance !== ""
        );
    }).length;
});

const isGradesValid = computed(() => {
    return showTable.value && completedStudents.value > 0;
});

const totalSum = computed(() => {
    return students.value.reduce((sum, student) => {
        return sum + (totals[student.id] || 0);
    }, 0);
});

// methods
const calculateTotal = (studentId) => {
    const g = grades[studentId];
    if (!g) return 0;

    const written = parseFloat(g.written) || 0;
    const oral = parseFloat(g.oral) || 0;
    const homework = parseFloat(g.homework) || 0;
    const attendance = parseFloat(g.attendance) || 0;

    totals[studentId] = written + oral + homework + attendance;

    return totals[studentId];
};

const validateAndShowTable = () => {
    if (isFormValid.value) {
        showTable.value = true;

        students.value.forEach((student) => {
            calculateTotal(student.id);
        });
    }
};

const resetAll = () => {
    students.value.forEach((student) => {
        grades[student.id] = {
            written: "",
            oral: "",
            homework: "",
            attendance: "",
            stage_id: student.stage_id,
            total: 0,
        };

        totals[student.id] = 0;
    });
};

const submit = async () => {
    if (!isGradesValid.value) return;

    submitting.value = true;

    form.grades = students.value.map((student) => ({
        student_id: student.id,
        subject_id: form.subject_id,
        written: grades[student.id].written,
        oral: grades[student.id].oral,
        homework: grades[student.id].homework,
        attendance: grades[student.id].attendance,
        stage_id: grades[student.id].stage_id,
        total: totals[student.id],
    }));

    try {
        await form.post(route("monthlymarks.store"), {
            preserveScroll: true,
            onSuccess: () => {
                showSuccess.value = true;
                setTimeout(() => (showSuccess.value = false), 3000);
            },
            onFinish: () => {
                submitting.value = false;
            },
        });
    } catch (e) {
        submitting.value = false;
    }
};

const getGradeError = (studentId, field) => {
    const index = form.grades.findIndex((g) => g.student_id === studentId);
    if (index === -1) return null;
    return form.errors[`grades.${index}.${field}`] ?? null;
};

const getTotalPercentage = (studentId) => {
    const total = totals[studentId] || 0;
    return total.toFixed(1);
};

const getTotalColor = (studentId) => {
    const percentage = parseFloat(getTotalPercentage(studentId));
    if (percentage >= 85) return "bg-green-100 text-green-800";
    if (percentage >= 70) return "bg-blue-100 text-blue-800";
    if (percentage >= 50) return "bg-yellow-100 text-yellow-800";
    return "bg-red-100 text-red-800";
};

onMounted(() => {
    const year = new Date().getFullYear();
    form.academic_year = `${year}-${year + 1}`;
});
</script>
<style>
@keyframes slide-up {
    from {
        transform: translateY(100%);
        opacity: 0;
    }

    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.animate-slide-up {
    animation: slide-up 0.3s ease-out;
}

/* Custom scrollbar for table */
.overflow-x-auto::-webkit-scrollbar {
    height: 8px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>
