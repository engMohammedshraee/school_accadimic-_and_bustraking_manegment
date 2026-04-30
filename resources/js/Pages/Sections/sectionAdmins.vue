<script setup>
import { Head, Link, router } from "@inertiajs/vue3";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import Banner from "@/Components/Banner.vue";
import { ref, computed } from "vue";
import { ElAvatar } from 'element-plus';

const props = defineProps({
  Admins: {
    type: Array,
    required: true,
  },
});

// عدد المشرفين
const adminsCount = computed(() => props.Admins.length);

// البحث (اختياري للمستقبل)
const searchQuery = ref("");

</script>

<template>
  <Head title="إدارة مشرفي الشعب" />

  <DashboardLayouts>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50">
      <!-- الهيدر -->
      <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 shadow-2xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="flex flex-col md:flex-row justify-between items-center py-8">
            <div class="text-center md:text-right mb-6 md:mb-0">
              <div class="flex items-center justify-center md:justify-start">
                <div class="p-3 bg-white/20 backdrop-blur-sm rounded-2xl shadow-lg ml-4">
                  <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 14C8.686 14 6 16.239 6 19v1h12v-1c0-2.761-2.686-5-6-5z" />
                  </svg>
                </div>
                <div>
                  <h1 class="text-3xl font-bold text-white mt-2">
                    إدارة مشرفين الشعب
                  </h1>
                  <p class="text-blue-100 mt-1">
                    عرض وإدارة جميع مشرفي الشعب
                  </p>
                </div>
              </div>
            </div>

            <div class="flex items-center space-x-4 rtl:space-x-reverse">
              <Link
                :href="route('teachers.create')"
                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:scale-105 transform transition-all duration-300"
              >
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                إضافة مشرف جديد
              </Link>
            </div>
          </div>
        </div>
      </div>

      <!-- كرت الإحصائيات -->
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
          <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl shadow-xl p-6 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-blue-100 text-sm font-medium">إجمالي المشرفين</p>
                <p class="text-white text-3xl font-bold mt-2">{{ adminsCount }}</p>
              </div>
              <div class="p-3 bg-white/20 rounded-xl">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- المحتوى الرئيسي -->
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <Banner />

        <!-- جدول المشرفين -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
          <div class="px-4 py-4 bg-gradient-to-r from-gray-50 to-blue-50 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800">قائمة المشرفين</h3>
          </div>

          <div class="overflow-x-auto">
            <table dir="rtl" class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-4 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    المشرف
                  </th>
                  <th class="px-4 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    رقم الجوال
                  </th>
                  <th class="px-4 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                     الشعبة
                  </th>
                  <th class="px-4 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                     الصف
                  </th>
                  <th class="px-4 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    الإجراءات
                  </th>
                </tr>
              </thead>

              <tbody class="bg-white divide-y divide-gray-200">
                <tr
                  v-for="Admin in Admins"
                  :key="Admin.id"
                  class="hover:bg-gray-50 transition-colors duration-300"
                >
                  <!-- المشرف -->
                  <td class="px-4 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div class="w-10 h-10 flex-shrink-0">
                        <ElAvatar
                          :size="40"
                          :src="Admin.supervisor?.user?.image_url"
                          class="bg-gradient-to-br from-blue-500 to-indigo-600 text-white"
                        >
                          {{ Admin.supervisor?.user?.name?.charAt(0) || "م" }}
                        </ElAvatar>
                      </div>
                      <div class="mr-4">
                        <div class="text-base font-semibold text-gray-900">
                          {{ Admin.supervisor?.user?.name || "غير محدد" }}
                        </div>
                        <div class="text-sm text-gray-500">
                          ID: {{ Admin.supervisor?.user?.id || '-' }}
                        </div>
                      </div>
                    </div>
                  </td>

                  <!-- رقم الجوال -->
                  <td class="px-4 py-4 whitespace-nowrap">
                    <a
                      v-if="Admin.supervisor?.user?.phone"
                      :href="`tel:${Admin.supervisor.user.phone}`"
                      class="text-sm hover:text-blue-500 hover:underline flex items-center"
                    >
                      <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                      </svg>
                      {{ Admin.supervisor.user.phone }}
                    </a>
                    <span v-else class="text-gray-400">لا يوجد</span>
                  </td>

                  <!-- رقم الشعبة -->
                  <td class="px-4 py-4 whitespace-nowrap">
                    <span class="inline-flex items-center rounded-full bg-emerald-50 text-sm px-3 py-1 text-xs font-medium border border-emerald-200">
                      <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                      </svg>
                      {{ Admin.name || "غير محدد" }}
                    </span>
                  </td>
                    <!-- رقم الصف -->
                  <td class="px-4 py-4 whitespace-nowrap">
                    <span class="inline-flex items-center rounded-full bg-emerald-50 text-sm px-3 py-1 text-xs font-medium border border-emerald-200">
                      <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                      </svg>
                      {{ Admin.grade.name || "غير محدد" }}
                    </span>
                  </td>

                  <!-- الإجراءات -->
                  <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                    <div class="flex items-center space-x-2 rtl:space-x-reverse">
                      <Link
                        :href="route('teachers.show', Admin.supervisor?.id)"
                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-xl transition-colors duration-300"
                        title="عرض"
                        v-if="Admin.supervisor"
                      >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7C20.268 16.057 16.478 19 12 19S3.732 16.057 2.458 12z" />
                        </svg>
                      </Link>

                      <Link
                        :href="route('teachers.edit', Admin.supervisor?.id)"
                        class="p-2 text-amber-600 hover:bg-amber-50 rounded-xl transition-colors duration-300"
                        title="تعديل"
                        v-if="Admin.supervisor"
                      >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M16.5 3.5a2.121 2.121 0 113 3L13 13l-3 1 1-3 5.5-7.5z" />
                        </svg>
                      </Link>
                    </div>
                  </td>
                </tr>

                <!-- لا توجد بيانات -->
                <tr v-if="Admins.length === 0">
                  <td colspan="4" class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center justify-center">
                      <div class="w-24 h-24 mb-4 text-gray-400">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21v-1a7 7 0 0114 0v1" />
                        </svg>
                      </div>
                      <h3 class="text-lg font-semibold text-gray-600 mb-2">
                        لا توجد بيانات مشرفين
                      </h3>
                      <p class="text-gray-500 mb-4">
                        لم يتم تعيين أي مشرف للشعب بعد
                      </p>
                    </div>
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
