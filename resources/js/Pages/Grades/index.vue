<script setup>
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import { Head, Link } from "@inertiajs/vue3";
import Banner from "@/Components/Banner.vue";
import { ref } from "vue";
import { computed } from "vue";
const props = defineProps({
    grades: Object,
    attendance: Array,
});
const searchQuery = ref("");
const filtergrades = computed(() => {
    if (!searchQuery.value) {
        return props.grades;
    }
    const q = searchQuery.value.toLowerCase();
    return props.grades.filter(
        (grade) =>
            grade.name?.toLowerCase().includes(q) ||
            grade.stage?.name?.toLowerCase().includes(q)
    );
});
</script>

<template>

    <Head title="عرض الفصول" />

    <DashboardLayouts>
        <Banner />
        <div dir="rtl"
            class="min-h-screen bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
            <!-- Header مع خلفية متدرجة -->
            <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 shadow-xl rounded-b-3xl">
                <div class="max-w-7xl mx-auto px-4 py-8">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                        <div>
                            <h1 class="text-3xl font-bold text-white mb-2 flex items-center">
                                <el-icon class="mr-3 text-4xl">
                                    <School />
                                </el-icon>
                                قائمة الفصول
                            </h1>
                        </div>

                        <div class="flex flex-wrap gap-4">
                            <!-- Search Box -->
                            <div class="relative w-full md:w-auto">
                                <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                                    <el-icon class="text-gray-400">
                                        <Search />
                                    </el-icon>
                                </div>
                                <input v-model="searchQuery" type="text"
                                    class="w-full md:w-64 pl-4 pr-10 py-3 bg-white/20 backdrop-blur-sm text-white placeholder-blue-100 border border-white/30 rounded-xl focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all duration-300"
                                    placeholder="ابحث عن فصل..." />
                            </div>

                            <div class="flex items-center space-x-4 rtl:space-x-reverse">
                                <!-- زر إضافة جديد -->
                                <Link :href="route('grades.create')"
                                    class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:scale-105 transform transition-all duration-300">
                                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    إضافة فصل جديد
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-8">
                        <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 border border-white/30">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-red-50 text-2xl">إجمالي الفصول</p>
                                    <h3 class="text-2xl font-bold text-white mt-1">{{ props.grades.length }}</h3>
                                </div>
                                <div class="p-3 bg-blue-500/30 rounded-xl">
                                    <el-icon size="30" class="text-2xl text-black">
                                        <User />
                                    </el-icon>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 border border-white/30">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-red-50 text-2xl">عدد الطلاب</p>
                                    <h3 class="text-2xl font-bold text-white mt-1"> {{ props.attendance.total }} </h3>
                                </div>
                                <div class="p-3 bg-purple-500/30 rounded-xl">
                                    <el-icon size="30" class="text-2xl text-black-100">
                                        <Star />
                                    </el-icon>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 border border-white/30">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-red-50 text-2xl"> عدد الطلاب الحاضرون </p>
                                    <h3 class="text-2xl font-bold text-white mt-1">{{ props.attendance.present }}</h3>
                                </div>
                                <div class="p-3 bg-green-500/30 rounded-xl">
                                    <el-icon class="text-2xl text-white">
                                        <Ticket />
                                    </el-icon>
                                </div>
                            </div>
                        </div>



                        <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 border border-white/30">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-red-50 text-2xl"> طلاب المتغيبون</p>
                                    <h3 class="text-2xl font-bold text-white mt-1">{{ props.attendance.absent }}</h3>
                                </div>
                                <div class="p-3 bg-red-500/30 rounded-xl">
                                    <el-icon size="30" class="text-2xl text-black-500">
                                        <User />
                                    </el-icon>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Container -->
            <div class="max-w-7xl mx-auto px-4 py-8 -mt-8">
                <div
                    class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden border border-gray-200/50 dark:border-gray-700/50">
                    <!-- Table Header -->
                    <div
                        class="px-6 py-4 bg-gradient-to-r from-gray-50 to-blue-50 dark:from-gray-900 dark:to-gray-800 border-b">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <span
                                    class="px-3 py-1 bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300 rounded-full text-sm">
                                    {{ props.grades?.length || 0 }} فصل
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table dir="rtl" class="w-full">
                            <thead
                                class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-900 dark:to-gray-800">
                                <tr>
                                    <th
                                        class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        <div class="flex items-center">
                                            <el-icon class="ml-2">
                                                <User />
                                            </el-icon>
                                            الصف
                                        </div>
                                    </th>
                                    <th
                                        class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        <div class="flex items-center">
                                            <el-icon class="ml-2">
                                                <Location />
                                            </el-icon>
                                            المرحلة
                                        </div>
                                    </th>

                                    <th
                                        class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        عدد الشعب
                                    </th>
                                    <th
                                        class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        عدد الطلاب
                                    </th>
                                    <th
                                        class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        الإجراءات
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <tr v-for="grade in filtergrades" :key="grade.id"
                                    class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-indigo-50/50 dark:hover:from-gray-800/50 dark:hover:to-gray-900/50 transition-all duration-300 group">
                                    <!-- grade Info -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">

                                            <div class="mr-4">
                                                <h4
                                                    class="font-bold text-gray-800 dark:text-white text-lg group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                                    <Link :href="route('student.grade', grade.id)">
                                                        {{ grade.name || "غير محدد" }}

                                                    </Link>
                                                </h4>

                                            </div>
                                        </div>
                                    </td>

                                    <!-- stage -->
                                    <td class="px-6 py-4">
                                        <div class="max-w-xs">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/30 dark:to-orange-900/30 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-700">
                                                <el-icon class="ml-1">
                                                    <Location />
                                                </el-icon>
                                                {{ grade.stage?.name || "غير محدد" }}
                                            </span>
                                        </div>
                                    </td>
                                    <!-- section count-->

                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <el-icon class="mr-3 text-4xl">
                                                <School />
                                            </el-icon>
                                            <div>
                                                <span class="block font-semibold text-gray-800 dark:text-white">
                                                    {{ grade.sections_count ?? "لا يوجد" }}
                                                </span>

                                            </div>
                                        </div>
                                    </td>
                                    <!-- student_count-->
                                    <td class="px-6 py-4">
                                        <span class="flex items-center font-semibold text-gray-800 dark:text-gray-400">
                                            <el-icon class="text-gray-800 dark:text-blue-400">
                                                <User />
                                            </el-icon>
                                            {{ grade.students_count || "لا يوجد" }}
                                        </span>
                                        <span v-if="grade.students_count > 10"
                                            class="flex items-center font-semibold text-gray-800 dark:text-gray-400">
                                            طالب
                                        </span>
                                        <span v-else
                                            class="flex items-center font-semibold text-gray-800 dark:text-gray-400">
                                            طلاب
                                        </span>

                                    </td>


                                    <!-- Actions -->
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                            <!-- عرض -->
                                            <Link href="#"
                                                class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-xl transition-colors duration-300"
                                                title="عرض التفاصيل">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </Link>

                                            <!-- تعديل -->
                                            <Link href="#"
                                                class="p-2 text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-900/30 rounded-xl transition-colors duration-300"
                                                title="تعديل">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </Link>

                                            <!-- حذف -->
                                            <button
                                                class="p-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-xl transition-colors duration-300"
                                                title="حذف">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Table Footer -->
                    <div
                        class="px-6 py-4 bg-gradient-to-r from-gray-50 to-blue-50 dark:from-gray-900 dark:to-gray-800 border-t">
                        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                            <div class="text-sm text-gray-600 dark:text-gray-400">
                                عرض
                                <span class="font-semibold text-gray-800 dark:text-white">1</span>
                                إلى
                                <span class="font-semibold text-gray-800 dark:text-white">{{
                                    grades?.length || 0
                                    }}</span>
                                من
                                <span class="font-semibold text-gray-800 dark:text-white">{{
                                    grades?.length || 0
                                    }}</span>
                                طالب
                            </div>

                            <div class="flex items-center space-x-2">
                                <button
                                    class="px-4 py-2 rounded-xl bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 text-gray-700 dark:text-gray-300 hover:shadow-lg transition-all">
                                    السابق
                                </button>
                                <button
                                    class="px-4 py-2 rounded-xl bg-gradient-to-r from-blue-500 to-indigo-600 text-white hover:shadow-lg transition-all">
                                    1
                                </button>
                                <button
                                    class="px-4 py-2 rounded-xl bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 text-gray-700 dark:text-gray-300 hover:shadow-lg transition-all">
                                    التالي
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Box -->
                <div
                    class="mt-6 p-6 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-900 rounded-2xl border border-blue-100 dark:border-gray-700 shadow-lg">
                    <div class="flex items-start">
                        <div class="p-3 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl ml-4">
                            <el-icon class="text-2xl text-white">
                                <InfoFilled />
                            </el-icon>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-800 dark:text-white text-lg">
                                معلومات مهمة
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                <div
                                    class="flex items-center p-3 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
                                    <div
                                        class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900 flex items-center justify-center ml-3">
                                        <el-icon class="text-blue-600 dark:text-blue-400">
                                            <User />
                                        </el-icon>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            مستوى الحضور
                                        </p>
                                        <p class="font-bold text-gray-800 dark:text-white">{{
                                            props.attendance.attendance_rate }}%</p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center p-3 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
                                    <div
                                        class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900 flex items-center justify-center ml-3">
                                        <el-icon class="text-green-600 dark:text-green-400">
                                            <Ticket />
                                        </el-icon>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            باصات نشطة
                                        </p>
                                        <p class="font-bold text-gray-800 dark:text-white">
                                            4 باصات
                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center p-3 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
                                    <div
                                        class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900 flex items-center justify-center ml-3">
                                        <el-icon class="text-purple-600 dark:text-purple-400">
                                            <School />
                                        </el-icon>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            أعلى نسبة حضور
                                        </p>
                                        <p class="font-bold text-gray-800 dark:text-white">
                                            الصف الثالث
                                        </p>
                                    </div>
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
/* تأثيرات خاصة */
.shadow-2xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* تأثيرات التدرج اللوني للخلفية */
.bg-gradient-to-br {
    background-size: 400% 400%;
    animation: gradient 15s ease infinite;
}

@keyframes gradient {
    0% {
        background-position: 0% 50%;
    }

    50% {
        background-position: 100% 50%;
    }

    100% {
        background-position: 0% 50%;
    }
}

/* تأثيرات للصور */
img {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

img:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

/* تأثيرات للأزرار */
button {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* تأثيرات للصفوف */
tr {
    transition: all 0.3s ease;
}

/* تأثيرات للدروب داون */
.dropdown-enter-active,
.dropdown-leave-active {
    transition: all 0.3s ease;
}

.dropdown-enter-from,
.dropdown-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}

/* تحسين المظهر للوضع الداكن */
@media (prefers-color-scheme: dark) {
    .border-default {
        border-color: #374151;
    }
}
</style>
