<template>
  <div class="bg-gray-50 p-4 rounded-lg mb-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
      
      <!-- المرحلة -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
          المرحلة
        </label>
        <select 
          v-model="localFilters.stage_id"
          class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
          <option :value="null">جميع المراحل</option>
          <option v-for="stage in filters.stages" :key="stage.id" :value="stage.id">
            {{ stage.name }}
          </option>
        </select>
      </div>

      <!-- الصف -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
          الصف
        </label>
        <select 
          v-model="localFilters.grade_id"
          class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
          <option :value="null">جميع الصفوف</option>
          <option v-for="grade in filters.grades" :key="grade.id" :value="grade.id">
            {{ grade.name }}
          </option>
        </select>
      </div>

      <!-- القسم -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
          القسم
        </label>
        <select 
          v-model="localFilters.section_id"
          class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
          <option :value="null">جميع الأقسام</option>
          <option v-for="section in filters.sections" :key="section.id" :value="section.id">
            {{ section.name }}
          </option>
        </select>
      </div>

      <!-- المادة -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
          المادة <span class="text-red-500">*</span>
        </label>
        <select 
          v-model="localFilters.subject_assignment_id"
          class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
          <option :value="null">اختر المادة</option>
          <option v-for="subject in filters.subjects" :key="subject.id" :value="subject.id">
            {{ subject.name }}
          </option>
        </select>
      </div>

      <!-- العام الدراسي -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
          العام الدراسي <span class="text-red-500">*</span>
        </label>
        <select 
          v-model="localFilters.academic_year"
          class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
          <option value="2024-2025">2024-2025</option>
          <option value="2025-2026">2025-2026</option>
          <option value="2026-2027">2026-2027</option>
        </select>
      </div>

      <!-- الفصل الدراسي -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
          الفصل الدراسي <span class="text-red-500">*</span>
        </label>
        <select 
          v-model="localFilters.term_id"
          class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
          <option v-for="term in terms" :key="term.id" :value="term.id">
            {{ term.name }}
          </option>
        </select>
      </div>

      <!-- زر البحث -->
      <div class="flex items-end">
        <button
          @click="$emit('search', localFilters)"
          :disabled="!localFilters.subject_assignment_id"
          class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <i class="fas fa-search ml-2"></i>
          جلب الطلاب
        </button>
      </div>

    </div>
  </div>
</template>

<script setup>
import { reactive, watch } from 'vue'

const props = defineProps({
  filters: {
    type: Object,
    required: true
  },
  academicYear: {
    type: String,
    required: true
  },
  terms: {
    type: Array,
    required: true
  }
})

const emit = defineEmits(['search'])

const localFilters = reactive({
  stage_id: null,
  grade_id: null,
  section_id: null,
  subject_assignment_id: null,
  academic_year: props.academicYear,
  term_id: 1
})
</script>