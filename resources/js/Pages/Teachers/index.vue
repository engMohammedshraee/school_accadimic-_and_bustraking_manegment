<script setup>
import { Head, Link, router } from "@inertiajs/vue3";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import Banner from "@/Components/Banner.vue";
import { ref, computed, watch } from "vue";
// import { ElTag, ElAvatar } from 'element-plus'
import Pagination from "@/Components/pagination.vue";

const props = defineProps({
  teachers: {
    type: Object, // Laravel paginator: data, links, total...
    required: true,
  },
  stats: {
    type: Object,
    required: true,
  },
  filters: {
    type: Object,
    default: () => ({ search: "" }),
  },
});

// بحث مع مزامنة مع الكويري سترينغ
const searchQuery = ref(props.filters.search || "");

watch(searchQuery, (value) => {
  router.get(
    route("teachers.index"),
    { search: value },
    { preserveState: true, replace: true }
  );
});

// قائمة المعلمين المعروضة
const teachersList = computed(() => props.teachers.data || []);

// دوال عرض الدرجة
const degreeLabel = (degree) => {
  switch (degree) {
    case "Dib":
      return "دبلوم";
    case "Bic":
      return "بكالوريوس";
    case "master":
      return "ماجستير";
    case "dr":
      return "دكتور";
    default:
      return degree;
  }
};

const degreeType = (degree) => {
  switch (degree) {
    case "Dib":
      return "danger";
    case "Bic":
      return "success";
    case "master":
      return "primary";
    case "dr":
      return "primary";
    default:
      return "primary";
  }

};

const deleteteacher = (teacher) => {
  router.delete(route("teachers.destroy", teacher.id));

}
</script>

<template>

  <Head title="إدارة المعلمين" />

  <DashboardLayouts>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50">
      <!-- الهيدر المتدرّج -->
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
                    إدارة المعلمين
                  </h1>
                  <p class="text-blue-100 mt-1">
                    عرض وإدارة جميع معلمي المدرسة
                  </p>
                </div>
              </div>
            </div>

            <div class="flex items-center space-x-4 rtl:space-x-reverse">
              <Link :href="route('teachers.create')"
                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:scale-105 transform transition-all duration-300">
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                إضافة معلم جديد
              </Link>
            </div>
          </div>
        </div>
      </div>

      <!-- كروت الإحصائيات -->
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
          <!-- إجمالي المعلمين -->
          <div
            class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl shadow-xl p-6 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-blue-100 text-sm font-medium">إجمالي المعلمين</p>
                <p class="text-white text-3xl font-bold mt-2">
                  {{ stats.totalTeachers ?? 0 }}
                </p>
              </div>
              <div class="p-3 bg-white/20 rounded-xl">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
              </div>
            </div>
          </div>

          <!-- معلمون لديهم خبرة -->
          <div
            class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl shadow-xl p-6 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-green-100 text-sm font-medium">
                  معلمون لديهم خبرة
                </p>
                <p class="text-white text-3xl font-bold mt-2">
                  {{ stats.withExperience ?? 0 }}
                </p>
              </div>
              <div class="p-3 bg-white/20 rounded-xl">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m-4-4h8" />
                </svg>
              </div>
            </div>
          </div>

          <!-- متوسط سنوات الخبرة -->
          <div
            class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl shadow-xl p-6 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-purple-100 text-sm font-medium">
                  متوسط سنوات الخبرة
                </p>
                <p class="text-white text-3xl font-bold mt-2">
                  {{ stats.avgExperience ?? 0 }}
                </p>
              </div>
              <div class="p-3 bg-white/20 rounded-xl">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a4 4 0 018 0v2" />
                </svg>
              </div>
            </div>
          </div>

          <!-- حملة الماجستير -->
          <div
            class="bg-gradient-to-br from-orange-500 to-red-600 rounded-2xl shadow-xl p-6 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-orange-100 text-sm font-medium">
                  عدد حملة الماجستير
                </p>
                <p class="text-white text-3xl font-bold mt-2">
                  {{ stats.mastersCount ?? 0 }}
                </p>
              </div>
              <div class="p-3 bg-white/20 rounded-xl">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8l-1 9H9z" />
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- المحتوى الرئيسي -->
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <Banner />

        <!-- شريط البحث -->
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
          <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
            <div class="flex gap-2 w-full md:w-auto">
              <div dir="rtl" class="relative w-full md:w-96">
                <input v-model="searchQuery" type="text" placeholder="ابحث باسم المعلم، البريد أو التخصص..."
                  class="w-full pr-12 pl-4 py-3 border-2 border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 rounded-xl bg-gray-50 transition-all duration-300" />
                <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 mx-2">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                  </svg>
                </div>
              </div>
            </div>

            <div class="flex items-center space-x-3 rtl:space-x-reverse">
              <span class="text-gray-600 font-medium">
                {{ teachersList.length }} معلم
              </span>
            </div>
          </div>
        </div>

        <!-- جدول المعلمين -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
          <!-- رأس الجدول -->
          <div class="px-4 py-4 bg-gradient-to-r from-gray-50 to-blue-50 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800">قائمة المعلمين</h3>
          </div>

          <!-- الجدول -->
          <div class="overflow-x-auto">
            <table dir="rtl" class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-4 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    المعلم
                  </th>
                  <th class="px-4 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    البريد الإلكتروني
                  </th>
                  <th class="px-4 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    التخصص
                  </th>
                  <th class="px-4 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    سنوات الخبرة
                  </th>
                  <th class="px-4 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    الدرجة العلمية
                  </th>
                  <th class="px-4 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    الإجراءات
                  </th>
                </tr>
              </thead>

              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="teacher in teachersList" :key="teacher.id"
                  class="hover:bg-gray-50 transition-colors duration-300">
                  <!-- المعلم -->
                  <td class="px-4 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <!-- <div class="w-10 h-10 flex-shrink-0">
                        <ElAvatar
                          :size="40"
                          class="bg-gradient-to-br from-blue-500 to-indigo-600 text-white"
                        >
                          {{ teacher.user?.name?.charAt(0) || "م" }}
                        </ElAvatar>
                      </div> -->
                      <div class="mr-4">
                        <div class="text-base font-semibold text-gray-900">
                          {{ teacher.user?.name || "غير محدد" }}
                        </div>
                        <div class="text-sm text-gray-500">
                          phone: {{ teacher.user.phone }}
                        </div>
                      </div>
                    </div>
                  </td>

                  <!-- البريد -->
                  <td class="px-4 py-4 whitespace-nowrap">
                    <a v-if="teacher.user?.email" :href="`mailto:${teacher.user.email}`"
                      class="text-blue-600 hover:text-blue-500 hover:underline">
                      {{ teacher.user.email }}
                    </a>
                    <span v-else class="text-gray-400">لا يوجد</span>
                  </td>

                  <!-- التخصص -->
                  <td class="px-4 py-4 whitespace-nowrap">
                    <span
                      class="inline-flex items-center rounded-full bg-emerald-50 text-emerald-700 px-3 py-1 text-xs font-medium border border-emerald-200">
                      {{ teacher.specilaiz || "غير محدد" }}
                    </span>
                  </td>

                  <!-- الخبرة -->
                  <td class="px-4 py-4 whitespace-nowrap">
                    <div class="text-base font-bold" :class="(teacher.expirt_years || 0) > 5
                      ? 'text-emerald-600'
                      : 'text-gray-700'
                      ">
                      {{ teacher.expirt_years ?? 0 }}
                    </div>
                    <div class="text-sm text-gray-500">سنة</div>
                  </td>

                  <!-- الدرجة -->
                  <td class="text-black px-4 py-4 whitespace-nowrap">
                    <el-tag :type="degreeType(teacher.degree)" effect="dark">
                      {{ degreeLabel(teacher.degree) }}
                    </el-tag>

                  </td>

                  <!-- الإجراءات -->
                  <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                    <!-- <div class="flex items-center space-x-2 rtl:space-x-reverse">
                      <Link :href="route('teachers.show', teacher.id)"
                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-xl transition-colors duration-300"
                        title="عرض">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7C20.268 16.057 16.478 19 12 19S3.732 16.057 2.458 12z" />
                        </svg>
                      </Link>

                      <Link :href="route('teachers.edit', teacher.id)"
                        class="p-2 text-amber-600 hover:bg-amber-50 rounded-xl transition-colors duration-300"
                        title="تعديل">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M16.5 3.5a2.121 2.121 0 113 3L13 13l-3 1 1-3 5.5-7.5z" />
                        </svg>
                      </Link>
                      <el-button circle size="small" class="glass-action-btn !text-rose-500"
                        @click="deleteteacher(teacher)">
                        <el-icon :size=20>
                          <Delete />
                        </el-icon>
                      </el-button>
                    </div> -->

                    <div class="flex">
                      <el-dropdown dir="rtl" trigger="click" placement="bottom-start">
                        <el-button circle size="small" class="glass-action-btn">
                          <el-icon :size="20">
                            <MoreFilled />
                          </el-icon>
                        </el-button>

                        <template #dropdown>
                          <el-dropdown-menu>
                            <!-- View/Show Option -->
                            <el-dropdown-item>
                              <Link :href="route('teachers.show', teacher.id)"
                                class="flex items-center gap-2 text-blue-600 w-full" title="عرض">
                                <el-icon :size="18">
                                  <View />
                                </el-icon>
                                <span>عرض</span>
                              </Link>
                            </el-dropdown-item>

                            <!-- Show Teacher Subjects Option -->
                            <el-dropdown-item>
                              <Link :href="route('teacher.subjects', teacher.id)"
                                class="flex items-center gap-2 text-green-600 w-full" title="مواد المعلم">
                                <el-icon :size="18">
                                  <View />
                                </el-icon>
                                <span>مواد المعلم</span>
                              </Link>
                            </el-dropdown-item>

                            <!-- Edit Option -->
                            <el-dropdown-item>
                              <Link :href="route('teachers.edit', teacher.id)"
                                class="flex items-center gap-2 text-amber-600 w-full" title="تعديل">
                                <el-icon :size="18">
                                  <Edit />
                                </el-icon>
                                <span>تعديل</span>
                              </Link>
                            </el-dropdown-item>

                            <!-- Delete Option -->
                            <el-dropdown-item divided>
                              <div @click="deleteteacher(teacher)"
                                class="flex items-center gap-2 text-rose-500 cursor-pointer w-full" title="حذف">
                                <el-icon :size="18">
                                  <Delete />
                                </el-icon>
                                <span>حذف</span>
                              </div>
                            </el-dropdown-item>
                          </el-dropdown-menu>
                        </template>
                      </el-dropdown>
                    </div>
                  </td>
                </tr>

                <!-- لا توجد بيانات -->
                <tr v-if="teachersList.length === 0">
                  <td colspan="6" class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center justify-center">
                      <div class="w-24 h-24 mb-4 text-gray-400">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM4 21v-1a7 7 0 0114 0v1" />
                        </svg>
                      </div>
                      <h3 class="text-lg font-semibold text-gray-600 mb-2">
                        لا توجد بيانات معلمين
                      </h3>
                      <p class="text-gray-500 mb-4">
                        {{
                          searchQuery
                            ? "لم يتم العثور على معلمين يطابقون بحثك"
                            : "لم يتم إضافة أي معلمين بعد"
                        }}
                      </p>
                      <Link :href="route('teachers.create')"
                        class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg hover:shadow-lg transition-all duration-300">
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        إضافة معلم جديد
                      </Link>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- تذييل الجدول مع Pagination -->
          <div v-if="teachersList.length"
            class="px-6 py-4 bg-gradient-to-r from-gray-50 to-blue-50 border-t border-gray-200">
            <Pagination dir="rtl" :paginator="teachers" />
          </div>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>
