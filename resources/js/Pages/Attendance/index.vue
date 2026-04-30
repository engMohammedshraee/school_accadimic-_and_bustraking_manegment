<script setup>
import { ref, computed } from "vue";
import { Head, Link, router } from "@inertiajs/vue3";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";

const props = defineProps({
    stages: {
        type: Array,
        required: true,
        default: () => [],
    },
});

// متغير لتخزين المرحلة المفتوحة
const expandedStageId = ref(null);

// دالة لتبديل فتح/إغلاق مرحلة
const toggleStage = (stageId) => {
    expandedStageId.value = expandedStageId.value === stageId ? null : stageId;
};

// حساب إجمالي الفصول لكل مرحلة
const getTotalGradesForStage = (stage) => {
    return stage.grades?.length || 0;
};

// حساب إجمالي الشعب لكل مرحلة
const getTotalSectionsForStage = (stage) => {
    if (!stage.grades) return 0;
    return stage.grades.reduce((total, grade) => {
        return total + (grade.sections?.length || 0);
    }, 0);
};

// حساب الإحصائيات العامة
const stats = computed(() => {
    let totalStages = props.stages.length;
    let totalGrades = 0;
    let totalSections = 0;

    props.stages.forEach(stage => {
        if (stage.grades) {
            totalGrades += stage.grades.length;
            stage.grades.forEach(grade => {
                totalSections += grade.sections?.length || 0;
            });
        }
    });

    return {
        totalStages,
        totalGrades,
        totalSections,
    };
});

// دالة للحصول على الفصول مرتبة حسب الترتيب
const getSortedGrades = (grades) => {
    if (!grades) return [];
    return [...grades].sort((a, b) => {
        // يمكنك تغيير هذا حسب حقل الترتيب في قاعدة البيانات
        return a.order - b.order || a.id - b.id;
    });
};
</script>

<template>
    <Head title="إدارة الحضور والغياب" />

    <DashboardLayouts>
        <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-blue-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 shadow-lg">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center py-6">
                        <div>
                            <h2 class="font-bold text-2xl text-white leading-tight flex items-center">
                                <span class="ml-3">🏫</span>
                                إدارة الحضور والغياب
                            </h2>
                            <p class="text-blue-100 mt-1">عرض وتنظيم الحضور والغياب والشعب</p>
                        </div>
                        <div class="flex space-x-3 rtl:space-x-reverse">
                            <Link :href="route('grades.create')"
                                class="inline-flex items-center px-5 py-2.5 bg-green-500 hover:bg-green-600 text-white border border-green-300 rounded-xl font-medium text-sm hover:shadow-lg transition-all duration-300 hover:scale-105">
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                إضافة فصل جديد
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الإحصائيات -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-2xl shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-sm">المراحل</p>
                                <p class="text-3xl font-bold mt-2">{{ stats.totalStages }}</p>
                            </div>
                            <div class="p-3 bg-blue-400/30 rounded-xl">
                                <span class="text-2xl">🏛️</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-2xl shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100 text-sm">إجمالي الفصول</p>
                                <p class="text-3xl font-bold mt-2">{{ stats.totalGrades }}</p>
                            </div>
                            <div class="p-3 bg-green-400/30 rounded-xl">
                                <span class="text-2xl">📚</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-2xl shadow-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-100 text-sm">إجمالي الشعب</p>
                                <p class="text-3xl font-bold mt-2">{{ stats.totalSections }}</p>
                            </div>
                            <div class="p-3 bg-purple-400/30 rounded-xl">
                                <span class="text-2xl">👥</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- قائمة المراحل -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
                    <!-- Header -->
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-blue-50 dark:from-gray-900 dark:to-gray-800 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center">
                            <div class="p-2 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div class="mr-3">
                                <h3 class="text-xl font-bold text-gray-800 dark:text-white">المراحل التعليمية</h3>
                                <p class="text-gray-600 dark:text-gray-300 text-sm">انقر على أي مرحلة لعرض فصولها وشعبها</p>
                            </div>
                        </div>
                    </div>

                    <!-- المراحل -->
                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        <div v-for="stage in stages" :key="stage.id" class="transition-all duration-300">
                            <!-- زر المرحلة -->
                            <button @click="toggleStage(stage.id)"
                                class="w-full px-6 py-4 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-all duration-300">
                                <div class="flex items-center">
                                    <div class="ml-4 w-3 h-3 rounded-full"
                                        :class="expandedStageId === stage.id ? 'bg-green-500' : 'bg-blue-500'"></div>
                                    <div class="text-right">
                                        <h4 class="text-lg font-semibold text-gray-800 dark:text-white">
                                            {{ stage.name }}
                                        </h4>
                                        <div class="flex items-center mt-1 space-x-4 rtl:space-x-reverse">
                                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ getTotalGradesForStage(stage) }} فصل
                                            </span>
                                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ getTotalSectionsForStage(stage) }} شعبة
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400 transition-transform duration-300"
                                        :class="expandedStageId === stage.id ? 'rotate-180' : ''"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </button>

                            <!-- المحتوى المخفي (الجداول لكل مرحلة) -->
                            <div v-show="expandedStageId === stage.id" class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50">
                                <!-- إذا لم يكن هناك فصول -->
                                <div v-if="!stage.grades?.length" class="text-center py-8">
                                    <div class="inline-block p-4 bg-gray-200 dark:bg-gray-800 rounded-2xl">
                                        <span class="text-4xl">📭</span>
                                    </div>
                                    <p class="text-gray-500 dark:text-gray-400 mt-4">لا توجد فصول لهذه المرحلة</p>
                                    <Link :href="route('grades.create')"
                                        class="inline-flex items-center mt-4 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-xl text-sm font-medium transition-all duration-300">
                                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        إضافة فصل جديد
                                    </Link>
                                </div>

                                <!-- إذا كان هناك فصول -->
                                <div v-else>
                                    <!-- قائمة الفصول -->
                                    <div v-for="(grade, gradeIndex) in getSortedGrades(stage.grades)" :key="grade.id"
                                         class="mb-6 last:mb-0">
                                        <!-- عنوان الفصل -->
                                        <div class="flex items-center justify-between mb-3">
                                            <h5 class="text-md font-semibold text-gray-800 dark:text-white flex items-center">
                                                <span class="w-2 h-2 bg-green-500 rounded-full ml-2"></span>
                                                الفصل: {{ grade.name }}
                                                <span class="mr-3 text-sm font-normal text-gray-500 dark:text-gray-400">
                                                    ({{ grade.sections?.length || 0 }} شعبة)
                                                </span>
                                            </h5>
                                            <Link :href="route('grades.create')"
                                                class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300">
                                                + إضافة شعبة
                                            </Link>
                                        </div>

                                        <!-- جدول الشعب للفصل الحالي -->
                                        <div v-if="grade.sections?.length" class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                                            <table dir="rtl" class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                                <thead class="bg-gradient-to-r from-gray-50 to-blue-50 dark:from-gray-800 dark:to-gray-900">
                                                    <tr>
                                                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold text-gray-700 dark:text-gray-300">
                                                            #
                                                        </th>
                                                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold text-gray-700 dark:text-gray-300">
                                                            اسم الشعبة
                                                        </th>
                                                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold text-gray-700 dark:text-gray-300">
                                                             الفصل
                                                        </th>
                                                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold text-gray-700 dark:text-gray-300">
                                                            الإجراءات
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                                    <tr v-for="(section, sectionIndex) in grade.sections" :key="section.id"
                                                        class="hover:bg-gray-50 dark:hover:bg-gray-800/70 transition-colors duration-200">
                                                        <td class="px-4 py-3 whitespace-nowrap">
                                                                 <div class="w-8 h-8 bg-gradient-to-r from-blue-100 to-blue-200 dark:from-blue-900 dark:to-blue-800 rounded-lg flex items-center justify-center">
                                                                    <span class="text-blue-600 dark:text-blue-300 font-semibold">{{ sectionIndex + 1 }}</span>
                                                                </div>
                                                        </td>
                                                        <td class="px-4 py-3 whitespace-nowrap">
                                                            <div class="text-sm font-semibold text-gray-900 dark:text-white text-right">
                                                                {{ section.name }}
                                                            </div>
                                                        </td>
                                                        <td class="px-4 py-3 whitespace-nowrap">
                                                            <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                                                {{ grade.name || 'بدون رمز' }}
                                                            </span>
                                                        </td>
                                                        <td class=" flex px-4 py-3 whitespace-nowrap text-sm font-medium">
                                                            <div class=" space-x-2 rtl:space-x-reverse">
                                                                <Link :href="route('attendance.show', section.id)"
                                                                    class="inline-flex items-center px-3 py-1.5 bg-blue-100 hover:bg-blue-200 text-blue-700 dark:bg-blue-900 dark:hover:bg-blue-800 dark:text-blue-300 rounded-lg text-sm font-medium transition-colors duration-300">
                                                                    
                                                                    تحضير الطلاب
                                                                </Link>
                   
                                                            </div>
                                                             <div class=" space-x-2 rtl:space-x-reverse">
                                                                <Link :href="route('attendance.report', section.id)"
                                                                    class="inline-flex items-center px-3 py-1.5 bg-blue-100 hover:bg-blue-200 text-blue-700 dark:bg-blue-900 dark:hover:bg-blue-800 dark:text-blue-300 rounded-lg text-sm font-medium transition-colors duration-300">
                                                                    
                                                                    تقرير الحضور 
                                                                </Link>
                                                               
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- إذا لم يكن هناك شعب في الفصل -->
                                        <div v-else class="text-center py-6 border border-dashed border-gray-300 dark:border-gray-600 rounded-lg">
                                            <p class="text-gray-500 dark:text-gray-400">لا توجد شعب لهذا الفصل</p>
                                            <Link :href="route('grades.create')"
                                                class="inline-flex items-center mt-2 px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-all duration-300">
                                                + إضافة شعبة
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- إذا لم يكن هناك مراحل -->
                    <div v-if="!stages.length" class="text-center py-12">
                        <div class="inline-block p-6 bg-gray-100 dark:bg-gray-800 rounded-2xl">
                            <span class="text-5xl">🏛️</span>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-700 dark:text-gray-300 mt-6">لا توجد مراحل تعليمية</h3>
                        <p class="text-gray-500 dark:text-gray-400 mt-2">ابدأ بإضافة مرحلة تعليمية جديدة</p>
                        <Link :href="route('grades.create')"
                            class="inline-flex items-center mt-6 px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white rounded-xl font-medium transition-all duration-300 hover:scale-105">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            إضافة مرحلة جديدة
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<style scoped>
/* تأثيرات التمرير السلس */
.transition-all {
    transition-property: all;
}

/* تأثير عند التمرير على الصفوف */
tr:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px -1px rgba(0, 0, 0, 0.1);
}

/* تنسيق للفصول */
.mb-6:last-child {
    margin-bottom: 0;
}
</style>