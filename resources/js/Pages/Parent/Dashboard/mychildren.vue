<script setup>
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue';
import { Head } from '@inertiajs/vue3';
const props = defineProps({
    students: Array
})

</script>
<template>

    <Head title="الابناء" />
    <DashboardLayouts>
          <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-2 gap-4 mb-6">
                <!-- عدد المواد -->
                <div class="bg-blue-500 rounded-xl shadow-lg overflow-hidden relative p-6">
                    <div class="relative z-10 flex items-center justify-between">
                        <div>
                            <h3 class="text-3xl font-bold text-white mb-2">
                                {{ props.students.length || 0 }}
                                <!-- {{ props.teacherdata.subjects_count || 0 }} -->
                            </h3>
                            <p class="text-blue-100 text-2xl font-semibold uppercase">
                                عدد الابناء
                            </p>
                        </div>
                        <div class="text-white opacity-90">
                           <el-icon size="40" class="text-10xl">
                  <Avatar />
                </el-icon>
                        </div>
                    </div>
                    <!-- موجات خلفية -->
                    <div class="absolute top-0 right-0 w-32 h-32 transform translate-x-8 -translate-y-8 opacity-20">
                        <div class="absolute w-24 h-24 bg-white rounded-full"></div>
                    </div>
                </div>

                <!-- عدد الشعب -->

              

                <!-- عدد أولياء الأمور -->
            </div>
        <!-- Table -->
        <el-tabs type="border-card" class="beautiful-tabs demo-tabs">

            <el-tab-pane label="الابناء">
                <div class="overflow-x-auto">
                    <table dir="rtl" class="w-full">
                        <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-900 dark:to-gray-800">
                            <tr>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    <div class="flex items-center">
                                        <el-icon class="ml-2">
                                            <User />
                                        </el-icon>
                                        الطالب
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    <div class="flex items-center">
                                        <el-icon class="ml-2">
                                            <Location />
                                        </el-icon>
                                        الشعبة
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    <div class="flex items-center">
                                        <el-icon class="ml-2">
                                            <Location />
                                        </el-icon>
                                        الصف
                                    </div>
                                </th>
                                <!-- <th
                    class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300"
                  >
                    <div class="flex items-center">
                      <el-icon class="ml-2">
                        <School />
                      </el-icon>
                      الصف
                    </div>
                  </th>
                  <th
                    class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300"
                  >
                    الشعبة
                  </th> -->
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    الباص
                                </th>
                                <!-- <th
                                        class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        رقم ولي الامر
                                    </th> -->
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    الإجراءات
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="student in students" :key="student.id"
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

                                <!-- Grade -->
                                <!-- <td class="px-6 py-4">
                    <span
                      class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold bg-gradient-to-r from-blue-100 to-indigo-100 dark:from-blue-900/40 dark:to-indigo-900/40 text-blue-800 dark:text-blue-300"
                    >
                      {{ student.grade?.name || "غير محدد" }}
                    </span>
                  </td> -->

                                <!-- Section -->
                                <!-- <td class="px-6 py-4">
                    <span
                      class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold bg-gradient-to-r from-green-100 to-emerald-100 dark:from-green-900/40 dark:to-emerald-900/40 text-green-800 dark:text-green-300"
                    >
                      {{ student.section?.name || "غير محدد" }}
                    </span>
                  </td> -->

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
                                                {{
                                                    student.bus
                                                        ?.plate_number ||
                                                    "لا يوجد"
                                                }}
                                            </span>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                {{
                                                    student.bus
                                                        ?.bus_number ||
                                                    "باص المدرسة"
                                                }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <!-- <td class="px-6 py-4">
                                        <span v-for="guardin in student.guardians" :key="guardin.id"
                                            class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                            <el-icon class="ml-1 text-green-500">
                                                <Phone />
                                            </el-icon>
                                            {{
                                                guardin.user.phone || "لا يوجد"
                                            }}
                                        </span>
                                    </td> -->

                                <!-- Actions -->
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                    <el-dropdown size="large" split-button type="primary">
                                        عمليات
                                        <template #dropdown>
                                            <el-dropdown-menu dir="rtl">
                                                <el-dropdown-item><a :href="route('school.buses.map', student.bus_id)"
                                                        class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-xl transition-colors duration-300"
                                                        title="عرض التفاصيل">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg> </a>
                                                    عرض موقع الباص</el-dropdown-item>
                                                <el-dropdown-item><a :href="route(
                                                    'mychildren.show', student.id
                                                )"
                                                        class="p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-xl transition-colors duration-300">
                                                        <el-icon class="mr-1" :size="20" color="#ff4d4f">
                                                            <Tickets />
                                                        </el-icon> عرض الدرجات الشهرية
                                                    </a>
                                                </el-dropdown-item>
                                                <el-dropdown-item><a href="#"
                                                        class="p-2 text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-900/30 rounded-xl transition-colors duration-300"
                                                        title="تعديل">
                                                        <svg class="w-5 h-5" fill="currentColor" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg> </a>تعديل بيانات
                                                    الطالب</el-dropdown-item>
                                                <el-dropdown-item><a :href="route(
                                                    'Fees_Invoices.show',
                                                    student.id,
                                                )
                                                    "><el-icon class="mr-1" :size="20" color="#ff4d4f">
                                                            <Tickets />
                                                        </el-icon>اضافة فاتور
                                                        ةرسوم</a></el-dropdown-item>
                                                <el-dropdown-item>
                                                    <a :href="route(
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
                                                    <a :href="route('processing_fees.show', student.id)">
                                                        <el-icon :size="20" color="#52c41a">
                                                            <MilkTea />
                                                        </el-icon>استبعاد رسوم

                                                    </a>

                                                </el-dropdown-item>
                                                <el-dropdown-item>
                                                    <a :href="route('expenses.show', student.id)">
                                                        <el-icon :size="20" color="#8b4513">
                                                            <Wallet />
                                                        </el-icon>سند صرف

                                                    </a>
                                                </el-dropdown-item>

                                                <el-dropdown-item><button
                                                        class="p-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-xl transition-colors duration-300"
                                                        title="حذف">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg></button>حذف بيانات
                                                    الطالب</el-dropdown-item>
                                            </el-dropdown-menu>
                                        </template>
                                    </el-dropdown>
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


    </DashboardLayouts>
</template>