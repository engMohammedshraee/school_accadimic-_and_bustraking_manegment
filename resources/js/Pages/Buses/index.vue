<!-- resources/js/Pages/Bus/Index.vue -->
<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue';
import { ref, computed } from 'vue';
import Pagination from '@/Components/pagination.vue';
import Banner from '@/Components/Banner.vue';

const props = defineProps({
    buses: Array, // تغيير من Array إلى Object
    // status: String,
    totalCapacity: Number,
    precentage: Number,
    totalStudents: Number
});

// حالة البحث
const searchQuery = ref("");

// فلترة الحافلات
const filteredBuses = computed(() => {
    if (!props.buses || !props.buses) return [];

    if (!searchQuery.value) return props.buses;

    const query = searchQuery.value.toLowerCase();
    return props.buses.filter((bus) =>
        bus.plate_number?.toLowerCase().includes(query) ||
        bus.driver?.name?.toLowerCase().includes(query) ||
        bus.busadmin?.user?.name?.toLowerCase().includes(query)
    );
});
// console.log(filteredBuses);


// حساب الإحصائيات
const stats = computed(() => {
    if (!props.buses || !props.buses.data) {
        return {
            totalBuses: 0,
            totalCapacity: 0,
            totalStudents: 0,
            totalAvailableSeats: 0,
            utilizationRate: 0
        };
    }

    const busesData = props.buses.data;
    const totalBuses = props.buses.total || busesData.length;
    const totalCapacity = busesData.reduce((sum, bus) => sum + (bus.capacity || 0), 0);
    const totalStudents = props.totalStudents;
    const totalAvailableSeats = totalCapacity - totalStudents;
    const utilizationRate = Math.round(props.precentage);

    return {
        totalBuses,
        totalCapacity,
        totalStudents,
        totalAvailableSeats,
        utilizationRate
    };
});

// دالة حذف الحافلة
const deleteBus = (bus) => {
    if (confirm(`هل تريد حذف الحافلة ${bus.plate_number}؟`)) {
        // إضافة منطق الحذف هنا
        router.delete(route('buses.destroy', bus.id), {
            onSuccess: () => {
                // يمكنك إضافة رسالة نجاح هنا إذا أردت
                alert('تم الحذف بنجاح')
            },
            onError: () => {
                // يمكنك إضافة رسالة خطأ هنا إذا أردت
            }
        });
    }
};
</script>

<template>

    <Head title="إدارة الحافلات" />

    <DashboardLayouts>
        <!--رسالة النجاح او الفسل-->
        <Banner />
        <div dir="rtl"
            class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
            <!-- Header مع تدرج لوني -->
            <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 shadow-2xl">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col md:flex-row justify-between items-center py-8">
                        <div class="text-center md:text-right mb-6 md:mb-0">
                            <div class="flex items-center justify-center md:justify-start">
                                <div class="p-3 bg-white/20 backdrop-blur-sm rounded-2xl shadow-lg ml-4">
                                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                    </svg>
                                </div>
                                <div>
                                    <h1 class="text-3xl font-bold text-white mt-2">إدارة الحافلات</h1>
                                    <p class="text-blue-100 mt-1">عرض وإدارة جميع حافلات المدرسة</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center space-x-4 rtl:space-x-reverse">
                            <!-- زر إضافة جديد -->
                            <Link :href="route('buses.create')"
                                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:scale-105 transform transition-all duration-300">
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                إضافة حافلة جديدة
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- إحصائيات سريعة -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- إجمالي الحافلات -->
                    <div
                        class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl shadow-xl p-6 transform hover:scale-105 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-sm font-medium">إجمالي الحافلات</p>
                                <p class="text-white text-3xl font-bold mt-2">{{ buses.length }}</p>
                            </div>
                            <div class="p-3 bg-white/20 rounded-xl">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- إجمالي الطلاب -->
                    <div
                        class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl shadow-xl p-6 transform hover:scale-105 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100 text-sm font-medium">إجمالي الطلاب</p>
                                <p class="text-white text-3xl font-bold mt-2">{{ props.totalStudents }}</p>
                            </div>
                            <div class="p-3 bg-white/20 rounded-xl">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- السعة الإجمالية -->
                    <div
                        class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl shadow-xl p-6 transform hover:scale-105 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-100 text-sm font-medium">السعة الإجمالية</p>
                                <p class="text-white text-3xl font-bold mt-2">{{ props.totalCapacity }}</p>
                            </div>
                            <div class="p-3 bg-white/20 rounded-xl">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- نسبة الامتلاء -->
                    <div
                        class="bg-gradient-to-br from-orange-500 to-red-600 rounded-2xl shadow-xl p-6 transform hover:scale-105 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-orange-100 text-sm font-medium">نسبة الامتلاء</p>
                                <p class="text-white text-3xl font-bold mt-2">{{ stats.utilizationRate }}%</p>
                            </div>
                            <div class="p-3 bg-white/20 rounded-xl">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="h-2 bg-white/30 rounded-full overflow-hidden">
                                <div class="h-full bg-white rounded-full transition-all duration-500"
                                    :style="{ width: stats.utilizationRate + '%' }"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- المحتوى الرئيسي -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <!-- شريط البحث والإجراءات -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 mb-8">
                    <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">

                        <div dir="rtl" class="relative">
                            <input type="text" v-model="searchQuery"
                                placeholder="ابحث برقم اللوحة، اسم السائق أو المشرف..."
                                class="w-full md:w-96 pr-12 pl-4 py-3 border-2 border-gray-200 dark:border-gray-700 focus:border-blue-500 dark:focus:border-blue-400 focus:ring-2 focus:ring-blue-200 dark:focus:ring-blue-900 rounded-xl bg-gray-50 dark:bg-gray-900 transition-all duration-300" />
                            <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 mx-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3 rtl:space-x-reverse">
                            <span class="text-gray-600 dark:text-gray-300 font-medium">
                                {{ filteredBuses.length }} حافلة
                            </span>
                            <button
                                class="p-2 text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl transition-colors duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- جدول الحافلات -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
                    <!-- رأس الجدول -->
                    <div
                        class="px-4 py-4 bg-gradient-to-r from-gray-50 to-blue-50 dark:from-gray-900 dark:to-gray-800 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white">قائمة الحافلات</h3>
                    </div>

                    <!-- الجدول -->
                    <div class="overflow-x-auto">
                        <table dir="rtl" class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900 px-2">
                                <tr class="px-2">
                                    <th scope="col"
                                        class="px-4 py-4 text-right text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                        رقم اللوحة
                                    </th>
                                    <th scope="col"
                                        class="px-4 py-4 text-right text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                        السائق
                                    </th>
                                    <th scope="col"
                                        class="px-4 py-4 text-right text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                        السعة
                                    </th>
                                    <th scope="col"
                                        class="px-4 py-4 text-right text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                        عدد الطلاب
                                    </th>
                                    <th scope="col"
                                        class="px-4 py-4 text-right text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                        مشرف الباص
                                    </th>

                                    <th scope="col"
                                        class="px-4 py-4 text-right text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                                        الإجراءات
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700 px-2">
                                <tr v-for="bus in filteredBuses" :key="bus.id"
                                    class="hover:bg-gray-50 dark:hover:bg-gray-900/50 transition-colors duration-300">
                                    <!-- رقم اللوحة -->
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="flex items-center">

                                            <div>
                                                <div class="text-lg font-bold text-gray-900 dark:text-white">
                                                    {{ bus.plate_number }}
                                                </div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    ID: {{ bus.id }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- السائق -->
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="flex items-center">

                                            <div class="mr-4">
                                                <div class="text-base font-semibold text-gray-900 dark:text-white">
                                                    {{ bus.driver?.name || 'غير محدد' }}
                                                </div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    سائق
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- السعة -->
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="flex items-center">

                                            <div>
                                                <div class="text-2xl font-bold text-gray-900 dark:text-white">
                                                    {{ bus.capacity }}
                                                </div>
                                                <div v-if="bus.capacity < 10"
                                                    class="text-sm text-gray-500 dark:text-gray-400">
                                                    طلاب
                                                </div>
                                                <div v-else class="text-sm text-gray-500 dark:text-gray-400">
                                                    طالب
                                                </div>

                                            </div>
                                        </div>
                                    </td>

                                    <!-- عدد الطلاب -->
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="flex items-center">

                                            <div>
                                                <div class="text-2xl font-bold" :class="[
                                                    bus.students_count === 0 ? 'text-gray-600 dark:text-gray-400' :
                                                        bus.students_count < bus.capacity ? 'text-green-600 dark:text-green-400' :
                                                            'text-red-600 dark:text-red-400'
                                                ]">
                                                    {{ bus.students_count }}
                                                </div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    طالب
                                                </div>
                                            </div>
                                        </div>
                                        <!-- شريط تقدم صغير -->
                                        <div class="mt-2">
                                            <div
                                                class="h-1.5 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                                <div :class="[
                                                    'h-full rounded-full transition-all duration-500',
                                                    bus.students_count === 0 ? 'bg-gray-400' :
                                                        bus.students_count < bus.capacity * 0.7 ? 'bg-green-500' :
                                                            bus.students_count < bus.capacity * 0.9 ? 'bg-yellow-500' : 'bg-red-500'
                                                ]"
                                                    :style="{ width: Math.min((bus.students_count / bus.capacity) * 100, 100) + '%' }">
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- مشرف الباص -->
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="flex items-center">

                                            <div class="mr-4">
                                                <div class="text-base font-semibold text-gray-900 dark:text-white">
                                                    {{ bus.busadmin?.user?.name || 'غير محدد' }}
                                                </div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    مشرف
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- الإجراءات -->
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex items-center space-x-2 rtl:space-x-reverse">
                                            <!-- القائمة المنسدلة للعمليات -->
                                            <el-dropdown trigger="click" dir="rtl">
                                                <el-button type="primary">
                                                    العمليات
                                                    <el-icon class="el-icon--right"><arrow-down /></el-icon>
                                                </el-button>
                                                <template #dropdown>
                                                    <el-dropdown-menu dir="rtl">
                                                       <!-- عرض بيانات الباص والسواق -->
                                                        <el-dropdown-item>
                                                            <Link :href="route('buses.show', bus.id)"
                                                                class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-xl inline-flex items-center gap-2"
                                                                title="عرض طلاب الباص">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                                </svg>
                                                                عرض بيانات الباص والسائق
                                                            </Link>
                                                        </el-dropdown-item>

                                                       <!-- عرض طلاب الباص -->
                                                        <el-dropdown-item>
                                                            <Link :href="route('bus.students', bus.id)"
                                                                class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-xl inline-flex items-center gap-2"
                                                                title="عرض طلاب الباص">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                                </svg>
                                                                عرض الطلاب
                                                            </Link>
                                                        </el-dropdown-item>

                                                        <!-- عرض موقع الباص على الخريطة -->
                                                        <el-dropdown-item>
                                                            <Link :href="route('school.buses.map', bus.id)"
                                                                class="p-2 text-green-600 dark:text-green-400 hover:bg-green-50 dark:hover:bg-green-900/30 rounded-xl inline-flex items-center gap-2"
                                                                title="عرض الموقع">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                                </svg>
                                                                عرض الموقع
                                                            </Link>
                                                        </el-dropdown-item>

                                                        <!-- تعديل الباص -->
                                                        <el-dropdown-item>
                                                            <Link :href="route('buses.edit', bus.id)"
                                                                class="p-2 text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-900/30 rounded-xl inline-flex items-center gap-2"
                                                                title="تعديل">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                                </svg>
                                                                تعديل
                                                            </Link>
                                                        </el-dropdown-item>

                                                        <!-- حذف الباص -->
                                                        <el-dropdown-item>
                                                            <button @click="deleteBus(bus)"
                                                                class="p-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-xl inline-flex items-center gap-2 w-full text-right"
                                                                title="حذف">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                </svg>
                                                                حذف
                                                            </button>
                                                        </el-dropdown-item>
                                                    </el-dropdown-menu>
                                                </template>
                                            </el-dropdown>
                                        </div>
                                    </td>
                                </tr>

                                <!-- حالة عدم وجود بيانات -->
                                <tr v-if="filteredBuses.length === 0">
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-24 h-24 mb-4 text-gray-400">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1"
                                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                </svg>
                                            </div>
                                            <h3 class="text-lg font-semibold text-gray-600 dark:text-gray-400 mb-2">
                                                لا توجد حافلات
                                            </h3>
                                            <p class="text-gray-500 dark:text-gray-500 mb-4">
                                                {{ searchQuery ? 'لم يتم العثور على حافلات تطابق بحثك' : 'لم يتم إضافة أي حافلات بعد' }}
                                            </p>
                                            <button @click="() => $inertia.visit(route('buses.create'))"
                                                class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg hover:shadow-lg transition-all duration-300">
                                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                </svg>
                                                إضافة حافلة جديدة
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- تذييل الجدول -->
                    <div v-if="props.buses && props.buses.data && props.buses.data.length > 0"
                        class="px-6 py-4 bg-gradient-to-r from-gray-50 to-blue-50 dark:from-gray-900 dark:to-gray-800 border-t border-gray-200 dark:border-gray-700">
                        <Pagination dir="rtl" :paginator="buses" />
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<style scoped>
/* تأثيرات الرسوم المتحركة */
@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fade-in 0.3s ease-out;
}

/* تأثيرات التمرير */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* تأثيرات الظلال */
.shadow-2xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* تأثيرات التدرج */
.bg-gradient-to-br {
    background-size: 200% 200%;
}

/* تأثيرات الـ hover */
.hover\:scale-105:hover {
    transform: scale(1.05);
}

/* انتقالات سلسة */
.transition-all {
    transition-property: all;
}

.duration-300 {
    transition-duration: 300ms;
}

.duration-500 {
    transition-duration: 500ms;
}
</style>
