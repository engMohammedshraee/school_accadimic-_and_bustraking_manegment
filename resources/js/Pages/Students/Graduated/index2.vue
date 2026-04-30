<script setup>
import { Head, useForm } from "@inertiajs/vue3";
import { ref, computed } from "vue";
import {
  ElTable,
  ElTableColumn,
  ElButton,
  ElDialog,
  ElMessageBox,
  ElTag,
  ElTooltip,
} from "element-plus";
import {
  Search,
  Refresh,
  Delete,
  User,
  Message,
  Phone,
  School,
  Download,
  Filter,
  View,
  Histogram,
  Connection,
  Close
} from "@element-plus/icons-vue";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";

const props = defineProps({
  students: Array,
  status: String,
});

const form = useForm({});
const search = ref("");
const selectedStudent = ref(null);
const showRestoreDialog = ref(false);
const showDeleteDialog = ref(false);
const selectedFilters = ref({
  stage: null,
  grade: null,
  section: null,
});

// استخراج فئات فريدة للفلترة
const filterOptions = computed(() => {
  const stages = new Set();
  const grades = new Set();
  const sections = new Set();

  props.students?.forEach(student => {
    if (student.stage?.name) stages.add(student.stage.name);
    if (student.grade?.name) grades.add(student.grade.name);
    if (student.section?.name) sections.add(student.section.name);
  });

  return {
    stages: Array.from(stages),
    grades: Array.from(grades),
    sections: Array.from(sections),
  };
});

// تطبيق جميع الفلاتر
const filteredStudents = computed(() => {
  let data = props.students || [];

  // فلترة البحث النصي
  if (search.value.trim()) {
    const q = search.value.toLowerCase();
    data = data.filter(s =>
      (s.user?.name || "").toLowerCase().includes(q) ||
      (s.user?.email || "").toLowerCase().includes(q)
    );
  }

  // فلترة المرحلة
  if (selectedFilters.value.stage) {
    data = data.filter(s => s.stage?.name === selectedFilters.value.stage);
  }

  // فلترة الصف
  if (selectedFilters.value.grade) {
    data = data.filter(s => s.grade?.name === selectedFilters.value.grade);
  }

  // فلترة الشعبة
  if (selectedFilters.value.section) {
    data = data.filter(s => s.section?.name === selectedFilters.value.section);
  }

  return data;
});

// إحصائيات
const stats = computed(() => {
  const total = props.students?.length || 0;
  const filtered = filteredStudents.value.length;

  return {
    total,
    filtered,
    percentage: total > 0 ? Math.round((filtered / total) * 100) : 0,
  };
});

const openRestoreDialog = (student) => {
  selectedStudent.value = student;
  showRestoreDialog.value = true;
};

const openDeleteDialog = (student) => {
  selectedStudent.value = student;
  showDeleteDialog.value = true;
};

const restoreStudent = () => {
  if (!selectedStudent.value) return;

  ElMessageBox.confirm(
    `سيتم استرجاع الطالب ${selectedStudent.value.user?.name} إلى قائمة الطلاب النشطين.`,
    'تأكيد الاسترجاع',
    {
      confirmButtonText: 'استرجاع',
      cancelButtonText: 'إلغاء',
      type: 'warning',
      center: true,
      customClass: 'confirmation-dialog',
    }
  ).then(() => {
    form.put(route("graduated.restore", selectedStudent.value.id), {
      preserveScroll: true,
      onSuccess: () => {
        showRestoreDialog.value = false;
        selectedStudent.value = null;
      },
    });
  });
};

const deleteStudent = () => {
  if (!selectedStudent.value) return;

  ElMessageBox.confirm(
    `سيتم حذف الطالب ${selectedStudent.value.user?.name} نهائيًا من النظام. هذا الإجراء لا يمكن التراجع عنه.`,
    'تأكيد الحذف النهائي',
    {
      confirmButtonText: 'حذف نهائي',
      cancelButtonText: 'إلغاء',
      type: 'error',
      center: true,
      customClass: 'confirmation-dialog',
      confirmButtonClass: 'delete-confirm-btn',
    }
  ).then(() => {
    form.delete(route("graduated.destroy", selectedStudent.value.id), {
      preserveScroll: true,
      onSuccess: () => {
        showDeleteDialog.value = false;
        selectedStudent.value = null;
      },
    });
  });
};

const clearFilters = () => {
  selectedFilters.value = {
    stage: null,
    grade: null,
    section: null,
  };
  search.value = "";
};

const exportData = () => {
  // يمكنك إضافة منطق التصدير هنا
  ElMessageBox.alert('سيتم تصدير البيانات قريباً', 'تصدير البيانات', {
    confirmButtonText: 'حسناً',
  });
};
</script>

<template>
  <Head title="إدارة الخريجين" />

  <DashboardLayouts>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50/30">
      <!-- شريط الإحصائيات العلوي -->
      <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="py-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
              <div class="flex items-center gap-3">
                <div class="p-3 bg-white/10 backdrop-blur-sm rounded-xl border border-white/20">
                  <School class="w-7 h-7" />
                </div>
                <div>
                  <h1 class="text-2xl font-bold">إدارة الخريجين</h1>
                  <p class="text-blue-100 mt-1 text-sm">
                    نظام متكامل لإدارة الطلاب الخريجين والتحكم في سجلاتهم
                  </p>
                </div>
              </div>

              <div class="flex items-center gap-6">
                <div class="text-center">
                  <div class="text-3xl font-bold">{{ stats.total }}</div>
                  <div class="text-sm text-blue-200">إجمالي الخريجين</div>
                </div>
                <div class="h-12 w-px bg-white/30"></div>
                <div class="text-center">
                  <div class="text-3xl font-bold">{{ stats.filtered }}</div>
                  <div class="text-sm text-blue-200">النتائج المعروضة</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- المحتوى الرئيسي -->
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- بطاقة رسائل الحالة -->
        <div v-if="status" class="mb-6 animate-fade-in">
          <div class="flex items-center p-4 bg-gradient-to-r from-emerald-50 to-green-50 border border-emerald-200 rounded-2xl shadow-sm">
            <div class="flex-shrink-0">
              <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center">
                <div class="w-6 h-6 rounded-full bg-emerald-500 flex items-center justify-center">
                  <span class="text-white text-sm font-bold">✓</span>
                </div>
              </div>
            </div>
            <div class="mr-4">
              <h3 class="text-sm font-semibold text-emerald-800">تم بنجاح</h3>
              <p class="text-sm text-emerald-700">{{ status }}</p>
            </div>
          </div>
        </div>

        <!-- بطاقة أدوات التحكم -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 mb-6 overflow-hidden hover-lift">
          <div class="p-6 border-b border-gray-100">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
              <!-- شريط البحث -->
              <div class="flex-1">
                <div class="relative">
                  <div class="absolute right-3 top-1/2 transform -translate-y-1/2">
                    <Search class="w-5 h-5 text-gray-400" />
                  </div>
                  <input
                    v-model="search"
                    type="search"
                    class="w-full pr-12 pl-4 py-3 text-sm bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                    placeholder="ابحث باسم الطالب أو البريد الإلكتروني..."
                  />
                </div>
              </div>

              <!-- مجموعة الأزرار -->
              <div class="flex items-center gap-2">
                <ElTooltip content="تصدير البيانات" placement="top">
                  <ElButton
                    @click="exportData"
                    type="primary"
                    :icon="Download"
                    class="!px-4"
                  />
                </ElTooltip>

                <ElTooltip content="إعادة تعيين الفلاتر" placement="top">
                  <ElButton
                    @click="clearFilters"
                    :icon="Close"
                    class="!px-4"
                  />
                </ElTooltip>
              </div>
            </div>

            <!-- الفلاتر السريعة -->
            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
              <!-- فلترة المرحلة -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  <Filter class="w-4 h-4 inline ml-1" />
                  المرحلة
                </label>
                <select
                  v-model="selectedFilters.stage"
                  class="w-full text-sm border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                >
                  <option :value="null">جميع المراحل</option>
                  <option v-for="stage in filterOptions.stages" :key="stage" :value="stage">
                    {{ stage }}
                  </option>
                </select>
              </div>

              <!-- فلترة الصف -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  <Histogram class="w-4 h-4 inline ml-1" />
                  الصف
                </label>
                <select
                  v-model="selectedFilters.grade"
                  class="w-full text-sm border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                >
                  <option :value="null">جميع الصفوف</option>
                  <option v-for="grade in filterOptions.grades" :key="grade" :value="grade">
                    {{ grade }}
                  </option>
                </select>
              </div>

              <!-- فلترة الشعبة -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  <Connection class="w-4 h-4 inline ml-1" />
                  الشعبة
                </label>
                <select
                  v-model="selectedFilters.section"
                  class="w-full text-sm border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                >
                  <option :value="null">جميع الشعب</option>
                  <option v-for="section in filterOptions.sections" :key="section" :value="section">
                    {{ section }}
                  </option>
                </select>
              </div>
            </div>

            <!-- إحصائيات الفلترة -->
            <div class="mt-4 flex items-center justify-between">
              <div class="text-sm text-gray-600">
                عرض <span class="font-bold text-blue-600">{{ stats.filtered }}</span>
                من أصل <span class="font-bold text-gray-700">{{ stats.total }}</span>
                خريج (<span class="font-bold">{{ stats.percentage }}%</span>)
              </div>
              <div v-if="stats.filtered < stats.total" class="text-xs text-blue-600 bg-blue-50 px-3 py-1 rounded-full">
                مفعل {{ stats.total - stats.filtered }} نتيجة
              </div>
            </div>
          </div>

          <!-- الجدول -->
          <div class="overflow-x-auto">
            <ElTable
              :data="filteredStudents"
              class="w-full custom-table"
              stripe
              :header-cell-style="{
                'background-color': '#f8fafc',
                'color': '#475569',
                'font-weight': '600',
                'font-size': '0.875rem',
                'padding': '1rem',
                'border-bottom': '2px solid #e5e7eb',
              }"
              :cell-style="{
                'padding': '1rem',
                'font-size': '0.875rem',
                'vertical-align': 'middle',
              }"
            >
              <!-- العمود التسلسلي -->
              <ElTableColumn width="70" align="center">
                <template #header>
                  <span class="text-gray-500">#</span>
                </template>
                <template #default="scope">
                  <div class="flex items-center justify-center">
                    <span class="text-sm font-medium text-blue-600 bg-blue-50 w-8 h-8 flex items-center justify-center rounded-full">
                      {{ scope.$index + 1 }}
                    </span>
                  </div>
                </template>
              </ElTableColumn>

              <!-- بيانات الطالب -->
              <ElTableColumn label="الطالب" min-width="220">
                <template #default="scope">
                  <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center border-2 border-white shadow-sm">
                      <User class="w-6 h-6 text-blue-600" />
                    </div>
                    <div class="text-right">
                      <div class="font-semibold text-gray-900 text-base">
                        {{ scope.row.user?.name || 'غير محدد' }}
                      </div>
                      <div class="text-xs text-gray-500 mt-1">
                        {{ scope.row.user?.student_id || 'بدون رقم جامعي' }}
                      </div>
                    </div>
                  </div>
                </template>
              </ElTableColumn>

              <!-- معلومات الاتصال -->
              <ElTableColumn label="معلومات الاتصال" min-width="250">
                <template #default="scope">
                  <div class="space-y-3">
                    <div class="flex items-center gap-2 text-sm">
                      <Message class="w-4 h-4 text-gray-400 flex-shrink-0" />
                      <span class="text-gray-700 truncate">{{ scope.row.user?.email || 'غير متوفر' }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-sm">
                      <Phone class="w-4 h-4 text-gray-400 flex-shrink-0" />
                      <span class="text-gray-700">{{ scope.row.user?.phone || 'غير متوفر' }}</span>
                    </div>
                  </div>
                </template>
              </ElTableColumn>

              <!-- المعلومات الأكاديمية -->
              <ElTableColumn label="المعلومات الأكاديمية" min-width="220">
                <template #default="scope">
                  <div class="space-y-3">
                    <div class="flex items-center gap-2">
                      <ElTag type="primary" effect="dark" size="small" class="!px-3 !py-1">
                        {{ scope.row.stage?.name || 'غير محدد' }}
                      </ElTag>
                      <span class="text-xs text-gray-500">المرحلة</span>
                    </div>
                    <div class="flex items-center gap-2">
                      <ElTag type="success" effect="light" size="small" class="!px-3 !py-1">
                        {{ scope.row.grade?.name || 'غير محدد' }}
                      </ElTag>
                      <span class="text-xs text-gray-500">الصف</span>
                    </div>
                    <div class="flex items-center gap-2">
                      <ElTag type="warning" effect="plain" size="small" class="!px-3 !py-1">
                        {{ scope.row.section?.name || 'غير محدد' }}
                      </ElTag>
                      <span class="text-xs text-gray-500">الشعبة</span>
                    </div>
                  </div>
                </template>
              </ElTableColumn>

              <!-- حالة التخرج -->
              <ElTableColumn label="الحالة" width="120" align="center">
                <template #default>
                  <div class="flex justify-center">
                    <span class="px-3 py-1.5 text-xs font-semibold rounded-full bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-sm">
                      خريج
                    </span>
                  </div>
                </template>
              </ElTableColumn>

              <!-- العمليات -->
              <ElTableColumn label="الإجراءات" width="220" align="center" fixed="right">
                <template #default="scope">
                  <div class="flex items-center justify-center gap-2">
                    <ElTooltip content="عرض التفاصيل" placement="top">
                      <ElButton
                        size="small"
                        type="info"
                        :icon="View"
                        @click="$inertia.get(route('students.show', scope.row.id))"
                        class="!px-3 !py-2"
                      />
                    </ElTooltip>

                    <ElTooltip content="استرجاع الطالب" placement="top">
                      <ElButton
                        type="success"
                        size="small"
                        :icon="Refresh"
                        @click="openRestoreDialog(scope.row)"
                        :loading="form.processing"
                        class="!px-3 !py-2"
                      />
                    </ElTooltip>

                    <ElTooltip content="حذف نهائي" placement="top">
                      <ElButton
                        type="danger"
                        size="small"
                        :icon="Delete"
                        @click="openDeleteDialog(scope.row)"
                        :loading="form.processing"
                        class="!px-3 !py-2"
                      />
                    </ElTooltip>
                  </div>
                </template>
              </ElTableColumn>
            </ElTable>

            <!-- حالة عدم وجود بيانات -->
            <div
              v-if="filteredStudents.length === 0"
              class="py-16 text-center border-t border-gray-100"
            >
              <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center shadow-inner">
                <School class="w-12 h-12 text-gray-400" />
              </div>
              <h3 class="text-xl font-semibold text-gray-700 mb-3">
                لا توجد بيانات
              </h3>
              <p class="text-gray-500 max-w-md mx-auto mb-6">
                {{ search || Object.values(selectedFilters).some(f => f)
                  ? 'لم يتم العثور على خريجين مطابقين للبحث أو الفلاتر المحددة'
                  : 'لا يوجد خريجين مسجلين في النظام حالياً' }}
              </p>
              <button
                v-if="search || Object.values(selectedFilters).some(f => f)"
                @click="clearFilters"
                class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-sm hover:shadow flex items-center gap-2 mx-auto"
              >
                <Refresh class="w-4 h-4" />
                إعادة تعيين البحث
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>

<style scoped>
/* تخصيصات خاصة بالمكون */
.hover-lift {
  transition: all 0.3s ease;
}

.hover-lift:hover {
  transform: translateY(-4px);
  box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
}

/* أنيميشن لظهور العناصر */
@keyframes fade-in {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in {
  animation: fade-in 0.4s ease-out;
}

/* تخصيصات للجدول */
:deep(.el-table) {
  --el-table-border-color: #e5e7eb;
  --el-table-header-bg-color: #f8fafc;
}

:deep(.el-table th) {
  font-weight: 600;
  color: #374151;
  background-color: #f8fafc !important;
}

:deep(.el-table--striped .el-table__body tr.el-table__row--striped td) {
  background-color: #fafbfd !important;
}

:deep(.el-table__row:hover) {
  background-color: #f0f9ff !important;
}

:deep(.el-button) {
  border-radius: 8px !important;
  font-weight: 500 !important;
}

:deep(.el-button--small) {
  padding: 8px 12px !important;
  font-size: 0.8125rem !important;
}

/* تخصيص التاغات */
:deep(.el-tag) {
  font-weight: 600 !important;
  border: none !important;
}

/* تخصيص مربعات الحوار */
:deep(.confirmation-dialog) {
  border-radius: 16px !important;
  overflow: hidden !important;
}

:deep(.confirmation-dialog .el-message-box__content) {
  padding: 24px !important;
}

:deep(.confirmation-dialog .el-message-box__title) {
  font-size: 1.125rem !important;
  font-weight: 700 !important;
  color: #1f2937 !important;
}

:deep(.delete-confirm-btn) {
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
  border: none !important;
  font-weight: 600 !important;
}

:deep(.delete-confirm-btn:hover) {
  background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%) !important;
}

/* تخصيص أدوات التلميح */
:deep(.el-tooltip__trigger) {
  outline: none !important;
}

/* تخصيص الحقول */
select:focus {
  outline: none;
  ring: 2px;
  ring-color: #3b82f6;
}
</style>
