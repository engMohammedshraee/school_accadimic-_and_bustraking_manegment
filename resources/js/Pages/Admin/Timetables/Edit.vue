<template>
  <DashboardLayouts>
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex justify-between items-center">
        <div>
          <h1 class="text-3xl font-bold text-gray-800">
            Edit Timetable: {{ timetable.grade?.name }} - Section {{ timetable.section?.name }}
          </h1>
          <p class="text-gray-600 mt-1">Manage time slots and schedule</p>
        </div>
        <el-button @click="goBack">
          <el-icon><Back /></el-icon>
          Back to List
        </el-button>
      </div>
      
      <!-- Add Slot Form -->
      <el-card class="card">
        <template #header>
          <h2 class="text-lg font-semibold">Add New Time Slot</h2>
        </template>
        
        <el-form :model="newSlot" :rules="slotRules" ref="slotFormRef" inline>
          <el-form-item label="Day" prop="day">
            <el-select v-model="newSlot.day" placeholder="Select Day">
              <el-option v-for="(label, value) in availableData.days" :key="value" :label="label" :value="value" />
            </el-select>
          </el-form-item>
          
          <el-form-item label="Start Time" prop="start_time">
            <el-time-picker v-model="newSlot.start_time" format="HH:mm" value-format="HH:mm" placeholder="Start" />
          </el-form-item>
          
          <el-form-item label="End Time" prop="end_time">
            <el-time-picker v-model="newSlot.end_time" format="HH:mm" value-format="HH:mm" placeholder="End" />
          </el-form-item>
          
          <el-form-item label="Subject" prop="subject_id">
            <el-select v-model="newSlot.subject_id" placeholder="Select Subject">
              <el-option v-for="subject in availableData.subjects" :key="subject.id" :label="subject.name" :value="subject.id" />
            </el-select>
          </el-form-item>
          
          <el-form-item label="Teacher" prop="teacher_id">
            <el-select v-model="newSlot.teacher_id" placeholder="Select Teacher">
              <el-option v-for="teacher in availableData.teachers" :key="teacher.id" :label="teacher.name" :value="teacher.id" />
            </el-select>
          </el-form-item>
          
          <el-form-item>
            <el-button type="primary" @click="addSlot" :loading="addingSlot">
              <el-icon><Plus /></el-icon>
              Add Slot
            </el-button>
          </el-form-item>
        </el-form>
      </el-card>
      
      <!-- Timetable Display -->
      <el-card class="card">
        <template #header>
          <h2 class="text-lg font-semibold">Weekly Schedule</h2>
        </template>
        
        <div class="overflow-x-auto">
          <table class="min-w-full border-collapse">
            <thead>
              <tr class="bg-gray-100">
                <th class="border p-3 text-left">Time / Day</th>
                <th v-for="day in days" :key="day" class="border p-3 text-left">
                  {{ availableData.days[day] }}
                </th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="timeSlot in timeSlots" :key="timeSlot.time">
                <td class="border p-3 font-medium bg-gray-50">
                  {{ timeSlot.time }}
                </td>
                <td v-for="day in days" :key="day" class="border p-3 align-top">
                  <div v-for="slot in getSlotsForTimeAndDay(timeSlot.time, day)" :key="slot.id" class="mb-2">
                    <div class="bg-blue-50 rounded-lg p-2">
                      <el-tag type="primary" size="small">{{ slot.subject?.name }}</el-tag>
                      <p class="text-sm mt-1">{{ slot.teacher?.name }}</p>
                      <div class="flex justify-end mt-2 space-x-1">
                        <el-button size="small" type="primary" link @click="editSlot(slot)">
                          <el-icon><Edit /></el-icon>
                        </el-button>
                        <el-button size="small" type="danger" link @click="deleteSlot(slot.id)">
                          <el-icon><Delete /></el-icon>
                        </el-button>
                      </div>
                    </div>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </el-card>
    </div>
    
    <!-- Edit Slot Dialog -->
    <el-dialog v-model="editDialogVisible" title="Edit Time Slot" width="500px">
      <el-form :model="editingSlot" :rules="slotRules" ref="editSlotFormRef" label-width="100px">
        <el-form-item label="Day" prop="day">
          <el-select v-model="editingSlot.day" placeholder="Select Day">
            <el-option v-for="(label, value) in availableData.days" :key="value" :label="label" :value="value" />
          </el-select>
        </el-form-item>
        
        <el-form-item label="Start Time" prop="start_time">
          <el-time-picker v-model="editingSlot.start_time" format="HH:mm" value-format="HH:mm" />
        </el-form-item>
        
        <el-form-item label="End Time" prop="end_time">
          <el-time-picker v-model="editingSlot.end_time" format="HH:mm" value-format="HH:mm" />
        </el-form-item>
        
        <el-form-item label="Subject" prop="subject_id">
          <el-select v-model="editingSlot.subject_id" placeholder="Select Subject">
            <el-option v-for="subject in availableData.subjects" :key="subject.id" :label="subject.name" :value="subject.id" />
          </el-select>
        </el-form-item>
        
        <el-form-item label="Teacher" prop="teacher_id">
          <el-select v-model="editingSlot.teacher_id" placeholder="Select Teacher">
            <el-option v-for="teacher in availableData.teachers" :key="teacher.id" :label="teacher.name" :value="teacher.id" />
          </el-select>
        </el-form-item>
      </el-form>
      
      <template #footer>
        <el-button @click="editDialogVisible = false">Cancel</el-button>
        <el-button type="primary" @click="updateSlot" :loading="updatingSlot">Update</el-button>
      </template>
    </el-dialog>
  </DashboardLayouts>
</template>

<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import { ElMessage, ElMessageBox } from 'element-plus'
import { Back, Plus, Edit, Delete } from '@element-plus/icons-vue'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
const props = defineProps({
  timetable: Object,
  slotsByDay: Object,
  availableData: Object,
  days: Array
})

const slotFormRef = ref()
const editSlotFormRef = ref()
const addingSlot = ref(false)
const updatingSlot = ref(false)
const editDialogVisible = ref(false)

const newSlot = ref({
  day: 'saturday',
  start_time: '09:00',
  end_time: '09:45',
  subject_id: null,
  teacher_id: null
})

const editingSlot = ref({
  id: null,
  day: '',
  start_time: '',
  end_time: '',
  subject_id: null,
  teacher_id: null
})

const slotRules = {
  day: [{ required: true, message: 'Please select day', trigger: 'change' }],
  start_time: [{ required: true, message: 'Please select start time', trigger: 'change' }],
  end_time: [{ required: true, message: 'Please select end time', trigger: 'change' }],
  subject_id: [{ required: true, message: 'Please select subject', trigger: 'change' }],
  teacher_id: [{ required: true, message: 'Please select teacher', trigger: 'change' }]
}

// Generate time slots from all slots
const timeSlots = computed(() => {
  const slots = []
  const allSlots = Object.values(props.slotsByDay).flat()
  const uniqueTimes = new Set()
  
  allSlots.forEach(slot => {
    uniqueTimes.add(`${slot.start_time} - ${slot.end_time}`)
  })
  
  return Array.from(uniqueTimes).sort().map(time => ({ time }))
})

const getSlotsForTimeAndDay = (time, day) => {
  const [start, end] = time.split(' - ')
  return props.slotsByDay[day]?.filter(slot => 
    slot.start_time === start && slot.end_time === end
  ) || []
}

const addSlot = async () => {
  if (!slotFormRef.value) return
  
  await slotFormRef.value.validate((valid) => {
    if (valid) {
      addingSlot.value = true
      router.post(`/admin/timetables/${props.timetable.id}/slots`, newSlot.value, {
        onSuccess: () => {
          ElMessage.success('Time slot added successfully')
          newSlot.value = {
            day: 'saturday',
            start_time: '09:00',
            end_time: '09:45',
            subject_id: null,
            teacher_id: null
          }
          addingSlot.value = false
        },
        onError: (errors) => {
          ElMessage.error(Object.values(errors).join(', '))
          addingSlot.value = false
        }
      })
    }
  })
}

const editSlot = (slot) => {
  editingSlot.value = { ...slot }
  editDialogVisible.value = true
}

const updateSlot = async () => {
  if (!editSlotFormRef.value) return
  
  await editSlotFormRef.value.validate((valid) => {
    if (valid) {
      updatingSlot.value = true
      router.put(`/admin/timetables/slots/${editingSlot.value.id}`, editingSlot.value, {
        onSuccess: () => {
          ElMessage.success('Time slot updated successfully')
          editDialogVisible.value = false
          updatingSlot.value = false
        },
        onError: (errors) => {
          ElMessage.error(Object.values(errors).join(', '))
          updatingSlot.value = false
        }
      })
    }
  })
}

const deleteSlot = (slotId) => {
  ElMessageBox.confirm(
    'Delete this time slot?',
    'Warning',
    {
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      type: 'warning',
    }
  ).then(() => {
    router.delete(`/admin/timetables/slots/${slotId}`, {
      onSuccess: () => {
        ElMessage.success('Time slot deleted successfully')
      },
      onError: () => {
        ElMessage.error('Failed to delete time slot')
      }
    })
  }).catch(() => {})
}

const goBack = () => {
  router.get('/admin/timetables')
}
</script>

<style scoped>
table {
  width: 100%;
}

th, td {
  border: 1px solid #e5e7eb;
  padding: 0.75rem;
  vertical-align: top;
}

th {
  background-color: #f3f4f6;
  font-weight: 600;
}
</style>