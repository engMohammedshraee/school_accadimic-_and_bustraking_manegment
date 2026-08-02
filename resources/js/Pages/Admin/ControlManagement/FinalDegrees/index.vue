<template>
    <Head title="إدارة النتائج الفصلية" />

    <DashboardLayouts>
        <Banner>
            <template #title>
                <div class="flex items-center gap-3">
                    <BookOpenIcon class="w-6 h-6" />
                    إدارة النتائج الفصلية
                </div>
            </template>
        </Banner>

        <div dir="rtl" class="min-h-screen bg-slate-50 p-6">

            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">
                            النتائج الفصلية
                        </h1>

                        <p class="text-slate-500 mt-2">
                            عرض وتعديل أعمال الفصل والاختبار النهائي والمجموع
                        </p>
                    </div>

                    <div class="flex items-center gap-3">

                        <!-- go final -->
                        <Link
                            :href="route('finaldegrees.create')"
                            class="px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold transition"
                        >
                            إدخال الدرجات النهائية
                        </Link>
                           <div class="flex items-center gap-3">

                        <!-- go final -->
                        <div
                            @click="cameback"
                            class="px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold transition"
                        >
                             رجوع 
                    </div>

                    </div>
                 

                    </div>

                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

                    <!-- term -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">
                            الترم
                        </label>

                        <select
                            v-model="form.term"
                            class="w-full rounded-xl border-slate-300 focus:ring-indigo-500"
                        >
                            <option value="">اختر الترم</option>
                            <option value="1">الترم الأول</option>
                            <option value="2">الترم الثاني</option>
                        </select>
                    </div>

                    <!-- grade -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">
                            الصف
                        </label>

                        <el-select
                            v-model="grade_id"
                            @change="loadSections"
                            placeholder="اختر الصف"
                            class="w-full"
                        >
                            <el-option
                                v-for="grade in clases"
                                :key="grade.id"
                                :label="grade.name"
                                :value="grade.id"
                            />
                        </el-select>
                    </div>

                    <!-- section -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">
                            الشعبة
                        </label>

                        <el-select
                            v-model="section_id"
                            @change="loadSubjects"
                            placeholder="اختر الشعبة"
                            class="w-full"
                            filterable
                        >
                            <el-option
                                v-for="section in sections"
                                :key="section.id"
                                :label="section.name"
                                :value="section.id"
                            />
                        </el-select>
                    </div>

                    <!-- subject -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">
                            المادة
                        </label>

                        <el-select
                            v-model="form.subject_assignment_id"
                            placeholder="اختر المادة"
                            class="w-full"
                            filterable
                        >
                            <el-option
                                v-for="subject in subjects"
                                :key="subject.id"
                                :label="subject.subject.name"
                                :value="subject.id"
                            />
                        </el-select>
                    </div>

                </div>

                <div class="mt-6 flex justify-end">

                    <button
                        @click="loadStudents"
                        :disabled="loading"
                        class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition disabled:opacity-50"
                    >
                        {{ loading ? 'جاري التحميل...' : 'عرض النتائج' }}
                    </button>

                </div>

            </div>

            <!-- No Results -->
            <div
                v-if="showNoResults"
                class="bg-white rounded-2xl shadow-sm border border-red-200 p-10 text-center"
            >

                <div class="w-20 h-20 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-5">
                    <ExclamationTriangleIcon class="w-10 h-10 text-red-500" />
                </div>

                <h2 class="text-2xl font-bold text-slate-800 mb-2">
                    لا توجد نتائج
                </h2>

                <p class="text-slate-500 mb-6">
                    الطلاب لا يملكون نتائج فصلية حتى الآن
                </p>

                <Link
                    :href="route('finaldegrees.create')"
                    class="inline-flex items-center px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold transition"
                >
                    إدخال الدرجات النهائية
                </Link>

            </div>

            <!-- Table -->
            <div
                v-if="students.length > 0"
                class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden"
            >

                <!-- top -->
                <div class="p-5 border-b border-slate-200 flex items-center justify-between">

                    <div>
                        <h2 class="font-bold text-lg text-slate-800">
                            جدول النتائج
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            عدد الطلاب:
                            {{ students.length }}
                        </p>
                    </div>

                    <button
                        @click="submit"
                        :disabled="submitting"
                        class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold transition disabled:opacity-50"
                    >
                        {{ submitting ? 'جاري الحفظ...' : 'حفظ التعديلات' }}
                    </button>

                </div>

                <!-- table -->
                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead class="bg-slate-100">

                            <tr>

                                <th class="px-5 py-4 text-right font-bold text-slate-700">
                                    الطالب
                                </th>

                                <th class="px-5 py-4 text-center font-bold text-slate-700">
                                    أعمال الفصل
                                </th>

                                <th class="px-5 py-4 text-center font-bold text-slate-700">
                                    الاختبار النهائي
                                </th>

                                <th class="px-5 py-4 text-center font-bold text-slate-700">
                                    المجموع
                                </th>

                                <th class="px-5 py-4 text-center font-bold text-slate-700">
                                    الحالة
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr
                                v-for="student in students"
                                :key="student.id"
                                class="border-b border-slate-100 hover:bg-slate-50 transition"
                            >

                                <!-- name -->
                                <td class="px-5 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
                                            {{ student.user.name.charAt(0) }}
                                        </div>

                                        <div class="font-semibold text-slate-800">
                                            {{ student.user.name }}
                                        </div>

                                    </div>

                                </td>

                                <!-- coursework -->
                                <td class="px-5 py-4 text-center">

                                    <el-input-number
                                        v-model="student.coursework_score"
                                        :min="0"
                                        :max="20"
                                        :step="0.5"
                                        controls-position="right"
                                        @change="calculateTotal(student)"
                                    />

                                </td>

                                <!-- final -->
                                <td class="px-5 py-4 text-center">

                                    <el-input-number
                                        v-model="student.final_exam_score"
                                        :min="0"
                                        :max="80"
                                        :step="1"
                                        controls-position="right"
                                        @change="calculateTotal(student)"
                                    />

                                </td>

                                <!-- total -->
                                <td class="px-5 py-4 text-center">

                                    <div
                                        class="inline-flex items-center justify-center min-w-[70px] px-4 py-2 rounded-xl bg-slate-100 font-bold text-slate-800"
                                    >
                                        {{ student.total }}
                                    </div>

                                </td>

                                <!-- status -->
                                <td class="px-5 py-4 text-center">

                                    <span
                                        :class="[
                                            'px-4 py-2 rounded-full text-sm font-bold',
                                            student.total >= 50
                                                ? 'bg-emerald-100 text-emerald-700'
                                                : 'bg-red-100 text-red-700'
                                        ]"
                                    >
                                        {{
                                            student.total >= 25
                                                ? 'ناجح'
                                                : 'راسب'
                                        }}
                                    </span>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </DashboardLayouts>
</template>

<script setup>
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import Banner from "@/Components/Banner.vue";

import { Head, Link, useForm } from "@inertiajs/vue3";



import { ref } from "vue";

import axios from "axios";

const props = defineProps({
    clases: Array,
});

const students = ref([]);
const sections = ref([]);
const subjects = ref([]);

const loading = ref(false);
const submitting = ref(false);

const showNoResults = ref(false);

const grade_id = ref(null);
const section_id = ref(null);

const form = useForm({
    term: "",
    academic_year: "",
    subject_assignment_id: "",
    students: [],
});
 
const cameback=()=> {
    window.history.back();
}
    

/*
|--------------------------------------------------------------------------
| load sections
|--------------------------------------------------------------------------
*/
const loadSections = async () => {

    sections.value = [];
    subjects.value = [];
    section_id.value = null;

    if (!grade_id.value) return;

    try {

        const response = await axios.get(
            route("students.getsections", grade_id.value)
        );

        sections.value = response.data;

    } catch (error) {
        console.log(error);
    }
};

/*
|--------------------------------------------------------------------------
| load subjects
|--------------------------------------------------------------------------
*/
const loadSubjects = async () => {

    subjects.value = [];

    if (!section_id.value) return;

    try {

        const response = await axios.get(
            route("controll.sectionassiment", section_id.value)
        );

        subjects.value = response.data;

    } catch (error) {
        console.log(error);
    }
};

/*
|--------------------------------------------------------------------------
| calculate total
|--------------------------------------------------------------------------
*/
const calculateTotal = (student) => {

    const coursework = Number(student.coursework_score || 0);

    const final = Number(student.final_exam_score || 0);

    student.total = coursework + final;
};

/*
|--------------------------------------------------------------------------
| load students with term result
|--------------------------------------------------------------------------
*/
const loadStudents = async () => {

    loading.value = true;

    students.value = [];

    showNoResults.value = false;

    try {

        const response = await axios.get(
            route("finaldegrees.fetch"),
            {
                params: {
                    section_id: section_id.value,
                    subject_assignment_id: form.subject_assignment_id,
                    term_id: form.term,
                }
            }
        );

        const data = response.data;

        /*
        |--------------------------------------------------------------------------
        | no results
        |--------------------------------------------------------------------------
        */
        const studentsWithResults = data.filter(student =>
            student.term_results &&
            student.term_results.length > 0
        );

        if (studentsWithResults.length === 0) {

            showNoResults.value = true;

            return;
        }

        students.value = studentsWithResults.map(student => {

            const result = student.term_results[0];

            return {
                id: student.id,
                user: student.user,

                coursework_score:
                    result?.coursework_score ?? 0,

                final_exam_score:
                    result?.final_exam_score ?? 0,

                total:
                    result?.total ?? 0,
            };
        });

    } catch (error) {

        console.log(error);

    } finally {

        loading.value = false;
    }
};

/*
|--------------------------------------------------------------------------
| submit
|--------------------------------------------------------------------------
*/
const submit = () => {

    submitting.value = true;

    form.students = students.value.map(student => ({
        student_id: student.id,
        coursework_score: student.coursework_score,
        final_exam_score: student.final_exam_score,
    }));

    form.post(route("finaldegrees.store"), {

        preserveScroll: true,

        onSuccess: () => {

            submitting.value = false;
        },

        onError: () => {

            submitting.value = false;
        },

        onFinish: () => {

            submitting.value = false;
        }
    });
};

/*
|--------------------------------------------------------------------------
| mounted
|--------------------------------------------------------------------------
*/
const year = new Date().getFullYear();

form.academic_year = `${year}-${year + 1}`;
</script>

<style scoped>
:deep(.el-input-number) {
    width: 130px;
}

:deep(.el-input__wrapper) {
    border-radius: 12px;
}
</style>