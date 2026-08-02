<template>
  <StudentLayout>
    <div class="space-y-6">
      <!-- Welcome Header -->
      <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">My Timetable</h1>
        <p class="text-gray-600">Weekly class schedule</p>
      </div>
      
      <!-- Filters -->
      <el-card class="card">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <el-select v-model="selectedGrade" placeholder="Select Grade" @change="loadTimetable">
            <el-option v-for="grade in availableData.grades" :key="grade.id" :label="grade.name" :value="grade.id" />
          </el-select>
          
          <el-select v-model="selectedSection" placeholder="Select Section" @change="loadTimetable">
            <el-option v-for="section in availableSections" :key="section.id" :label="section.name" :value="section.id" />
          </el-select>
        </div>
      </el-card>
      
      <!-- Timetable Display -->
      <div v-if="timetableData && timetableData.slots">
        <el-card class="card">
          <template #header>
            <div class="flex justify-between items-center">
              <h2 class="text-xl font-semibold">
                {{ timetableData.timetable?.grade?.name }} - Section {{ timetableData.timetable?.section?.name }}
              </h2>
              <el-tag type="success" size="large">
                {{ timetableData.timetable?.academic_year }}
              </el-tag>
            </div>
          </template>
          
          <div class="overflow-x-auto">
            <table class="min-w-full">
              <thead>
                <tr class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white">
                  <th class="p-4 text-left rounded-tl-lg">Time / Day</th>
                  <th v-for="day in timetableData.days" :key="day" class="p-4 text-left">
                    {{ formatDayName(day) }}
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="timeSlot in timeSlots" :key="timeSlot" class="border-b hover:bg-gray-50 transition-colors">
                  <td class="p-4 font-semibold bg-gray-50">
                    <div class="flex items-center space-x-2">
                      <el-icon><Clock /></el-icon>
                      <span>{{ timeSlot }}</span>
                    </div>
                  </td>
                  <td v-for="day in timetableData.days" :key="day" class="p-4">
                    <div v-for="slot in getSlotsForTimeAndDay(timeSlot, day)" :key="slot.id" class="mb-2">
                      <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg p-3 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-2">
                          <el-tag :type="getSubjectType(slot.subject?.name)" size="large" effect="dark">
                            {{ slot.subject?.name }}
                          </el-tag>
                          <el-icon class="text-gray-400"><OfficeBuilding /></el-icon>
                        </div>
                        <div class="space-y-1">
                          <div class="flex items-center text-sm text-gray-600">
                            <el-icon :size="14" class="mr-1"><User /></el-icon>
                            <span>{{ slot.teacher?.name }}</span>
                          </div>
                          <div class="flex items-center text-sm text-gray-500">
                            <el-icon :size="14" class="mr-1"><Clock /></el-icon>
                            <span>{{ slot.start_time }} - {{ slot.end_time }}</span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div v-if="getSlotsForTimeAndDay(timeSlot, day).length === 0" class="text-center text-gray-400 text-sm py-4">
                      <el-icon :size="24"><Help /></el-icon>
                      <p>No class</p>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </el-card>
      </div>
      
      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <el-empty description="No timetable available for selected grade and section">
          <el-button type="primary" @click="loadTimetable">Refresh</el-button>
        </el-empty>
      </div>
    </div>
  </StudentLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import { Clock, User, OfficeBuilding, Help } from '@element-plus/icons-vue'
import StudentLayout from '@/Layouts/StudentLayout.vue'

const props = defineProps({
  timetableData: Object,
  selectedGrade: Number,
  selectedSection: Number,
  availableData: Object
})

const selectedGrade = ref(props.selectedGrade || null)
const selectedSection = ref(props.selectedSection || null)

const availableSections = computed(() => {
  if (!selectedGrade.value) return []
  const grade = props.availableData.grades.find(g => g.id === selectedGrade.value)
  return grade?.sections || []
})

// Extract unique time slots from all slots
const timeSlots = computed(() => {
  if (!props.timetableData || !props.timetableData.slots) return []
  
  const slots = []
  const allSlots = Object.values(props.timetableData.slots).flat()
  const uniqueTimes = new Set()
  
  allSlots.forEach(slot => {
    uniqueTimes.add(`${slot.start_time} - ${slot.end_time}`)
  })
  
  return Array.from(uniqueTimes).sort()
})

const getSlotsForTimeAndDay = (time, day) => {
  if (!props.timetableData || !props.timetableData.slots) return []
  
  const [start, end] = time.split(' - ')
  return props.timetableData.slots[day]?.filter(slot => 
    slot.start_time === start && slot.end_time === end
  ) || []
}

const formatDayName = (day) => {
  const days = {
    saturday: 'Saturday',
    sunday: 'Sunday',
    monday: 'Monday',
    tuesday: 'Tuesday',
    wednesday: 'Wednesday',
    thursday: 'Thursday'
  }
  return days[day] || day
}

const getSubjectType = (subjectName) => {
  const types = {
    'Quran': 'success',
    'Math': 'primary',
    'Science': 'warning',
    'English': 'info',
    'Arabic': 'danger'
  }
  return types[subjectName] || 'primary'
}

const loadTimetable = () => {
  if (selectedGrade.value && selectedSection.value) {
    router.get('/student/timetable', {
      grade_id: selectedGrade.value,
      section_id: selectedSection.value
    }, {
      preserveState: true,
      preserveScroll: true
    })
  }
}
</script>

<style scoped>
table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
}

th, td {
  border: 1px solid #e5e7eb;
}

th:first-child {
  border-top-left-radius: 0.75rem;
}

th:last-child {
  border-top-right-radius: 0.75rem;
}

tbody tr:last-child td:first-child {
  border-bottom-left-radius: 0.75rem;
}

tbody tr:last-child td:last-child {
  border-bottom-right-radius: 0.75rem;
}
</style>