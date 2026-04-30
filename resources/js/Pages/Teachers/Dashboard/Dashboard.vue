<script lang="ts" setup>
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";

import { computed, ref } from "vue";
import { Minus, Plus } from "@element-plus/icons-vue";
import { Head, Link } from "@inertiajs/vue3";
const props = defineProps({
    teacher: Object,
    // teacherdata: Object,
    // subjects: Object
});

// const percentage = ref<number>(70);
const percentage = 70;

const duration = computed(() => Math.floor(percentage.value / 10));

const increase = () => {
    percentage.value += 10;
    if (percentage.value > 100) {
        percentage.value = 100;
    }
};
const decrease = () => {
    percentage.value -= 10;
    if (percentage.value < 0) {
        percentage.value = 0;
    }
};
const controllerType = ref<"select" | "button">("select");
const value = ref(new Date());
</script>

<template>

    <Head title="صفحة المعلم الرئيسية " />
    <DashboardLayouts>
        <div dir="rtl" class="antialiased bg-gray-50 dark:bg-gray-900">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-2 gap-4 mb-6">
                <!-- عدد المواد -->
                <div class="bg-blue-500 rounded-xl shadow-lg overflow-hidden relative p-6">
                    <div class="relative z-10 flex items-center justify-between">
                        <div>
                            <h3 class="text-3xl font-bold text-white mb-2">
                                {{ props.teacher.subjects.length || 0 }}
                                <!-- {{ props.teacherdata.subjects_count || 0 }} -->
                            </h3>
                            <p class="text-blue-100 text-2xl font-semibold uppercase">
                                عدد المواد
                            </p>
                        </div>
                        <div class="text-white opacity-90">
                            <el-icon size="40" class="text-10xl">
                                <Reading />
                            </el-icon>
                        </div>
                    </div>
                    <!-- موجات خلفية -->
                    <div class="absolute top-0 right-0 w-32 h-32 transform translate-x-8 -translate-y-8 opacity-20">
                        <div class="absolute w-24 h-24 bg-white rounded-full"></div>
                    </div>
                </div>

                <!-- عدد الشعب -->

                <div class="bg-red-500 rounded-xl shadow-lg overflow-hidden relative p-6">
                    <div class="relative z-10 flex items-center justify-between">
                        <div>
                            <h3 class="text-3xl font-bold text-white mb-2">
                                <!-- {{ props.teacherdata.sections_count || 0 }} -->
                                {{ props.teacher.sections.length || 0 }}
                            </h3>
                            <p class="text-red-100 text-2xl font-semibold uppercase">
                                عدد الشعب
                            </p>
                        </div>
                        <div class="text-white opacity-90">
                            <el-icon size="40" class="text-10xl">
                                <House />
                            </el-icon>
                        </div>
                    </div>
                    <!-- موجات خلفية -->
                    <div class="absolute top-0 right-0 w-32 h-32 transform translate-x-8 -translate-y-8 opacity-20">
                        <div class="absolute w-24 h-24 bg-white rounded-full"></div>
                    </div>
                </div>

                <!-- عدد أولياء الأمور -->
            </div>
            <el-tabs type="border-card" class="beautiful-tabs demo-tabs">

                <el-tab-pane label="المواد">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm text-right beautiful-table">
                            <thead>
                                <tr class="bg-gradient-to-r from-blue-500 to-purple-600 text-white">
                                    <th class="px-3 py-3 rounded-tr-lg">اسم المادة</th>
                                    <th class="px-3 py-3">اسم الشعبة</th>
                                    <th class="px-3 py-3">اسم الفصل</th>
                                    <th class="px-3 py-3 rounded-tl-lg">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(subject, index) in props.teacher.subjects" :key="subject.id"
                                    class="border-b border-gray-200 dark:border-gray-700 transition-all duration-300 hover:shadow-lg"
                                    :class="index % 2 === 0 ? 'bg-white dark:bg-gray-800' : 'bg-blue-50 dark:bg-gray-700/50'">
                                    <td class="px-3 py-2">
                                        <span class="font-semibold text-gray-900 dark:text-white">
                                            {{ subject.name }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="text-base font-bold text-gray-900 dark:text-white">
                                            {{ subject.section.name }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="text-base font-bold text-gray-900 dark:text-white">
                                            {{ subject.section.grade.name }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                            <Link :href="route('monthlymarks.show', subject.id)"
                                                class="p-2 bg-gradient-to-r from-amber-400 to-orange-500 text-black hover:from-amber-500 hover:to-orange-600 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg">
                                                ✏️ رفع درجات شهرية
                                            </Link>
                                            <Link :href="route('monthlymarks.index')"
                                                class="p-2 bg-gradient-to-r from-emerald-400 to-teal-500 text-black hover:from-emerald-500 hover:to-teal-600 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg">
                                                ✏️ عرض درجات شهرية
                                            </Link>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </el-tab-pane>
                <el-tab-pane label="الشعب">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm text-right beautiful-table">
                            <thead>
                                <tr class="bg-gradient-to-r from-purple-500 to-pink-600 text-white">
                                    <th class="px-3 py-3 rounded-tr-lg">اسم الشعبة</th>
                                    <th class="px-3 py-3">اسم الفصل</th>
                                    <th class="px-3 py-3">عدد الطلاب</th>
                                    <th class="px-3 py-3 rounded-tl-lg">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(section, index) in props.teacher.sections" :key="section.id"
                                    class="border-b border-gray-200 dark:border-gray-700 transition-all duration-300 hover:shadow-lg"
                                    :class="index % 2 === 0 ? 'bg-white dark:bg-gray-800' : 'bg-purple-50 dark:bg-gray-700/50'">
                                    <td class="px-3 py-2">
                                        <span class="font-semibold text-gray-900 dark:text-white">
                                            {{ section.name }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="text-base font-bold text-gray-900 dark:text-white">
                                            {{ section.grade.name }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="text-base font-bold text-gray-900 dark:text-white">
                                            {{ section.students || 0 }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                            <Link :href="route('attendance.show', section.id)"
                                                class="p-2 bg-gradient-to-r from-blue-400 to-indigo-500 text-white hover:from-blue-500 hover:to-indigo-600 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg">
                                                👁 تحضير الطلاب
                                            </Link>
                                            <Link :href="route('attendance.search', section.id)"
                                                class="p-2 bg-gradient-to-r from-cyan-400 to-blue-500 text-white hover:from-cyan-500 hover:to-blue-600 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-md hover:shadow-lg">
                                                👁 تقرير الحضور والغياب
                                            </Link>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </el-tab-pane>
                <el-tab-pane label="الاداريون">
                    <div
                        class="p-6 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-900 rounded-lg text-center">
                        <span
                            class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-600 to-gray-800 dark:from-gray-300 dark:to-gray-100">
                            الاداريون
                        </span>
                    </div>
                </el-tab-pane>
            </el-tabs>
        </div>
    </DashboardLayouts>
</template>
<style scoped>
.demo-progress .el-progress--line {
    margin-bottom: 15px;
    max-width: 600px;
}

.demo-tabs>.el-tabs__content {
    padding: 32px;
    color: #6b778c;
    font-size: 32px;
    font-weight: 600;
}

.demo-tabs .custom-tabs-label .el-icon {
    vertical-align: middle;
}

.demo-tabs .custom-tabs-label span {
    vertical-align: middle;
    margin-left: 4px;
}

/* تنسيقات التبويبات الجميلة */
.beautiful-tabs {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px !important;
    padding: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.beautiful-tabs :deep(.el-tabs__header) {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.beautiful-tabs :deep(.el-tabs__item) {
    color: white !important;
    font-weight: 600;
    border-radius: 10px !important;
    margin: 0 5px;
    transition: all 0.3s ease;
}

.beautiful-tabs :deep(.el-tabs__item:hover) {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-2px);
}

.beautiful-tabs :deep(.el-tabs__item.is-active) {
    background: white !important;
    color: #764ba2 !important;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

/* تنسيقات الجداول */
.beautiful-table {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

/* تنسيقات الوضع الداكن */
@media (prefers-color-scheme: dark) {
    .beautiful-table {
        background: #1a202c;
        color: #e2e8f0;
    }

    .beautiful-tabs :deep(.el-tabs__item.is-active) {
        background: #2d3748 !important;
        color: #e2e8f0 !important;
    }
}

/* تحسين التجاوب مع الشاشات الصغيرة */
@media (max-width: 640px) {
    .beautiful-tabs :deep(.el-tabs__item) {
        padding: 8px 12px;
        font-size: 14px;
    }

    .beautiful-table {
        font-size: 12px;
    }
}
</style>
