<template>
  <DashboardLayouts>
     <main class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-6 px-4 sm:px-6 lg:px-8 rtl" dir="rtl">
    <!-- Main Card Container -->
    <div class="max-w-7xl mx-auto">
      <!-- Header Section -->
      <header class="mb-8">
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 transition-all duration-300 hover:shadow-lg">
          <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 flex items-center gap-2">
              <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
              تسجيل حضور المعلمين
            </h1>
            <p class="text-gray-500 mt-1 text-sm">إدارة حضور وانصراف المعلمين اليومية</p>
          </div>
          
          <!-- Date Display -->
          <div class="flex items-center gap-4">
            <div class="bg-emerald-50 rounded-xl px-4 py-2 text-center border border-emerald-100">
              <p class="text-xs text-emerald-600 font-medium">التاريخ</p>
              <p class="text-lg font-bold text-gray-700">{{ formattedCurrentDate }}</p>
            </div>
          </div>
        </div>
      </header>

      <!-- Filter and Actions Section -->
      <section class="mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex flex-col sm:flex-row gap-4 items-center justify-between transition-all">
          <!-- Search Input -->
          <div class="w-full sm:w-72">
            <el-input
              v-model="searchQuery"
              placeholder="بحث بالاسم..."
              :prefix-icon="Search"
              clearable
              size="large"
              class="search-input"
            />
          </div>
          
          <!-- Summary Stats -->
          <div class="flex gap-3 text-sm">
            <div class="bg-green-50 px-3 py-1.5 rounded-lg">
              <span class="text-green-700 font-semibold">{{ attendanceSummary.present }}</span>
              <span class="text-gray-600 mr-1">حاضر</span>
            </div>
            <div class="bg-red-50 px-3 py-1.5 rounded-lg">
              <span class="text-red-700 font-semibold">{{ attendanceSummary.absent }}</span>
              <span class="text-gray-600 mr-1">غائب</span>
            </div>
            <div class="bg-yellow-50 px-3 py-1.5 rounded-lg">
              <span class="text-yellow-700 font-semibold">{{ attendanceSummary.late }}</span>
              <span class="text-gray-600 mr-1">متأخر</span>
            </div>
          </div>
        </div>
      </section>

      <!-- Teacher Table Section -->
      <section class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-lg">
        <el-table
          :data="filteredTeachers"
          stripe
          style="width: 100%"
          :default-sort="{ prop: 'name', order: 'ascending' }"
          class="teacher-table"
        >
          <!-- Serial Number Column -->
          <el-table-column type="index" label="#" width="60" align="center" :index="indexMethod" />
          
          <!-- Teacher Name Column -->
          <el-table-column prop="name" label="اسم المعلم" min-width="200" sortable>
            <template #default="scope">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold text-sm">
                  {{ scope.row.name.charAt(0) }}
                </div>
                <span class="font-medium text-gray-800">{{ scope.row.name }}</span>
              </div>
            </template>
          </el-table-column>
          
          <!-- School ID Column -->
          <el-table-column prop="school_id" label="رقم المدرسة" width="140" align="center">
            <template #default="scope">
              <el-tag size="small" type="info" effect="plain">{{ scope.row.school_id }}</el-tag>
            </template>
          </el-table-column>
          
          <!-- Attendance Status Column -->
          <el-table-column label="الحضور" width="280" align="center">
            <template #default="scope">
              <el-radio-group v-model="attendanceStatus[scope.row.id]" size="default" class="attendance-radio-group">
                <el-radio-button value="present">
                  <el-tag :type="attendanceStatus[scope.row.id] === 'present' ? 'success' : 'info'" effect="plain" size="small">
                    حاضر
                  </el-tag>
                </el-radio-button>
                <el-radio-button value="absent">
                  <el-tag :type="attendanceStatus[scope.row.id] === 'absent' ? 'danger' : 'info'" effect="plain" size="small">
                    غائب
                  </el-tag>
                </el-radio-button>
                <el-radio-button value="late">
                  <el-tag :type="attendanceStatus[scope.row.id] === 'late' ? 'warning' : 'info'" effect="plain" size="small">
                    متأخر
                  </el-tag>
                </el-radio-button>
              </el-radio-group>
            </template>
          </el-table-column>
          
          <!-- Status Badge Column (Visual) -->
          <el-table-column label="الحالة" width="120" align="center">
            <template #default="scope">
              <el-tag 
                :type="getStatusType(attendanceStatus[scope.row.id])" 
                effect="dark" 
                size="small"
                class="status-badge"
              >
                {{ getStatusText(attendanceStatus[scope.row.id]) }}
              </el-tag>
            </template>
          </el-table-column>
        </el-table>
        
        <!-- Empty State -->
        <div v-if="filteredTeachers.length === 0" class="text-center py-12">
          <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          <p class="text-gray-500">لا يوجد معلمون مطابقون لمعايير البحث</p>
        </div>
      </section>

      <!-- Footer with Submit Button -->
      <footer class="mt-8 flex justify-end">
        <el-button
          type="primary"
          size="large"
          :loading="submitting"
          @click="submitAttendance"
          class="submit-button !bg-emerald-600 hover:!bg-emerald-700 !border-none !rounded-xl shadow-md hover:shadow-lg transition-all duration-300 px-8 py-3 text-base font-semibold"
        >
          <svg v-if="!submitting" class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
          </svg>
          تأكيد الحضور
        </el-button>
      </footer>
    </div>
  </main>
  </DashboardLayouts>
 
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { ElTable, ElTableColumn, ElInput, ElRadioGroup, ElRadioButton, ElTag, ElButton, ElMessage } from 'element-plus'
import { Search } from '@element-plus/icons-vue'
import { router } from '@inertiajs/vue3'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'

// Props received from Laravel backend via Inertia
const props = defineProps({
  teachers: {
    type: Array,
    required: true,
    // Each teacher object should have: { id, name, school_id }
    default: () => []
  }
})

// Reactive state
const searchQuery = ref('')
const submitting = ref(false)

// Attendance status object - key = teacher id, value = 'present' | 'absent' | 'late'
const attendanceStatus = ref({})

// Initialize attendance status with default 'present' for each teacher
onMounted(() => {
  props.teachers.forEach(teacher => {
    attendanceStatus.value[teacher.id] = 'present'
  })
})

// Computed: formatted current date in Arabic format
const formattedCurrentDate = computed(() => {
  const now = new Date()
  return now.toLocaleDateString('ar-EG', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    weekday: 'long'
  })
})

// Computed: Filter teachers based on search query
const filteredTeachers = computed(() => {
  if (!searchQuery.value.trim()) {
    return props.teachers
  }
  const query = searchQuery.value.trim().toLowerCase()
  return props.teachers.filter(teacher => 
    teacher.name.toLowerCase().includes(query)
  )
})

// Computed: Attendance summary for the filtered list
const attendanceSummary = computed(() => {
  let present = 0, absent = 0, late = 0
  
  filteredTeachers.value.forEach(teacher => {
    const status = attendanceStatus.value[teacher.id]
    if (status === 'present') present++
    else if (status === 'absent') absent++
    else if (status === 'late') late++
  })
  
  return { present, absent, late }
})

// Helper: Get status type for el-tag
const getStatusType = (status) => {
  switch (status) {
    case 'present': return 'success'
    case 'absent': return 'danger'
    case 'late': return 'warning'
    default: return 'info'
  }
}

// Helper: Get status text in Arabic
const getStatusText = (status) => {
  switch (status) {
    case 'present': return 'حاضر'
    case 'absent': return 'غائب'
    case 'late': return 'متأخر'
    default: return 'غير محدد'
  }
}

// Helper: Custom index for serial numbers (1-based)
const indexMethod = (index) => {
  return index + 1
}

// Submit attendance function using Inertia router.post
const submitAttendance = async () => {
  // Prepare attendance data for submission
  const attendanceData = []
  
  // Only submit for teachers currently visible in filtered list
  filteredTeachers.value.forEach(teacher => {
    attendanceData.push({
      teacher_id: teacher.id,
      teacher_name: teacher.name,
      school_id: teacher.school_id,
      status: attendanceStatus.value[teacher.id],
      date: new Date().toISOString().split('T')[0]
    })
  })
  
  submitting.value = true
  
  try {
    // Inertia POST request to named route
    router.post(route('teacher.attendance.store'), {
      attendance: attendanceData,
      date: new Date().toISOString().split('T')[0]
    }, {
      preserveScroll: true,
      onSuccess: () => {
        ElMessage.success('تم تسجيل الحضور بنجاح')
      },
      onError: (errors) => {
        console.error('Submission error:', errors)
        ElMessage.error('حدث خطأ أثناء تسجيل الحضور')
      },
      onFinish: () => {
        submitting.value = false
      }
    })
  } catch (error) {
    console.error('Unexpected error:', error)
    ElMessage.error('حدث خطأ غير متوقع')
    submitting.value = false
  }
}
</script>

<style scoped>
/* RTL Support */
.rtl {
  direction: rtl;
}

/* Custom Element Plus Overrides for RTL */
:deep(.el-table) {
  font-family: 'Tajawal', 'Cairo', system-ui, sans-serif;
}

:deep(.el-table th.el-table__cell) {
  background-color: #f8fafc;
  font-weight: 600;
  color: #1e293b;
}

:deep(.el-table .el-table__row:hover > td) {
  background-color: #f0fdf4 !important;
  transition: background-color 0.2s ease;
}

:deep(.el-radio-group .el-radio-button__inner) {
  border-radius: 0.5rem;
  margin: 0 2px;
  padding: 0.5rem 1rem;
  font-weight: 500;
  transition: all 0.2s ease;
}

:deep(.el-radio-button__original-radio:checked + .el-radio-button__inner) {
  background-color: transparent;
  box-shadow: none;
}

/* Custom search input styling */
:deep(.search-input .el-input__wrapper) {
  border-radius: 0.75rem;
  box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
  transition: all 0.2s ease;
}

:deep(.search-input .el-input__wrapper:hover) {
  box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
}

:deep(.search-input .el-input__wrapper.is-focus) {
  box-shadow: 0 0 0 2px #10b981, 0 1px 2px 0 rgb(0 0 0 / 0.05);
}

/* Status badge styling */
:deep(.status-badge) {
  border-radius: 9999px;
  padding: 0.25rem 0.75rem;
  font-weight: 500;
}

/* Table responsiveness */
@media (max-width: 768px) {
  :deep(.el-table .cell) {
    padding: 8px 6px;
  }
  
  :deep(.el-radio-group .el-radio-button__inner) {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
  }
}

/* Smooth transitions for all interactive elements */
* {
  transition-property: background-color, border-color, color, fill, stroke, opacity, box-shadow, transform;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 150ms;
}

/* Custom scrollbar for better UX */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f5f9;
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