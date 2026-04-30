<!-- resources/js/Pages/Sections/Create.vue -->
<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";

const props = defineProps({
  grades: {
    type: Array,
    default: () => [],
  },
  teachers: {
    type: Array,
    default: () => [],
  },
});

const form = useForm({
  name: "",
  grade_id: "",
  supervisor_id: "", // يطابق اسم الحقل في جدول sections
});

const submit = () => {
  form.post(route("sections.store"));
};
</script>

<template>
  <Head title="إنشاء شعبة جديدة" />

  <DashboardLayouts>
    <div
      class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-blue-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900"
    >
      <!-- Header -->
      <div class="bg-gradient-to-r from-blue-600 to-indigo-700 shadow-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="flex justify-between items-center py-6">
            <div>
              <h2
                class="font-bold text-2xl text-white leading-tight flex items-center"
              >
                <span class="mr-3">🏫</span>
                إنشاء شعبة جديدة
              </h2>
              <p class="text-blue-100 mt-1">أضف شعبة جديدة للنظام</p>
            </div>
            <Link
              :href="route('sections.index')"
              class="inline-flex items-center px-5 py-2.5 bg-white/20 backdrop-blur-sm text-white border border-white/30 rounded-xl font-medium text-sm hover:bg-white/30 hover:shadow-lg transition-all duration-300 hover:scale-105"
            >
              <svg
                class="w-4 h-4 ml-2"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M10 19l-7-7m0 0l7-7m-7 7h18"
                />
              </svg>
              العودة للقائمة
            </Link>
          </div>
        </div>
      </div>

      <!-- Form Container -->
      <div class="py-2">
        <div dir="rtl" class="mx-auto px-4 sm:px-6 lg:px-8">
          <div
            class="bg-white/90 backdrop-blur-sm dark:bg-gray-800/90 rounded-2xl shadow-2xl overflow-hidden border border-gray-200/50 dark:border-gray-700/50"
          >
            <!-- Card Header -->
            <div
              class="px-8 py-6 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-900 border-b border-blue-100 dark:border-gray-700"
            >
              <div class="flex items-center">
                <div
                  class="p-3 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-lg"
                >
                  <svg
                    class="w-8 h-8 text-white"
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
                <div class="mr-4">
                  <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                    معلومات الشعبة
                  </h3>
                  <p class="text-gray-600 dark:text-gray-300 text-sm">
                    املأ البيانات التالية لإضافة شعبة جديدة
                  </p>
                </div>
              </div>
            </div>

            <!-- Form -->
            <div class="p-2">
              <form dir="rtl" @submit.prevent="submit" class="space-y-8">
                <div
                  class="mb-6 pb-4 border-b border-gray-200 dark:border-gray-700"
                >
                  <h4
                    class="text-lg font-semibold text-gray-800 dark:text-white flex items-center"
                  >
                    <span
                      class="w-3 h-3 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full ml-2"
                    ></span>
                    بيانات الشعبة
                  </h4>
                  <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
                    أدخل اسم الشعبة واختر الصف ورائد الشعبة.
                  </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <!-- اسم الشعبة -->
                  <div class="group">
                    <InputLabel
                      for="name"
                      value="اسم الشعبة"
                      class="mb-2 text-gray-700 dark:text-gray-300 font-medium"
                    />
                    <input
                      id="name"
                      type="text"
                      v-model="form.name"
                      class="mt-1 block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-blue-500 dark:focus:border-blue-400 focus:ring-2 focus:ring-blue-200 dark:focus:ring-blue-900 rounded-xl transition-all duration-300"
                      required
                      autofocus
                    />
                    <InputError
                      class="mt-2 text-red-500 font-medium"
                      :message="form.errors.name"
                    />
                  </div>

                  <!-- الصف التعليمي -->
                  <div class="group">
                    <InputLabel
                      for="grade_id"
                      value="الصف التعليمي"
                      class="mb-2 text-gray-700 dark:text-gray-300 font-medium"
                    />
                    <select
                      id="grade_id"
                      v-model="form.grade_id"
                      class="mt-1 block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-amber-500 dark:focus:border-amber-400 focus:ring-2 focus:ring-amber-200 dark:focus:ring-amber-900 rounded-xl bg-white dark:bg-gray-800 transition-all duration-300"
                      required
                    >
                      <option value="">اختر الصف</option>
                      <option
                        v-for="grade in props.grades"
                        :key="grade.id"
                        :value="grade.id"
                      >
                        {{ grade.name }}
                      </option>
                    </select>
                    <InputError
                      class="mt-2 text-red-500 font-medium"
                      :message="form.errors.grade_id"
                    />
                  </div>

                  <!-- رائد الشعبة (supervisor_id) -->
                  <div class="group">
                    <InputLabel
                      for="supervisor_id"
                      value="رائد الشعبة"
                      class="mb-2 text-gray-700 dark:text-gray-300 font-medium"
                    />
                    <select
                      id="supervisor_id"
                      v-model="form.supervisor_id"
                      class="mt-1 block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-amber-500 dark:focus:border-amber-400 focus:ring-2 focus:ring-amber-200 dark:focus:ring-amber-900 rounded-xl bg-white dark:bg-gray-800 transition-all duration-300"
                      required
                    >
                      <option value="">اختر رائد الشعبة</option>
                      <option
                        v-for="teacher in props.teachers"
                        :key="teacher.id"
                        :value="teacher.id"
                      >
                        {{ teacher.user.name }}
                      </option>
                    </select>
                    <InputError
                      class="mt-2 text-red-500 font-medium"
                      :message="form.errors.supervisor_id"
                    />
                  </div>
                </div>

                <!-- أزرار الإرسال -->
                <div
                  class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700"
                >
                  <div
                    class="flex items-center justify-end space-x-4 rtl:space-x-reverse"
                  >
                    <Link
                      :href="route('sections.index')"
                      class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl font-semibold text-gray-700 dark:text-gray-300 hover:shadow-lg hover:scale-105 transition-all duration-300"
                    >
                      إلغاء
                    </Link>

                    <PrimaryButton
                      :class="[
                        { 'opacity-25': form.processing },
                        'px-8 py-3 text-lg rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 border-none',
                      ]"
                      :disabled="form.processing"
                    >
                      <span v-if="form.processing" class="flex items-center">
                        جاري الحفظ...
                      </span>
                      <span v-else class="flex items-center">
                        حفظ الشعبة
                      </span>
                    </PrimaryButton>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- صندوق نصائح (اختياري) -->
          <div
            class="mt-6 p-6 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-900 rounded-2xl border border-blue-100 dark:border-gray-700 shadow-lg"
          >
            <div class="flex items-start">
              <div class="p-2 bg-blue-100 dark:bg-blue-900 rounded-lg ml-4">
                <svg
                  class="w-6 h-6 text-blue-600 dark:text-blue-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                  />
                </svg>
              </div>
              <div>
                <h4 class="font-semibold text-gray-800 dark:text-white">
                  نصائح مهمة
                </h4>
                <ul
                  class="mt-2 text-gray-600 dark:text-gray-300 text-sm space-y-1"
                >
                  <li class="flex items-center">
                    <span class="w-2 h-2 bg-blue-500 rounded-full ml-2"></span>
                    تأكد من عدم تكرار اسم الشعبة لنفس الصف في نفس المدرسة.
                  </li>
                  <li class="flex items-center">
                    <span class="w-2 h-2 bg-green-500 rounded-full ml-2"></span>
                    اختر رائد شعبة من معلمي نفس المدرسة.
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>

<style scoped>
.shadow-2xl {
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.bg-gradient-to-br {
  background-size: 200% 200%;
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
</style>
