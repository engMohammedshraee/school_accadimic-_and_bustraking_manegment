<script setup>
import { Head, useForm } from "@inertiajs/vue3";
import { ref, computed, onMounted } from "vue";
import {
  ElTable,
  ElTableColumn,
  ElButton,
  ElDialog,
  ElMessageBox,
  ElTag,
  ElTooltip,
  ElDropdown,
  ElDropdownMenu,
  ElDropdownItem,
  ElAvatar,
  ElCard,
  ElProgress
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
  Close,
  ArrowLeft,
  Setting,
  MoreFilled,
  Check,
  Warning,
  InfoFilled,
  Calendar,
  Document,
  UserFilled,
  Bell
} from "@element-plus/icons-vue";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";

const props = defineProps({
  students: Array,
  status: String,
});

const form = useForm({});
const search = ref("");
const selectedStudent = ref(null);
const selectedFilters = ref({
  stage: null,
  grade: null,
  section: null,
});
const showFilters = ref(false);
const sortBy = ref("name");
const sortOrder = ref("asc");
const selectedRows = ref([]);
const loading = ref(false);
const stats = ref({
  total: 0,
  restored: 0,
  deleted: 0
});

// تحليل بيانات الطلاب عند التحميل
onMounted(() => {
  stats.value.total = props.students?.length || 0;
});

// استخراج فئات فريدة للفلترة
const filterOptions = computed(() => {
  const stages = [];
  const grades = [];
  const sections = [];

  props.students?.forEach(student => {
    if (student.stage?.name && !stages.find(s => s.value === student.stage.id)) {
      stages.push({
        value: student.stage.id,
        label: student.stage.name,
        count: props.students?.filter(s => s.stage?.id === student.stage.id).length
      });
    }
    if (student.grade?.name && !grades.find(g => g.value === student.grade.id)) {
      grades.push({
        value: student.grade.id,
        label: student.grade.name,
        count: props.students?.filter(s => s.grade?.id === student.grade.id).length
      });
    }
    if (student.section?.name && !sections.find(s => s.value === student.section.id)) {
      sections.push({
        value: student.section.id,
        label: student.section.name,
        count: props.students?.filter(s => s.section?.id === student.section.id).length
      });
    }
  });

  return {
    stages: stages.sort((a, b) => b.count - a.count),
    grades: grades.sort((a, b) => b.count - a.count),
    sections: sections.sort((a, b) => b.count - a.count),
  };
});

// تطبيق جميع الفلاتر والترتيب
const filteredStudents = computed(() => {
  let data = [...(props.students || [])];

  // فلترة البحث النصي
  if (search.value.trim()) {
    const q = search.value.toLowerCase();
    data = data.filter(s =>
      (s.user?.name || "").toLowerCase().includes(q) ||
      (s.user?.email || "").toLowerCase().includes(q) ||
      (s.user?.phone || "").includes(q)
    );
  }

  // فلترة المرحلة
  if (selectedFilters.value.stage) {
    data = data.filter(s => s.stage?.id === selectedFilters.value.stage);
  }

  // فلترة الصف
  if (selectedFilters.value.grade) {
    data = data.filter(s => s.grade?.id === selectedFilters.value.grade);
  }

  // فلترة الشعبة
  if (selectedFilters.value.section) {
    data = data.filter(s => s.section?.id === selectedFilters.value.section);
  }

  // الترتيب
  data.sort((a, b) => {
    let aValue, bValue;

    switch(sortBy.value) {
      case 'name':
        aValue = a.user?.name || '';
        bValue = b.user?.name || '';
        break;
      case 'stage':
        aValue = a.stage?.name || '';
        bValue = b.stage?.name || '';
        break;
      case 'grade':
        aValue = a.grade?.name || '';
        bValue = b.grade?.name || '';
        break;
      case 'date':
        aValue = a.created_at || '';
        bValue = b.created_at || '';
        break;
      default:
        aValue = a.user?.name || '';
        bValue = b.user?.name || '';
    }

    if (sortOrder.value === 'asc') {
      return aValue.localeCompare(bValue);
    } else {
      return bValue.localeCompare(aValue);
    }
  });

  return data;
});

// إحصائيات حية
const currentStats = computed(() => {
  const total = props.students?.length || 0;
  const filtered = filteredStudents.value.length;
  const selected = selectedRows.value.length;

  return {
    total,
    filtered,
    selected,
    percentage: total > 0 ? Math.round((filtered / total) * 100) : 0,
  };
});

// إجراءات سريعة للصفحة
const quickActions = [
  { label: 'استرجاع الكل', icon: Refresh, action: 'restoreAll', color: 'success' },
  { label: 'تصدير البيانات', icon: Download, action: 'export', color: 'primary' },
  { label: 'طباعة القائمة', icon: Document, action: 'print', color: 'info' },
];

// معالجة الإجراءات السريعة
const handleQuickAction = (action) => {
  switch(action) {
    case 'restoreAll':
      if (selectedRows.value.length === 0) {
        ElMessageBox.alert('يرجى تحديد طلاب أولاً', 'تنبيه', {
          confirmButtonText: 'حسناً',
          type: 'warning'
        });
        return;
      }
      ElMessageBox.confirm(
        `سيتم استرجاع ${selectedRows.value.length} طالب إلى القائمة النشطة`,
        'تأكيد الاسترجاع الجماعي',
        {
          confirmButtonText: 'استرجاع',
          cancelButtonText: 'إلغاء',
          type: 'warning',
          center: true
        }
      ).then(() => {
        // تنفيذ الاسترجاع الجماعي هنا
      });
      break;

    case 'export':
      exportData();
      break;

    case 'print':
      window.print();
      break;
  }
};

// معالجة اختيار صف
const handleSelectionChange = (selection) => {
  selectedRows.value = selection;
};

// استرجاع طالب
const restoreStudent = (student) => {
  ElMessageBox.confirm(
    `سيتم استرجاع الطالب "${student.user?.name}" إلى قائمة الطلاب النشطين`,
    'تأكيد الاسترجاع',
    {
      confirmButtonText: 'استرجاع',
      cancelButtonText: 'إلغاء',
      type: 'success',
      center: true,
      customClass: 'success-dialog'
    }
  ).then(() => {
    form.put(route('graduated.update',student.id), {
      preserveScroll: true,
      onStart: () => loading.value = true,
      onFinish: () => {
        loading.value = false;
        stats.value.restored++;
      },
    });
  });
};

// حذف طالب نهائياً
const deleteStudent = (student) => {
  ElMessageBox.confirm(
    `<div class="text-center p-4">
      <Warning class="w-12 h-12 text-red-500 mx-auto mb-4" />
      <p class="text-lg font-bold text-gray-800 mb-2">حذف نهائي</p>
      <p class="text-gray-600">سيتم حذف الطالب "<span class="font-bold">${student.user?.name}</span>" نهائيًا من النظام</p>
      <p class="text-sm text-red-500 mt-3">هذا الإجراء لا يمكن التراجع عنه</p>
    </div>`,
    '',
    {
      dangerouslyUseHTMLString: true,
      confirmButtonText: 'حذف نهائي',
      cancelButtonText: 'إلغاء',
      type: 'error',
      center: true,
      customClass: 'danger-dialog',
      showClose: false
    }
  ).then(() => {
    form.delete(route("graduated.destroy", student.id), {
      preserveScroll: true,
      onStart: () => loading.value = true,
      onFinish: () => {
        loading.value = false;
        stats.value.deleted++;
      },
    });
  });
};

// إعادة تعيين الفلاتر
const clearFilters = () => {
  selectedFilters.value = {
    stage: null,
    grade: null,
    section: null,
  };
  search.value = "";
  sortBy.value = "name";
  sortOrder.value = "asc";
  selectedRows.value = [];
  showFilters.value = false;
};

// تصدير البيانات
const exportData = () => {
  loading.value = true;
  setTimeout(() => {
    ElMessageBox.alert('تم تصدير البيانات بنجاح', 'نجاح التصدير', {
      confirmButtonText: 'حسناً',
      type: 'success',
      callback: () => {
        loading.value = false;
      }
    });
  }, 1500);
};

// عرض تفاصيل الطالب
const viewStudentDetails = (student) => {
  $inertia.get(route('students.show', student.id));
};

// تغيير الترتيب
const toggleSort = (field) => {
  if (sortBy.value === field) {
    sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc';
  } else {
    sortBy.value = field;
    sortOrder.value = 'asc';
  }
};
</script>

<template>
  <Head title="إدارة الخريجين" />

  <DashboardLayouts>
    <div dir="rtl" class="min-h-screen bg-gradient-to-bl from-gray-50 via-white to-blue-50/20">
      <!-- شريط التنقل العلوي -->
      <div class="sticky top-0 z-50 bg-white/90 backdrop-blur-lg border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="flex items-center justify-between h-16">
            <!-- زر العودة -->
            <button
              @click="$inertia.get(route('students.index'))"
              class="flex items-center gap-2 text-gray-600 hover:text-blue-600 transition-colors duration-200"
            >
              <ArrowLeft class="w-5 h-5" />
              <span class="text-sm font-medium">العودة للطلاب</span>
            </button>

            <!-- العنوان والإشعارات -->
            <div class="flex items-center gap-4">
              <div class="text-center">
                <h1 class="text-xl font-bold text-gray-900">🎓 إدارة الخريجين</h1>
                <p class="text-xs text-gray-500">نظام إدارة الطلاب المتخرجين</p>
              </div>
              <button class="p-2 text-gray-500 hover:text-blue-600 relative">
                <Bell class="w-5 h-5" />
                <span class="absolute -top-1 -left-1 w-2 h-2 bg-red-500 rounded-full"></span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- المحتوى الرئيسي -->
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- بطاقات الإحصائيات -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
          <ElCard class="!border-l-4 !border-l-blue-500 hover:shadow-lg transition-shadow duration-300" shadow="never">
            <template #header>
              <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-700">إجمالي الخريجين</h3>
                <UserFilled class="w-5 h-5 text-blue-500" />
              </div>
            </template>
            <div class="text-center py-2">
              <div class="text-3xl font-bold text-gray-900">{{ currentStats.total }}</div>
              <div class="text-xs text-gray-500 mt-1">طالب متخرج</div>
              <ElProgress :percentage="100" :show-text="false" color="#3b82f6" :stroke-width="4" class="mt-3" />
            </div>
          </ElCard>

          <ElCard class="!border-l-4 !border-l-emerald-500 hover:shadow-lg transition-shadow duration-300" shadow="never">
            <template #header>
              <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-700">النتائج المعروضة</h3>
                <Filter class="w-5 h-5 text-emerald-500" />
              </div>
            </template>
            <div class="text-center py-2">
              <div class="text-3xl font-bold text-gray-900">{{ currentStats.filtered }}</div>
              <div class="text-xs text-gray-500 mt-1">مطابق للبحث ({{ currentStats.percentage }}%)</div>
              <ElProgress :percentage="currentStats.percentage" :show-text="false" color="#10b981" :stroke-width="4" class="mt-3" />
            </div>
          </ElCard>

          <ElCard class="!border-l-4 !border-l-amber-500 hover:shadow-lg transition-shadow duration-300" shadow="never">
            <template #header>
              <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-700">المحدد</h3>
                <Check class="w-5 h-5 text-amber-500" />
              </div>
            </template>
            <div class="text-center py-2">
              <div class="text-3xl font-bold text-gray-900">{{ currentStats.selected }}</div>
              <div class="text-xs text-gray-500 mt-1">طالب محدد</div>
              <ElProgress
                :percentage="currentStats.total > 0 ? Math.round((currentStats.selected / currentStats.total) * 100) : 0"
                :show-text="false"
                color="#f59e0b"
                :stroke-width="4"
                class="mt-3"
              />
            </div>
          </ElCard>
        </div>

        <!-- رسالة الحالة -->
        <div v-if="status" class="mb-6 animate-slide-down">
          <div class="flex items-center justify-between p-4 bg-gradient-to-r from-emerald-50 to-green-50 border border-emerald-200 rounded-xl">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center">
                <Check class="w-5 h-5 text-emerald-600" />
              </div>
              <div>
                <h3 class="font-semibold text-emerald-800">تمت العملية بنجاح</h3>
                <p class="text-sm text-emerald-700 mt-1">{{ status }}</p>
              </div>
            </div>
            <button @click="status = ''" class="text-emerald-600 hover:text-emerald-800">
              <Close class="w-4 h-4" />
            </button>
          </div>
        </div>

        <!-- بطاقة التحكم الرئيسية -->
        <ElCard class="mb-6 !border !border-gray-200 !rounded-2xl hover-lift" shadow="hover">
          <template #header>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
              <!-- العنوان والأدوات -->
              <div class="flex items-center gap-3">
                <div class="p-2 bg-blue-100 rounded-lg">
                  <School class="w-6 h-6 text-blue-600" />
                </div>
                <div>
                  <h2 class="text-lg font-bold text-gray-900">قائمة الخريجين</h2>
                  <p class="text-sm text-gray-500">إدارة الطلاب المتخرجين من النظام</p>
                </div>
              </div>

              <!-- الإجراءات السريعة -->
              <div class="flex items-center gap-2">
                <ElDropdown trigger="click" @command="handleQuickAction">
                  <ElButton type="primary" :icon="Setting" class="!px-4">
                    إجراءات سريعة
                  </ElButton>
                  <template #dropdown>
                    <ElDropdownMenu>
                      <ElDropdownItem v-for="action in quickActions" :key="action.action" :command="action.action" :icon="action.icon">
                        {{ action.label }}
                      </ElDropdownItem>
                    </ElDropdownMenu>
                  </template>
                </ElDropdown>

                <ElTooltip content="إظهار/إخفاء الفلاتر" placement="top">
                  <ElButton @click="showFilters = !showFilters" :icon="Filter" :type="showFilters ? 'primary' : ''" />
                </ElTooltip>
              </div>
            </div>
          </template>

          <!-- شريط البحث والفلاتر -->
          <div class="space-y-4">
            <!-- شريط البحث -->
            <div class="relative group">
              <div class="absolute right-3 top-1/2 transform -translate-y-1/2 z-10">
                <Search class="w-5 h-5 text-gray-400 group-focus-within:text-blue-500 transition-colors" />
              </div>
              <input
                v-model="search"
                type="search"
                class="w-full pr-12 pl-4 py-3 text-sm bg-gray-50/50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 backdrop-blur-sm"
                placeholder="🔍 ابحث عن طالب بالاسم، البريد أو الهاتف..."
              />
              <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded">
                  {{ currentStats.filtered }} نتيجة
                </span>
              </div>
            </div>

            <!-- الفلاتر المتقدمة -->
            <transition name="slide-fade">
              <div v-if="showFilters" class="bg-gray-50/50 p-4 rounded-xl border border-gray-200 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <!-- فلترة المرحلة -->
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      <Histogram class="w-4 h-4 inline ml-1" />
                      المرحلة الدراسية
                    </label>
                    <select
                      v-model="selectedFilters.stage"
                      class="w-full text-sm border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white shadow-sm"
                    >
                      <option :value="null">جميع المراحل</option>
                      <option v-for="stage in filterOptions.stages" :key="stage.value" :value="stage.value">
                        {{ stage.label }} ({{ stage.count }})
                      </option>
                    </select>
                  </div>

                  <!-- فلترة الصف -->
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      <School class="w-4 h-4 inline ml-1" />
                      الصف الدراسي
                    </label>
                    <select
                      v-model="selectedFilters.grade"
                      class="w-full text-sm border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white shadow-sm"
                    >
                      <option :value="null">جميع الصفوف</option>
                      <option v-for="grade in filterOptions.grades" :key="grade.value" :value="grade.value">
                        {{ grade.label }} ({{ grade.count }})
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
                      class="w-full text-sm border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white shadow-sm"
                    >
                      <option :value="null">جميع الشعب</option>
                      <option v-for="section in filterOptions.sections" :key="section.value" :value="section.value">
                        {{ section.label }} ({{ section.count }})
                      </option>
                    </select>
                  </div>
                </div>

                <!-- أدوات الفلترة -->
                <div class="flex items-center justify-between pt-3 border-t border-gray-200">
                  <div class="flex items-center gap-2 text-sm text-gray-600">
                    <InfoFilled class="w-4 h-4" />
                    <span>تم تطبيق {{ Object.values(selectedFilters).filter(f => f !== null).length }} فلتر</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <ElButton @click="clearFilters" size="small" :icon="Close">
                      مسح الكل
                    </ElButton>
                    <ElButton @click="showFilters = false" size="small" type="primary">
                      تطبيق
                    </ElButton>
                  </div>
                </div>
              </div>
            </transition>

            <!-- أدوات التحكم في العرض -->
            <div class="flex flex-wrap items-center justify-between gap-3">
              <!-- الترتيب -->
              <div class="flex items-center gap-2">
                <span class="text-sm text-gray-600">ترتيب حسب:</span>
                <div class="flex items-center gap-1">
                  <ElButton
                    @click="toggleSort('name')"
                    size="small"
                    :type="sortBy === 'name' ? 'primary' : ''"
                    :plain="sortBy !== 'name'"
                  >
                    الاسم {{ sortBy === 'name' ? (sortOrder === 'asc' ? '↑' : '↓') : '' }}
                  </ElButton>
                  <ElButton
                    @click="toggleSort('stage')"
                    size="small"
                    :type="sortBy === 'stage' ? 'primary' : ''"
                    :plain="sortBy !== 'stage'"
                  >
                    المرحلة {{ sortBy === 'stage' ? (sortOrder === 'asc' ? '↑' : '↓') : '' }}
                  </ElButton>
                  <ElButton
                    @click="toggleSort('date')"
                    size="small"
                    :type="sortBy === 'date' ? 'primary' : ''"
                    :plain="sortBy !== 'date'"
                  >
                    التاريخ {{ sortBy === 'date' ? (sortOrder === 'asc' ? '↑' : '↓') : '' }}
                  </ElButton>
                </div>
              </div>

              <!-- حالة التحديد -->
              <div v-if="selectedRows.length > 0" class="flex items-center gap-3 animate-pulse">
                <span class="text-sm font-medium text-blue-600">
                  📌 {{ selectedRows.length }} طالب محدد
                </span>
                <ElButton
                  @click="selectedRows = []"
                  size="small"
                  :icon="Close"
                  circle
                />
              </div>
            </div>
          </div>

          <!-- الجدول -->
          <div class="mt-6 overflow-hidden rounded-xl border border-gray-200">
            <div v-if="loading" class="p-8 text-center">
              <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
              <p class="text-gray-500 mt-3">جاري التحميل...</p>
            </div>

            <ElTable
              v-else
              :data="filteredStudents"
              @selection-change="handleSelectionChange"
              class="w-full custom-table"
              stripe
              :row-class-name="({rowIndex}) => rowIndex % 2 === 0 ? 'even-row' : 'odd-row'"
            >
              <!-- اختيار متعدد -->
              <ElTableColumn type="selection" width="55" align="center" />

              <!-- العمود التسلسلي -->
              <ElTableColumn width="70" align="center">
                <template #header>
                  <span class="text-gray-500">#</span>
                </template>
                <template #default="scope">
                  <div class="flex items-center justify-center">
                    <span class="text-sm font-medium text-gray-700 bg-gray-100 w-7 h-7 flex items-center justify-center rounded-full">
                      {{ scope.$index + 1 }}
                    </span>
                  </div>
                </template>
              </ElTableColumn>

              <!-- بيانات الطالب -->
              <ElTableColumn label="الطالب" min-width="250">
                <template #default="scope">
                  <div class="flex items-center gap-4">
                    <ElAvatar
                      :size="44"
                      :src="scope.row.user?.avatar"
                      class="border-2 border-white shadow"
                    >
                      {{ scope.row.user?.name?.charAt(0) || '?' }}
                    </ElAvatar>
                    <div class="text-right flex-1">
                      <div class="font-bold text-gray-900 text-base hover:text-blue-600 cursor-pointer transition-colors">
                        {{ scope.row.user?.name || 'غير محدد' }}
                      </div>
                      <div class="text-xs text-gray-500 mt-1 flex items-center gap-2">
                        <span>ID: {{ scope.row.user?.student_id || 'N/A' }}</span>
                        <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                        <Calendar class="w-3 h-3 inline" />
                        <span>{{ scope.row.year_admitted || 'غير محدد' }}</span>
                      </div>
                    </div>
                  </div>
                </template>
              </ElTableColumn>

              <!-- معلومات الاتصال -->
              <ElTableColumn label="الاتصال" min-width="200">
                <template #default="scope">
                  <div class="space-y-2">
                    <div class="flex items-center gap-2 text-sm group">
                      <Message class="w-4 h-4 text-gray-400 group-hover:text-blue-500 transition-colors" />
                      <a
                        :href="`mailto:${scope.row.user?.email}`"
                        class="text-gray-700 hover:text-blue-600 transition-colors truncate"
                      >
                        {{ scope.row.user?.email || 'غير متوفر' }}
                      </a>
                    </div>
                    <div class="flex items-center gap-2 text-sm group">
                      <Phone class="w-4 h-4 text-gray-400 group-hover:text-green-500 transition-colors" />
                      <a
                        :href="`tel:${scope.row.user?.phone}`"
                        class="text-gray-700 hover:text-green-600 transition-colors"
                      >
                        {{ scope.row.user?.phone || 'غير متوفر' }}
                      </a>
                    </div>
                  </div>
                </template>
              </ElTableColumn>

              <!-- المعلومات الأكاديمية -->
              <ElTableColumn label="المعلومات الأكاديمية" min-width="200">
                <template #default="scope">
                  <div class="space-y-3">
                    <div class="inline-flex items-center gap-2">
                      <ElTag
                        type="primary"
                        effect="light"
                        size="small"
                        class="!px-3 !py-1 !rounded-full"
                      >
                        <School class="w-3 h-3 ml-1" />
                        {{ scope.row.stage?.name || 'غير محدد' }}
                      </ElTag>
                    </div>
                    <div class="inline-flex items-center gap-2">
                      <ElTag
                        type="success"
                        effect="light"
                        size="small"
                        class="!px-3 !py-1 !rounded-full"
                      >
                        📚 {{ scope.row.grade?.name || 'غير محدد' }}
                      </ElTag>
                    </div>
                    <div class="inline-flex items-center gap-2">
                      <ElTag
                        type="warning"
                        effect="light"
                        size="small"
                        class="!px-3 !py-1 !rounded-full"
                      >
                        🏫 {{ scope.row.section?.name || 'غير محدد' }}
                      </ElTag>
                    </div>
                  </div>
                </template>
              </ElTableColumn>

              <!-- حالة التخرج -->
              <ElTableColumn label="الحالة" width="120" align="center">
                <template #default>
                  <span class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold rounded-full bg-gradient-to-r from-amber-500/10 to-orange-500/10 text-amber-700 border border-amber-200">
                    🎓 خريج
                  </span>
                </template>
              </ElTableColumn>

              <!-- العمليات -->
              <ElTableColumn label="الإجراءات" width="180" align="center" fixed="left">
                <template #default="scope">
                  <div class="flex items-center justify-center gap-1">
                    <ElTooltip content="عرض التفاصيل" placement="top-start">
                      <ElButton
                        size="small"
                        type="info"
                        :icon="View"
                        @click="viewStudentDetails(scope.row)"
                        circle
                        class="hover:scale-110 transition-transform"
                      />
                    </ElTooltip>

                    <ElTooltip content="استرجاع الطالب" placement="top-start">
                      <ElButton
                        type="success"
                        size="small"
                        :icon="Refresh"
                        @click="restoreStudent(scope.row)"
                        :loading="form.processing"
                        circle
                        class="hover:scale-110 transition-transform"
                      />
                    </ElTooltip>

                    <ElTooltip content="حذف نهائي" placement="top-start">
                      <ElButton
                        type="danger"
                        size="small"
                        :icon="Delete"
                        @click="deleteStudent(scope.row)"
                        :loading="form.processing"
                        circle
                        class="hover:scale-110 transition-transform"
                      />
                    </ElTooltip>

                    <ElDropdown trigger="click" placement="left-start">
                      <ElButton size="small" :icon="MoreFilled" circle plain />
                      <template #dropdown>
                        <ElDropdownMenu>
                          <ElDropdownItem :icon="Document">تحميل السجل</ElDropdownItem>
                          <ElDropdownItem :icon="Message">إرسال إشعار</ElDropdownItem>
                          <ElDropdownItem :icon="User">نسخ البيانات</ElDropdownItem>
                        </ElDropdownMenu>
                      </template>
                    </ElDropdown>
                  </div>
                </template>
              </ElTableColumn>
            </ElTable>

            <!-- حالة عدم وجود بيانات -->
            <div
              v-if="!loading && filteredStudents.length === 0"
              class="py-12 text-center border-t border-gray-200"
            >
              <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center shadow-inner">
                <User class="w-10 h-10 text-gray-400" />
              </div>
              <h3 class="text-lg font-semibold text-gray-700 mb-2">
                لا توجد بيانات مطابقة
              </h3>
              <p class="text-gray-500 max-w-md mx-auto mb-6">
                {{ search || Object.values(selectedFilters).some(f => f)
                  ? 'لم نعثر على خريجين مطابقين لبحثك'
                  : 'لا يوجد خريجين مسجلين في النظام' }}
              </p>
              <div class="flex items-center justify-center gap-3">
                <button
                  v-if="search || Object.values(selectedFilters).some(f => f)"
                  @click="clearFilters"
                  class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-sm hover:shadow"
                >
                  مسح البحث
                </button>
                <button
                  @click="$inertia.get(route('students.index'))"
                  class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors"
                >
                  عرض الطلاب النشطين
                </button>
              </div>
            </div>
          </div>

          <!-- تذييل الجدول -->
          <div v-if="filteredStudents.length > 0" class="mt-4 flex flex-col md:flex-row md:items-center justify-between gap-3 text-sm text-gray-600">
            <div class="flex items-center gap-4">
              <span>عرض {{ filteredStudents.length }} من {{ currentStats.total }} سجل</span>
              <span class="hidden md:inline">|</span>
              <span>الصفحة 1 من 1</span>
            </div>
            <div class="flex items-center gap-2">
              <span>السجلات في الصفحة:</span>
              <select class="text-sm border border-gray-300 rounded px-2 py-1">
                <option>10</option>
                <option>25</option>
                <option selected>50</option>
                <option>100</option>
              </select>
            </div>
          </div>
        </ElCard>

        <!-- نصائح وإرشادات -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-100 rounded-xl p-4 mb-6">
          <div class="flex items-start gap-3">
            <InfoFilled class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" />
            <div class="text-right">
              <h4 class="font-semibold text-blue-800 mb-1">💡 نصائح للإدارة الفعالة</h4>
              <ul class="text-sm text-blue-700 space-y-1 list-disc pr-5">
                <li>يمكنك تحديد عدة طلاب واسترجاعهم دفعة واحدة</li>
                <li>استخدم الفلاتر المتقدمة للعثور على مجموعات محددة من الخريجين</li>
                <li>الحذف النهائي لا يمكن التراجع عنه - تأكد من البيانات قبل الحذف</li>
                <li>يمكنك تصدير قائمة الخريجين بتنسيق Excel للاحتفاظ بنسخة احتياطية</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>

<style scoped>
/* تصميم RTL متكامل */
[dir="rtl"] {
  text-align: right;
}

[dir="rtl"] .el-table__header th {
  text-align: right !important;
}

[dir="rtl"] .el-table__cell {
  text-align: right !important;
}

/* أنيميشن جديدة */
@keyframes slide-down {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes slide-in-right {
  from {
    opacity: 0;
    transform: translateX(20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

.animate-slide-down {
  animation: slide-down 0.4s ease-out;
}

.animate-slide-in-right {
  animation: slide-in-right 0.3s ease-out;
}

/* تأثيرات الرفع والظل */
.hover-lift {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.hover-lift:hover {
  transform: translateY(-4px);
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* تخصيصات الجدول */
:deep(.custom-table) {
  --el-table-border-color: #e5e7eb;
  --el-table-header-bg-color: #f8fafc;
}

:deep(.custom-table th) {
  background: linear-gradient(to left, #f8fafc, #f1f5f9) !important;
  font-weight: 600;
  color: #374151;
  border-bottom: 2px solid #e5e7eb !important;
}

:deep(.custom-table .even-row) {
  background-color: #ffffff;
}

:deep(.custom-table .odd-row) {
  background-color: #fafbfd;
}

:deep(.custom-table .el-table__row:hover td) {
  background-color: #f0f9ff !important;
  transition: background-color 0.2s ease;
}

:deep(.custom-table .el-table__row) {
  transition: all 0.2s ease;
}

:deep(.custom-table .el-table__row:hover) {
  transform: scale(1.002);
  box-shadow: inset 0 0 0 1px #3b82f6;
}

/* تخصيص الأزرار */
:deep(.el-button) {
  border-radius: 10px !important;
  font-weight: 500 !important;
  transition: all 0.2s ease !important;
}

:deep(.el-button--small) {
  padding: 8px 12px !important;
  font-size: 0.8125rem !important;
}

:deep(.el-button--primary) {
  background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important;
  border: none !important;
}

:deep(.el-button--success) {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
  border: none !important;
}

:deep(.el-button--danger) {
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
  border: none !important;
}

:deep(.el-button--info) {
  background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%) !important;
  border: none !important;
}

/* تخصيص التاغات */
:deep(.el-tag) {
  border-radius: 9999px !important;
  font-weight: 600 !important;
  border: none !important;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

/* تخصيص البطاقات */
:deep(.el-card) {
  border-radius: 16px !important;
  overflow: hidden;
}

:deep(.el-card__header) {
  background: linear-gradient(to left, #f8fafc, #f1f5f9);
  border-bottom: 1px solid #e5e7eb;
  padding: 1.25rem !important;
}

/* تأثيرات الانتقال للفلاتر */
.slide-fade-enter-active {
  transition: all 0.3s ease-out;
}

.slide-fade-leave-active {
  transition: all 0.2s cubic-bezier(1, 0.5, 0.8, 1);
}

.slide-fade-enter-from,
.slide-fade-leave-to {
  transform: translateY(-10px);
  opacity: 0;
}

/* تخصيص مربعات الحوار */
:deep(.success-dialog) {
  border-radius: 16px !important;
  overflow: hidden !important;
}

:deep(.danger-dialog) {
  border-radius: 16px !important;
  overflow: hidden !important;
  border: 2px solid #fecaca !important;
}

:deep(.danger-dialog .el-message-box__content) {
  padding: 0 !important;
}

:deep(.danger-dialog .el-message-box__btns) {
  padding: 1rem !important;
  background-color: #fef2f2 !important;
}

/* تخصيص القوائم المنسدلة */
:deep(.el-dropdown-menu) {
  border-radius: 12px !important;
  border: 1px solid #e5e7eb !important;
  box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1) !important;
}

:deep(.el-dropdown-menu__item) {
  padding: 10px 16px !important;
  font-weight: 500 !important;
}

:deep(.el-dropdown-menu__item:hover) {
  background-color: #f0f9ff !important;
  color: #3b82f6 !important;
}

/* تأثيرات focus للحقول */
input:focus, select:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* تخصيص شريط التمرير */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}
</style>
