<template>
    <Head title="تعديل الملف" />
    <DashboardLayouts>
        <Banner></Banner>
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-700 shadow-xl">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-6">
                    <div>
                        <div class="flex items-center space-x-3 rtl:space-x-reverse mb-2">
                            <div class="p-2 bg-white/20 backdrop-blur-sm rounded-xl">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <h2 class="font-bold text-2xl text-white leading-tight">
                                تعديل ملف المكتبة
                            </h2>
                        </div>
                        <p class="text-indigo-100 mt-1">تعديل معلومات ملف: {{ book.title }}</p>
                    </div>
                    <div class="flex space-x-3 rtl:space-x-reverse">
                        <a :href="route('library.index')" 
                           class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm text-white border border-white/30 rounded-lg font-semibold text-xs uppercase tracking-widest hover:bg-white/30 transition-all duration-200">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            رجوع للقائمة
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="py-12">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- File Info Card -->
                <div class="mb-8 bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200">
                    <div class="p-6 bg-gradient-to-r from-indigo-50 to-purple-50 border-b border-indigo-100">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4 rtl:space-x-reverse">
                                <div class="p-3 bg-white rounded-xl shadow-sm border border-indigo-100">
                                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-800">{{ book.title }}</h3>
                                    <div class="flex flex-wrap items-center gap-4 mt-2">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {{ formatDate(book.created_at) }}
                                        </span>
                                        <span class="text-sm text-gray-600">
                                            <span class="font-medium">نوع الملف:</span> {{ getFileExtension(book.file_name) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <a :href="getDownloadUrl()" 
                               target="_blank"
                               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors duration-200 shadow-sm hover:shadow">
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                تحميل الملف
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Form Container -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                    <!-- Form Header -->
                    <div class="px-8 py-6 bg-gradient-to-r from-indigo-50 to-purple-50 border-b border-indigo-100">
                        <div class="flex items-center">
                            <div class="p-3 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <div class="mr-4">
                                <h3 class="text-xl font-bold text-gray-800">تعديل المعلومات</h3>
                                <p class="text-gray-600 text-sm mt-1">قم بتعديل المعلومات المطلوبة ثم اضغط حفظ</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Content -->
                    <div class="p-8">
                        <form @submit.prevent="submitForm" class="space-y-8">
                            <!-- Title Section -->
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        عنوان الملف
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <span class="text-xs text-gray-500">
                                        {{ form.title.length }}/100
                                    </span>
                                </div>
                                <div class="relative group">
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400 group-focus-within:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </div>
                                    <input type="text" 
                                           v-model="form.title"
                                           maxlength="100"
                                           :class="[
                                               'block w-full pr-12 pl-4 py-3.5 text-gray-900 placeholder-gray-500 bg-white border rounded-xl',
                                               'focus:outline-none focus:ring-2 transition-all duration-200',
                                               form.errors.title 
                                                   ? 'border-red-300 focus:ring-red-500 focus:border-red-500' 
                                                   : 'border-gray-300 focus:ring-indigo-500 focus:border-indigo-500'
                                           ]"
                                           placeholder="أدخل عنوان الملف الجديد">
                                </div>
                                <p v-if="form.errors.title" class="mt-2 text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                    </svg>
                                    {{ form.errors.title }}
                                </p>
                            </div>

                            <!-- Classification Section -->
                            <div class="space-y-6">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-lg font-semibold text-gray-800">تصنيف الملف</h4>
                                    <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">إلزامي</span>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <!-- Stage Selection -->
                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-gray-700">
                                            المرحلة
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <select v-model="form.stage_id"
                                                    @change="onStageChange"
                                                    :class="[
                                                        'w-full pr-10 pl-4 py-3.5 bg-white border rounded-xl',
                                                        'focus:outline-none focus:ring-2 transition-all duration-200 appearance-none',
                                                        form.errors.stage_id 
                                                            ? 'border-red-300 focus:ring-red-500 focus:border-red-500' 
                                                            : 'border-gray-300 focus:ring-indigo-500 focus:border-indigo-500'
                                                    ]">
                                                <option value="">اختر المرحلة</option>
                                                <option v-for="stage in stages" :key="stage.id" :value="stage.id">
                                                    {{ stage.name }}
                                                </option>
                                            </select>
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </div>
                                        </div>
                                        <p v-if="form.errors.stage_id" class="text-sm text-red-600">
                                            {{ form.errors.stage_id }}
                                        </p>
                                    </div>

                                    <!-- Grade Selection -->
                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-gray-700">
                                            الصف الدراسي
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <select v-model="form.grade_id"
                                                    @change="onGradeChange"
                                                    :disabled="!form.stage_id"
                                                    :class="[
                                                        'w-full pr-10 pl-4 py-3.5 bg-white border rounded-xl',
                                                        'focus:outline-none focus:ring-2 transition-all duration-200 appearance-none',
                                                        form.errors.grade_id 
                                                            ? 'border-red-300 focus:ring-red-500 focus:border-red-500' 
                                                            : 'border-gray-300 focus:ring-indigo-500 focus:border-indigo-500',
                                                        !form.stage_id ? 'opacity-50 cursor-not-allowed' : ''
                                                    ]">
                                                <option value="">
                                                    {{ !form.stage_id ? 'اختر المرحلة أولاً' : 'اختر الصف' }}
                                                </option>
                                                <option v-for="grade in dynamicGrades" :key="grade.id" :value="grade.id">
                                                    {{ grade.name }}
                                                </option>
                                            </select>
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </div>
                                            <div v-if="loadingGrades" class="absolute right-3 top-1/2 transform -translate-y-1/2">
                                                <div class="w-4 h-4 border-2 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
                                            </div>
                                        </div>
                                        <p v-if="form.errors.grade_id" class="text-sm text-red-600">
                                            {{ form.errors.grade_id }}
                                        </p>
                                    </div>

                                    <!-- Section Selection -->
                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-gray-700">
                                            الشعبة
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <select v-model="form.section_id"
                                                    :disabled="!form.grade_id"
                                                    :class="[
                                                        'w-full pr-10 pl-4 py-3.5 bg-white border rounded-xl',
                                                        'focus:outline-none focus:ring-2 transition-all duration-200 appearance-none',
                                                        form.errors.section_id 
                                                            ? 'border-red-300 focus:ring-red-500 focus:border-red-500' 
                                                            : 'border-gray-300 focus:ring-indigo-500 focus:border-indigo-500',
                                                        !form.grade_id ? 'opacity-50 cursor-not-allowed' : ''
                                                    ]">
                                                <option value="">
                                                    {{ !form.grade_id ? 'اختر الصف أولاً' : 'اختر الشعبة' }}
                                                </option>
                                                <option v-for="section in dynamicSections" :key="section.id" :value="section.id">
                                                    {{ section.name }}
                                                </option>
                                            </select>
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </div>
                                            <div v-if="loadingSections" class="absolute right-3 top-1/2 transform -translate-y-1/2">
                                                <div class="w-4 h-4 border-2 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
                                            </div>
                                        </div>
                                        <p v-if="form.errors.section_id" class="text-sm text-red-600">
                                            {{ form.errors.section_id }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- File Upload Section (Optional) -->
                            <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                                <div class="flex items-center justify-between mb-4">
                                    <h4 class="text-lg font-semibold text-gray-800 flex items-center">
                                        <svg class="w-5 h-5 ml-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        تغيير الملف
                                    </h4>
                                    <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">اختياري</span>
                                </div>
                                
                                <p class="text-sm text-gray-600 mb-4">
                                    يمكنك استبدال الملف الحالي بملف جديد. إذا لم تقم باختيار ملف جديد، سيتم الاحتفاظ بالملف الحالي.
                                </p>

                                <!-- Current File Info -->
                                <div class="mb-6 p-4 bg-white rounded-lg border border-gray-200">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                                                <span class="text-indigo-600 font-bold text-sm">{{ getFileExtension(book.file_name) }}</span>
                                            </div>
                                            <div class="mr-4">
                                                <p class="font-medium text-gray-800">{{ book.file_name }}</p>
                                                <p class="text-sm text-gray-500">الملف الحالي</p>
                                            </div>
                                        </div>
                                        <a :href="getDownloadUrl()" 
                                           class="text-sm text-indigo-600 hover:text-indigo-800">
                                            معاينة
                                        </a>
                                    </div>
                                </div>

                                <!-- New File Upload -->
                                <div v-if="!newFile">
                                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-indigo-400 transition-colors duration-200"
                                         :class="{'border-indigo-400 bg-indigo-50': isDragging}"
                                         @dragover.prevent="isDragging = true"
                                         @dragleave.prevent="isDragging = false"
                                         @drop.prevent="handleDrop">
                                        <div class="space-y-2 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" 
                                                 :class="{'text-indigo-400': isDragging}"
                                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                            <div class="flex text-sm text-gray-600 justify-center">
                                                <label class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                    <span>اختر ملف جديد</span>
                                                    <input type="file" 
                                                           class="sr-only"
                                                           @change="handleFileChange"
                                                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.jpg,.jpeg,.png">
                                                </label>
                                                <p class="pr-1">أو اسحب الملف هنا</p>
                                            </div>
                                            <p class="text-xs text-gray-500">
                                                PDF, DOC, PPT, XLS, JPG, PNG حتى 10MB
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- New File Info -->
                                <div v-if="newFile" class="mt-4 p-4 bg-white rounded-lg border border-green-200">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                                <span class="text-green-600 font-bold text-sm">{{ getFileExtension(newFile.name) }}</span>
                                            </div>
                                            <div class="mr-4">
                                                <p class="font-medium text-gray-800">{{ newFile.name }}</p>
                                                <p class="text-sm text-gray-500">{{ formatFileSize(newFile.size) }}</p>
                                            </div>
                                        </div>
                                        <button type="button" 
                                                @click="removeNewFile"
                                                class="text-red-600 hover:text-red-800 transition-colors">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                    <p class="mt-2 text-sm text-green-600 flex items-center">
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        سيتم استبدال الملف الحالي بهذا الملف عند الحفظ
                                    </p>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="pt-8 border-t border-gray-200">
                                <div class="flex justify-between items-center">
                                    <div class="text-sm">
                                        <span v-if="form.isDirty || newFile" class="text-green-600 font-medium flex items-center">
                                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            تم إجراء تغييرات
                                        </span>
                                        <span v-else class="text-gray-400 flex items-center">
                                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            لم يتم إجراء أي تغييرات
                                        </span>
                                    </div>
                                    <div class="flex space-x-3 rtl:space-x-reverse">
                                        <button type="button"
                                                @click="resetForm"
                                                class="px-6 py-3 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded-xl transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                                            استعادة القيم
                                        </button>
                                        <button type="submit"
                                                :disabled="form.processing"
                                                class="px-8 py-3 text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                            <svg v-if="form.processing" class="animate-spin -mr-1 ml-2 h-4 w-4 text-white inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                            <span v-if="form.processing">جاري الحفظ...</span>
                                            <span v-else>حفظ التعديلات</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tips Card -->
                <div class="mt-8 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-2xl p-6 border border-indigo-100">
                    <div class="flex items-start">
                        <div class="p-3 bg-indigo-100 rounded-xl ml-4">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-3">نصائح مهمة</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="flex items-start">
                                    <div class="w-2 h-2 bg-indigo-500 rounded-full mt-2 ml-2 flex-shrink-0"></div>
                                    <p class="text-sm text-gray-600">تأكد من صحة المعلومات قبل الحفظ</p>
                                </div>
                                <div class="flex items-start">
                                    <div class="w-2 h-2 bg-green-500 rounded-full mt-2 ml-2 flex-shrink-0"></div>
                                    <p class="text-sm text-gray-600">اختيار الملف الجديد يلغي الملف القديم تلقائياً</p>
                                </div>
                                <div class="flex items-start">
                                    <div class="w-2 h-2 bg-purple-500 rounded-full mt-2 ml-2 flex-shrink-0"></div>
                                    <p class="text-sm text-gray-600">جميع الحقول باستثناء الملف الجديد إلزامية</p>
                                </div>
                                <div class="flex items-start">
                                    <div class="w-2 h-2 bg-yellow-500 rounded-full mt-2 ml-2 flex-shrink-0"></div>
                                    <p class="text-sm text-gray-600">يمكنك معاينة الملف الحالي قبل التغيير</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import Banner from '@/Components/Banner.vue'
import axios from 'axios'

const props = defineProps({
    book: Object,
    stages: Array,
})

// Form State
const form = useForm({
    title: props.book.title,
    stage_id: props.book.stage_id,
    grade_id: props.book.grade_id,
    section_id: props.book.section_id,
    file_name: null,
    _method: 'PUT'
})

// UI State
const isDragging = ref(false)
const newFile = ref(null)
const dynamicGrades = ref([])
const dynamicSections = ref([])
const loadingGrades = ref(false)
const loadingSections = ref(false)

// Helper Functions
const formatDate = (dateString) => {
    if (!dateString) return 'غير محدد'
    const date = new Date(dateString)
    return date.toLocaleDateString('ar-SA', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    })
}

const getFileExtension = (filename) => {
    if (!filename) return 'N/A'
    return filename.split('.').pop().toUpperCase()
}

const formatFileSize = (bytes) => {
    if (!bytes) return '0 Bytes'
    const k = 1024
    const sizes = ['Bytes', 'KB', 'MB', 'GB']
    const i = Math.floor(Math.log(bytes) / Math.log(k))
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i]
}

const getDownloadUrl = () => {
    return route('downloadAttachment', props.book.id)
}

// Dynamic Data Loading
const onStageChange = async (event) => {
    const stageId = event.target.value
    
    // Reset dependent fields
    form.grade_id = ''
    form.section_id = ''
    dynamicGrades.value = []
    dynamicSections.value = []
    
    if (!stageId) return

    loadingGrades.value = true
    try {
        const { data } = await axios.get(route('students.getgrades', stageId))
        dynamicGrades.value = data
        // If the stage is the same as the book's stage, select the book's grade
        if (stageId == props.book.stage_id) {
            form.grade_id = props.book.grade_id
            // Load sections for this grade
            onGradeChange({ target: { value: props.book.grade_id } })
        }
    } catch (error) {
        console.error('Failed to load grades:', error)
        dynamicGrades.value = []
    } finally {
        loadingGrades.value = false
    }
}

const onGradeChange = async (event) => {
    const gradeId = event.target.value
    
    // Reset dependent field
    form.section_id = ''
    dynamicSections.value = []
    
    if (!gradeId) return

    loadingSections.value = true
    try {
        const { data } = await axios.get(route('students.getsections', gradeId))
        dynamicSections.value = data
        // If the grade is the same as the book's grade, select the book's section
        if (gradeId == props.book.grade_id) {
            form.section_id = props.book.section_id
        }
    } catch (error) {
        console.error('Failed to load sections:', error)
        dynamicSections.value = []
    } finally {
        loadingSections.value = false
    }
}

// File Handling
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
    const maxSize = 10 * 1024 * 1024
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

    newFile.value = file
    form.file_name = file
}

const removeNewFile = () => {
    newFile.value = null
    form.file_name = null
}

// Form Submission
const submitForm = () => {
    // Prepare form data for file upload
    // const formData = new FormData()
    // formData.append('title', form.title)
    // formData.append('stage_id', form.stage_id)
    // formData.append('grade_id', form.grade_id)
    // formData.append('section_id', form.section_id)
    // formData.append('_method', 'PUT')
    
    // if (newFile.value) {
    //     formData.append('file_name', newFile.value)
    // }

    // Use axios for file upload with PUT method
    // form.processing = true
    
    form.post(route('library.update', props.book.id))
}

// Reset form to original values
const resetForm = () => {
    form.title = props.book.title
    form.stage_id = props.book.stage_id
    form.grade_id = props.book.grade_id
    form.section_id = props.book.section_id
    form.file_name = null
    newFile.value = null
    
    // Reset dynamic data
    if (form.stage_id) {
        onStageChange({ target: { value: form.stage_id } })
    }
}

// Initialize on mount
onMounted(() => {
    // Load grades for the current stage
    if (props.book.stage_id) {
        onStageChange({ target: { value: props.book.stage_id } })
    }
})
</script>

<style scoped>
/* Custom styles */
.transition-all {
    transition: all 0.2s ease-in-out;
}

input:focus, select:focus {
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

/* Animation for loading spinner */
@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

.animate-spin {
    animation: spin 1s linear infinite;
}

/* Gradient animation */
.bg-gradient-to-r {
    background-size: 200% 200%;
}

/* Hover effects */
button:hover {
    transform: translateY(-1px);
}

button:active {
    transform: translateY(0);
}

/* File upload area hover effect */
.border-dashed:hover {
    border-style: solid;
}
</style>