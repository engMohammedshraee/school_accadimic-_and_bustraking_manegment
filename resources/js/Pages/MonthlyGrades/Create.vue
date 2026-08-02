<!-- resources/js/Pages/MonthlyGrades/Create.vue -->
<template>
  <MainLayout>
    <div class="max-w-3xl mx-auto">
      <!-- Header -->
      <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">إضافة درجة شهرية جديدة</h1>
        <p class="text-gray-500 mt-1">أدخل درجات الطالب في المواد المختلفة</p>
      </div>

      <!-- Form -->
      <el-card class="shadow-xl">
        <el-form :model="form" :rules="rules" ref="formRef" label-width="140px">
          <el-row :gutter="20">
            <el-col :span="12">
              <el-form-item label="الطالب" prop="student_id">
                <el-select v-model="form.student_id" placeholder="اختر الطالب" filterable style="width: 100%">
                  <el-option  :key="students.id" :label="students.user.name" :value="students.id"/>
                </el-select>
              </el-form-item>
            </el-col>

            <el-col :span="12">
              <el-form-item label="المادة" prop="subject_assignment_id">
                <el-select v-model="form.subject_assignment_id" placeholder="اختر المادة" filterable style="width: 100%">
                  <el-option   :label="2" :value="2" />
                </el-select>
              </el-form-item>
            </el-col>

            <el-col :span="12">
              <el-form-item label="السنة الدراسية" prop="academic_year">
                <el-select v-model="form.academic_year" placeholder="اختر السنة" style="width: 100%">
                  <el-option label="2024-2025" value="2024-2025" />
                  <el-option label="2025-2026" value="2025-2026" />
                </el-select>
              </el-form-item>
            </el-col>

            <el-col :span="12">
              <el-form-item label="الترم" prop="term_id">
                <el-radio-group v-model="form.term_id">
                  <el-radio :value="1">الترم الأول</el-radio>
                  <el-radio :value="2">الترم الثاني</el-radio>
                </el-radio-group>
              </el-form-item>
            </el-col>

            <el-col :span="12">
              <el-form-item label="الشهر" prop="month_number">
                <el-select v-model="form.month_number" placeholder="اختر الشهر" style="width: 100%">
                  <el-option v-for="i in 12" :key="i" :label="getMonthName(i)" :value="i" />
                </el-select>
              </el-form-item>
            </el-col>

            <el-col :span="12">
              <el-form-item label="المدرسة" prop="school_id">
                <el-select v-model="form.school_id" placeholder="اختر المدرسة" style="width: 100%">
                  <el-option  :label="1" :value="1" />
                </el-select>
              </el-form-item>
            </el-col>
          </el-row>

          <el-divider content-position="center">
            <span class="font-semibold">الدرجات التفصيلية</span>
          </el-divider>

          <el-row :gutter="20">
            <el-col :span="12">
              <el-form-item label="الدرجة الكتابية" prop="written">
                <el-input-number v-model="form.written" :min="0" :max="50" style="width: 100%" />
                <span class="text-xs text-gray-500">الحد الأقصى: 50</span>
              </el-form-item>
            </el-col>

            <el-col :span="12">
              <el-form-item label="الدرجة الشفهية" prop="oral">
                <el-input-number v-model="form.oral" :min="0" :max="20" style="width: 100%" />
                <span class="text-xs text-gray-500">الحد الأقصى: 20</span>
              </el-form-item>
            </el-col>

            <el-col :span="12">
              <el-form-item label="الواجب" prop="homework">
                <el-input-number v-model="form.homework" :min="0" :max="20" style="width: 100%" />
                <span class="text-xs text-gray-500">الحد الأقصى: 20</span>
              </el-form-item>
            </el-col>

            <el-col :span="12">
              <el-form-item label="الحضور" prop="attendance">
                <el-input-number v-model="form.attendance" :min="0" :max="10" style="width: 100%" />
                <span class="text-xs text-gray-500">الحد الأقصى: 10</span>
              </el-form-item>
            </el-col>
          </el-row>

          <!-- Total Preview -->
          <el-alert 
            :title="`المجموع الكلي: ${total} من 100`" 
            :type="total >= 50 ? 'success' : 'warning'" 
            class="mt-4" 
            :closable="false"
          >
            <template #default>
              <div class="flex items-center gap-2">
                <el-progress 
                  :percentage="total" 
                  :stroke-width="8" 
                  :color="total >= 50 ? '#67C23A' : '#E6A23C'"
                  style="flex: 1"
                />
              </div>
            </template>
          </el-alert>

          <el-divider />

          <div class="flex justify-end gap-3">
            <el-button @click="cancel">إلغاء</el-button>
            <el-button type="primary" @click="submitForm" :loading="submitting">
              حفظ كمسودة
            </el-button>
            <el-button type="success" @click="submitAndSend" :loading="submitting">
              حفظ وإرسال للموافقة
            </el-button>
          </div>
        </el-form>
      </el-card>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref, computed } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { ElMessage } from 'element-plus';

const props = defineProps({
  students: Object,
  subjects: { type: Array, default: () => [] },
  schools: { type: Array, default: () => [] }
});

const formRef = ref(null);
const submitting = ref(false);

const form = ref({
  student_id: '',
  subject_assignment_id: '',
  school_id: '',
  academic_year: '2024-2025',
  term_id: 1,
  month_number: '',
  written: 0,
  oral: 0,
  homework: 0,
  attendance: 0
});

const total = computed(() => {
  return form.value.written + form.value.oral + form.value.homework + form.value.attendance;
});

const rules = {
  student_id: [{ required: true, message: 'الطالب مطلوب', trigger: 'change' }],
  subject_assignment_id: [{ required: true, message: 'المادة مطلوبة', trigger: 'change' }],
  school_id: [{ required: true, message: 'المدرسة مطلوبة', trigger: 'change' }],
  academic_year: [{ required: true, message: 'السنة الدراسية مطلوبة', trigger: 'change' }],
  term_id: [{ required: true, message: 'الترم مطلوب', trigger: 'change' }],
  month_number: [{ required: true, message: 'الشهر مطلوب', trigger: 'change' }]
};

const getMonthName = (month) => {
  const months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 
                  'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
  return months[month - 1];
};

const submitForm = async () => {
  try {
    await formRef.value?.validate();
    submitting.value = true;
    
    router.post('/monthly-grades', form.value, {
      onSuccess: () => {
        ElMessage.success('تم حفظ الدرجة بنجاح');
        router.visit('/monthly-grades');
      },
      onError: (errors) => {
        ElMessage.error(Object.values(errors).flat()[0] || 'حدث خطأ أثناء حفظ البيانات');
      },
      onFinish: () => {
        submitting.value = false;
      }
    });
  } catch {
    ElMessage.error('يرجى تعبئة جميع الحقول المطلوبة');
    submitting.value = false;
  }
};

const submitAndSend = async () => {
  try {
    await formRef.value?.validate();
    submitting.value = true;
    
    router.post('/monthly-grades', { ...form.value, submit: true }, {
      onSuccess: () => {
        ElMessage.success('تم حفظ الدرجة وإرسالها للموافقة');
        router.visit('/monthly-grades');
      },
      onError: (errors) => {
        ElMessage.error(Object.values(errors).flat()[0] || 'حدث خطأ أثناء حفظ البيانات');
      },
      onFinish: () => {
        submitting.value = false;
      }
    });
  } catch {
    ElMessage.error('يرجى تعبئة جميع الحقول المطلوبة');
    submitting.value = false;
  }
};

const cancel = () => {
  router.visit('/monthly-grades');
};
</script>