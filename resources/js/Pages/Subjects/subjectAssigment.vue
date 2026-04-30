<template>
    <Head title="إضافة مواد دراسية جديدة" />
    <DashboardLayouts>
        <Banner></Banner>
        <div dir="rtl">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1
                            class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-3"
                        >
                            <div
                                class="p-2 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg"
                            >
                                <svg
                                    class="w-6 h-6 text-white"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                                    />
                                </svg>
                            </div>
                            إضافة مواد دراسية جديدة
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-2">
                            إضافة عدة مواد للشعب المختلفة في المدرسة. يمكنك إضافة مواد متعددة مرة واحدة.
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button
                            @click="GoBack()"
                            class="flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700 transition-all"
                        >
                            <svg
                                class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"
                                />
                            </svg>
                            رجوع للقائمة
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Form Container -->
            <div
                class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden"
            >
                <!-- Form Progress -->
                <div
                    class="px-8 py-4 border-b border-gray-100 dark:border-gray-700 bg-gradient-to-r from-blue-50 to-purple-50 dark:from-gray-900 dark:to-gray-800"
                >
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-bold"
                                >
                                    1
                                </div>
                                <span
                                    class="text-sm font-medium text-gray-700 dark:text-gray-300"
                                    >المواد الدراسية</span
                                >
                            </div>
                            <div
                                class="w-12 h-0.5 bg-gray-300 dark:bg-gray-600"
                            ></div>
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-8 h-8 rounded-full bg-gray-300 dark:bg-gray-700 text-gray-600 dark:text-gray-400 flex items-center justify-center text-sm font-bold"
                                >
                                    2
                                </div>
                                <span
                                    class="text-sm font-medium text-gray-500 dark:text-gray-500"
                                    >الإرسال</span
                                >
                            </div>
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            {{ form.subjectAssignments.length }} مواد
                        </div>
                    </div>
                </div>

                <!-- Dynamic Form Rows -->
                <div class="p-6">
                    <form @submit.prevent="submitForm">
                        <!-- Dynamic Subjects List -->
                        <div
                            v-for="(assignment, index) in form.subjectAssignments"
                            :key="index"
                            class="mb-8 p-6 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/30 relative"
                        >
                            <!-- Row Header with Delete Button -->
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-bold text-gray-800 dark:text-white text-sm flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xs font-bold">{{ index + 1 }}</span>
                                    تفاصيل المادة
                                </h3>
                                <button
                                    v-if="form.subjectAssignments.length > 1"
                                    type="button"
                                    @click="removeRow(index)"
                                    class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Row Fields -->
                            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
                                <!-- Subject Name -->
                                <div>
                                    <label class="block mb-2 text-sm font-semibold text-gray-900 dark:text-white">
                                        المادة الدراسية *
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <el-select
                                        v-model="assignment.subject_id"
                                        filterable
                                        placeholder="اختر المادة"
                                        class="w-full border-2 rounded-lg"
                                    >
                                        <el-option
                                            v-for="subject in props.subjects"
                                            :key="subject.id"
                                            :label="subject.name"
                                            :value="subject.id"
                                        />
                                    </el-select>
                                </div>

                                <!-- Grade -->
                                <div>
                                    <label class="block mb-2 text-sm font-semibold text-gray-900 dark:text-white">
                                        الصف الدراسي *
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <select
                                            v-model="assignment.grade_id"
                                            @change="onGradeChange(index, $event)"
                                            class="w-full py-3.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none cursor-pointer transition-all"
                                            required
                                        >
                                            <option value="" disabled>اختر الصف</option>
                                            <option
                                                v-for="grade in grades"
                                                :key="grade.id"
                                                :value="grade.id"
                                            >
                                                {{ grade.name }}
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Section -->
                                <div>
                                    <label class="block mb-2 text-sm font-semibold text-gray-900 dark:text-white">
                                        الشعبة *
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <select
                                            v-model="assignment.section_id"
                                            :disabled="!assignment.grade_id"
                                            class="w-full py-3.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none cursor-pointer transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                                            required
                                        >
                                            <option value="" disabled>
                                                {{ assignment.grade_id ? "اختر الشعبة" : "اختر الصف أولاً" }}
                                            </option>
                                            <option
                                                v-for="section in getSectionsForRow(index)"
                                                :key="section.id"
                                                :value="section.id"
                                            >
                                                {{ section.name }}
                                            </option>
                                        </select>
                                        <div
                                            v-if="loadingRows[index]"
                                            class="absolute inset-y-0 left-0 flex items-center pr-3"
                                        >
                                            <div class="w-4 h-4 border-2 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Teacher -->
                                <div>
                                    <label class="block mb-2 text-sm font-semibold text-gray-900 dark:text-white">
                                        المعلم المسؤول
                                        <span class="text-xs font-normal text-gray-500">(اختياري)</span>
                                    </label>
                                    <select
                                        v-model="assignment.teacher_id"
                                        class="w-full py-3.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none cursor-pointer transition-all"
                                    >
                                        <option value="">اختر المعلم</option>
                                        <option
                                            v-for="teacher in teachers"
                                            :key="teacher.id"
                                            :value="teacher.id"
                                        >
                                            {{ teacher.user?.name || "معلم" }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Weekly Hours -->
                                <div>
                                    <label class="block mb-2 text-sm font-semibold text-gray-900 dark:text-white">
                                        الحصص الأسبوعية *
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <div class="flex items-center gap-3">
                                        <button
                                            type="button"
                                            @click="assignment.weekly_hours = Math.max(0, (assignment.weekly_hours || 0) - 1)"
                                            class="p-2.5 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors"
                                        >
                                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                            </svg>
                                        </button>
                                        <div class="flex-1">
                                            <input
                                                v-model="assignment.weekly_hours"
                                                type="number"
                                                min="0"
                                                max="50"
                                                class="w-full text-center py-3.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                            />
                                            <div class="mt-1 text-xs text-center text-gray-500">
                                                {{ assignment.weekly_hours || 0 }} حصة/أسبوع
                                            </div>
                                        </div>
                                        <button
                                            type="button"
                                            @click="assignment.weekly_hours = Math.min(50, (assignment.weekly_hours || 0) + 1)"
                                            class="p-2.5 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors"
                                        >
                                            <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Add Another Subject Button -->
                        <div class="flex justify-center my-6">
                            <button
                                type="button"
                                @click="addRow"
                                class="flex items-center gap-2 px-6 py-3 text-sm font-medium text-blue-600 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-all"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                إضافة مادة أخرى
                            </button>
                        </div>

                        <!-- School Info and Actions Row -->
                        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 pt-8 border-t border-gray-100 dark:border-gray-700">
                            <!-- School Info -->
                            <div class="lg:col-span-2">
                                <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-blue-50 to-purple-50 dark:from-gray-900 dark:to-gray-800 rounded-xl border border-blue-100 dark:border-blue-900/30">
                                    <div class="p-3 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-gray-800 dark:text-white text-sm">{{ school?.name }}</h3>
                                        <div class="flex items-center gap-4 mt-1">
                                            <span class="text-xs text-gray-600 dark:text-gray-400">
                                                <span class="font-medium">{{ grades.length }}</span> فصل
                                            </span>
                                            <span class="text-xs text-gray-600 dark:text-gray-400">
                                                <span class="font-medium">{{ teachers.length }}</span> معلم
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="lg:col-span-2">
                                <div class="flex items-center justify-end gap-4">
                                    <button
                                        type="button"
                                        @click="resetForm"
                                        class="px-6 py-3.5 text-sm font-medium text-gray-700 bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-all"
                                    >
                                        مسح النموذج
                                    </button>
                                    <button
                                        type="submit"
                                        :disabled="form.processing"
                                        class="flex items-center gap-2 px-8 py-3.5 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl hover:from-blue-700 hover:to-purple-700 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800 transition-all shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed"
                                    >
                                        <svg
                                            v-if="form.processing"
                                            class="w-5 h-5 animate-spin"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                        </svg>
                                        {{ form.processing ? "جاري الحفظ..." : "حفظ جميع المواد" }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <div class="bg-gradient-to-r from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-900/10 rounded-xl p-5 border border-blue-100 dark:border-blue-900/30">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">المواد المضافة</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ form.subjectAssignments.length }}</p>
                        </div>
                        <div class="p-3 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-900/10 rounded-xl p-5 border border-purple-100 dark:border-purple-900/30">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">المدرسين المتاحين</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ teachers.length }}</p>
                        </div>
                        <div class="p-3 bg-purple-100 dark:bg-purple-900/30 rounded-lg">
                            <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-900/10 rounded-xl p-5 border border-green-100 dark:border-green-900/30">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">إجمالي الحصص</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ totalWeeklyHours }}</p>
                        </div>
                        <div class="p-3 bg-green-100 dark:bg-green-900/30 rounded-lg">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Success Notification -->
            <div
                v-if="showSuccess"
                class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
            >
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 max-w-md w-full mx-4 shadow-2xl">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 dark:bg-green-900/30 mb-6">
                            <svg class="h-10 w-10 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">تم بنجاح!</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">تم إنشاء {{ form.subjectAssignments.length }} مادة دراسية بنجاح</p>
                        <div class="flex gap-3">
                            <button
                                @click="resetForm"
                                class="flex-1 px-4 py-3 text-sm font-medium text-gray-700 bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors"
                            >
                                إضافة مواد أخرى
                            </button>
                            <Link
                                :href="route('subjects.index')"
                                class="flex-1 px-4 py-3 text-sm font-medium text-white bg-blue-600 rounded-xl hover:bg-blue-700 transition-colors"
                            >
                                عرض المواد
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<script setup>
import { ref, computed } from "vue";
import { Head, useForm, Link } from "@inertiajs/vue3";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import Banner from "@/Components/Banner.vue";
import axios from "axios";

const props = defineProps({
    school: Object,
    subjects: Array
});

// Form State - Multiple assignments
const form = useForm({
    subjectAssignments: [
        {
            subject_id: "",
            grade_id: null,
            section_id: null,
            teacher_id: null,
            weekly_hours: 0,
        }
    ]
});
//go back
const GoBack=()=>{
    window.history.back();
}
// Loading states for each row's sections
const loadingRows = ref({});
// Store sections for each row separately
const sectionsCache = ref({});

// Computed Properties
const grades = computed(() => {
    return props.school?.grades || [];
});

const teachers = computed(() => {
    return props.school?.teachers || [];
});

const totalWeeklyHours = computed(() => {
    return form.subjectAssignments.reduce((total, assignment) => {
        return total + (assignment.weekly_hours || 0);
    }, 0);
});

// Methods
const getSectionsForRow = (rowIndex) => {
    const gradeId = form.subjectAssignments[rowIndex]?.grade_id;
    if (!gradeId) return [];
    return sectionsCache.value[gradeId] || [];
};

const onGradeChange = async (rowIndex, event) => {
    const gradeId = event.target.value;
    const assignment = form.subjectAssignments[rowIndex];
    assignment.section_id = null;
    
    if (!gradeId) return;

    // Check if sections are already cached
    if (sectionsCache.value[gradeId]) {
        return;
    }

    loadingRows.value[rowIndex] = true;
    try {
        const { data } = await axios.get(route("students.getsections", gradeId));
        sectionsCache.value[gradeId] = data;
    } catch (error) {
        console.error("Failed to load sections", error);
        sectionsCache.value[gradeId] = [];
    } finally {
        delete loadingRows.value[rowIndex];
    }
};

const addRow = () => {
    form.subjectAssignments.push({
        subject_id: "",
        grade_id: null,
        section_id: null,
        teacher_id: null,
        weekly_hours: 0,
    });
};

const removeRow = (index) => {
    if (form.subjectAssignments.length === 1) return;
    form.subjectAssignments.splice(index, 1);
};

const submitForm = () => {
    // Prepare data for submission - send as array of assignments
    const submitData = {
        assignments: form.subjectAssignments
    };
    
    form.post(route("subjects.storesubjectassigment"), {
        data: submitData,
        preserveScroll: true,
        onSuccess: () => {
            showSuccess.value = true;
        },
        onError: (errors) => {
            console.error("Form errors:", errors);
        },
    });
};

const resetForm = () => {
    form.subjectAssignments = [{
        subject_id: "",
        grade_id: null,
        section_id: null,
        teacher_id: null,
        weekly_hours: 0,
    }];
    sectionsCache.value = {};
    loadingRows.value = {};
    showSuccess.value = false;
};

const showSuccess = ref(false);
</script>

<style scoped>
select, input, textarea {
    font-size: 0.95rem;
}

input:focus, select:focus, textarea:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: left 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-left: 2.5rem;
}

select::-ms-expand {
    display: none;
}

input[type="number"]::-webkit-inner-spin-button,
input[type="number"]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

* {
    transition: all 0.2s ease-in-out;
}

button:hover {
    transform: translateY(-1px);
}
</style>