<template>

  <Head title="الرسوم الدراسية" />
  <DashboardLayouts>
    <Banner></Banner>
    <div dir="rtl">
      
    <!-- Header Section -->
    <div class="mb-8">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-3">
            <div class="p-2 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            الرسوم الدراسية
          </h1>
          <p class="text-gray-600 dark:text-gray-400 mt-2">
            إدارة وعرض جميع الرسوم الدراسية في النظام
          </p>
        </div>
        <div class="flex items-center gap-3">
          <el-button type="primary" @click="$inertia.visit(route('fees.create'))"
            class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 shadow-lg hover:shadow-xl">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            إضافة رسوم جديدة
          </el-button>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div
          class="bg-gradient-to-r from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-900/10 rounded-xl p-5 border border-blue-100 dark:border-blue-900/30">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 dark:text-gray-400">إجمالي الرسوم</p>
            </div>
            <div class="p-3 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
              <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </div>

        <div
          class="bg-gradient-to-r from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-900/10 rounded-xl p-5 border border-green-100 dark:border-green-900/30">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 dark:text-gray-400">إجمالي المبلغ</p>
              <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ totalAmount }} ر.س</p>
            </div>
            <div class="p-3 bg-green-100 dark:bg-green-900/30 rounded-lg">
              <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </div>

        <div
          class="bg-gradient-to-r from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-900/10 rounded-xl p-5 border border-purple-100 dark:border-purple-900/30">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 dark:text-gray-400">متوسط الرسوم</p>
              <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ averageAmount }} ر.س</p>
            </div>
            <div class="p-3 bg-purple-100 dark:bg-purple-900/30 rounded-lg">
              <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
              </svg>
            </div>
          </div>
        </div>

        <div
          class="bg-gradient-to-r from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-900/10 rounded-xl p-5 border border-amber-100 dark:border-amber-900/30">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 dark:text-gray-400">السنوات</p>
              <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ uniqueYears.length }}</p>
            </div>
            <div class="p-3 bg-amber-100 dark:bg-amber-900/30 rounded-lg">
              <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div
      class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
      <!-- Table Header with Filters -->
      <div
        class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
          <!-- Search and Filters -->
          <div class="flex flex-col sm:flex-row gap-4 flex-1">
            <!-- Search Input -->
            <div class="relative flex-1 max-w-md">
              <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </div>
              <el-input v-model="searchQuery" placeholder="ابحث عن رسوم..." class="w-full" :prefix-icon="Search"
                clearable />
            </div>

            <!-- Year Filter -->
            <el-select v-model="filterYear" placeholder="السنة الدراسية" class="w-full sm:w-48" clearable>
              <el-option value="">جميع السنوات</el-option>
              <el-option v-for="year in uniqueYears" :key="year" :label="year" :value="year" />
            </el-select>

            <!-- Grade Filter -->
            <el-select v-model="filterGrade" placeholder="الصف الدراسي" class="w-full sm:w-48" clearable>
              <el-option value="">جميع الصفوف</el-option>
              <el-option v-for="grade in uniqueGrades" :key="grade.id" :label="grade.name" :value="grade.id" />
            </el-select>
          </div>

          <!-- Table Actions -->
          <div class="flex items-center gap-3">
            <div class="text-sm text-gray-600 dark:text-gray-400">
              عرض {{ filteredFees.length }} من {{ fees.length }}
            </div>
            <el-button @click="refreshData" :icon="Refresh" circle class="shadow-sm" />
            <el-button @click="exportToExcel" :icon="DocumentArrowDown" circle class="shadow-sm"
              title="تصدير إلى Excel" />
          </div>
        </div>
      </div>

      <!-- Fees Table -->
      <div class="overflow-x-auto" dir="rtl">
        <el-table :data="paginatedFees" :row-class-name="tableRowClassName" style="width: 100%" stripe
          v-loading="loading">
          <!-- Index Column -->
          <el-table-column type="index" label="#" width="60" align="center" />

          <!-- Title Column -->
          <el-table-column prop="title" label="اسم الرسوم" width="180" sortable>
            <template #default="scope">
              <div class="flex items-center gap-3">
                <div class="flex-shrink-0">
                  <div
                    class="w-10 h-10 rounded-lg flex items-center justify-center bg-gradient-to-r from-blue-500 to-blue-600">
                    <span class="text-white font-bold text-sm">
                      {{ getFeeInitial(scope.row.title) }}
                    </span>
                  </div>
                </div>
                <div>
                  <div class="font-medium text-gray-900 dark:text-white">
                    {{ scope.row.title }}
                  </div>
                  <div v-if="scope.row.description" class="text-xs text-gray-500 dark:text-gray-400 truncate max-w-xs">
                    {{ scope.row.description }}
                  </div>
                </div>
              </div>
            </template>
          </el-table-column>

          <!-- Amount Column -->
          <el-table-column prop="amount" label="المبلغ" width="120" sortable align="center">
            <template #default="scope">
              <div
                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-gradient-to-r from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-900/10">
                <span class="font-bold text-green-700 dark:text-green-400">
                  {{ formatCurrency(scope.row.amount) }}
                </span>
              </div>
            </template>
          </el-table-column>

          <!-- Stage Column -->
          <el-table-column label="المرحلة الدراسية" width="150">
            <template #default="scope">
              <div class="text-center">
                <span
                  class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300">
                  {{ scope.row.stage?.name || 'غير محدد' }}
                </span>
              </div>
            </template>
          </el-table-column>

          <!-- Grade Column -->
          <el-table-column label="الصف الدراسي" width="150">
            <template #default="scope">
              <div class="text-center">
                <span
                  class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300">
                  {{ scope.row.grade?.name || 'غير محدد' }}
                </span>
              </div>
            </template>
          </el-table-column>

          <!-- Year Column -->
          <el-table-column prop="year" label="السنة الدراسية" width="140" sortable align="center">
            <template #default="scope">
              <div
                class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gradient-to-r from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-900/10">
                <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor"
                  viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="font-medium text-amber-700 dark:text-amber-400">
                  {{ scope.row.year }}
                </span>
              </div>
            </template>
          </el-table-column>

          <!-- Description Column -->
          <el-table-column prop="description" label="ملاحظات" width="200">
            <template #default="scope">
              <div class="truncate max-w-xs" :title="scope.row.description">
                {{ scope.row.description || 'لا توجد ملاحظات' }}
              </div>
            </template>
          </el-table-column>

          <!-- Actions Column -->
          <el-table-column label="العمليات" width="180" align="center" fixed="right">
            <template #default="scope">
              <div class="flex items-center justify-center gap-2">
                <!-- View Button -->
                <el-tooltip content="عرض التفاصيل" placement="top">
                  <el-link :href="route('fees.show', scope.row.id)" type="primary"> <el-icon :size="20">
                      <View />
                    </el-icon></el-link>

                  
                </el-tooltip>

                <!-- Edit Button -->
                <el-tooltip content="تعديل" placement="top">
                  <el-link :href="route('fees.edit', scope.row.id)" type="primary"> <el-icon :size="20">
                      <Edit />
                    </el-icon></el-link>

                </el-tooltip>

                <!-- Delete Button -->
                <el-tooltip content="حذف" placement="top">
                  <el-link :href="route('fees.destroy', scope.row.id)" type="danger"> <el-icon :size="20">
                      <Delete />
                    </el-icon></el-link>
                  <!-- <el-button type="danger" :icon="Delete" circle /> -->
                  <!-- <el-button @click="deleteFee(scope.row)" type="danger" :icon="Delete" circle size="small"
                    class="shadow-sm" /> -->
                </el-tooltip>
              </div>
            </template>
          </el-table-column>
        </el-table>
      </div>

      <!-- Empty State -->
      <div v-if="filteredFees.length === 0" class="text-center py-12">
        <div
          class="inline-block p-4 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-2xl">
          <div class="w-16 h-16 mx-auto mb-4 text-gray-400">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">لا توجد رسوم</h3>
          <p class="text-gray-600 dark:text-gray-400 mb-4">لم يتم إضافة أي رسوم بعد</p>
          <el-button type="primary" @click="$inertia.visit(route('fees.create'))"
            class="flex items-center gap-2 mx-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            إضافة أول رسوم
          </el-button>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="filteredFees.length > 0" class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div class="text-sm text-gray-700 dark:text-gray-400">
            عرض
            <el-select v-model="itemsPerPage" class="w-20 mx-2">
              <el-option value="5" label="5" />
              <el-option value="10" label="10" />
              <el-option value="20" label="20" />
              <el-option value="50" label="50" />
            </el-select>
            سجل في الصفحة
          </div>

          <el-pagination v-model:current-page="currentPage" v-model:page-size="itemsPerPage"
            :total="filteredFees.length" :page-sizes="[5, 10, 20, 50]" layout="prev, pager, next, jumper" background
            class="justify-center" />
        </div>
      </div>
    </div>

    <!-- Fee Details Modal -->
    <el-dialog v-model="showFeeDetails" :title="selectedFee ? selectedFee.title : ''" width="600px" center>
      <div v-if="selectedFee" class="space-y-6">
        <!-- Fee Header -->
        <div
          class="flex items-center gap-4 p-4 bg-gradient-to-r from-blue-50 to-purple-50 dark:from-gray-900 dark:to-gray-800 rounded-xl">
          <div
            class="w-16 h-16 rounded-xl flex items-center justify-center bg-gradient-to-r from-blue-500 to-purple-600">
            <span class="text-white text-2xl font-bold">
              {{ getFeeInitial(selectedFee.title) }}
            </span>
          </div>
          <div>
            <h4 class="text-xl font-bold text-gray-900 dark:text-white">{{ selectedFee.title }}</h4>
            <p class="text-gray-600 dark:text-gray-400">{{ selectedFee.description || 'لا يوجد وصف' }}</p>
          </div>
        </div>

        <!-- Details Grid -->
        <div dir="rtl" class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Academic Info -->
          <div class="space-y-4">
            <h5 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">المعلومات الأكاديمية</h5>
            <div class="space-y-3">
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600 dark:text-gray-400">المبلغ:</span>
                <span class="font-bold text-lg text-green-600 dark:text-green-400">
                  {{ formatCurrency(selectedFee.amount) }}
                </span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600 dark:text-gray-400">المرحلة الدراسية:</span>
                <span class="font-medium text-gray-900 dark:text-white">{{ selectedFee.stage?.name || 'غير محدد'
                }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600 dark:text-gray-400">الصف الدراسي:</span>
                <span class="font-medium text-gray-900 dark:text-white">{{ selectedFee.grade?.name || 'غير محدد'
                }}</span>
              </div>
            </div>
          </div>

          <!-- Year & Dates -->
          <div class="space-y-4">
            <h5 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">التواريخ</h5>
            <div class="space-y-3">
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600 dark:text-gray-400">السنة الدراسية:</span>
                <span class="font-medium text-gray-900 dark:text-white">{{ selectedFee.year }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600 dark:text-gray-400">تاريخ الإنشاء:</span>
                <p class="text-sm text-gray-900 dark:text-white">
                  {{ formatDate(selectedFee.created_at) }}
                </p>
              </div>
              <div v-if="selectedFee.updated_at" class="flex items-center justify-between">
                <span class="text-sm text-gray-600 dark:text-gray-400">تاريخ التحديث:</span>
                <p class="text-sm text-gray-900 dark:text-white">
                  {{ formatDate(selectedFee.updated_at) }}
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Description -->
        <div v-if="selectedFee.description" class="space-y-2">
          <h5 class="text-sm font-medium text-gray-500 dark:text-gray-400">الملاحظات</h5>
          <div class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl">
            <p class="text-gray-700 dark:text-gray-300">{{ selectedFee.description }}</p>
          </div>
        </div>
      </div>

      <template #footer>
        <div class="flex justify-end gap-3">
          <el-button @click="editFee(selectedFee)" type="warning">
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            تعديل الرسوم
          </el-button>
          <el-button @click="showFeeDetails = false">إغلاق</el-button>
        </div>
      </template>
    </el-dialog>

    <!-- Delete Confirmation Dialog -->
    <el-dialog v-model="showDeleteConfirm" title="تأكيد الحذف" width="400px" center>
      <div class="text-center py-4">
        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900/30 mb-4">
          <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.302 16.5c-.77.833.192 2.5 1.732 2.5z" />
          </svg>
        </div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">هل أنت متأكد؟</h3>
        <p class="text-gray-600 dark:text-gray-400 mb-4">
          سيتم حذف الرسوم "<span class="font-semibold">{{ feeToDelete?.title }}</span>" بشكل نهائي.
        </p>
      </div>
      <template #footer>
        <div class="flex justify-center gap-3">
          <el-button @click="confirmDelete" type="danger">
            نعم، احذف
          </el-button>
          <el-button @click="showDeleteConfirm = false">إلغاء</el-button>
        </div>
      </template>
    </el-dialog>

    </div>
  </DashboardLayouts>
</template>

<script lan="ts" setup>
import { ref, computed, onMounted } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import Banner from '@/Components/Banner.vue';
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import {
  Check,
  Delete,
  Edit,
  Message,
  Search,
  Star,
} from '@element-plus/icons-vue'

const props = defineProps({
  fees: {
    type: Array,
    default: () => []
  }
})

// State
const searchQuery = ref('')
const filterYear = ref('')
const filterGrade = ref('')
const currentPage = ref(1)
const itemsPerPage = ref(5)
const loading = ref(false)
const showFeeDetails = ref(false)
const showDeleteConfirm = ref(false)
const selectedFee = ref(null)
const feeToDelete = ref(null)

// Computed Properties
const uniqueYears = computed(() => {
  const years = props.fees.map(f => f.year).filter(Boolean)
  return [...new Set(years)].sort().reverse()
})

const uniqueGrades = computed(() => {
  const grades = props.fees.map(f => f.grade).filter(Boolean)
  return [...new Map(grades.map(g => [g.id, g])).values()].sort((a, b) => a.name.localeCompare(b.name))
})

const filteredFees = computed(() => {
  let filtered = [...props.fees]

  // Apply search filter
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    filtered = filtered.filter(fee =>
      fee.title.toLowerCase().includes(query) ||
      fee.description?.toLowerCase().includes(query) ||
      fee.stage?.name.toLowerCase().includes(query) ||
      fee.grade?.name.toLowerCase().includes(query)
    )
  }

  // Apply year filter
  if (filterYear.value) {
    filtered = filtered.filter(fee => fee.year == filterYear.value)
  }

  // Apply grade filter
  if (filterGrade.value) {
    filtered = filtered.filter(fee => fee.grade?.id == filterGrade.value)
  }

  return filtered
})

const paginatedFees = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + itemsPerPage.value
  return filteredFees.value.slice(start, end)
})

const totalAmount = computed(() => {
  return props.fees.reduce((sum, fee) => sum + (parseFloat(fee.amount) || 0), 0)
})

const averageAmount = computed(() => {
  if (props.fees.length === 0) return 0
  return Math.round(totalAmount.value / props.fees.length)
})

// Methods
const getFeeInitial = (title) => {
  if (!title) return 'ر'
  return title.charAt(0).toUpperCase()
}

const formatCurrency = (amount) => {
  const num = parseFloat(amount) || 0
  return new Intl.NumberFormat('ar-SA', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(num) + ' ر.س'
}

const formatDate = (dateString) => {
  if (!dateString) return 'غير محدد'
  const date = new Date(dateString)
  return date.toLocaleDateString('ar-SA', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const tableRowClassName = ({ rowIndex }) => {
  return rowIndex % 2 === 0 ? 'even-row' : 'odd-row'
}

const viewFee = (fee) => {
  selectedFee.value = fee
  showFeeDetails.value = true
}

const editFee = (fee) => {
  window.location.href = route('fees.edit', fee.id)
}

const deleteFee = (fee) => {
  feeToDelete.value = fee
  showDeleteConfirm.value = true
}

const confirmDelete = () => {
  if (feeToDelete.value) {
    useForm({}).delete(route('fees.destroy', feeToDelete.value.id), {
      preserveScroll: true,
      onSuccess: () => {
        showDeleteConfirm.value = false
        feeToDelete.value = null
        // Show success notification
        ElNotification.success({
          title: 'تم الحذف',
          message: 'تم حذف الرسوم بنجاح',
          position: 'bottom-left'
        })
      },
      onError: (errors) => {
        ElNotification.error({
          title: 'خطأ',
          message: 'حدث خطأ أثناء حذف الرسوم',
          position: 'bottom-left'
        })
      }
    })
  }
}

const refreshData = () => {
  loading.value = true
  setTimeout(() => {
    window.location.reload()
  }, 500)
}

const exportToExcel = () => {
  // Implementation for Excel export
  ElNotification.info({
    title: 'تصدير البيانات',
    message: 'جاري تجهيز ملف Excel...',
    position: 'bottom-left'
  })
}

// Lifecycle
onMounted(() => {
  // Any initialization code
})
</script>

<style scoped>
/* Custom table row styles */
:deep(.el-table .even-row) {
  background-color: #f9fafb;
}

:deep(.el-table .odd-row) {
  background-color: #ffffff;
}

:deep(.el-table__row:hover) {
  background-color: #f3f4f6 !important;
}

.dark :deep(.el-table .even-row) {
  background-color: #1f2937;
}

.dark :deep(.el-table .odd-row) {
  background-color: #111827;
}

.dark :deep(.el-table__row:hover) {
  background-color: #374151 !important;
}

/* Custom dialog styles */
:deep(.el-dialog) {
  border-radius: 1rem;
}

:deep(.el-dialog__header) {
  padding-bottom: 1rem;
  border-bottom: 1px solid #e5e7eb;
}

.dark :deep(.el-dialog__header) {
  border-bottom-color: #374151;
}

/* Custom button styles */
:deep(.el-button) {
  border-radius: 0.75rem;
  font-weight: 500;
}

/* Custom select styles */
:deep(.el-select) {
  width: 100%;
}

/* Smooth transitions */
* {
  transition: all 0.2s ease-in-out;
}

/* Custom scrollbar */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #555;
}
</style>