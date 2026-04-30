<script setup>
import { Head, Link } from "@inertiajs/vue3";
import { ref, computed } from "vue";
// import { onMounted } from 'vue'
// import { initFlowbite } from 'flowbite'
import { initFlowbite } from "flowbite";
import { onMounted } from "vue";

// هذه الدالة تضمن تشغيل خصائص الـ Dropdown بعد أن يتم بناء الواجهة
onMounted(() => {
    initFlowbite();
});
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";

const props = defineProps({
    sections: {
        type: Array,
        default: () => [],
    },
    totalSections: Number,
    totalStudents: Number,
    totalGrades: Number,
});

// البحث
const searchQuery = ref("");

// فلترة الشعب حسب البحث
const filteredSections = computed(() => {
    if (!searchQuery.value) return props.sections;

    const q = searchQuery.value.toLowerCase();
    return props.sections.filter(
        (section) =>
            section.name?.toLowerCase().includes(q) ||
            section.grade?.name?.toLowerCase().includes(q) ||
            section.supervisor?.user?.name?.toLowerCase().includes(q),
    );
});

// استخراج الصفوف (grades) من الشعب المفلترة
const grades = computed(() => {
    const map = new Map();

    filteredSections.value.forEach((section) => {
        const gradeId = section.grade_id || section.grade?.id;
        if (!gradeId) return;

        if (!map.has(gradeId)) {
            map.set(gradeId, {
                id: gradeId,
                name: section.grade?.name || "صف غير محدد",
            });
        }
    });

    return Array.from(map.values());
});

// تجميع الشعب حسب الصف
const sectionsByGrade = computed(() => {
    const groups = {};

    filteredSections.value.forEach((section) => {
        const gradeId = section.grade_id || section.grade?.id || "unknown";
        if (!groups[gradeId]) {
            groups[gradeId] = [];
        }
        groups[gradeId].push(section);
    });

    return groups;
});

// إحصائيات
const stats = computed(() => ({
    totalSections: props.totalSections || filteredSections.value.length,
    totalStudents:
        props.totalStudents ||
        filteredSections.value.reduce(
            (s, sec) => s + (sec.students_count || 0),
            0,
        ),
    totalGrades:
        props.totalGrades ||
        new Set(filteredSections.value.map((s) => s.grade_id)).size,
}));

// الصف المفتوح حالياً
const expandedGradeId = ref(null);

const toggleGrade = (gradeId) => {
    expandedGradeId.value = expandedGradeId.value === gradeId ? null : gradeId;
};
</script>

<template>
    <Head title="إدارة الشعب" />

    <DashboardLayouts>
        <div
            class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900"
        >
            <!-- Header -->
            <div
                class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 shadow-2xl"
            >
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div
                        class="flex flex-col md:flex-row justify-between items-center py-8"
                    >
                        <div class="text-center md:text-right mb-6 md:mb-0">
                            <div
                                class="flex items-center justify-center md:justify-start"
                            >
                                <div
                                    class="p-3 bg-white/20 backdrop-blur-sm rounded-2xl shadow-lg ml-4"
                                >
                                    <svg
                                        class="w-10 h-10 text-white"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"
                                        />
                                    </svg>
                                </div>
                                <div>
                                    <h1
                                        class="text-3xl font-bold text-white mt-2"
                                    >
                                        إدارة الشعب
                                    </h1>
                                    <p class="text-blue-100 mt-1">
                                        عرض وإدارة جميع الشعب الدراسية في
                                        المدرسة
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div
                            class="flex items-center space-x-4 rtl:space-x-reverse"
                        >
                            <Link
                                :href="route('sections.create')"
                                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:scale-105 transform transition-all duration-300"
                            >
                                <svg
                                    class="w-5 h-5 ml-2"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                                    />
                                </svg>
                                إضافة شعبة جديدة
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- إحصائيات -->
            <div dir="rtl" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8">
                <div
                    class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-8"
                >
                    <!-- إجمالي الشعب -->
                    <div
                        class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl shadow-xl p-6"
                    >
                        <p class="text-blue-100 text-sm font-medium">
                            إجمالي الشعب
                        </p>
                        <p class="text-white text-3xl font-bold mt-2">
                            {{ stats.totalSections }}
                        </p>
                    </div>

                    <!-- إجمالي الطلاب -->
                    <div
                        class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl shadow-xl p-6"
                    >
                        <p class="text-green-100 text-sm font-medium">
                            إجمالي الطلاب
                        </p>
                        <p class="text-white text-3xl font-bold mt-2">
                            {{ stats.totalStudents }}
                        </p>
                    </div>

                    <!-- عدد الصفوف -->
                    <div
                        class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl shadow-xl p-6"
                    >
                        <p class="text-purple-100 text-sm font-medium">
                            عدد الصفوف
                        </p>
                        <p class="text-white text-3xl font-bold mt-2">
                            {{ stats.totalGrades }}
                        </p>
                    </div>

                    <!-- متوسط طلاب لكل شعبة -->
                    <div
                        class="bg-gradient-to-br from-orange-500 to-red-600 rounded-2xl shadow-xl p-6"
                    >
                        <p class="text-orange-100 text-sm font-medium">
                            متوسط الطلاب لكل شعبة
                        </p>
                        <p class="text-white text-3xl font-bold mt-2">
                            {{
                                stats.totalSections
                                    ? Math.round(
                                          stats.totalStudents /
                                              stats.totalSections,
                                      )
                                    : 0
                            }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- المحتوى الرئيسي -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <!-- شريط البحث -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 mb-8"
                >
                    <div
                        class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0"
                    >
                        <div
                            dir="rtl"
                            class="grid gap-3 relative w-full md:w-1/2"
                        >
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="ابحث باسم الشعبة، الصف، أو المشرف..."
                                class="w-full pr-12 pl-4 py-3 border-2 border-gray-200 dark:border-gray-700 focus:border-blue-500 dark:focus:border-blue-400 focus:ring-2 focus:ring-blue-200 dark:focus:ring-blue-900 rounded-xl bg-gray-50 dark:bg-gray-900 transition-all duration-300"
                            />
                            <div
                                class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"
                            >
                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                    />
                                </svg>
                            </div>
                        </div>

                        <span
                            class="text-gray-600 dark:text-gray-300 font-medium"
                        >
                            {{ filteredSections.length }} شعبة
                        </span>
                    </div>
                </div>

                <!-- جدول الصفوف مع فتح الشعب تحت كل صف -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden"
                >
                    <div
                        class="px-4 py-4 bg-gradient-to-r from-gray-50 to-blue-50 dark:from-gray-900 dark:to-gray-800 border-b"
                    >
                        <h3
                            class="text-xl font-bold text-gray-800 dark:text-white"
                        >
                            الصفوف والشعب
                        </h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table
                            dir="rtl"
                            class="min-w-full divide-y divide-gray-200 dark:divide-gray-700"
                        >
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th
                                        class="px-4 py-4 text-right text-xs font-semibold text-gray-700 dark:text-gray-300"
                                    >
                                        الصف
                                    </th>
                                    <th
                                        class="px-4 py-4 text-right text-xs font-semibold text-gray-700 dark:text-gray-300"
                                    >
                                        عدد الشعب
                                    </th>
                                    <th
                                        class="px-4 py-4 text-right text-xs font-semibold text-gray-700 dark:text-gray-300"
                                    >
                                        إجمالي الطلاب
                                    </th>
                                    <th
                                        class="px-4 py-4 text-right text-xs font-semibold text-gray-700 dark:text-gray-300"
                                    >
                                        عرض الشعب
                                    </th>
                                </tr>
                            </thead>

                            <tbody
                                class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700"
                            >
                                <!-- صف لكل Grade -->
                                <template
                                    v-for="grade in grades"
                                    :key="grade.id"
                                >
                                    <!-- الصف الرئيسي -->
                                    <tr
                                        class="hover:bg-gray-50 dark:hover:bg-gray-900/50 transition-colors duration-300 cursor-pointer"
                                        @click="toggleGrade(grade.id)"
                                    >
                                        <!-- اسم الصف -->
                                        <td class="px-4 py-4">
                                            <div
                                                class="flex items-center space-x-2 rtl:space-x-reverse"
                                            >
                                                <span
                                                    class="text-lg font-bold text-gray-900 dark:text-white"
                                                >
                                                    {{ grade.name }}
                                                </span>
                                                <span
                                                    class="text-xs text-gray-500 dark:text-gray-400"
                                                >
                                                    (انقر لعرض الشعب)
                                                </span>
                                            </div>
                                        </td>

                                        <!-- عدد الشعب -->
                                        <td class="px-4 py-4">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300"
                                            >
                                                {{
                                                    sectionsByGrade[grade.id]
                                                        ?.length || 0
                                                }}
                                                شعبة
                                            </span>
                                        </td>

                                        <!-- إجمالي عدد الطلاب في هذا الصف -->
                                        <td class="px-4 py-4">
                                            <span
                                                class="text-lg font-semibold text-gray-900 dark:text-white"
                                            >
                                                {{
                                                    (
                                                        sectionsByGrade[
                                                            grade.id
                                                        ] || []
                                                    ).reduce(
                                                        (s, sec) =>
                                                            s +
                                                            (sec.students_count ||
                                                                0),
                                                        0,
                                                    )
                                                }}
                                            </span>
                                        </td>

                                        <!-- أيقونة فتح/إغلاق -->
                                        <td class="px-4 py-4 text-left">
                                            <span
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-lg"
                                            >
                                                {{
                                                    expandedGradeId === grade.id
                                                        ? "−"
                                                        : "+"
                                                }}
                                            </span>
                                        </td>
                                    </tr>

                                    <!-- صف الشعب (يظهر فقط عند الفتح) -->
                                    <tr
                                        v-if="
                                            expandedGradeId === grade.id &&
                                            sectionsByGrade[grade.id] &&
                                            sectionsByGrade[grade.id].length
                                        "
                                    >
                                        <td
                                            colspan="4"
                                            class="px-6 py-4 bg-gray-50 dark:bg-gray-900/60"
                                        >
                                            <div class="overflow-x-auto">
                                                <table
                                                    class="min-w-full text-sm text-right"
                                                >
                                                    <thead>
                                                        <tr
                                                            class="text-gray-700 dark:text-gray-300"
                                                        >
                                                            <th
                                                                class="px-3 py-2"
                                                            >
                                                                اسم الشعبة
                                                            </th>
                                                            <th
                                                                class="px-3 py-2"
                                                            >
                                                                عدد الطلاب
                                                            </th>
                                                            <th
                                                                class="px-3 py-2"
                                                            >
                                                                رائد الشعبة
                                                            </th>
                                                            <th
                                                                class="px-3 py-2"
                                                            >
                                                                الإجراءات
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr
                                                            v-for="section in sectionsByGrade[
                                                                grade.id
                                                            ]"
                                                            :key="section.id"
                                                            class="border-t border-gray-200 dark:border-gray-700 hover:bg-white dark:hover:bg-gray-800/80"
                                                        >
                                                            <td
                                                                class="px-3 py-2"
                                                            >
                                                                <span
                                                                    class="font-semibold text-gray-900 dark:text-white"
                                                                >
                                                                    {{
                                                                        section.name
                                                                    }}
                                                                </span>
                                                            </td>
                                                            <td
                                                                class="px-3 py-2"
                                                            >
                                                                <span
                                                                    class="text-base font-bold text-gray-900 dark:text-white"
                                                                >
                                                                    {{
                                                                        section.students_count
                                                                    }}
                                                                </span>
                                                            </td>
                                                            <td
                                                                class="px-3 py-2"
                                                            >
                                                                <span
                                                                    class="text-sm font-medium text-gray-800 dark:text-gray-200"
                                                                >
                                                                    {{
                                                                        section
                                                                            .supervisor
                                                                            ?.user
                                                                            ?.name ||
                                                                        "غير محدد"
                                                                    }}
                                                                </span>
                                                            </td>
                                                            <td
                                                                class="px-3 py-2"
                                                            >
                                                                <div
                                                                    class="flex flex-wrap items-center"
                                                                >
                                                                    <el-dropdown
                                                                        trigger="click"
                                                                        dir="rtl"
                                                                    >
                                                                        <el-button
                                                                            type="primary"
                                                                        >
                                                                            العمليات
                                                                            <el-icon
                                                                                class="el-icon--right"
                                                                                ><arrow-down
                                                                            /></el-icon>
                                                                        </el-button>
                                                                        <template
                                                                            #dropdown
                                                                        >
                                                                            <el-dropdown-menu
                                                                                dir="rtl"
                                                                            >
                                                                                <el-dropdown-item>
                                                                                    <Link
                                                                                        :href="
                                                                                            route(
                                                                                                'subjects.subjectassigment',
                                                                                            )
                                                                                        "
                                                                                        class="p-2 text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-900/30 rounded-xl"
                                                                                        title=" اضافة مواد للشعبة"
                                                                                    >
                                                                                        <svg
                                                                                            class="w-[32px] h-[32px] text-gray-800 dark:text-white"
                                                                                            aria-hidden="true"
                                                                                            xmlns="http://www.w3.org/2000/svg"
                                                                                            width="24"
                                                                                            height="24"
                                                                                            fill="none"
                                                                                            viewBox="0 0 24 24"
                                                                                        >
                                                                                            <path
                                                                                                stroke="currentColor"
                                                                                                stroke-linecap="round"
                                                                                                stroke-linejoin="round"
                                                                                                stroke-width="2"
                                                                                                d="M15 4h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3m0 3h6m-6 5h6m-6 4h6M10 3v4h4V3h-4Z"
                                                                                            />
                                                                                        </svg>
                                                                                    </Link>
                                                                                    اضافة
                                                                                    مواد
                                                                                    للشعبة
                                                                                </el-dropdown-item>
                                                                                <el-dropdown-item>
                                                                                    <Link
                                                                                        :href="
                                                                                            route(
                                                                                                'subjects.sectionsubject',section.id
                                                                                            )
                                                                                        "
                                                                                        class="p-2 text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-900/30 rounded-xl"
                                                                                        title=" عرض مواد للشعبة"
                                                                                    >
                                                                                        <svg
                                                                                            class="w-[32px] h-[32px] text-gray-800 dark:text-white"
                                                                                            aria-hidden="true"
                                                                                            xmlns="http://www.w3.org/2000/svg"
                                                                                            width="24"
                                                                                            height="24"
                                                                                            fill="none"
                                                                                            viewBox="0 0 24 24"
                                                                                        >
                                                                                            <path
                                                                                                stroke="currentColor"
                                                                                                stroke-linecap="round"
                                                                                                stroke-linejoin="round"
                                                                                                stroke-width="2"
                                                                                                d="M15 4h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3m0 3h6m-6 5h6m-6 4h6M10 3v4h4V3h-4Z"
                                                                                            />
                                                                                        </svg>
                                                                                    </Link>
                                                                                    عرض
                                                                                    مواد
                                                                                    الشعبة
                                                                                </el-dropdown-item>
                                                                                <el-dropdown-item>
                                                                                    <Link
                                                                                        :href="
                                                                                            route(
                                                                                                'sections.show',
                                                                                                section.id,
                                                                                            )
                                                                                        "
                                                                                        class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-xl"
                                                                                        title="عرض الطلاب"
                                                                                    >
                                                                                        👁
                                                                                    </Link>
                                                                                    عرض
                                                                                    الطلاب
                                                                                </el-dropdown-item>
                                                                                <el-dropdown-item>
                                                                                    <Link
                                                                                        :href="
                                                                                            route(
                                                                                                'attendance.show',
                                                                                                section.id,
                                                                                            )
                                                                                        "
                                                                                        class="p-2 text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-900/30 rounded-xl"
                                                                                        title="تحضير الطلاب"
                                                                                    >
                                                                                        <svg
                                                                                            class="w-[32px] h-[32px] text-gray-800 dark:text-white"
                                                                                            aria-hidden="true"
                                                                                            xmlns="http://www.w3.org/2000/svg"
                                                                                            width="24"
                                                                                            height="24"
                                                                                            fill="currentColor"
                                                                                            viewBox="0 0 24 24"
                                                                                        >
                                                                                            <path
                                                                                                d="M12.4472 2.10557c-.2815-.14076-.6129-.14076-.8944 0L5.90482 4.92956l.37762.11119c.01131.00333.02257.00687.03376.0106L12 6.94594l5.6808-1.89361.3927-.13363-5.6263-2.81313ZM5 10V6.74803l.70053.20628L7 7.38747V10c0 .5523-.44772 1-1 1s-1-.4477-1-1Zm3-1c0-.42413.06601-.83285.18832-1.21643l3.49538 1.16514c.2053.06842.4272.06842.6325 0l3.4955-1.16514C15.934 8.16715 16 8.57587 16 9c0 2.2091-1.7909 4-4 4-2.20914 0-4-1.7909-4-4Z"
                                                                                            />
                                                                                            <path
                                                                                                d="M14.2996 13.2767c.2332-.2289.5636-.3294.8847-.2692C17.379 13.4191 19 15.4884 19 17.6488v2.1525c0 1.2289-1.0315 2.1428-2.2 2.1428H7.2c-1.16849 0-2.2-.9139-2.2-2.1428v-2.1525c0-2.1409 1.59079-4.1893 3.75163-4.6288.32214-.0655.65589.0315.89274.2595l2.34883 2.2606 2.3064-2.2634Z"
                                                                                            />
                                                                                        </svg>
                                                                                    </Link>
                                                                                    تحضير
                                                                                    الطلاب
                                                                                </el-dropdown-item>
                                                                                <el-dropdown-item>
                                                                                    <Link
                                                                                        :href="
                                                                                            route(
                                                                                                'attendance.report',
                                                                                                section.id,
                                                                                            )
                                                                                        "
                                                                                        class="p-2 text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-900/30 rounded-xl"
                                                                                        title="تقرير الحضور"
                                                                                    >
                                                                                        <svg
                                                                                            class="w-[32px] h-[32px] text-gray-800 dark:text-white"
                                                                                            aria-hidden="true"
                                                                                            xmlns="http://www.w3.org/2000/svg"
                                                                                            width="24"
                                                                                            height="24"
                                                                                            fill="none"
                                                                                            viewBox="0 0 24 24"
                                                                                        >
                                                                                            <path
                                                                                                stroke="currentColor"
                                                                                                stroke-linecap="round"
                                                                                                stroke-linejoin="round"
                                                                                                stroke-width="2"
                                                                                                d="M15 4h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3m0 3h6m-6 5h6m-6 4h6M10 3v4h4V3h-4Z"
                                                                                            />
                                                                                        </svg>
                                                                                    </Link>
                                                                                    تقرير
                                                                                    التحضير
                                                                                </el-dropdown-item>
                                                                            </el-dropdown-menu>
                                                                        </template>
                                                                    </el-dropdown>
                                                               
                                                                  </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                </template>

                                <!-- لا توجد نتائج -->
                                <tr v-if="grades.length === 0">
                                    <td
                                        colspan="4"
                                        class="px-6 py-12 text-center"
                                    >
                                        لا توجد شعب مطابقة لبحثك أو لم يتم إضافة
                                        شعب بعد.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>
