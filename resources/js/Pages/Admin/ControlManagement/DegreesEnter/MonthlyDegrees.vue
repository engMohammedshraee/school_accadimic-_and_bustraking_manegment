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

        <div dir="rtl" class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-6 px-4 sm:px-6 lg:px-8">
            <!-- Header Card with gradient -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl shadow-xl p-6 mb-8 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-16 translate-x-16"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full translate-y-12 -translate-x-12"></div>
                <div class="relative z-10 flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h1 class="text-2xl font-bold mb-2">إدخال الدرجات الشهرية</h1>
                        <p class="text-indigo-100 text-sm">قم بإدخال درجات الطلاب لكل مادة وشهر</p>
                    </div>
                    <div class="flex gap-2">
                        <div class="bg-white/20 backdrop-blur-sm rounded-xl px-3 py-1.5 text-sm">
                            <span class="font-mono">{{ currentYear }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters Card with enhanced design -->
            <div class="bg-white rounded-2xl shadow-xl mb-8 border border-gray-100 overflow-hidden">
                <div class="bg-gray-50/80 px-6 py-3 border-b border-gray-100">
                    <div class="flex items-center gap-2 text-gray-700">
                        <FunnelIcon class="w-4 h-4" />
                        <span class="font-medium">فلتر البيانات</span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-5">
                        <!-- Term -->
                        <div>
                            <label class="block mb-1.5 text-sm font-semibold text-gray-700">
                                <span class="flex items-center gap-1">
                                    <AcademicCapIcon class="w-4 h-4 text-indigo-500" />
                                    الترم
                                </span>
                            </label>
                            <select v-model="form.term" class="w-full rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                                <option value="1">الترم الأول</option>
                                <option value="2">الترم الثاني</option>
                            </select>
                        </div>

                        <!-- Grade -->
                        <div>
                            <label class="block mb-1.5 text-sm font-semibold text-gray-700">
                                <span class="flex items-center gap-1">
                                    <BuildingLibraryIcon class="w-4 h-4 text-indigo-500" />
                                    الصف
                                </span>
                            </label>
                            <el-select
                                @change="loadSections"
                                v-model="grade_id"
                                placeholder="اختر الصف"
                                class="w-full"
                                popper-class="custom-popper"
                            >
                                <el-option
                                    v-for="clas in clases.grades"
                                    :key="clas.id"
                                    :value="clas.id"
                                    :label="clas.name"
                                />
                            </el-select>
                        </div>

                        <!-- Section -->
                        <div>
                            <label class="block mb-1.5 text-sm font-semibold text-gray-700">
                                <span class="flex items-center gap-1">
                                    <UsersIcon class="w-4 h-4 text-indigo-500" />
                                    الشعبة
                                </span>
                            </label>
                            <el-select
                                @change="loadSubjects"
                                v-model="section_id"
                                filterable
                                placeholder="اختر الشعبة"
                                class="w-full"
                                :disabled="!grade_id"
                            >
                                <el-option
                                    v-for="section in sections"
                                    :key="section.id"
                                    :label="section.name"
                                    :value="section.id"
                                />
                            </el-select>
                        </div>

                        <!-- Subject -->
                        <div>
                            <label class="block mb-1.5 text-sm font-semibold text-gray-700">
                                <span class="flex items-center gap-1">
                                    <BookOpenIcon class="w-4 h-4 text-indigo-500" />
                                    المادة
                                </span>
                            </label>
                            <el-select
                                v-model="form.subject_assignment_id"
                                filterable
                                placeholder="اختر المادة"
                                class="w-full"
                                :disabled="!section_id"
                            >
                                <el-option
                                    v-for="sectionsubject in subjects"
                                    :key="sectionsubject.id"
                                    :label="sectionsubject.subject.name"
                                    :value="sectionsubject.id"
                                />
                            </el-select>
                        </div>

                        <!-- Month -->
                        <div>
                            <label class="block mb-1.5 text-sm font-semibold text-gray-700">
                                <span class="flex items-center gap-1">
                                    <CalendarDaysIcon class="w-4 h-4 text-indigo-500" />
                                    رقم الشهر
                                </span>
                            </label>
                            <input
                                type="number"
                                v-model="form.month_number"
                                placeholder="1 - 12"
                                min="1"
                                max="12"
                                class="w-full rounded-xl border-gray-200 bg-gray-50 focus:bg-white px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                            />
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button
                            @click="validateAndShowTable"
                            :disabled="!isFormValid"
                            :class="[
                                'px-8 py-2.5 rounded-xl font-semibold transition-all duration-200 flex items-center gap-2 shadow-md',
                                isFormValid
                                    ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white hover:from-indigo-600 hover:to-purple-700 hover:shadow-lg transform hover:scale-[1.02]'
                                    : 'bg-gray-200 text-gray-500 cursor-not-allowed shadow-none',
                            ]"
                        >
                            <EyeIcon class="w-4 h-4" />
                            عرض الجدول
                        </button>
                    </div>
                </div>
            </div>

            <!-- Grades Table Card -->
            <div v-if="showTable" class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                <!-- Table Header with stats -->
                <div class="bg-gradient-to-r from-gray-50 to-white border-b border-gray-200 px-6 py-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                                <ClipboardDocumentListIcon class="w-5 h-5 text-indigo-500" />
                                درجات الطلاب
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ students.length }} طالب | المادة: {{ getSelectedSubjectName }} | الشهر: {{ form.month_number }}
                            </p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-green-500 shadow-sm"></div>
                                <span class="text-sm text-gray-600">مكتمل</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-yellow-500 shadow-sm"></div>
                                <span class="text-sm text-gray-600">غير مكتمل</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table Container with custom scroll -->
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full min-w-[800px]">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="py-4 px-5 text-right font-bold text-gray-700 sticky right-0 bg-gray-50 z-10 min-w-[200px]">
                                    <div class="flex items-center gap-2">
                                        <UserIcon class="w-4 h-4 text-indigo-500" />
                                        اسم الطالب
                                    </div>
                                </th>
                                <th class="py-4 px-4 text-center font-bold text-gray-700 min-w-[130px]">
                                    <div class="flex flex-col items-center gap-1">
                                        <DocumentTextIcon class="w-5 h-5 text-blue-500" />
                                        <span>التحريري</span>
                                        <span class="text-xs text-gray-400 font-normal">(40)</span>
                                    </div>
                                </th>
                                <th class="py-4 px-4 text-center font-bold text-gray-700 min-w-[130px]">
                                    <div class="flex flex-col items-center gap-1">
                                        <MicrophoneIcon class="w-5 h-5 text-green-500" />
                                        <span>الشفوي</span>
                                        <span class="text-xs text-gray-400 font-normal">(20)</span>
                                    </div>
                                </th>
                                <th class="py-4 px-4 text-center font-bold text-gray-700 min-w-[130px]">
                                    <div class="flex flex-col items-center gap-1">
                                        <HomeIcon class="w-5 h-5 text-orange-500" />
                                        <span>الواجب</span>
                                        <span class="text-xs text-gray-400 font-normal">(10)</span>
                                    </div>
                                </th>
                                <th class="py-4 px-4 text-center font-bold text-gray-700 min-w-[130px]">
                                    <div class="flex flex-col items-center gap-1">
                                        <CheckCircleIcon class="w-5 h-5 text-purple-500" />
                                        <span>المواظبة</span>
                                        <span class="text-xs text-gray-400 font-normal">(10)</span>
                                    </div>
                                </th>
                                <th class="py-4 px-4 text-center font-bold text-gray-700 min-w-[120px] sticky left-0 bg-gray-50 z-10">
                                    <div class="flex flex-col items-center gap-1">
                                        <CalculatorIcon class="w-5 h-5 text-red-500" />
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
                                    'border-b border-gray-100 transition-all duration-150',
                                    index % 2 === 0 ? 'bg-white hover:bg-gray-50/80' : 'bg-gray-50/30 hover:bg-gray-50/80',
                                ]"
                            >
                                <!-- Student Name -->
                                <td class="py-4 px-5 sticky right-0 bg-inherit z-10">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-100 to-indigo-200 flex items-center justify-center shadow-sm">
                                            <span class="text-indigo-700 font-bold text-sm">
                                                {{ student.user.name.charAt(0).toUpperCase() }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-800">{{ student.user.name }}</div>
                                            <div class="text-xs text-gray-400">#{{ student.id }}</div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Written -->
                                <td class="py-3 px-4">
                                    <GradeInput
                                        v-model="grades[student.id].written"
                                        :max="40"
                                        color="blue"
                                        @change="calculateTotal(student.id)"
                                        :error="getGradeError(student.id, 'written')"
                                    />
                                </td>

                                <!-- Oral -->
                                <td class="py-3 px-4">
                                    <GradeInput
                                        v-model="grades[student.id].oral"
                                        :max="20"
                                        color="green"
                                        @change="calculateTotal(student.id)"
                                        :error="getGradeError(student.id, 'oral')"
                                    />
                                </td>

                                <!-- Homework -->
                                <td class="py-3 px-4">
                                    <GradeInput
                                        v-model="grades[student.id].homework"
                                        :max="10"
                                        color="orange"
                                        @change="calculateTotal(student.id)"
                                        :error="getGradeError(student.id, 'homework')"
                                    />
                                </td>

                                <!-- Attendance -->
                                <td class="py-3 px-4">
                                    <GradeInput
                                        v-model="grades[student.id].attendance"
                                        :max="10"
                                        color="purple"
                                        @change="calculateTotal(student.id)"
                                        :error="getGradeError(student.id, 'attendance')"
                                    />
                                </td>

                                <!-- Total -->
                                <td class="py-4 px-4 sticky left-0 bg-inherit z-10">
                                    <div class="text-center">
                                        <div class="text-xl font-bold" :class="getTotalTextColor(student.id)">
                                            {{ calculateTotal(student.id) }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            من 80
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Table Footer with actions -->
                <div class="bg-gray-50 border-t border-gray-200 px-6 py-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex flex-wrap items-center gap-5 text-sm">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                <span class="text-gray-600">إكمال: <span class="font-bold text-gray-800">{{ completedStudents }}</span>/{{ students.length }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full bg-indigo-500"></div>
                                <span class="text-gray-600">المجموع الكلي: <span class="font-bold text-gray-800">{{ totalSum }}</span></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full bg-amber-500"></div>
                                <span class="text-gray-600">المعدل: <span class="font-bold text-gray-800">{{ classAverage }}</span></span>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <button
                                @click="resetAll"
                                class="px-5 py-2 border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-100 transition-all duration-200 flex items-center gap-2"
                            >
                                <ArrowPathIcon class="w-4 h-4" />
                                إعادة تعيين
                            </button>
                            <button
                                @click="submit"
                                :disabled="!isGradesValid || submitting"
                                :class="[
                                    'px-7 py-2 rounded-xl font-semibold transition-all duration-200 flex items-center gap-2 shadow-md',
                                    isGradesValid && !submitting
                                        ? 'bg-gradient-to-r from-emerald-500 to-green-600 text-white hover:from-emerald-600 hover:to-green-700 hover:shadow-lg transform hover:scale-[1.02]'
                                        : 'bg-gray-200 text-gray-500 cursor-not-allowed shadow-none',
                                ]"
                            >
                                <template v-if="submitting">
                                    <ArrowPathIcon class="w-4 h-4 animate-spin" />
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

            <!-- Empty State with better design -->
            <div v-else class="bg-white rounded-2xl shadow-xl p-12 text-center">
                <div class="max-w-md mx-auto">
                    <div class="w-28 h-28 mx-auto mb-6 rounded-full bg-gradient-to-br from-indigo-100 to-indigo-200 flex items-center justify-center shadow-inner">
                        <TableCellsIcon class="w-12 h-12 text-indigo-400" />
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">لا توجد بيانات للعرض</h3>
                    <p class="text-gray-500 mb-6 leading-relaxed">
                        يرجى اختيار الترم، الصف، الشعبة، المادة، ورقم الشهر<br>
                        ثم الضغط على زر "عرض الجدول" لبدء إدخال الدرجات
                    </p>
                    <div class="bg-gray-50 rounded-xl p-4 inline-block mx-auto">
                        <div class="flex items-center gap-3 text-sm text-gray-500">
                            <CheckCircleIcon class="w-4 h-4 text-green-500" />
                            <span>تأكد من إدخال جميع الحقول المطلوبة</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Success Notification with animation -->
            <Transition
                enter-active-class="transition-all duration-300 ease-out"
                enter-from-class="opacity-0 translate-y-4"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition-all duration-200 ease-in"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 translate-y-4"
            >
                <div v-if="showSuccess" class="fixed bottom-6 left-6 z-50">
                    <div class="bg-gradient-to-r from-emerald-500 to-green-600 text-white p-4 rounded-xl shadow-2xl max-w-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">
                                <CheckCircleIcon class="w-5 h-5" />
                            </div>
                            <div>
                                <div class="font-bold">تم الحفظ بنجاح!</div>
                                <div class="text-sm opacity-90">تم حفظ الدرجات الشهرية بنجاح</div>
                            </div>
                            <button @click="showSuccess = false" class="mr-4 hover:bg-white/20 rounded-lg p-1 transition-colors">
                                <XMarkIcon class="w-5 h-5" />
                            </button>
                        </div>
                    </div>
                </div>
            </Transition>
        </div>
    </DashboardLayouts>
</template>

<script setup>
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import GradeInput from "@/Components/GradeInput.vue";
import Banner from "@/Components/Banner.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { reactive, ref, computed, onMounted } from "vue";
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
const section_id = ref(null);
const grade_id = ref(null);
const currentYear = ref("");

const loadSections = async () => {
    form.subject_assignment_id = "";
    sections.value = [];

    if (!grade_id.value) return;

    try {
        const { data } = await axios.get(
            route("students.getsections", grade_id.value),
        );
        sections.value = data;
    } catch (e) {
        console.error("Failed to load sections", e);
    }
};

const loadSubjects = async () => {
    form.subject_assignment_id = "";
    subjects.value = [];

    if (!section_id.value) return;

    try {
        const { data } = await axios.get(
            route("controll.sectionassiment", section_id.value),
        );
        subjects.value = data;
    } catch (e) {
        console.error("Failed to load subjects", e);
    }
};

// form
const form = useForm({
    month_number: "",
    academic_year: "",
    term: "1",
    subject_assignment_id: "",
    grades: [],
});

// Load students
const loadStudents = async () => {
    students.value = [];

    if (!section_id.value) return;

    try {
        const response = await axios.get(
            route("controll.interdegres", { section_id: section_id.value }),
        );
        students.value = response.data;

        students.value.forEach((student) => {
            grades[student.id] = {
                written: "",
                oral: "",
                homework: "",
                attendance: "",
                total: 0,
            };
            totals[student.id] = 0;
        });
    } catch (e) {
        console.error("Failed to load students", e);
    }
};

// Watch section_id to load students
import { watch } from "vue";
watch(section_id, (newVal) => {
    if (newVal) {
        loadStudents();
    }
});

// Computed
const isFormValid = computed(() => {
    return form.month_number && form.term && grade_id.value && section_id.value && form.subject_assignment_id;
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

const classAverage = computed(() => {
    if (students.value.length === 0) return "0";
    const avg = totalSum.value / students.value.length;
    return avg.toFixed(1);
});

const getSelectedSubjectName = computed(() => {
    const selected = subjects.value.find(s => s.id === form.subject_assignment_id);
    return selected?.subject?.name || "غير محدد";
});

// Methods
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
        written: grades[student.id].written,
        oral: grades[student.id].oral,
        homework: grades[student.id].homework,
        attendance: grades[student.id].attendance,
        total: totals[student.id],
    }));

    form.subject_assignment_id = form.subject_assignment_id;
    form.month_number = form.month_number;
    form.term = form.term;
    form.academic_year = currentYear.value;

    try {
        await form.post(route("controll.store"), {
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

const getTotalTextColor = (studentId) => {
    const total = totals[studentId] || 0;
    if (total >= 70) return "text-green-600";
    if (total >= 50) return "text-yellow-600";
    return "text-red-600";
};

onMounted(() => {
    const year = new Date().getFullYear();
    currentYear.value = `${year}-${year + 1}`;
    form.academic_year = currentYear.value;
});
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    height: 8px;
    width: 8px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #c7d2fe;
    border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #a5b4fc;
}

/* Element Plus overrides */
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
</style>

<style>
.custom-popper {
    border-radius: 0.75rem !important;
    box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1) !important;
}

.custom-popper .el-select-dropdown__item {
    padding: 0.5rem 1rem;
}

.custom-popper .el-select-dropdown__item:hover {
    background-color: #eef2ff !important;
}
</style>