<!-- resources/js/Pages/TermResults/ReportCard.vue -->
<template>
  <MainLayout>
    <div class="max-w-5xl mx-auto">
      <!-- Report Card Header -->
      <el-card class="mb-6 text-center">
        <div class="py-6">
          <div class="w-24 h-24 mx-auto mb-4 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full flex items-center justify-center">
            <School :size="48" class="text-white" />
          </div>
          <h1 class="text-2xl font-bold text-gray-800">بطاقة التقارير الدراسية</h1>
          <p class="text-gray-500">{{ reportCard.academic_year }} - الترم {{ reportCard.term_id }}</p>
        </div>
      </el-card>

      <!-- Student Info -->
      <el-card class="mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="text-center md:text-right">
            <p class="text-gray-500 text-sm">اسم الطالب</p>
            <p class="font-semibold text-gray-800">{{ student.name }}</p>
          </div>
          <div class="text-center md:text-right">
            <p class="text-gray-500 text-sm">رقم القيد</p>
            <p class="font-semibold text-gray-800">{{ student.admission_number }}</p>
          </div>
          <div class="text-center md:text-right">
            <p class="text-gray-500 text-sm">الصف</p>
            <p class="font-semibold text-gray-800">{{ student.grade }}</p>
          </div>
        </div>
      </el-card>

      <!-- Subjects Table -->
      <el-card class="mb-6">
        <template #header>
          <div class="flex justify-between items-center">
            <span class="font-semibold">المواد الدراسية</span>
            <el-tag type="info">الإجمالي: {{ reportCard.summary.total_subjects }} مادة</el-tag>
          </div>
        </template>

        <el-table :data="reportCard.subjects" stripe>
          <el-table-column prop="subject_name" label="المادة" min-width="150" />
          <el-table-column prop="coursework_score" label="أعمال السنة" width="120">
            <template #default="{ row }">
              {{ row.coursework_score }}/20
            </template>
          </el-table-column>
          <el-table-column prop="final_exam_score" label="الامتحان النهائي" width="140">
            <template #default="{ row }">
              {{ row.final_exam_score }}/30
            </template>
          </el-table-column>
          <el-table-column prop="total" label="المجموع" width="100">
            <template #default="{ row }">
              <strong>{{ row.total }}/50</strong>
            </template>
          </el-table-column>
          <el-table-column label="النسبة" width="100">
            <template #default="{ row }">
              <el-progress :percentage="(row.total / 50) * 100" :stroke-width="8" />
            </template>
          </el-table-column>
          <el-table-column prop="status" label="الحالة" width="100">
            <template #default="{ row }">
              <el-tag :type="getStatusTagType(row.status)">
                {{ getStatusText(row.status) }}
              </el-tag>
            </template>
          </el-table-column>
        </el-table>
      </el-card>

      <!-- Summary Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <el-card class="text-center">
          <div class="text-2xl font-bold text-blue-600">{{ reportCard.summary.gpa }}</div>
          <p class="text-gray-500 text-sm mt-1">المعدل التراكمي</p>
        </el-card>

        <el-card class="text-center">
          <div class="text-2xl font-bold text-green-600">{{ reportCard.summary.passed_subjects }}</div>
          <p class="text-gray-500 text-sm mt-1">مواد ناجح</p>
        </el-card>

        <el-card class="text-center">
          <div class="text-2xl font-bold text-red-600">{{ reportCard.summary.failed_subjects }}</div>
          <p class="text-gray-500 text-sm mt-1">مواد راسب</p>
        </el-card>

        <el-card class="text-center">
          <div class="text-2xl font-bold text-purple-600">{{ reportCard.summary.percentage }}%</div>
          <p class="text-gray-500 text-sm mt-1">النسبة المئوية</p>
        </el-card>
      </div>

      <!-- Overall Status -->
      <el-card>
        <div class="text-center py-6">
          <el-result
            :icon="reportCard.summary.overall_status === 'Passed' ? 'success' : 'error'"
            :title="reportCard.summary.overall_status === 'Passed' ? 'ناجح' : 'راسب'"
            :sub-title="reportCard.summary.overall_status === 'Passed' ? 'تهانينا على النجاح والتفوق' : 'نتمنى لك التوفيق في الفصل القادم'"
          />
        </div>
      </el-card>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue'
import { School } from '@element-plus/icons-vue'

const props = defineProps({
  reportCard: Object,
  student: Object
})

const getStatusTagType = (status) => {
  const types = { passed: 'success', failed: 'danger', supplement: 'warning', postponed: 'info' }
  return types[status] || 'info'
}

const getStatusText = (status) => {
  const texts = { passed: 'ناجح', failed: 'راسب', supplement: 'دور ثان', postponed: 'مؤجل' }
  return texts[status] || status
}
</script>