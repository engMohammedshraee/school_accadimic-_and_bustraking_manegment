<!-- resources/js/Pages/MonthlyGrades/Index.vue -->
<template>
  <MainLayout>
    <!-- Header -->
    <div class="mb-6 flex flex-wrap justify-between items-center gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-800">الدرجات الشهرية</h1>
        <p class="text-gray-500 mt-1">إدارة وتتبع درجات الطلاب الشهرية</p>
      </div>
      <el-button type="primary" @click="goToCreate" size="large">
        <el-icon class="ml-1"><Plus /></el-icon>
        إضافة درجة جديدة
      </el-button>
    </div>

    <!-- Filters -->
    <el-card class="mb-6">
      <el-form :model="filters" inline>
        <el-form-item label="السنة الدراسية">
          <el-select v-model="filters.academic_year" placeholder="الكل" clearable>
            <el-option label="2024-2025" value="2024-2025" />
            <el-option label="2025-2026" value="2025-2026" />
          </el-select>
        </el-form-item>

        <el-form-item label="الترم">
          <el-select v-model="filters.term_id" placeholder="الكل" clearable>
            <el-option label="الترم الأول" :value="1" />
            <el-option label="الترم الثاني" :value="2" />
          </el-select>
        </el-form-item>

        <el-form-item label="الشهر">
          <el-select v-model="filters.month_number" placeholder="الكل" clearable>
            <el-option v-for="i in 12" :key="i" :label="getMonthName(i)" :value="i" />
          </el-select>
        </el-form-item>

        <el-form-item label="الحالة">
          <el-select v-model="filters.status" placeholder="الكل" clearable>
            <el-option label="مسودة" value="draft" />
            <el-option label="مرسلة" value="submitted" />
            <el-option label="معتمدة" value="approved" />
            <el-option label="مرفوضة" value="rejected" />
          </el-select>
        </el-form-item>

        <el-form-item>
          <el-button type="primary" @click="applyFilters">
            <el-icon><Search /></el-icon>
            بحث
          </el-button>
          <el-button @click="resetFilters">
            <el-icon><Refresh /></el-icon>
            إعادة تعيين
          </el-button>
        </el-form-item>
      </el-form>
    </el-card>

    <!-- Grades Table -->
    <el-card>
      <el-table :data="grades.data" stripe v-loading="loading" style="width: 100%">
        <el-table-column prop="student_name" label="الطالب" min-width="150" />
        <el-table-column prop="subject_name" label="المادة" min-width="120" />
        <el-table-column label="الدرجات" min-width="200">
          <template #default="{ row }">
            <div class="flex gap-2 flex-wrap">
              <el-tag size="small" type="info">كتابي: {{ row.written }}</el-tag>
              <el-tag size="small" type="info">شفهي: {{ row.oral }}</el-tag>
              <el-tag size="small" type="info">واجب: {{ row.homework }}</el-tag>
              <el-tag size="small" type="info">حضور: {{ row.attendance }}</el-tag>
            </div>
          </template>
        </el-table-column>
        <el-table-column prop="total" label="المجموع" width="100">
          <template #default="{ row }">
            <strong :class="getTotalClass(row.total)">{{ row.total }}%</strong>
          </template>
        </el-table-column>
        <el-table-column prop="status" label="الحالة" width="120">
          <template #default="{ row }">
            <el-tag :type="getStatusType(row.status)">{{ getStatusText(row.status) }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column label="الإجراءات" width="200" fixed="right">
          <template #default="{ row }">
            <el-button-group>
              <el-button size="small" @click="viewGrade(row.id)">
                <el-icon><View /></el-icon>
              </el-button>
              <el-button size="small" type="primary" @click="editGrade(row.id)" v-if="row.status === 'draft'">
                <el-icon><Edit /></el-icon>
              </el-button>
              <el-button size="small" type="success" @click="submitGrade(row.id)" v-if="row.status === 'draft'">
                <el-icon><Check /></el-icon>
              </el-button>
              <el-button size="small" type="danger" @click="deleteGrade(row.id)" v-if="row.status === 'draft'">
                <el-icon><Delete /></el-icon>
              </el-button>
            </el-button-group>
          </template>
        </el-table-column>
      </el-table>

      <!-- Empty State -->
      <div v-if="!grades.data?.length && !loading" class="py-12">
        <EmptyState
          title="لا توجد درجات"
          description="لم يتم إضافة أي درجات شهرية بعد"
          action-text="إضافة درجة جديدة"
          action-link="/monthly-grades/create"
          action-icon="Plus"
        />
      </div>

      <!-- Pagination -->
      <div v-if="grades.data?.length" class="mt-4 flex justify-end">
        <el-pagination
          v-model:current-page="grades.current_page"
          v-model:page-size="grades.per_page"
          :total="grades.total"
          :page-sizes="[10, 25, 50, 100]"
          layout="total, sizes, prev, pager, next"
          @current-change="loadGrades"
          @size-change="loadGrades"
        />
      </div>
    </el-card>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import EmptyState from '@/Components/Shared/EmptyState.vue';
import { ref, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import { ElMessage, ElMessageBox } from 'element-plus';
import { Plus, Search, Refresh, View, Edit, Check, Delete } from '@element-plus/icons-vue';

const props = defineProps({
  grades: Object,
  filters: Object
});

const loading = ref(false);
const filters = ref({
  academic_year: props.filters?.academic_year || '',
  term_id: props.filters?.term_id || '',
  month_number: props.filters?.month_number || '',
  status: props.filters?.status || ''
});

const getMonthName = (month) => {
  const months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 
                  'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
  return months[month - 1];
};

const getStatusType = (status) => {
  const types = { draft: 'info', submitted: 'warning', approved: 'success', rejected: 'danger' };
  return types[status] || 'info';
};

const getStatusText = (status) => {
  const texts = { draft: 'مسودة', submitted: 'مرسلة', approved: 'معتمدة', rejected: 'مرفوضة' };
  return texts[status] || status;
};

const getTotalClass = (total) => {
  if (total >= 90) return 'text-green-600';
  if (total >= 70) return 'text-blue-600';
  if (total >= 50) return 'text-yellow-600';
  return 'text-red-600';
};

const applyFilters = () => {
  router.get('/monthly-grades', filters.value, { preserveState: true });
};

const resetFilters = () => {
  filters.value = { academic_year: '', term_id: '', month_number: '', status: '' };
  applyFilters();
};

const goToCreate = () => {
  router.visit('/monthly-grades/create');
};

const viewGrade = (id) => {
  router.visit(`/monthly-grades/${id}`);
};

const editGrade = (id) => {
  router.visit(`/monthly-grades/${id}/edit`);
};

const submitGrade = async (id) => {
  try {
    await ElMessageBox.confirm('هل أنت متأكد من إرسال الدرجة للموافقة؟', 'تأكيد', {
      confirmButtonText: 'نعم',
      cancelButtonText: 'إلغاء',
      type: 'warning'
    });
    router.post(`/monthly-grades/${id}/submit`, {}, {
      onSuccess: () => ElMessage.success('تم إرسال الدرجة للموافقة بنجاح')
    });
  } catch {}
};

const deleteGrade = async (id) => {
  try {
    await ElMessageBox.confirm('هل أنت متأكد من حذف هذه الدرجة؟', 'تأكيد الحذف', {
      confirmButtonText: 'حذف',
      cancelButtonText: 'إلغاء',
      type: 'error'
    });
    router.delete(`/monthly-grades/${id}`, {
      onSuccess: () => ElMessage.success('تم حذف الدرجة بنجاح')
    });
  } catch {}
};

const loadGrades = (page) => {
  router.get('/monthly-grades', { ...filters.value, page }, { preserveState: true });
};

onMounted(() => {
  loading.value = false;
});
</script>