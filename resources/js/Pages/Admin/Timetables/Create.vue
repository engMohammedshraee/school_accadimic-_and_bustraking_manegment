<template>
  <DashboardLayouts>
    <div class="max-w-2xl mx-auto">
      <el-card class="card">
        <template #header>
          <div class="flex justify-between items-center">
            <h2 class="text-xl font-bold">Create New Timetable</h2>
            <el-button @click="goBack">
              <el-icon><Back /></el-icon>
              Cancel
            </el-button>
          </div>
        </template>
        
        <el-form :model="form" :rules="rules" ref="formRef" label-width="120px">
          <el-form-item label="Grade" prop="grade_id">
            <el-select v-model="form.grade_id" placeholder="Select Grade" style="width: 100%" @change="onGradeChange">
              <el-option v-for="grade in availableData.grades" :key="grade.id" :label="grade.name" :value="grade.id" />
            </el-select>
          </el-form-item>
          
          <el-form-item label="Section" prop="section_id">
            <el-select v-model="form.section_id" placeholder="Select Section" style="width: 100%">
              <el-option v-for="section in availableSections" :key="section.id" :label="section.name" :value="section.id" />
            </el-select>
          </el-form-item>
          
          <el-form-item label="Academic Year" prop="academic_year">
            <el-input v-model="form.academic_year" placeholder="e.g., 2024-2025" />
          </el-form-item>
          
          <el-form-item label="Status" prop="is_active">
            <el-switch v-model="form.is_active" active-text="Active" inactive-text="Inactive" />
          </el-form-item>
          
          <el-form-item>
            <el-button type="primary" @click="submitForm" :loading="submitting">
              Create Timetable
            </el-button>
            <el-button @click="goBack">Cancel</el-button>
          </el-form-item>
        </el-form>
      </el-card>
    </div>
  </DashboardLayouts>
</template>

<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import { ElMessage } from 'element-plus'
import { Back } from '@element-plus/icons-vue'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'

const props = defineProps({
  availableData: Object
})

const formRef = ref()
const submitting = ref(false)

const form = ref({
  grade_id: null,
  section_id: null,
  academic_year: new Date().getFullYear() + '-' + (new Date().getFullYear() + 1),
  is_active: true
})

const rules = {
  grade_id: [{ required: true, message: 'Please select grade', trigger: 'change' }],
  section_id: [{ required: true, message: 'Please select section', trigger: 'change' }]
}

const availableSections = computed(() => {
  if (!form.value.grade_id) return []
  const grade = props.availableData.grades.find(g => g.id === form.value.grade_id)
  return grade?.sections || []
})

const onGradeChange = () => {
  form.value.section_id = null
}

const submitForm = async () => {
  if (!formRef.value) return
  
  await formRef.value.validate((valid) => {
    if (valid) {
      submitting.value = true
      router.post('/admin/timetables', form.value, {
        onSuccess: () => {
          ElMessage.success('Timetable created successfully')
          router.get('/admin/timetables')
        },
        onError: (errors) => {
          ElMessage.error('Failed to create timetable')
          submitting.value = false
        }
      })
    }
  })
}

const goBack = () => {
  router.get('/admin/timetables')
}
</script>