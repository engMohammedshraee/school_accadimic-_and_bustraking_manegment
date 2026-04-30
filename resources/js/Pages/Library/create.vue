<script setup>
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import { Head, useForm } from '@inertiajs/vue3'

import Banner from '@/Components/Banner.vue'
import axios from 'axios'
import { ref, reactive } from 'vue'

const props = defineProps({
    stages: {
        type: Array,
        default: () => []
    }
})

// Form State
const form = useForm({
    title: '',
    file_name: null,
    stage_id: '',
    grade_id: '',
    section_id: '',
  
})

// UI State
const isDragging = ref(false)
const selectedFile = ref(null)
const dynamicGrades = ref([]) // الصفوف التابعة للمرحلة
const dynamicSections = ref([]) // الشعب التابعة للصف
const teachers = ref([])
const loadingGrades = ref(false)
const loadingSections = ref(false)
const loadingTeachers = ref(false)

// عند تغيير المرحلة -> جلب الصفوف الخاصة بها
const onStageChange = async (event) => {
    const stageId = event.target.value
    
    // Reset dependent fields
    form.grade_id = ''
    form.section_id = ''
    dynamicGrades.value = []
    dynamicSections.value = []
    
    if (!stageId) return

    // Load grades for selected stage
    loadingGrades.value = true
    try {
        // استخدم نفس الرابط الذي تستخدمه في صفحة الطالب
        const { data } = await axios.get(route('students.getgrades', stageId))
        dynamicGrades.value = data
    } catch (error) {
        console.error('Failed to load grades:', error)
        dynamicGrades.value = []
    } finally {
        loadingGrades.value = false
    }
}

// عند تغيير الصف -> جلب الشعب الخاصة به
const onGradeChange = async (event) => {
    const gradeId = event.target.value
    
    // Reset dependent field
    form.section_id = ''
    dynamicSections.value = []
    
    if (!gradeId) return

    // Load sections for selected grade
    loadingSections.value = true
    try {
        // استخدم نفس الرابط الذي تستخدمه في صفحة الطالب
        const { data } = await axios.get(route('students.getsections', gradeId))
        dynamicSections.value = data
    } catch (error) {
        console.error('Failed to load sections:', error)
        dynamicSections.value = []
    } finally {
        loadingSections.value = false
    }
    
    // Optionally load teachers for this grade/section
    // loadTeachersForGrade(gradeId)
}

// File Handling Methods
const handleFileChange = (event) => {
    const file = event.target.files[0]
    if (file) {
        validateAndSetFile(file)
    }
}

const handleDrop = (event) => {
    isDragging.value = false
    const file = event.dataTransfer.files[0]
    if (file) {
        validateAndSetFile(file)
    }
}

const validateAndSetFile = (file) => {
    // Validate file size (max 10MB)
    const maxSize = 10 * 1024 * 1024 // 10MB in bytes
    if (file.size > maxSize) {
        alert('حجم الملف يجب أن يكون أقل من 10 ميجابايت')
        return
    }

    // Validate file type
    const allowedTypes = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'text/plain',
        'image/jpeg',
        'image/jpg',
        'image/png'
    ]

    if (!allowedTypes.includes(file.type)) {
        alert('نوع الملف غير مدعوم. الرجاء اختيار ملف من الأنواع المسموحة.')
        return
    }

    selectedFile.value = file
    form.file_name = file
}

const removeFile = () => {
    selectedFile.value = null
    form.file_name = null
    // Reset file input
    const fileInput = document.getElementById('file-upload')
    if (fileInput) {
        fileInput.value = ''
    }
}

const formatFileSize = (bytes) => {
    if (bytes === 0) return '0 Bytes'
    const k = 1024
    const sizes = ['Bytes', 'KB', 'MB', 'GB']
    const i = Math.floor(Math.log(bytes) / Math.log(k))
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i]
}

// Form Submission
const submitForm = () => {
    if (!selectedFile.value) {
        alert('الرجاء اختيار ملف أولاً')
        return
    }
    form.post(route('library.store')
   )
}
</script>
<template>
    <Head title="إضافة ملف للمكتبة" />
    <DashboardLayouts>
        <Banner></Banner>
        <div dir="rtl">
             <!-- Header -->
        <div class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">
                            إضافة ملف جديد للمكتبة
                        </h2>
                        <p class="mt-2 text-sm text-gray-600">
                            ارفع ملفاتك التعليمية وقم بتنظيمها حسب المرحلة والصف والشعبة
                        </p>
                    </div>
                    <div class="flex space-x-3 rtl:space-x-reverse">
                        <a :href="route('library.index')" 
                           class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 active:bg-gray-300 focus:outline-none focus:border-gray-300 focus:ring ring-gray-200 transition ease-in-out duration-150">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            رجوع للقائمة
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Form -->
        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <!-- Form Header -->
                    <div class="px-4 py-5 sm:px-6 bg-gradient-to-r from-blue-50 to-purple-50">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            معلومات الملف
                        </h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">
                            اختر الملف المطلوب رفعه وحدد معلوماته
                        </p>
                    </div>

                    <!-- Form Content -->
                    <div class="px-4 py-5 sm:p-6">
                        <form @submit.prevent="submitForm" class="space-y-8">
                            <!-- File Upload Section -->
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        الملف *
                                    </label>
                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-400 transition-colors duration-200"
                                         :class="{'border-blue-400 bg-blue-50': isDragging, 'border-red-300 bg-red-50': form.errors.file_name}"
                                         @dragover.prevent="isDragging = true"
                                         @dragleave.prevent="isDragging = false"
                                         @drop.prevent="handleDrop">
                                        <div class="space-y-2 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" 
                                                 :class="{'text-blue-400': isDragging, 'text-red-400': form.errors.file_name}"
                                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                            <div class="flex text-sm text-gray-600">
                                                <label for="file-upload" 
                                                       class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                                    <span>اختر ملف</span>
                                                    <input id="file-upload" 
                                                           name="file-upload" 
                                                           type="file" 
                                                           class="sr-only"
                                                           @change="handleFileChange"
                                                          >
                                                </label>
                                                <p class="pr-1">أو اسحب الملف هنا</p>
                                            </div>
                                            <p class="text-xs text-gray-500">
                                                PDF, DOC, PPT, XLS, JPG, PNG حتى 10MB
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <!-- Selected File Info -->
                                    <div v-if="selectedFile" class="mt-4 p-4 bg-gray-50 rounded-lg">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                </div>
                                                <div class="mr-3">
                                                    <p class="text-sm font-medium text-gray-900">{{ selectedFile.name }}</p>
                                                    <p class="text-xs text-gray-500">{{ formatFileSize(selectedFile.size) }}</p>
                                                </div>
                                            </div>
                                            <button type="button" 
                                                    @click="removeFile"
                                                    class="text-red-600 hover:text-red-800">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>

                                    <p v-if="form.errors.file_name" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.file_name }}
                                    </p>
                                </div>

                                <!-- File Title -->
                                <div>
                                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                        عنوان الملف *
                                    </label>
                                    <div class="relative rounded-lg shadow-sm">
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </div>
                                        <input type="text" 
                                               id="title" 
                                               v-model="form.title"
                                               class="block w-full pr-10 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                               :class="{'border-red-300': form.errors.title}"
                                               placeholder="أدخل عنوان الملف">
                                    </div>
                                    <p v-if="form.errors.title" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.title }}
                                    </p>
                                </div>
                            </div>

                            <!-- Divider -->
                            <div class="border-t border-gray-200 pt-8">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-6">
                                    تصنيف الملف
                                </h3>
                                
                                <!-- Classification Grid -->
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <!-- Stage Selection -->
                                    <div>
                                        <label for="stage_id" class="block text-sm font-medium text-gray-700 mb-2">
                                            المرحلة *
                                        </label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </div>
                                            <select id="stage_id" 
                                                    v-model="form.stage_id"
                                                    @change="onStageChange"
                                                    class="block w-full pr-10 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 sm:text-sm appearance-none"
                                                    :class="{'border-red-300': form.errors.stage_id}">
                                                <option value="" disabled selected>اختر المرحلة</option>
                                                <option v-for="stage in stages" :key="stage.id" :value="stage.id">
                                                    {{ stage.name }}
                                                </option>
                                            </select>
                                        </div>
                                        <p v-if="form.errors.stage_id" class="mt-2 text-sm text-red-600">
                                            {{ form.errors.stage_id }}
                                        </p>
                                    </div>

                                    <!-- Grade Selection -->
                                    <div>
                                        <label for="grade_id" class="block text-sm font-medium text-gray-700 mb-2">
                                            الصف الدراسي *
                                        </label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </div>
                                            <select id="grade_id" 
                                                    v-model="form.grade_id"
                                                    @change="onGradeChange"
                                                    :disabled="!form.stage_id || loadingGrades"
                                                    class="block w-full pr-10 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 sm:text-sm appearance-none disabled:opacity-50 disabled:cursor-not-allowed"
                                                    :class="{'border-red-300': form.errors.grade_id}">
                                                <option value="" disabled selected>
                                                    {{ !form.stage_id ? 'اختر المرحلة أولاً' : (loadingGrades ? 'جاري التحميل...' : 'اختر الصف') }}
                                                </option>
                                                <option v-for="grade in dynamicGrades" :key="grade.id" :value="grade.id">
                                                    {{ grade.name }}
                                                </option>
                                            </select>
                                            <div v-if="loadingGrades" class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                                <div class="w-4 h-4 border-2 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                                            </div>
                                        </div>
                                        <p v-if="form.errors.grade_id" class="mt-2 text-sm text-red-600">
                                            {{ form.errors.grade_id }}
                                        </p>
                                    </div>

                                    <!-- Section Selection -->
                                    <div>
                                        <label for="section_id" class="block text-sm font-medium text-gray-700 mb-2">
                                            الشعبة *
                                        </label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </div>
                                            <select id="section_id" 
                                                    v-model="form.section_id"
                                                    :disabled="!form.grade_id || loadingSections"
                                                    class="block w-full pr-10 border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 sm:text-sm appearance-none disabled:opacity-50 disabled:cursor-not-allowed"
                                                    :class="{'border-red-300': form.errors.section_id}">
                                                <option value="" disabled selected>
                                                    {{ !form.grade_id ? 'اختر الصف أولاً' : (loadingSections ? 'جاري التحميل...' : 'اختر الشعبة') }}
                                                </option>
                                                <option v-for="section in dynamicSections" :key="section.id" :value="section.id">
                                                    {{ section.name }}
                                                </option>
                                            </select>
                                            <div v-if="loadingSections" class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                                <div class="w-4 h-4 border-2 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                                            </div>
                                        </div>
                                        <p v-if="form.errors.section_id" class="mt-2 text-sm text-red-600">
                                            {{ form.errors.section_id }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                           
                            <!-- Form Actions -->
                            <div class="pt-8 border-t border-gray-200">
                                <div class="flex justify-end space-x-3 rtl:space-x-reverse">
                                    <a :href="route('library.index')"
                                       class="inline-flex justify-center py-2.5 px-6 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                                        إلغاء
                                    </a>
                                    <button type="submit"
                                            :disabled="form.processing || !selectedFile"
                                            class="inline-flex justify-center py-2.5 px-8 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200">
                                        <svg v-if="form.processing" class="animate-spin -mr-1 ml-2 h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        <span>{{ form.processing ? 'جاري الرفع...' : 'رفع الملف' }}</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Instructions Card -->
                <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="mr-3">
                            <h4 class="text-sm font-medium text-blue-800">ملاحظات مهمة:</h4>
                            <ul class="mt-2 text-sm text-blue-700 space-y-1 list-disc pr-5">
                                <li>يجب اختيار المرحلة أولاً لتفعيل اختيار الصف</li>
                                <li>يجب اختيار الصف لتفعيل اختيار الشعبة</li>
                                <li>حجم الملف يجب ألا يتجاوز 10 ميجابايت</li>
                                <li>يجب اختيار ملف قبل الضغط على رفع</li>
                                <li>يمكن ترك حقل المعلم فارغاً إذا لم يكن هناك معلم محدد</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        </div>
        
       
    </DashboardLayouts>
</template>



<style scoped>
/* Custom styles for better UX */
input[type="file"] {
    cursor: pointer;
}

select {
    cursor: pointer;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: left 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-left: 2.5rem;
}

select:disabled {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%239ca3af' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
}

/* Smooth transitions */
.transition-colors {
    transition-property: background-color, border-color, color, fill, stroke;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 150ms;
}
</style>