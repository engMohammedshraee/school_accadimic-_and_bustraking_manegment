<template>
  <DashboardLayouts>
    <Banner></Banner>
    <div class="p-6 min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 space-y-6" dir="rtl">

      <!-- HEADER with flex space-between and enhanced design -->
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 shadow-lg flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
          </div>
          <h1 class="text-2xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">
            عرض الدرجات الشهرية
          </h1>
        </div>
        
        <a 
          :href="route('controll.create')" 
          class="group inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:rotate-90 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
          </svg>
          ادخال درجة جديدة
        </a>
      </div>

      <!-- FILTERS CARD with enhanced design -->
      <div class="bg-white/80 backdrop-blur-sm p-6 rounded-2xl shadow-xl border border-white/50">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <!-- Grade -->
          <div class="relative">
            <label class="block text-xs font-semibold text-gray-500 mb-1 pr-1">الصف الدراسي</label>
            <el-select
              v-model="form.grade_id"
              placeholder="اختر الصف"
              @change="onGradeChange"
              clearable
              class="w-full"
              popper-class="custom-select-popper"
            >
              <el-option
                v-for="g in grades.grades"
                :key="g.id"
                :label="g.name"
                :value="g.id"
              />
            </el-select>
          </div>

          <!-- Section -->
          <div class="relative">
            <label class="block text-xs font-semibold text-gray-500 mb-1 pr-1">الشعبة</label>
            <el-select
              v-model="form.section_id"
              placeholder="اختر الشعبة"
              @change="onSectionChange"
              clearable
              class="w-full"
              :disabled="!form.grade_id"
            >
              <el-option
                v-for="s in sections"
                :key="s.id"
                :label="s.name"
                :value="s.id"
              />
            </el-select>
          </div>

          <!-- Subject -->
          <div class="relative">
            <label class="block text-xs font-semibold text-gray-500 mb-1 pr-1">المادة الدراسية</label>
            <el-select
              v-model="form.subject_assignment_id"
              placeholder="اختر المادة"
              clearable
              class="w-full"
              :disabled="!form.section_id"
            >
              <el-option
                v-for="a in subjects"
                :key="a.id"
                :label="a.subject.name"
                :value="a.id"
              />
            </el-select>
          </div>

          <!-- Month -->
          <div class="relative">
            <label class="block text-xs font-semibold text-gray-500 mb-1 pr-1">الشهر</label>
            <el-select
              v-model="form.month_number"
              placeholder="اختر الشهر"
              clearable
              class="w-full"
            >
              <el-option
                v-for="m in 12"
                :key="m"
                :label="'شهر ' + m"
                :value="m"
              />
            </el-select>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-between items-center mt-6 pt-4 border-t border-gray-100">
          <div class="text-sm text-gray-400">
            <span v-if="marks.length > 0" class="flex items-center gap-1">
              <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
              {{ marks.length }} درجة مسجلة
            </span>
          </div>
          <div class="flex gap-3">
            <el-button 
              @click="resetFilters" 
              class="!px-6 !py-2 !rounded-xl !border-gray-300 !text-gray-600 hover:!bg-gray-50 transition-all"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
              إعادة تعيين
            </el-button>
            <el-button 
              type="primary" 
              :loading="loading" 
              @click="fetchMarks"
              class="!px-6 !py-2 !rounded-xl !bg-gradient-to-r !from-blue-500 !to-blue-600 hover:!from-blue-600 hover:!to-blue-700 !border-0 shadow-md hover:shadow-lg transition-all"
            >
              <svg v-if="!loading" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              جلب الدرجات
            </el-button>
          </div>
        </div>
      </div>

      <!-- TABLE CARD with empty state design -->
      <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        <!-- Table Header Decoration -->
        <div class="h-1 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500"></div>
        
        <div class="p-4">
          <!-- Empty State -->
          <div v-if="!loading && marks.length === 0 && hasSearched" class="flex flex-col items-center justify-center py-16 px-4">
            <div class="relative">
              <div class="w-32 h-32 mx-auto mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-32 w-32 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="absolute inset-0 flex items-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M12 12h.01M12 16h.01M12 20h.01" />
                  </svg>
                </div>
              </div>
            </div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">لا توجد درجات</h3>
            <p class="text-gray-400 text-center max-w-sm mb-6">
              لم يتم العثور على أي درجات شهرية مطابقة لمعايير البحث المحددة
            </p>
            <button 
              @click="resetAndFetch"
              class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition-all duration-200 flex items-center gap-2"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
              مسح جميع الفلاتر
            </button>
          </div>

          <!-- Loading State -->
          <div v-else-if="loading" class="flex flex-col items-center justify-center py-16">
            <div class="relative">
              <div class="w-16 h-16 border-4 border-blue-200 border-t-blue-500 rounded-full animate-spin"></div>
            </div>
            <p class="mt-4 text-gray-500">جاري تحميل الدرجات...</p>
          </div>

          <!-- Table -->
          <el-table
            v-else-if="marks.length > 0"
            :data="marks"
            border
            stripe
            style="width: 100%; direction: rtl"
            class="custom-table"
            :row-class-name="tableRowClassName"
          >
            <el-table-column label="الطالب" min-width="150">
              <template #default="{ row }">
                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center text-blue-600 font-semibold text-sm">
                    {{ row.student.user.name.charAt(0) }}
                  </div>
                  <span class="font-medium text-gray-700">{{ row.student.user.name }}</span>
                </div>
              </template>
            </el-table-column>

            <el-table-column label="الصف" min-width="100">
              <template #default="{ row }">
                <span class="px-2 py-1 bg-blue-50 text-blue-700 rounded-lg text-sm font-medium">
                  {{ row.assignment.grade.name }}
                </span>
              </template>
            </el-table-column>

            <el-table-column label="الشعبة" min-width="100">
              <template #default="{ row }">
                <span class="px-2 py-1 bg-purple-50 text-purple-700 rounded-lg text-sm font-medium">
                  {{ row.assignment.section.name }}
                </span>
              </template>
            </el-table-column>

            <el-table-column label="المادة" min-width="120">
              <template #default="{ row }">
                <span class="px-2 py-1 bg-green-50 text-green-700 rounded-lg text-sm font-medium">
                  {{ row.assignment.subject.name }}
                </span>
              </template>
            </el-table-column>

            <el-table-column prop="month_number" label="الشهر" width="80" align="center">
              <template #default="{ row }">
                <span class="font-bold text-gray-700">شهر {{ row.month_number }}</span>
              </template>
            </el-table-column>

            <el-table-column prop="written" label="تحريري" width="90" align="center">
              <template #default="{ row }">
                <span class="font-mono font-semibold text-gray-700">{{ row.written }}</span>
              </template>
            </el-table-column>

            <el-table-column prop="oral" label="شفوي" width="90" align="center">
              <template #default="{ row }">
                <span class="font-mono font-semibold text-gray-700">{{ row.oral }}</span>
              </template>
            </el-table-column>

            <el-table-column prop="homework" label="واجب" width="90" align="center">
              <template #default="{ row }">
                <span class="font-mono font-semibold text-gray-700">{{ row.homework }}</span>
              </template>
            </el-table-column>

            <el-table-column prop="attendance" label="مواظبة" width="90" align="center">
              <template #default="{ row }">
                <span class="font-mono font-semibold text-gray-700">{{ row.attendance }}</span>
              </template>
            </el-table-column>

            <el-table-column label="المجموع" width="100" align="center" fixed="right">
              <template #default="{ row }">
                <div class="flex justify-center">
                  <span
                    class="px-3 py-1.5 rounded-xl text-white font-bold shadow-sm"
                    :class="scoreClass(row.total)"
                  >
                    {{ row.total }}
                  </span>
                </div>
              </template>
            </el-table-column>
          </el-table>
          
          <!-- No filters applied hint -->
          <div v-else-if="!hasSearched" class="flex flex-col items-center justify-center py-12 px-4">
            <div class="w-24 h-24 mb-4 opacity-50">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </div>
            <p class="text-gray-400 text-lg">قم بتحديد معايير البحث واضغط على "جلب الدرجات"</p>
          </div>
        </div>
      </div>

    </div>
  </DashboardLayouts>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import Banner from '@/Components/Banner.vue'

const props = defineProps({
  grades: Object
})

/* STATE */
const sections = ref([])
const subjects = ref([])
const marks = ref([])
const loading = ref(false)
const hasSearched = ref(false)

/* FORM */
const form = ref({
  grade_id: null,
  section_id: null,
  subject_assignment_id: null,
  month_number: null
})

/* =========================
   LOAD SECTIONS (auto)
========================= */
const onGradeChange = async (gradeId) => {
  form.value.section_id = null
  form.value.subject_assignment_id = null

  sections.value = []
  subjects.value = []

  if (!gradeId) return

  try {
    const { data } = await axios.get(route('students.getsections', gradeId))
    sections.value = data
  } catch (error) {
    console.error('Error loading sections:', error)
  }
}

/* =========================
   LOAD SUBJECTS (auto)
========================= */
const onSectionChange = async (sectionId) => {
  form.value.subject_assignment_id = null
  subjects.value = []

  if (!sectionId) return

  try {
    const { data } = await axios.get(route('controll.sectionassiment', sectionId))
    subjects.value = data
  } catch (error) {
    console.error('Error loading subjects:', error)
  }
}

/* =========================
   FETCH MARKS (ONLY BUTTON)
========================= */
const fetchMarks = async () => {
  // Check if any filter is applied
  const hasFilters = form.value.grade_id || form.value.section_id || 
                     form.value.subject_assignment_id || form.value.month_number
  
  if (!hasFilters) {
    // Optional: Show a message that at least one filter is needed
    marks.value = []
    hasSearched.value = true
    return
  }

  try {
    loading.value = true
    hasSearched.value = true

    const { data } = await axios.get(route('controll.showmarks'), {
      params: form.value
    })

    marks.value = data.data || []

  } catch (error) {
    console.error('Error fetching marks:', error)
    marks.value = []
  } finally {
    loading.value = false
  }
}

/* =========================
   RESET FILTERS
========================= */
const resetFilters = () => {
  form.value = {
    grade_id: null,
    section_id: null,
    subject_assignment_id: null,
    month_number: null
  }
  sections.value = []
  subjects.value = []
  marks.value = []
  hasSearched.value = false
}

const resetAndFetch = () => {
  resetFilters()
}

/* =========================
   TABLE ROW STYLING
========================= */
const tableRowClassName = ({ rowIndex }) => {
  if (rowIndex % 2 === 0) return 'even-row'
  return 'odd-row'
}

/* =========================
   COLORS
========================= */
const scoreClass = (total) => {
  if (total >= 80) return 'bg-gradient-to-r from-green-500 to-green-600 shadow-green-200'
  if (total >= 50) return 'bg-gradient-to-r from-yellow-500 to-yellow-600 shadow-yellow-200'
  return 'bg-gradient-to-r from-red-500 to-red-600 shadow-red-200'
}
</script>

<style scoped>
/* Custom Element Plus overrides */
:deep(.el-select) {
  width: 100%;
}

:deep(.el-input__wrapper) {
  border-radius: 0.75rem;
  box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
  transition: all 0.2s ease;
}

:deep(.el-input__wrapper:hover) {
  box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -1px rgb(0 0 0 / 0.06);
}

:deep(.el-input__wrapper.is-focus) {
  box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2), 0 1px 2px 0 rgb(0 0 0 / 0.05);
}

:deep(.el-button) {
  border-radius: 0.75rem;
  font-weight: 500;
  transition: all 0.2s ease;
}

/* Table custom styling */
:deep(.el-table) {
  border-radius: 1rem;
  overflow: hidden;
}

:deep(.el-table__header-wrapper th) {
  background-color: #f8fafc;
  color: #1e293b;
  font-weight: 600;
  font-size: 0.875rem;
}

:deep(.el-table__body-wrapper tr:hover > td) {
  background-color: #f1f5f9 !important;
}

/* Custom scrollbar */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}
</style>

<style>
/* Global popper styles */
.custom-select-popper {
  border-radius: 0.75rem !important;
  box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1) !important;
}

.custom-select-popper .el-select-dropdown__item {
  padding: 0.5rem 1rem;
  transition: all 0.15s ease;
}

.custom-select-popper .el-select-dropdown__item:hover {
  background-color: #eff6ff !important;
}
</style>