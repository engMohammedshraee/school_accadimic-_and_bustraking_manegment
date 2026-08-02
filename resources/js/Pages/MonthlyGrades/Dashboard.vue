<!-- resources/js/Pages/Dashboard.vue -->
<template>
  <MainLayout>
    <!-- Welcome Section -->
    <div class="mb-8 animate-fade-in">
      <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 rounded-2xl shadow-xl p-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24"></div>
        <div class="relative z-10">
          <h1 class="text-3xl font-bold mb-2">مرحباً بك، {{ user.name }}!</h1>
          <p class="text-blue-100">نتمنى لك يوماً دراسياً موفقاً</p>
        </div>
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
      <el-card shadow="hover" class="card-hover">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-500 text-sm">الدرجات الشهرية</p>
            <p class="text-2xl font-bold text-gray-800">{{ stats.monthlyGrades || 0 }}</p>
          </div>
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
            <Document class="text-blue-600" :size="24" />
          </div>
        </div>
      </el-card>

      <el-card shadow="hover" class="card-hover">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-500 text-sm">الامتحانات النهائية</p>
            <p class="text-2xl font-bold text-gray-800">{{ stats.finalExams || 0 }}</p>
          </div>
          <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
            <Medal class="text-green-600" :size="24" />
          </div>
        </div>
      </el-card>

      <el-card shadow="hover" class="card-hover">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-500 text-sm">المعدل التراكمي</p>
            <p class="text-2xl font-bold text-gray-800">{{ stats.gpa || '0.0' }}</p>
          </div>
          <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
            <i class="fas fa-star text-purple-600 text-xl"></i>
          </div>
        </div>
      </el-card>

      <el-card shadow="hover" class="card-hover">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-500 text-sm">المواد المتبقية</p>
            <p class="text-2xl font-bold text-gray-800">{{ stats.remainingSubjects || 0 }}</p>
          </div>
          <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
            <i class="fas fa-book text-orange-600 text-xl"></i>
          </div>
        </div>
      </el-card>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <el-card header="الدرجات الأخيرة" class="card-hover">
        <el-table :data="recentGrades" stripe v-loading="loading">
          <el-table-column prop="subject_name" label="المادة" />
          <el-table-column prop="total" label="الدرجة" width="100">
            <template #default="{ row }">
              <el-tag :type="getScoreType(row.total)">{{ row.total }}%</el-tag>
            </template>
          </el-table-column>
          <el-table-column prop="date" label="التاريخ" width="120" />
        </el-table>
        <div v-if="!recentGrades.length" class="text-center py-8">
          <el-empty description="لا توجد درجات حديثة" />
        </div>
      </el-card>

      <el-card header="إشعارات مهمة" class="card-hover">
        <div class="space-y-4">
          <div v-for="notif in notifications" :key="notif.id" class="flex items-start gap-3 p-3 rounded-lg hover:bg-gray-50">
            <el-badge :is-dot="!notif.read_at" />
            <div class="flex-1">
              <p class="text-sm font-medium">{{ notif.data.title }}</p>
              <p class="text-xs text-gray-500">{{ notif.data.message }}</p>
            </div>
          </div>
          <div v-if="!notifications.length" class="text-center py-8">
            <el-empty description="لا توجد إشعارات" />
          </div>
        </div>
      </el-card>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { Document, Medal } from '@element-plus/icons-vue';
import { ElMessage } from 'element-plus';

const page = usePage();
const user = page.props.auth?.user;

const loading = ref(false);
const stats = ref({
  monthlyGrades: 24,
  finalExams: 8,
  gpa: 3.6,
  remainingSubjects: 3
});
const recentGrades = ref([
  { subject_name: 'الرياضيات', total: 85, date: '2024-03-15' },
  { subject_name: 'العلوم', total: 92, date: '2024-03-14' },
]);
const notifications = ref([]);

const getScoreType = (score) => {
  if (score >= 90) return 'success';
  if (score >= 70) return 'primary';
  if (score >= 50) return 'warning';
  return 'danger';
};
</script>