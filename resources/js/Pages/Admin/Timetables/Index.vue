<template>
  <DashboardLayouts>
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex justify-between items-center">
        <div>
          <h1 class="text-3xl font-bold text-gray-800">Timetables Management</h1>
          <p class="text-gray-600 mt-1">Create and manage school timetables</p>
        </div>
        <el-button type="primary" size="large" @click="createTimetable">
          <el-icon><Plus /></el-icon>
          Create New Timetable
        </el-button>
      </div>
      
      <!-- Filters -->
      <el-card class="card">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <el-select v-model="filters.grade_id" placeholder="Filter by Grade" clearable @change="applyFilters">
            <el-option v-for="grade in availableData.grades" :key="grade.id" :label="grade.name" :value="grade.id" />
          </el-select>
          
          <el-select v-model="filters.section_id" placeholder="Filter by Section" clearable @change="applyFilters">
            <el-option v-for="section in availableSections" :key="section.id" :label="section.name" :value="section.id" />
          </el-select>
          
          <el-input v-model="filters.search" placeholder="Search..." @input="applyFilters" clearable>
            <template #prefix>
              <el-icon><Search /></el-icon>
            </template>
          </el-input>
        </div>
      </el-card>
      
      <!-- Section Timetable Viewer -->
      <el-card class="card">
        <template #header>
          <div class="flex items-center justify-between">
            <div>
              <h2 class="text-lg font-semibold">View Timetable by Section</h2>
              <p class="text-gray-600">Select grade and section to display the schedule.</p>
            </div>
          </div>
        </template>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
          <el-select v-model="filters.grade_id" placeholder="Select Grade" clearable @change="applyFilters">
            <el-option v-for="grade in availableData.grades" :key="grade.id" :label="grade.name" :value="grade.id" />
          </el-select>

          <el-select v-model="filters.section_id" placeholder="Select Section" clearable :disabled="!filters.grade_id" @change="applyFilters">
            <el-option v-for="section in availableSections" :key="section.id" :label="section.name" :value="section.id" />
          </el-select>
        </div>

        <div v-if="filters.grade_id && filters.section_id">
          <div v-if="selectedTimetable" class="overflow-x-auto">
            <div class="mb-4">
              <p class="font-semibold">Grade: <span class="font-normal">{{ selectedTimetable.timetable.grade?.name }}</span></p>
              <p class="font-semibold">Section: <span class="font-normal">{{ selectedTimetable.timetable.section?.name }}</span></p>
              <p class="font-semibold">Academic Year: <span class="font-normal">{{ selectedTimetable.timetable.academic_year || 'N/A' }}</span></p>
              <p class="font-semibold">Status: <span class="font-normal">{{ selectedTimetable.timetable.is_active ? 'Active' : 'Inactive' }}</span></p>
            </div>

            <table class="min-w-full border-collapse">
              <thead>
                <tr class="bg-gray-100">
                  <th class="border p-3 text-left">Time / Day</th>
                  <th v-for="day in selectedTimetable.days" :key="day" class="border p-3 text-left">
                    {{ availableData.days[day] }}
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="time in times" :key="time">
                  <td class="border p-3 font-medium bg-gray-50">{{ time }}</td>
                  <td v-for="day in selectedTimetable.days" :key="day" class="border p-3 align-top">
                    <div v-if="slotsFor(day, time).length">
                      <div v-for="slot in slotsFor(day, time)" :key="slot.id" class="mb-2 p-3 rounded-lg bg-blue-50">
                        <p class="font-semibold">{{ slot.subject?.name }}</p>
                        <p class="text-sm">{{ slot.teacher?.name }}</p>
                        <p class="text-xs text-gray-600">{{ slot.start_time }} - {{ slot.end_time }}</p>
                      </div>
                    </div>
                    <div v-else class="text-gray-500">No slot</div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="text-center py-10 text-gray-600">
            <p>No timetable available for the selected grade and section.</p>
          </div>
        </div>
        <div v-else class="text-gray-600">Choose a grade and section to display the timetable.</div>
      </el-card>
      
      <!-- Timetables Table -->
      <el-card class="card">
        <!-- Loading State -->
        <div v-if="!timetables" class="text-center py-8">
          <el-icon class="is-loading" :size="48"><Loading /></el-icon>
          <p class="mt-2">Loading timetables...</p>
        </div>
        
        <!-- Empty State -->
        <div v-else-if="timetables.data && timetables.data.length === 0" class="text-center py-8">
          <el-empty description="No timetables found">
            <el-button type="primary" @click="createTimetable">Create First Timetable</el-button>
          </el-empty>
        </div>
        
        <!-- Table -->
        <div v-else>
          <el-table :data="timetables.data" stripe style="width: 100%">
            <el-table-column prop="id" label="ID" width="80" />
            <el-table-column label="Grade" width="120">
              <template #default="{ row }">
                <el-tag type="success">{{ row.grade?.name || 'N/A' }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column label="Section" width="100">
              <template #default="{ row }">
                <el-tag type="info">Section {{ row.section?.name || 'N/A' }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="academic_year" label="Academic Year" width="150">
              <template #default="{ row }">
                {{ row.academic_year || 'Not set' }}
              </template>
            </el-table-column>
            <el-table-column label="Status" width="120">
              <template #default="{ row }">
                <el-tag :type="row.is_active ? 'success' : 'danger'">
                  {{ row.is_active ? 'Active' : 'Inactive' }}
                </el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="created_at" label="Created At" width="180">
              <template #default="{ row }">
                {{ row.created_at ? new Date(row.created_at).toLocaleDateString() : 'N/A' }}
              </template>
            </el-table-column>
            <el-table-column label="Actions" width="200" fixed="right">
              <template #default="{ row }">
                <el-button-group>
                  <el-button type="primary" size="small" @click="editTimetable(row.id)">
                    <el-icon><Edit /></el-icon>
                    Edit
                  </el-button>
                  <el-button type="danger" size="small" @click="confirmDelete(row)">
                    <el-icon><Delete /></el-icon>
                    Delete
                  </el-button>
                </el-button-group>
              </template>
            </el-table-column>
          </el-table>
          
          <!-- Pagination -->
          <div class="mt-4 flex justify-end">
            <el-pagination
              v-if="timetables"
              v-model:current-page="currentPage"
              v-model:page-size="pageSize"
              :total="timetables.total || 0"
              :page-sizes="[10, 20, 50, 100]"
              layout="total, sizes, prev, pager, next, jumper"
              @size-change="handleSizeChange"
              @current-change="handleCurrentChange"
            />
          </div>
        </div>
      </el-card>
    </div>
  </DashboardLayouts>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import { ElMessage, ElMessageBox } from 'element-plus'
import { Plus, Search, Edit, Delete, Loading } from '@element-plus/icons-vue'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
const props = defineProps({
  timetables: {
    type: Object,
    default: () => ({
      data: [],
      current_page: 1,
      per_page: 10,
      total: 0,
      last_page: 1
    })
  },
  filters: {
    type: Object,
    default: () => ({})
  },
  availableData: {
    type: Object,
    default: () => ({
      grades: [],
      subjects: [],
      teachers: []
    })
  },
  selectedTimetable: {
    type: Object,
    default: null
  }
})

const currentPage = ref(props.timetables?.current_page || 1)
const pageSize = ref(props.timetables?.per_page || 10)
const filters = ref({
  grade_id: props.filters?.grade_id || null,
  section_id: props.filters?.section_id || null,
  search: props.filters?.search || ''
})

const availableSections = computed(() => {
  if (!filters.value.grade_id || !props.availableData?.grades) return []
  const grade = props.availableData.grades.find(g => g.id === filters.value.grade_id)
  return grade?.sections || []
})

const selectedTimetable = computed(() => props.selectedTimetable)

const times = computed(() => {
  if (!selectedTimetable.value) return []
  const allSlots = Object.values(selectedTimetable.value.slots).flat()
  const uniqueTimes = new Set()
  allSlots.forEach(slot => uniqueTimes.add(`${slot.start_time} - ${slot.end_time}`))
  return Array.from(uniqueTimes).sort()
})

const slotsFor = (day, time) => {
  if (!selectedTimetable.value) return []
  const [start, end] = time.split(' - ')
  return selectedTimetable.value.slots[day]?.filter(slot => slot.start_time === start && slot.end_time === end) || []
}

const applyFilters = () => {
  router.get('/admin/timetables', filters.value, {
    preserveState: true,
    preserveScroll: true,
    onSuccess: (page) => {
      if (page.props.timetables) {
        currentPage.value = page.props.timetables.current_page
      }
    }
  })
}

const handleSizeChange = (val) => {
  router.get('/admin/timetables', { ...filters.value, per_page: val }, {
    preserveState: true
  })
}

const handleCurrentChange = (val) => {
  router.get('/admin/timetables', { ...filters.value, page: val }, {
    preserveState: true
  })
}

const createTimetable = () => {
  router.get('/admin/timetables/create')
}

const editTimetable = (id) => {
  router.get(`/admin/timetables/${id}/edit`)
}

const confirmDelete = (row) => {
  ElMessageBox.confirm(
    `Delete timetable for ${row.grade?.name || 'Grade'} - Section ${row.section?.name || 'Section'}?`,
    'Warning',
    {
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      type: 'warning',
    }
  ).then(() => {
    router.delete(`/admin/timetables/${row.id}`, {
      onSuccess: () => {
        ElMessage.success('Timetable deleted successfully')
        // Refresh the list
        applyFilters()
      },
      onError: (errors) => {
        ElMessage.error('Failed to delete timetable')
      }
    })
  }).catch(() => {})
}

// Watch for prop changes
watch(() => props.timetables, (newVal) => {
  if (newVal) {
    currentPage.value = newVal.current_page || 1
    pageSize.value = newVal.per_page || 10
  }
}, { immediate: true })
</script>