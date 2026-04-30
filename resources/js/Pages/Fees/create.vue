<template>
  <DashboardLayouts title="إضافة رسوم دراسية جديدة">
    <Head title="إضافة رسوم دراسية جديدة" />

     <div v-if="error">
      <div class="text-red-600">{{ error }}</div>

      <!-- <div class="text-red-600">{{ form.errors.title }}</div>
      <div class="text-red-600">{{ form.errors.amount }}</div>
      <div class="text-red-600">{{ form.errors.stage_id }}</div>
      <div class="text-red-600">{{ form.errors.grade_id }}</div>
      <div class="text-red-600">{{ form.errors.year }}</div> -->


    </div>
    
    <!-- Header Section -->
    <div class="mb-8">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            إضافة رسوم دراسية جديدة
          </h1>
          <p class="text-gray-600 dark:text-gray-400 mt-1">املأ النموذج أدناه لإضافة رسوم دراسية جديدة</p>
        </div>
        <button 
          @click="$inertia.visit(route('fees.index'))"
          class="flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700 transition-colors"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
          </svg>
          رجوع للقائمة
        </button>
      </div>
    </div>

    <!-- Main Form Card -->
    <div class="max-w-3xl mx-auto">
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <!-- Form Header -->
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-900 dark:to-gray-800">
          <div class="flex items-center gap-3">
            <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
              <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <div>
              <h2 class="text-lg font-bold text-gray-800 dark:text-white">معلومات الرسوم</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400">أدخل تفاصيل الرسوم الدراسية الجديدة</p>
            </div>
          </div>
        </div>

        <!-- Form Content -->
        <div class="p-6">
          <form @submit.prevent="submitForm" class="space-y-6">
            <!-- Title -->
            <div>
              <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                عنوان الرسوم *
                <span class="text-red-500 ml-1">*</span>
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                  <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                  </svg>
                </div>
                <input
                  v-model="form.title"
                  type="text"
                  class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full pr-10 p-2.5"
                  placeholder="أدخل عنوان الرسوم الدراسية"
                  required
                >
              </div>
              <p v-if="form.errors.title" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.title }}
              </p>
            </div>

            <!-- Stage and Grade Row -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <!-- Stage Selection -->
              <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                  المرحلة الدراسية *
                  <span class="text-red-500 ml-1">*</span>
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                  </div>
                  <select
                    v-model="form.stage_id"
                    @change="onStageChange"
                    class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full pr-10 p-2.5 appearance-none cursor-pointer"
                    required
                  >
                    <option value="" disabled selected>اختر المرحلة الدراسية</option>
                    <option 
                      v-for="stage in stages" 
                      :key="stage.id" 
                      :value="stage.id"
                    >
                      {{ stage.name }}
                    </option>
                  </select>
                </div>
              </div>

              <!-- Grade Selection -->
              <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                  الصف الدراسي *
                  <span class="text-red-500 ml-1">*</span>
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    </svg>
                  </div>
                  <select
                    v-model="form.grade_id"
                    :disabled="!form.stage_id"
                    class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full pr-10 p-2.5 appearance-none cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                    required
                  >
                    <option value="" disabled selected>
                      {{ form.stage_id ? 'اختر الصف الدراسي' : 'اختر المرحلة أولاً' }}
                    </option>
                    <option 
                      v-for="grade in dynamicGrades" 
                      :key="grade.id" 
                      :value="grade.id"
                    >
                      {{ grade.name }}
                    </option>
                  </select>
                  <div v-if="loadingGrades" class="absolute left-3 top-1/2 transform -translate-y-1/2">
                    <div class="w-4 h-4 border-2 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Amount and Year Row -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <!-- Amount -->
              <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                  المبلغ (ريال سعودي) *
                  <span class="text-red-500 ml-1">*</span>
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                    <span class="text-gray-500">ر.س</span>
                  </div>
                  <input
                    v-model="form.amount"
                    type="number"
                    step="0.01"
                    min="0"
                    class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full pr-14 p-2.5"
                    placeholder="0.00"
                    required
                  >
                </div>
                <p v-if="form.errors.amount" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.amount }}
                </p>
              </div>

              <!-- Year -->
              <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                  السنة الدراسية *
                  <span class="text-red-500 ml-1">*</span>
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                  </div>
                  <select
                    v-model="form.year"
                    class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full pr-10 p-2.5 appearance-none cursor-pointer"
                    required
                  >
                    <option value="" disabled selected>اختر السنة الدراسية</option>
                    <option 
                      v-for="year in yearsList" 
                      :key="year" 
                      :value="year"
                    >
                      {{ year }}
                    </option>
                  </select>
                </div>
                <p v-if="form.errors.year" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.year }}
                </p>
              </div>
            </div>

            <!-- Description -->
            <div>
              <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                الملاحظات
                <span class="text-xs text-gray-500 dark:text-gray-400 font-normal">(اختياري)</span>
              </label>
              <div class="relative">
                <textarea
                  v-model="form.description"
                  rows="3"
                  class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 resize-none"
                  placeholder="أدخل أي ملاحظات إضافية حول الرسوم..."
                ></textarea>
                <div class="absolute bottom-2 left-2 text-xs text-gray-500">
                  {{ form.description?.length || 0 }}/500
                </div>
              </div>
              <p v-if="form.errors.description" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.description }}
              </p>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-100 dark:border-gray-700">
              <button
                type="button"
                @click="$inertia.visit(route('fees.index'))"
                class="flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700 transition-colors"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                إلغاء
              </button>
              <button
                type="submit"
                :disabled="form.processing"
                class="flex items-center gap-2 px-6 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <svg v-if="form.processing" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                </svg>
                {{ form.processing ? 'جاري الحفظ...' : 'حفظ الرسوم' }}
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Help Card -->
      <div class="mt-6 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-900 dark:to-gray-800 rounded-xl border border-blue-100 dark:border-blue-900/30 p-5">
        <div class="flex items-center gap-3 mb-3">
          <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <h3 class="font-bold text-gray-800 dark:text-white">نصائح مهمة</h3>
        </div>
        <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
          <li class="flex items-start gap-2">
            <svg class="w-4 h-4 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>استخدم عنواناً واضحاً يصف نوع الرسوم بدقة</span>
          </li>
          <li class="flex items-start gap-2">
            <svg class="w-4 h-4 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>تأكد من اختيار السنة الدراسية الصحيحة</span>
          </li>
          <li class="flex items-start gap-2">
            <svg class="w-4 h-4 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>يمكنك إضافة ملاحظات لتوضيح الغرض من الرسوم</span>
          </li>
        </ul>
      </div>
    </div>

    <!-- Success Notification -->
    <div v-if="showSuccess" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
      <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 max-w-md w-full mx-4 shadow-2xl">
        <div class="text-center">
          <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 dark:bg-green-900/30 mb-6">
            <svg class="h-10 w-10 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">تم بنجاح!</h3>
          <p class="text-gray-600 dark:text-gray-400 mb-6">
            تم إضافة الرسوم الدراسية بنجاح
          </p>
          <div class="flex gap-3">
            <button
              @click="resetForm"
              class="flex-1 px-4 py-3 text-sm font-medium text-gray-700 bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors"
            >
              إضافة رسوم أخرى
            </button>
            <button
              @click="$inertia.visit(route('fees.index'))"
              class="flex-1 px-4 py-3 text-sm font-medium text-white bg-blue-600 rounded-xl hover:bg-blue-700 transition-colors"
            >
              عرض الرسوم
            </button>
          </div>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>



<script setup>
import { ref, computed } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import axios from 'axios'

const props = defineProps({
  stages: {
    type: Array,
    default: () => []
  },
  error:String
})

// Form State
const form = useForm({
  title: '',
  stage_id: '',
  grade_id: '',
  amount: '',
  year: '',
  description: ''
})

// UI State
const showSuccess = ref(false)
const loadingGrades = ref(false)
const dynamicGrades = ref([])

// Generate years list (current year and next 2 years)
const currentYear = new Date().getFullYear()
const yearsList = computed(() => {
  const years = []
  for (let i = 0; i < 3; i++) {
    years.push((currentYear + i).toString())
  }
  return years
})

// Methods
const onStageChange = async (event) => {
  const stage_id = event.target.value
  form.grade_id = ''
  dynamicGrades.value = []

  if (!stage_id) return

  loadingGrades.value = true
  try {
    const { data } = await axios.get(route("students.getgrades", stage_id))
    dynamicGrades.value = data
  } catch (error) {
    console.error("Failed to load grades", error)
  } finally {
    loadingGrades.value = false
  }
}

const submitForm = () => {
  form.post(route('fees.store'), {
    preserveScroll: true,
    onSuccess: () => {
      showSuccess.value = true
    },
    onError: (errors) => {
      console.error('Form errors:', errors)
    }
  })
}

const resetForm = () => {
  form.reset()
  dynamicGrades.value = []
  showSuccess.value = false
}
</script>

<style scoped>
/* Custom select arrow */
select {
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
  background-position: left 0.75rem center;
  background-repeat: no-repeat;
  background-size: 1.5em 1.5em;
  padding-left: 2.5rem;
}

/* Remove default arrow */
select::-ms-expand {
  display: none;
}

/* Smooth transitions */
input, select, textarea {
  transition: all 0.2s ease-in-out;
}

/* Focus styles */
input:focus, select:focus, textarea:focus {
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Spinner animation */
@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

.animate-spin {
  animation: spin 1s linear infinite;
}
</style>