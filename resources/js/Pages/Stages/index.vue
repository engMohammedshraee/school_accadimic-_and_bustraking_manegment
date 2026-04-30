<template>
  <DashboardLayouts>

    <Banner/>
       <!-- <div class="text-red-500 bg-black">
        {{ props.status }}
      </div> -->
    <div dir="rtl">
   <div  class="mb-8">
      <!-- Breadcrumb -->
      <nav class="flex mb-4" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 rtl:space-x-reverse">
          <li class="inline-flex items-center">
            <a
              href="#"
              class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600"
            >
              <el-icon class="w-4 h-4 me-2.5"><HomeFilled /></el-icon>
              الرئيسية
            </a>
          </li>
          <li aria-current="page">
            <div class="flex items-center">
              <el-icon class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1">
                <ArrowRight />
              </el-icon>
              <span class="ms-1 text-sm font-medium text-gray-500 md:ms-2">
                المراحل الدراسية
              </span>
            </div>
          </li>
        </ol>
      </nav>

   

      <!-- Page Header -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            المراحل الدراسية
          </h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            إدارة جميع المراحل الدراسية في المدرسة
          </p>
        </div>

        <div class="flex flex-wrap gap-3">
          <el-button type="primary" @click="showCreateModal = true" class="gap-2">
            <el-icon><Plus /></el-icon>
            إضافة مرحلة جديدة
          </el-button>
        </div>
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
      <div
        class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6 shadow"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
              إجمالي المراحل
            </p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">
              {{ stages.length }}
            </p>
          </div>
          <div
            class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900 flex items-center justify-center"
          >
            <el-icon class="w-6 h-6 text-blue-600 dark:text-blue-300">
              <School />
            </el-icon>
          </div>
        </div>
      </div>

      <div
        class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6 shadow"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
              إجمالي الصفوف
            </p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">
              {{ totalGrades }}
            </p>
          </div>
          <div
            class="w-12 h-12 rounded-lg bg-green-100 dark:bg-green-900 flex items-center justify-center"
          >
            <el-icon class="w-6 h-6 text-green-600 dark:text-green-300">
              <DataBoard />
            </el-icon>
          </div>
        </div>
      </div>

      <div
        class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6 shadow"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
              المتوسط
            </p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-2">
              {{ averageGradesPerStage }}
            </p>
          </div>
          <div
            class="w-12 h-12 rounded-lg bg-purple-100 dark:bg-purple-900 flex items-center justify-center"
          >
            <el-icon class="w-6 h-6 text-purple-600 dark:text-purple-300">
              <TrendCharts />
            </el-icon>
          </div>
        </div>
      </div>

      <div
        class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6 shadow"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
              الحالة
            </p>
            <div class="mt-2">
              <span
                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300"
              >
                <el-icon class="w-4 h-4 me-1"><CircleCheckFilled /></el-icon>
                نشط
              </span>
            </div>
          </div>
          <div
            class="w-12 h-12 rounded-lg bg-yellow-100 dark:bg-yellow-900 flex items-center justify-center"
          >
            <el-icon class="w-6 h-6 text-yellow-600 dark:text-yellow-300">
              <View />
            </el-icon>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div
      class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow"
    >
      <!-- Table Header -->
      <div class="p-6 border-b border-gray-200 dark:border-gray-700">
        <div
          class="flex flex-col md:flex-row md:items-center justify-between gap-4"
        >
          <div>
            <h5 class="text-xl font-semibold text-gray-900 dark:text-white">
              قائمة المراحل الدراسية
            </h5>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
              عرض جميع المراحل مع عدد الصفوف في كل مرحلة
            </p>
          </div>

          <div class="flex items-center gap-3">
            <div class="relative">
              <el-input
                v-model="searchQuery"
                placeholder="ابحث عن مرحلة..."
                class="w-full md:w-64"
                clearable
              >
                <template #prefix>
                  <el-icon><Search /></el-icon>
                </template>
              </el-input>
            </div>

            <el-button type="info" @click="toggleView" class="gap-2">
              <el-icon><Grid /></el-icon>
              تغيير العرض
            </el-button>
          </div>
        </div>
      </div>

      <!-- Table View -->
      <div v-if="!isGridView" class="p-6">
        <div
          class="relative overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700"
        >
          <table
            class="w-full text-sm text-right text-gray-500 dark:text-gray-400"
          >
            <thead
              class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"
            >
              <tr>
                <th scope="col" class="px-6 py-3 text-center">#</th>
                <th scope="col" class="px-6 py-3">اسم المرحلة</th>
                <th scope="col" class="px-6 py-3">عدد الصفوف</th>
                <th scope="col" class="px-6 py-3">تاريخ الإنشاء</th>
                <th scope="col" class="px-6 py-3 text-center">الحالة</th>
                <th scope="col" class="px-6 py-3 text-center">العمليات</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="(stage, index) in filteredStages"
                :key="stage.id"
                class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600"
              >
                <td
                  class="px-6 py-4 text-center font-medium text-gray-900 whitespace-nowrap dark:text-white"
                >
                  {{ index + 1 }}
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-3">
                    <div
                      class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900 flex items-center justify-center"
                    >
                      <el-icon class="w-5 h-5 text-blue-600 dark:text-blue-300">
                        <School />
                      </el-icon>
                    </div>
                    <div>
                      <div class="font-medium text-gray-900 dark:text-white">
                        {{ stage.name }}
                      </div>
                      <div class="text-xs text-gray-500">
                        {{ stage.notes || 'لا يوجد وصف' }}
                      </div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-2">
                    <span class="font-semibold text-gray-900 dark:text-white">
                      {{ stage.grades_count }}
                    </span>
                    <span class="text-xs text-gray-500">صف</span>
                  </div>
                </td>
                <td class="px-6 py-4">
                  {{ formatDate(stage.created_at) }}
                </td>
                <td class="px-6 py-4">
                  <div class="flex justify-center gap-2">
                    <el-button
                      type="primary"
                      size="small"
                      @click="openEditModal(stage)"
                      class="gap-1"
                      :title="'التفاصيل'"
                    >
                      <el-icon><View /></el-icon>
                      عرض
                    </el-button>

                    <el-button
                      type="warning"
                      size="small"
                      @click="openEditModal(stage)"
                      class="gap-1"
                      :title="'تعديل'"
                    >
                      <el-icon><Edit /></el-icon>
                      تعديل
                    </el-button>

                    <el-button
                      type="danger"
                      size="small"
                      @click="openDeleteModal(stage)"
                      class="gap-1"
                      :title="'حذف'"
                    >
                      <el-icon><Delete /></el-icon>
                      حذف
                    </el-button>
                  </div>
                </td>
              </tr>

              <!-- Empty State -->
              <tr v-if="filteredStages.length === 0">
                <td colspan="6" class="px-6 py-12 text-center">
                  <div
                    class="flex flex-col items-center justify-center gap-3"
                  >
                    <div
                      class="w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center"
                    >
                      <el-icon class="w-8 h-8 text-gray-400">
                        <DataBoard />
                      </el-icon>
                    </div>
                    <div>
                      <h3
                        class="text-lg font-medium text-gray-900 dark:text-white"
                      >
                        لا توجد مراحل
                      </h3>
                      <p class="text-gray-500 dark:text-gray-400">
                        لم يتم إضافة أي مراحل دراسية بعد
                      </p>
                    </div>
                    <el-button
                      type="primary"
                      @click="showCreateModal = true"
                      class="mt-2"
                    >
                      <el-icon><Plus /></el-icon>
                      إضافة أول مرحلة
                    </el-button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Grid View -->
      <div v-else class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div
            v-for="stage in filteredStages"
            :key="stage.id"
            class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow hover:shadow-lg transition-shadow"
          >
            <div class="p-6">
              <div class="flex items-start justify-between mb-4">
                <div
                  class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900 flex items-center justify-center"
                >
                  <el-icon class="w-6 h-6 text-blue-600 dark:text-blue-300">
                    <School />
                  </el-icon>
                </div>
                <span
                  :class="[
                    'inline-flex items-center px-3 py-1 rounded-full text-sm font-medium',
                    stage.is_active
                      ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300'
                      : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300'
                  ]"
                >
                  {{ stage.is_active ? 'نشط' : 'غير نشط' }}
                </span>
              </div>

              <h3
                class="text-lg font-semibold text-gray-900 dark:text-white mb-2"
              >
                {{ stage.name }}
              </h3>

              <p
                class="text-gray-500 dark:text-gray-400 text-sm mb-4"
              >
                {{ stage.notes || 'لا يوجد وصف للمرحلة' }}
              </p>

              <div
                class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400 mb-6"
              >
                <div class="flex items-center gap-1">
                  <el-icon class="w-4 h-4"><Calendar /></el-icon>
                  <span>{{ formatDate(stage.created_at) }}</span>
                </div>
                <div class="flex items-center gap-1">
                  <el-icon class="w-4 h-4"><User /></el-icon>
                  <span>{{ stage.grades_count }} صف</span>
                </div>
              </div>

              <div class="flex gap-2">
                <el-button
                  type="primary"
                  size="small"
                  @click="openViewModal(stage)"
                  class="flex-1 gap-1"
                >
                  <el-icon><View /></el-icon>
                  عرض
                </el-button>

                <el-button
                  type="warning"
                  size="small"
                  @click="openEditModal(stage)"
                  class="flex-1 gap-1"
                >
                  <el-icon><Edit /></el-icon>
                  تعديل
                </el-button>

                <el-button
                  type="danger"
                  size="small"
                  @click="openDeleteModal(stage)"
                  class="flex-1 gap-1"
                >
                  <el-icon><Delete /></el-icon>
                  حذف
                </el-button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div
        v-if="filteredStages.length > 0"
        class="p-4 border-t border-gray-200 dark:border-gray-700"
      >
        <div
          class="flex flex-col md:flex-row md:items-center justify-between gap-4"
        >
          <span class="text-sm text-gray-500 dark:text-gray-400">
            عرض {{ filteredStages.length }} من {{ stages.length }} مرحلة
          </span>

          <div class="flex items-center gap-2">
            <el-pagination
              v-model:current-page="currentPage"
              v-model:page-size="pageSize"
              :page-sizes="[10, 20, 50, 100]"
              :small="true"
              layout="total, sizes, prev, pager, next"
              :total="stages.length"
              @size-change="handleSizeChange"
              @current-change="handleCurrentChange"
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Create Stage Modal -->
    <el-dialog
      v-model="showCreateModal"
      title="إضافة مرحلة جديدة"
      width="500px"
      :before-close="handleClose"
      custom-class="rounded-2xl"
    >
      <el-form
        :model="createForm"
        ref="createFormRef"
        label-position="top"
        @submit.prevent="submitCreateForm"
        class="space-y-4"
      >
        <el-form-item
          label="اسم المرحلة"
          prop="name"
          :rules="[
            { required: true, message: 'اسم المرحلة مطلوب', trigger: 'blur' }
          ]"
          :error="validationErrors.name"
        >
          <el-input
            v-model="createForm.name"
            placeholder="أدخل اسم المرحلة"
            size="large"
          />
        </el-form-item>

        <el-form-item label="الوصف" prop="notes">
          <el-input
            v-model="createForm.notes"
            type="textarea"
            :rows="3"
            placeholder="أدخل وصفاً للمرحلة"
            maxlength="500"
            show-word-limit
          />
        </el-form-item>

        <el-form-item label="الحالة">
          <el-switch
            v-model="createForm.is_active"
            active-text="نشط"
            inactive-text="غير نشط"
          />
        </el-form-item>
      </el-form>

      <template #footer>
        <span class="dialog-footer">
          <el-button @click="showCreateModal = false">إلغاء</el-button>
          <el-button type="primary" @click="submitCreateForm" :loading="isSubmitting">
            حفظ
          </el-button>
        </span>
      </template>
    </el-dialog>

    <!-- Edit Stage Modal -->
    <el-dialog
      v-model="showEditModal"
      title="تعديل المرحلة"
      width="500px"
      custom-class="rounded-2xl"
    >
      <el-form
        :model="editForm"
        ref="editFormRef"
        label-position="top"
        @submit.prevent="submitEditForm"
        class="space-y-4"
      >
        <input type="hidden" v-model="editForm.id" />

        <el-form-item
          label="اسم المرحلة"
          prop="name"
          :rules="[
            { required: true, message: 'اسم المرحلة مطلوب', trigger: 'blur' }
          ]"
        >
          <el-input
            v-model="editForm.name"
            placeholder="أدخل اسم المرحلة"
            size="large"
          />
        </el-form-item>

        <el-form-item label="الوصف" prop="notes">
          <el-input
            v-model="editForm.notes"
            type="textarea"
            :rows="3"
            placeholder="أدخل وصفاً للمرحلة"
            maxlength="500"
            show-word-limit
          />
        </el-form-item>

        <el-form-item label="الحالة">
          <el-switch
            v-model="editForm.is_active"
            active-text="نشط"
            inactive-text="غير نشط"
          />
        </el-form-item>
      </el-form>

      <template #footer>
        <span class="dialog-footer">
          <el-button @click="showEditModal = false">إلغاء</el-button>
          <el-button type="primary" @click="submitEditForm" :loading="isSubmitting">
            تحديث
          </el-button>
        </span>
      </template>
    </el-dialog>

    <!-- Delete Confirmation Modal -->
    <el-dialog
      v-model="showDeleteModal"
      title="تأكيد الحذف"
      width="400px"
      custom-class="rounded-2xl"
    >
      <div class="text-center">
        <div
          class="mx-auto w-16 h-16 flex items-center justify-center rounded-full bg-red-100 mb-4"
        >
          <el-icon class="w-8 h-8 text-red-600"><Warning /></el-icon>
        </div>

        <h3 class="text-lg font-semibold text-gray-900 mb-2">
          هل أنت متأكد من الحذف؟
        </h3>
        <p class="text-gray-500 mb-6">
          سيتم حذف المرحلة "{{ deleteStageName }}" بشكل نهائي.
          <br />
          هذا الإجراء لا يمكن التراجع عنه.
        </p>
      </div>

      <template #footer>
        <span class="dialog-footer">
          <el-button @click="showDeleteModal = false">إلغاء</el-button>
          <el-button type="danger" @click="submitDeleteForm" :loading="isDeleting">
            نعم، احذف
          </el-button>
        </span>
      </template>
    </el-dialog>

    <!-- View Stage Details Modal -->
    <el-dialog
      v-model="showViewModal"
      title="تفاصيل المرحلة"
      width="600px"
      custom-class="rounded-2xl"
    >
      <div v-if="selectedStage" class="space-y-6">
        <!-- Stage Info -->
        <div class="flex items-start gap-4">
          <div
            class="w-16 h-16 rounded-xl bg-blue-100 dark:bg-blue-900 flex items-center justify-center"
          >
            <el-icon class="w-8 h-8 text-blue-600 dark:text-blue-300">
              <School />
            </el-icon>
          </div>

          <div class="flex-1">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">
              {{ selectedStage.name }}
            </h3>
            <p class="text-gray-500 dark:text-gray-400 mt-1">
              {{ selectedStage.notes || 'لا يوجد وصف' }}
            </p>

            <div class="flex items-center gap-4 mt-4">
              <span
                class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400"
              >
                <el-icon class="w-4 h-4 me-1"><Calendar /></el-icon>
                {{ formatDate(selectedStage.created_at) }}
              </span>
            </div>
          </div>
        </div>

        <!-- Grades Count -->
        <div class="bg-gray-50 dark:bg-gray-700 rounded-xl p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                عدد الصفوف
              </p>
              <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                {{ selectedStage.grades_count }}
              </p>
            </div>
            <el-icon class="w-8 h-8 text-blue-500"><DataBoard /></el-icon>
          </div>
        </div>

        <!-- Actions -->
        <div
          class="flex gap-3 pt-4 border-t border-gray-200 dark:border-gray-700"
        >
          <el-button
            type="warning"
            @click="openEditModal(selectedStage)"
            class="flex-1 gap-2"
          >
            <el-icon><Edit /></el-icon>
            تعديل المرحلة
          </el-button>

          <el-button
            type="danger"
            @click="openDeleteModal(selectedStage)"
            class="flex-1 gap-2"
          >
            <el-icon><Delete /></el-icon>
            حذف المرحلة
          </el-button>
        </div>
      </div>
    </el-dialog>
    </div>
    <!-- Header Section -->
 
  </DashboardLayouts>
</template>

<script setup>
    import Banner from '@/Components/Banner.vue'
import { ref, computed, reactive, onMounted } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import {
  HomeFilled,
  ArrowRight,
  Plus,
  Download,
  School,
  DataBoard,
  View,
  Edit,
  Delete,
  Search,
  Grid,
  Calendar,
  User,
  Warning,
  CircleCheckFilled,
  CircleCloseFilled,
  TrendCharts
} from '@element-plus/icons-vue'

import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'

// Props
const props = defineProps({
  stages: {
    type: Array,
    required: true,
    default: () => []
  },
  // status: String
})

// Inertia page (للحصول على أخطاء الريكويست)
const page = usePage()
const validationErrors = computed(() => page.props.errors || {})

// Reactive States
const showCreateModal = ref(false)
const showEditModal = ref(false)
const showDeleteModal = ref(false)
const showViewModal = ref(false)
const isSubmitting = ref(false)
const isDeleting = ref(false)
const isGridView = ref(false)
const searchQuery = ref('')
const currentPage = ref(1)
const pageSize = ref(10)
const selectedStage = ref(null)

// Forms
const createForm = reactive({
  name: '',
  notes: '',
  is_active: true
})

const editForm = reactive({
  id: '',
  name: '',
  notes: '',
  is_active: true
})

const deleteForm = reactive({
  id: '',
  name: ''
})

// Computed
const stages = computed(() => props.stages)

const totalGrades = computed(() => {
  return props.stages.reduce((sum, stage) => sum + stage.grades_count, 0)
})

const averageGradesPerStage = computed(() => {
  if (props.stages.length === 0) return 0
  return Math.round(totalGrades.value / props.stages.length)
})

const filteredStages = computed(() => {
  let filtered = props.stages

  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    filtered = filtered.filter(
      stage =>
        stage.name.toLowerCase().includes(query) ||
        (stage.notes && stage.notes.toLowerCase().includes(query))
    )
  }

  return filtered
})

const deleteStageName = computed(() => {
  return deleteForm.name || ''
})

// Methods
const formatDate = dateString => {
  if (!dateString) return ''
  const date = new Date(dateString)
  return date.toLocaleDateString('ar-EG', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

const openViewModal = stage => {
  selectedStage.value = stage
  showViewModal.value = true
}

const openEditModal = stage => {
  editForm.id = stage.id
  editForm.name = stage.name
  editForm.notes = stage.notes || ''
  editForm.is_active = stage.is_active
  showEditModal.value = true
}

const openDeleteModal = stage => {
  deleteForm.id = stage.id
  deleteForm.name = stage.name
  showDeleteModal.value = true
}

const toggleView = () => {
  isGridView.value = !isGridView.value
}

const handleClose = done => {
  done()
}

const handleSizeChange = val => {
  pageSize.value = val
}

const handleCurrentChange = val => {
  currentPage.value = val
}

// Create
const submitCreateForm = () => {
  isSubmitting.value = true

  router.post(route('stages.store'), createForm, {
    onSuccess: () => {
      showCreateModal.value = false
      Object.assign(createForm, { name: '', notes: '' })
    },
    onError: () => {
      // عند وجود أخطاء تحقق، أبقِ المودال مفتوحاً لعرض رسائل الـ FormRequest
      showCreateModal.value = true
    },
    onFinish: () => {
      isSubmitting.value = false
    }
  })
}

// Update
const submitEditForm = () => {
  isSubmitting.value = true

  router.patch(route('stages.update', editForm.id), editForm, {
    onSuccess: () => {
      showEditModal.value = false
    },
    onFinish: () => {
      isSubmitting.value = false
    }
  })
}

// Delete
const submitDeleteForm = () => {
  isDeleting.value = true

  router.delete(route('stages.destroy', deleteForm.id), {
    onSuccess: () => {
      showDeleteModal.value = false
    },
    onFinish: () => {
      isDeleting.value = false
    }
  })
}

const exportToExcel = () => {
  console.log('Exporting to Excel...')
}

onMounted(() => {
  console.log('Stages component mounted')
})
</script>

<style scoped>
:deep(.el-dialog) {
  border-radius: 1rem !important;
}

:deep(.el-button) {
  border-radius: 0.5rem;
}

:deep(.el-table) {
  border-radius: 0.5rem;
  overflow: hidden;
}

@media (max-width: 640px) {
  :deep(.el-dialog) {
    width: 95% !important;
    margin: 1rem auto;
  }

  .grid-cols-1 {
    grid-template-columns: 1fr;
  }
}

.dark :deep(.el-table__header) {
  background-color: #374151;
}

.dark :deep(.el-dialog),
.dark :deep(.el-card) {
  background-color: #1f2937;
}
</style>
