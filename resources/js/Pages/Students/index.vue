<script setup>
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import Banner from "@/Components/Banner.vue";
import { Link, router } from '@inertiajs/vue3';

import { ref } from "vue";
import { Head } from "@inertiajs/vue3";
import { computed } from "vue";

const props = defineProps({
    students: Object,
    grade:Boolean,
    attendance: Array
});

const searchQuery = ref("");
// const searchQuery = ref("");

// فلترة الطلاب حسب البحث
const filteredStudents = computed(() => {
  if (!searchQuery.value) return props.students;

  const q = searchQuery.value.toLowerCase();
  return props.students.filter(
    (students) =>
      students.user.name?.toLowerCase().includes(q),
  );
});

const openDropdowns = ref({});

function toggleDropdown(studentId) {
    openDropdowns.value[studentId] = !openDropdowns.value[studentId];
}

function closeDropdowns() {
    openDropdowns.value = {};
}

function showClick() {
    if (!dropdown1.value) return;
    dropdown1.value.handleOpen();
}
const deleteStudent = (studentId) => {
    if (confirm("هل أنت متأكد أنك تريد حذف بيانات هذا الطالب؟")) {
        // قم بإرسال طلب الحذف إلى الخادم
        // يمكنك استخدام Inertia أو Axios حسب تفضيلك
        // مثال باستخدام Inertia:
        router.delete(route('students.destroy', studentId), {
            onSuccess: () => {
                alert("تم حذف بيانات الطالب بنجاح.");
            },
            onError: () => {
                alert("حدث خطأ أثناء حذف بيانات الطالب.");
            }
        });
    }
}
</script>

<template>

    <!-- <Head v-if="grade" :title="`الصف ${students[0].grade.name} `" /> -->

    <Head  title="الطلاب" />

    <DashboardLayouts>
        <Banner />
        <div
            class="min-h-screen bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
            <!-- Header مع خلفية متدرجة -->
            <div class=" bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 shadow-xl rounded-b-3xl">
                <div class="max-w-7xl mx-auto px-4 py-8">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                        <div>
                            <h1 class="text-3xl font-bold text-white mb-2 flex items-center">
                                <el-icon class="mr-3 text-4xl">
                                    <School />
                                </el-icon>
                                قائمة الطلاب
                            </h1>

                            <p v-if="grade" class="text-blue-100 text-lg">
                                إدارة طلاب الصف {{ grade?.name }} ومعلوماتهم
                            </p>
                            <p v-else class="text-blue-100 text-lg">
                                إدارة الطلاب ومعلوماتهم
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-4">
                            <!-- Search Box -->
                            <div class="relative w-full md:w-auto">
                                <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                                    <el-icon class="text-gray-400">
                                        <Search />
                                    </el-icon>
                                </div>
                                <input dir="rtl" v-model="searchQuery" type="text"
                                    class="w-full md:w-64 pl-4 pr-10 py-3 bg-white/20 backdrop-blur-sm text-white placeholder-blue-100 border border-white/30 rounded-xl focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all duration-300"
                                    placeholder="ابحث عن طالب" />
                            </div>

                            <button
                                class="px-5 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-xl hover:shadow-lg hover:scale-105 transition-all duration-300 flex items-center">
                                <Link :href="route('students.create')" class="flex items-center">
                                    <el-icon class="ml-2">
                                        <Plus />
                                    </el-icon>
                                    إضافة طالب جديد
                                </Link>
                            </button>
                        </div>
                    </div>

                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-8">
                        <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 border border-white/30">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-red-50 text-2xl">
                                        إجمالي الطلاب
                                    </p>
                                    <h3 v-if="attendance"  class="text-2xl font-bold text-white mt-1">
                                        {{ attendance.total }}
                                    </h3>
                                    <h3 v-else  class="text-2xl font-bold text-white mt-1">
                                        {{ students.length }}
                                    </h3>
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
                                    <p class="text-red-50 text-2xl">
                                        نشطون اليوم
                                    </p>
                                    <h3 v-if="attendance" class="text-2xl font-bold text-white mt-1">
                                        {{ attendance.present }} 
                                    </h3>
                                    <h3 v-else class="text-2xl font-bold text-white mt-1">
                                غير محدد
                                    </h3>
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
                                    <p class="text-red-50 text-2xl">مستجدون</p>
                                    <h3 class="text-2xl font-bold text-white mt-1">
                                        5
                                    </h3>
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
                                    <p class="text-red-50 text-2xl">متغيبون</p>
                                    <h3 v-if="attendance" class="text-2xl font-bold text-white mt-1">
                                        {{ attendance.absent}}
                                    </h3>
                                       <h3 v-else class="text-2xl font-bold text-white mt-1">
                                        غير محدد
                                    </h3>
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
                                    {{ students?.length || 0 }} طالب
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="overflow-x-auto ">
                        <table dir="rtl" class="w-full ">
                            <thead
                                class="  bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-900 dark:to-gray-800">
                                <tr>
                                    <th
                                        class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        <div class="flex items-center">
                                            <el-icon class="ml-2">
                                                <User />
                                            </el-icon>
                                            الطالب
                                        </div>
                                    </th>
                                    <th
                                        class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        <div class="flex items-center">
                                            <el-icon class="ml-2">
                                                <Location />
                                            </el-icon>
                                            الشعبة
                                        </div>
                                    </th>
                                    <th
                                        class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        <div class="flex items-center">
                                            <el-icon class="ml-2">
                                                <Location />
                                            </el-icon>
                                            الصف
                                        </div>
                                    </th>
                                  
                                    <th
                                        class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        الباص
                                    </th>
                                    <th
                                        class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        رقم ولي الامر
                                    </th>
                                    <th
                                        class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        الإجراءات
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                             
                                <tr v-for="student in filteredStudents" :key="student.id"
                                    class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-indigo-50/50 dark:hover:from-gray-800/50 dark:hover:to-gray-900/50 transition-all duration-300 group">
                                    <!-- Student Info -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="relative">
                                                <img class="w-14 h-14 rounded-2xl border-4 border-white dark:border-gray-800 shadow-lg"
                                                    :src="student.user?.photo
                                                        ? '/storage/' +
                                                        student.user.photo
                                                        : '/images/default-avatar.png'
                                                        " alt="صورة الطالب" />
                                                <div
                                                    class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-500 rounded-full border-2 border-white dark:border-gray-800">
                                                </div>
                                            </div>
                                            <div class="mr-4">
                                                <h4
                                                    class="font-bold text-gray-800 dark:text-white text-lg group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                                    {{
                                                        student.user?.name ||
                                                        "غير محدد"
                                                    }}
                                                </h4>
                                                <div class="flex items-center mt-1 space-x-3">
                                                    <span
                                                        class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                                        <el-icon class="ml-1 text-blue-500">
                                                            <Mail />
                                                        </el-icon>
                                                        {{
                                                            student.user
                                                                ?.email ||
                                                            "لا يوجد"
                                                        }}
                                                    </span>
                                                    <span
                                                        class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                                        <el-icon class="ml-1 text-green-500">
                                                            <Phone />
                                                        </el-icon>
                                                        ID:{{
                                                            student.id ||
                                                            "لا يوجد"
                                                        }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Address -->
                                    <td class="px-6 py-4">
                                        <div class="max-w-xs">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/30 dark:to-orange-900/30 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-700">
                                                <el-icon class="ml-1">
                                                    <Location />
                                                </el-icon>
                                                {{
                                                    student.section?.name ||
                                                    "غير محدد"
                                                }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="max-w-xs">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/30 dark:to-orange-900/30 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-700">
                                                <el-icon class="ml-1">
                                                    <Location />
                                                </el-icon>
                                                {{
                                                    student.grade?.name ||
                                                    "غير محدد"
                                                }}
                                            </span>
                                        </div>
                                    </td>

                                  

                                    <!-- student -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div
                                                class="w-10 h-10 rounded-xl bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center ml-3">
                                                <el-icon class="text-white">
                                                    <Ticket />
                                                </el-icon>
                                            </div>
                                            <div>
                                                <span class="block font-semibold text-gray-800 dark:text-white">

                                                    <Link v-if="student.bus_id"
                                                        :href="route('school.buses.map', student.bus_id)">
                                                        {{ student.bus?.plate_number || "لا يوجد" }}
                                                    </Link>
                                                    <span v-else>لا يوجد</span>
                                                </span>
                                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                                    <Link v-if="student.bus_id"
                                                        :href="route('school.buses.map', student.bus_id)">
                                                        {{ student.bus?.plate_number || "لا يوجد" }}
                                                    </Link>
                                                    <span v-else>لا يوجد</span>
                                                    <!-- <a :href="route('school.buses.map', student.bus_id)"></a> -->
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span v-for="guardin in student.guardians" :key="guardin.id"
                                            class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                            <el-icon class="ml-1 text-green-500">
                                                <Phone />
                                            </el-icon>
                                            {{
                                                guardin.user.phone || "لا يوجد"
                                            }}
                                        </span>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                        <el-dropdown dir="rtl" trigger="click"  split-button type="primary">
                                            عمليات
                                            <template #dropdown>
                                                <el-dropdown-menu dir="rtl">
                                                    <el-dropdown-item><a :href="route('students.show',student.id)"
                                                            class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-xl transition-colors duration-300"
                                                            title="عرض التفاصيل">
                                                            <el-icon><View /></el-icon> عرض
                                                        الطالب</a></el-dropdown-item>
                                                        <el-dropdown-item><a :href="route('students.show',student.id)"
                                                            class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-xl transition-colors duration-300"
                                                            title=" ترقية الطالب">
                                                            <el-icon><View /></el-icon> 
                                                        ترقية الطالب</a></el-dropdown-item>
                                                    <el-dropdown-item><a :href="route(
                                                        'student.showmonthlydegrees', student.id
                                                    )" class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-xl transition-colors duration-300">
                                                            <el-icon class="mr-1" :size="20" color="#4dff88">
                                                                <Tickets />
                                                            </el-icon> عرض الدرجات الشهرية
                                                        </a>
                                                    </el-dropdown-item>
                                                    <el-dropdown-item><a :href="route('students.edit',student.id)"
                                                            class="flex gap-2 p-2 text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-900/30 rounded-xl transition-colors duration-300"
                                                            title="تعديل">
                                                            <el-icon class="mr-1" :size="20" color="#ff4d4f">
                                                                <Edit />
                                                            </el-icon> تعديل بيانات الطالب </a> 
                                                        </el-dropdown-item>
                                                    <el-dropdown-item><a
                                                    
                                                            class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-xl transition-colors duration-300"
                                                    
                                                    :href="route(
                                                        'Fees_Invoices.show',
                                                        student.id,
                                                    )
                                                    
                                                        "><el-icon class="mr-1" :size="20" color="#ff4d4f">
                                                                <Tickets />
                                                            </el-icon>اضافة فاتور
                                                            ةرسوم</a></el-dropdown-item>
                                                    <el-dropdown-item>
                                                        <a 
                                                            class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-xl transition-colors duration-300"
                                                        
                                                        :href="route(
                                                            'receipt_fees.show',
                                                            student.id,
                                                        )
                                                            ">
                                                            <el-icon :size="20" color="#fadb14">
                                                                <Money />
                                                            </el-icon>سند قبض
                                                        </a>
                                                    </el-dropdown-item>

                                                    <el-dropdown-item>
                                                        <a
                                                            class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-xl transition-colors duration-300"
                                                        
                                                        :href="route('processing_fees.show', student.id)">
                                                            <el-icon :size="20" color="#52c41a">
                                                                <MilkTea />
                                                            </el-icon>استبعاد رسوم

                                                        </a>

                                                    </el-dropdown-item>
                                                    <el-dropdown-item>
                                                        <a
                                                            class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-xl transition-colors duration-300"
                                                        
                                                        :href="route('expenses.show', student.id)">
                                                            <el-icon :size="20" color="#8b4513">
                                                                <Wallet />
                                                            </el-icon>سند صرف

                                                        </a>
                                                    </el-dropdown-item>

                                                    <el-dropdown-item 
                                                    ><button 

                                                         @click="deleteStudent(student.id)">حذف بيانات الطالب</button></el-dropdown-item>
                                                </el-dropdown-menu>
                                            </template>
                                        </el-dropdown>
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
                                <span class="font-semibold text-gray-800 dark:text-white">{{ students?.length || 0
                                }}</span>
                                من
                                <span class="font-semibold text-gray-800 dark:text-white">{{ students?.length || 0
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
                                        <p v-if="attendance" class="font-bold text-gray-800 dark:text-white">
                                            %{{ attendance.attendance_rate  }}
                                        </p>
                                         <p v-else class="font-bold text-gray-800 dark:text-white">
                                          غير محدد 
                                        </p>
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
    transition:
        transform 0.3s ease,
        box-shadow 0.3s ease;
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
