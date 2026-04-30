<template>
    <DashboardLayouts>
        <Banner></Banner>
        <div>
            <div dir="rtl" class="min-h-screen bg-gradient-to-br from-gray-50 to-indigo-50/20 p-4 md:p-6">
                <div class="max-w-4xl mx-auto">

                    <!-- Page Header -->
                    <div class="mb-8">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                            <div class="relative">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="p-2 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl shadow-md">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h1
                                            class="text-2xl md:text-3xl font-bold text-gray-900 bg-gradient-to-r from-gray-900 to-amber-700 bg-clip-text text-transparent">
                                            تعديل سند قبض
                                        </h1>
                                        <p class="text-gray-600 mt-1 text-sm md:text-base">تعديل بيانات سند القبض المالي
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-3 flex items-center gap-3">
                                    <Link :href="route('receipt_fees.index')"
                                        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 hover:shadow-md transition-all duration-300">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                        </svg>
                                        رجوع للقائمة
                                    </Link>

                                    <div v-if="reciptstudent"
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-gray-100 to-gray-200 rounded-xl">
                                        <span class="text-sm font-medium text-gray-600">رقم السند:</span>
                                        <span class="text-sm font-bold text-gray-900">#{{ reciptstudent.id }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                <div
                                    class="text-sm text-gray-600 bg-white/80 backdrop-blur-sm px-4 py-2 rounded-xl border border-gray-200">
                                    <span class="font-bold text-emerald-600">{{ formatCurrency(reciptstudent?.debit ||
                                        0) }}</span>
                                </div>
                                <div
                                    class="text-sm text-gray-600 bg-white/80 backdrop-blur-sm px-4 py-2 rounded-xl border border-gray-200">
                                    <span class="font-bold text-blue-600">{{ reciptstudent?.student?.user?.name || 'غير محدد' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Steps -->
                        <div class="bg-white rounded-2xl shadow-md p-4 mb-6 border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-8 h-8 bg-gradient-to-r from-emerald-500 to-green-500 rounded-full flex items-center justify-center">
                                        <span class="text-white text-sm font-bold">1</span>
                                    </div>
                                    <span class="text-sm font-medium text-emerald-700">بيانات السند</span>
                                </div>

                                <div class="h-1 w-8 bg-gray-200 rounded-full"></div>

                                <div class="flex items-center gap-2">
                                    <div
                                        :class="['w-8 h-8 rounded-full flex items-center justify-center',
                                            form.isDirty ? 'bg-gradient-to-r from-amber-500 to-orange-500' : 'bg-gray-200']">
                                        <span
                                            :class="['text-sm font-bold', form.isDirty ? 'text-white' : 'text-gray-500']">2</span>
                                    </div>
                                    <span
                                        :class="['text-sm font-medium', form.isDirty ? 'text-amber-700' : 'text-gray-500']">التأكيد</span>
                                </div>

                                <div class="h-1 w-8 bg-gray-200 rounded-full"></div>

                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                                        <span class="text-sm font-bold text-gray-500">3</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-500">الإنجاز</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Form -->
                    <div
                        class="bg-gradient-to-r from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200/50 backdrop-blur-sm">
                        <!-- Form Header -->
                        <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-gray-100/80 border-b border-gray-200/50">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-gray-900">بيانات السند الأساسية</h3>
                                        <p class="text-sm text-gray-600">قم بتحديث معلومات سند القبض</p>
                                    </div>
                                </div>

                                <div
                                    class="text-sm text-gray-500 bg-white px-3 py-1.5 rounded-lg border border-gray-200">
                                    <span class="font-medium">تم الإنشاء:</span> {{
                                    formatDate(reciptstudent?.created_at) }}
                                </div>
                            </div>
                        </div>

                        <!-- Form Content -->
                        <form @submit.prevent="submitForm" class="p-6">
                            <div class="space-y-6">
                                <!-- Student Information Card -->
                                <div
                                    class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-5 border border-blue-200">
                                    <div class="flex items-center gap-3 mb-4">
                                        <div class="p-2 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <h4 class="text-lg font-bold text-blue-900">معلومات الطالب</h4>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <!-- Student Selection -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                <span class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                                    </svg>
                                                    اختيار الطالب
                                                </span>
                                            </label>
                                            <input type="text" :value="props.reciptstudent.student.user.name">
                                            <!-- <select 
                                            v-model="form.student_id"
                                            required
                                            :disabled="processing"
                                            :class="['w-full px-4 py-3 bg-white border-2 rounded-xl focus:ring-2 focus:ring-blue-200 transition-all duration-300',
                                                     form.errors.student_id ? 'border-red-300 focus:border-red-500' : 'border-gray-200 focus:border-blue-500']"
                                        >
                                            <option value="">اختر الطالب</option>
                                            <option v-for="student in props.reciptstudent.student" :key="student.id" :value="reciptstudent.student_id">
                                                {{ student.user?.name || student.name }} - {{ student.id }} ({{ student.grade?.name || 'غير محدد' }})
                                            </option>
                                        </select> -->
                                            <p v-if="form.errors.student_id"
                                                class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                {{ form.errors.student_id }}
                                            </p>
                                        </div>

                                        <!-- Student Info Display -->
                                        <div v-if="selectedStudent"
                                            class="bg-white rounded-xl p-4 border border-blue-100">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                                                    <span class="text-white font-bold text-sm">
                                                        {{ getInitials(selectedStudent.user?.name ||
                                                        selectedStudent.name) }}
                                                    </span>
                                                </div>
                                                <div class="text-right flex-1">
                                                    <p class="text-sm font-bold text-gray-900">
                                                        {{ selectedStudent.user?.name || selectedStudent.name }}
                                                    </p>
                                                    <div
                                                        class="flex items-center justify-between text-xs text-gray-500 mt-1">
                                                        <span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded">
                                                            {{ selectedStudent.grade?.name || 'غير محدد' }}
                                                        </span>
                                                        <span>رقم: {{ selectedStudent.id }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- reciptstudent Details Card -->
                                <div
                                    class="bg-gradient-to-r from-emerald-50 to-green-50 rounded-xl p-5 border border-emerald-200">
                                    <div class="flex items-center gap-3 mb-4">
                                        <div class="p-2 bg-gradient-to-r from-emerald-500 to-green-500 rounded-lg">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <h4 class="text-lg font-bold text-emerald-900">تفاصيل السند المالي</h4>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <!-- Amount -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                <span class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    المبلغ (ر.س)
                                                </span>
                                            </label>
                                            <div class="relative">

                                                <input type="number" v-model="form.debit" required />
                                            </div>
                                            <p v-if="form.errors.debit"
                                                class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                {{ form.errors.debit }}
                                            </p>
                                        </div>

                                        <!-- Date -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                <span class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    تاريخ السند
                                                </span>
                                            </label>
                                            <input type="date" v-model="form.date" required :disabled="processing"
                                                :class="['w-full px-4 py-3 bg-white border-2 rounded-xl focus:ring-2 focus:ring-emerald-200 transition-all duration-300',
                                                    form.errors.date ? 'border-red-300 focus:border-red-500' : 'border-gray-200 focus:border-emerald-500']" />
                                            <p v-if="form.errors.date"
                                                class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                {{ form.errors.date }}
                                            </p>
                                        </div>

                                        <!-- Description -->
                                        <div class="md:col-span-2">
                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                <span class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    وصف السند
                                                </span>
                                            </label>
                                            <div class="relative">
                                                <textarea v-model="form.description" rows="3" :disabled="processing"
                                                    :class="['w-full px-4 py-3 bg-white border-2 rounded-xl focus:ring-2 focus:ring-emerald-200 transition-all duration-300 resize-none',
                                                        form.errors.description ? 'border-red-300 focus:border-red-500' : 'border-gray-200 focus:border-emerald-500']"
                                                    placeholder="أدخل وصفاً مفصلاً للسند..."
                                                    :maxlength="500"></textarea>
                                                <div class="absolute bottom-2 left-2 text-xs text-gray-400">
                                                    {{ form.description?.length || 0 }}/500
                                                </div>
                                            </div>
                                            <p v-if="form.errors.description"
                                                class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                {{ form.errors.description }}
                                            </p>
                                            <div class="mt-2 flex flex-wrap gap-2">
                                                <button type="button" v-for="desc in commonDescriptions" :key="desc"
                                                    @click="form.description = desc"
                                                    class="text-xs px-3 py-1.5 bg-emerald-100 text-emerald-800 rounded-lg hover:bg-emerald-200 transition-colors duration-200">
                                                    {{ desc }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Summary Card -->
                                <div
                                    class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-xl p-5 border border-amber-200">
                                    <div class="flex items-center gap-3 mb-4">
                                        <div class="p-2 bg-gradient-to-r from-amber-500 to-orange-500 rounded-lg">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                            </svg>
                                        </div>
                                        <h4 class="text-lg font-bold text-amber-900">ملخص التعديلات</h4>
                                    </div>

                                    <div class="space-y-3">
                                        <div v-if="originalValues"
                                            class="bg-white rounded-xl p-4 border border-amber-100">
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <!-- Original Values -->
                                                <div>
                                                    <p class="text-sm font-medium text-gray-500 mb-2">القيم الأصلية:</p>
                                                    <div class="space-y-2">
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-sm text-gray-600">الطالب:</span>
                                                            <span class="text-sm font-medium text-gray-900">{{
                                                                originalValues.student_name }}</span>
                                                        </div>
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-sm text-gray-600">المبلغ:</span>
                                                            <span class="text-sm font-medium text-gray-900">{{
                                                                formatCurrency(originalValues.amount) }}</span>
                                                        </div>
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-sm text-gray-600">التاريخ:</span>
                                                            <span class="text-sm font-medium text-gray-900">{{
                                                                formatDate(originalValues.date) }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- New Values -->
                                                <div>
                                                    <p class="text-sm font-medium text-emerald-600 mb-2">القيم الجديدة:
                                                    </p>
                                                    <div class="space-y-2">
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-sm text-gray-600">الطالب:</span>
                                                            <span class="text-sm font-medium text-emerald-700">{{
                                                                selectedStudent?.user?.name || selectedStudent?.name ||
                                                                originalValues.student_name }}</span>
                                                        </div>
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-sm text-gray-600">المبلغ:</span>
                                                            <span
                                                                :class="['text-sm font-medium', form.debit != originalValues.amount ? 'text-emerald-700' : 'text-gray-900']">
                                                                {{ formatCurrency(form.debit) }}
                                                                <span v-if="form.debit != originalValues.amount"
                                                                    class="text-xs">
                                                                    ({{ form.debit > originalValues.amount ? '↑' : '↓'
                                                                    }} {{ Math.abs(form.debit -
                                                                    originalValues.amount).toFixed(2) }})
                                                                </span>
                                                            </span>
                                                        </div>
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-sm text-gray-600">التاريخ:</span>
                                                            <span
                                                                :class="['text-sm font-medium', form.date != originalValues.date ? 'text-emerald-700' : 'text-gray-900']">
                                                                {{ formatDate(form.date) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Changes Summary -->
                                        <div v-if="form.isDirty"
                                            class="bg-gradient-to-r from-emerald-50 to-green-50 rounded-xl p-4 border border-emerald-200">
                                            <div class="flex items-center gap-2 mb-2">
                                                <svg class="w-5 h-5 text-emerald-600" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                <p class="text-sm font-bold text-emerald-800">سيتم حفظ التعديلات
                                                    التالية:</p>
                                            </div>
                                            <ul class="space-y-1 text-sm text-emerald-700">
                                                <li v-if="form.student_id != originalValues?.student_id"
                                                    class="flex items-center gap-2">
                                                    <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></div>
                                                    تغيير الطالب
                                                </li>
                                                <li v-if="form.debit != originalValues?.amount"
                                                    class="flex items-center gap-2">
                                                    <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></div>
                                                    تعديل المبلغ
                                                </li>
                                                <li v-if="form.date != originalValues?.date"
                                                    class="flex items-center gap-2">
                                                    <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></div>
                                                    تغيير التاريخ
                                                </li>
                                                <li v-if="form.description != originalValues?.description"
                                                    class="flex items-center gap-2">
                                                    <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></div>
                                                    تحديث الوصف
                                                </li>
                                            </ul>
                                        </div>
                                        <div v-else class="text-center py-4 text-gray-500">
                                            <p>لم تقم بإجراء أي تغييرات بعد</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="mt-8 pt-6 border-t border-gray-200">
                                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div v-if="processing" class="flex items-center gap-2 text-sm text-gray-600">
                                            <div
                                                class="w-4 h-4 border-2 border-blue-500 border-t-transparent rounded-full animate-spin">
                                            </div>
                                            جاري حفظ التعديلات...
                                        </div>
                                        <div v-if="form.recentlySuccessful"
                                            class="flex items-center gap-2 text-sm text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            تم حفظ التعديلات بنجاح!
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <button type="button" @click="resetForm" :disabled="processing || !form.isDirty"
                                            :class="['px-5 py-2.5 text-sm font-medium rounded-xl border transition-all duration-300',
                                                processing || !form.isDirty
                                                    ? 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed'
                                                    : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50 hover:shadow-md']">
                                            إعادة تعيين
                                        </button>

                                        <button type="submit" :disabled="processing || !form.isDirty"
                                            :class="['px-5 py-2.5 text-sm font-medium rounded-xl transition-all duration-300 flex items-center gap-2',
                                                processing || !form.isDirty
                                                    ? 'bg-gradient-to-r from-gray-400 to-gray-500 text-white cursor-not-allowed'
                                                    : 'bg-gradient-to-r from-emerald-500 to-green-500 text-white hover:from-emerald-600 hover:to-green-600 hover:shadow-lg transform hover:-translate-y-0.5']">
                                            <svg v-if="processing" class="w-4 h-4 animate-spin" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                            <svg v-else class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                            </svg>
                                            حفظ التعديلات
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Quick Actions -->

                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div v-if="showDeleteModal"
                class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-50">
                <div
                    class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-100">
                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="p-2 bg-gradient-to-r from-red-500 to-pink-500 rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.22 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">تأكيد الحذف</h3>
                                <p class="text-sm text-gray-600">هل أنت متأكد من حذف هذا السند؟</p>
                            </div>
                        </div>

                        <div class="bg-red-50 rounded-xl p-4 mb-6 border border-red-200">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">رقم السند:</span>
                                    <span class="text-sm font-bold text-gray-900">#{{ reciptstudent?.id }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">الطالب:</span>
                                    <span class="text-sm font-bold text-gray-900">{{ reciptstudent?.student?.user?.name
                                        || 'غير محدد' }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">المبلغ:</span>
                                    <span class="text-sm font-bold text-red-700">{{ formatCurrency(reciptstudent?.debit
                                        || 0) }}</span>
                                </div>
                            </div>
                        </div>

                        <p class="text-sm text-gray-500 mb-6">
                            ⚠️ تحذير: هذا الإجراء لا يمكن التراجع عنه. سيتم حذف السند نهائياً من النظام.
                        </p>

                        <div class="flex items-center justify-end gap-3">
                            <button @click="showDeleteModal = false"
                                class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-all duration-300">
                                إلغاء
                            </button>

                            <button @click="deletereciptstudent" :disabled="deleting"
                                :class="['px-5 py-2.5 text-sm font-medium text-white rounded-xl transition-all duration-300 flex items-center gap-2',
                                    deleting
                                        ? 'bg-gradient-to-r from-red-400 to-pink-400 cursor-not-allowed'
                                        : 'bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 hover:shadow-lg']">
                                <svg v-if="deleting" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                {{ deleting ? 'جاري الحذف...' : 'نعم، احذف السند' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import Banner from '@/Components/Banner.vue'

const props = defineProps({
    reciptstudent: {
        type: Object,
        default: () => ({})
    },
    // students: {
    //     type: Array,
    //     default: () => []
    // },
    commonDescriptions: {
        type: Array,
        default: () => [
            'رسوم تسجيل الفصل الدراسي الأول',
            'رسوم الكتب والمقررات الدراسية',
            'رسوم النشاطات الرياضية',
            'رسوم الرحلات التعليمية',
            'رسوم الخدمات الطلابية',
            'رسوم الفعاليات الثقافية',
            'رسوم الامتحانات والتقييم'
        ]
    }
})

// State
const showDeleteModal = ref(false)
const deleting = ref(false)
const processing = ref(false)

// Initialize form with reciptstudent data
const form = useForm({
    student_id: props.reciptstudent?.student_id || '',
    debit: props.reciptstudent?.debit || 0,
    date: props.reciptstudent?.date || new Date().toISOString().split('T')[0],
    description: props.reciptstudent?.description || ''
})

// Store original values for comparison
const originalValues = ref({
    student_id: props.reciptstudent?.student_id,
    student_name: props.reciptstudent?.student?.user?.name || props.reciptstudent?.student_id,
    amount: props.reciptstudent?.debit || 0,
    date: props.reciptstudent?.date,
    description: props.reciptstudent?.description
})

// Computed Properties
const selectedStudent = computed(() => {
    return form.student_id
    // return props.students.find(student => student.id == form.student_id) || null
})

// Methods
const formatCurrency = (amount) => {
    if (!amount && amount !== 0) return '0.00 ر.س'
    return new Intl.NumberFormat('ar-SA', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(amount) + ' ر.س'
}

const formatDate = (date) => {
    if (!date) return '--'
    const d = new Date(date)
    return d.toLocaleDateString('ar-SA')
}

const getInitials = (name) => {
    if (!name) return '?'
    return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2)
}

const resetForm = () => {
    form.student_id = originalValues.value.student_id
    form.debit = originalValues.value.amount
    form.date = originalValues.value.date
    form.description = originalValues.value.description
}

const submitForm = () => {
    form.put(route('receipt_fees.update', props.reciptstudent?.id), {
        preserveScroll: true,

    })
}

const printreciptstudent = () => {
    if (props.reciptstudent?.id) {
        window.open(route('reciptstudent_fees.print', props.reciptstudent.id), '_blank')
    }
}

const confirmDelete = () => {
    showDeleteModal.value = true
}

const deletereciptstudent = () => {
    if (!props.reciptstudent?.id) return

    deleting.value = true

    form.delete(route('reciptstudent_fees.destroy', props.reciptstudent.id), {
        preserveScroll: true,
        onSuccess: () => {
            // Redirect will happen automatically
        },
        onError: () => {
            deleting.value = false
            showDeleteModal.value = false
        },
        onFinish: () => {
            deleting.value = false
        }
    })
}

// Watch for form changes
watch(() => form.isDirty, (isDirty) => {
    if (isDirty) {
        // يمكنك إضافة أي تفاعل هنا عند تغيير النموذج
    }
})

// Lifecycle
onMounted(() => {
    console.log('reciptstudent data:', props.reciptstudent)
    console.log('Students:', props.students)
})
</script>

<style scoped>
/* تأثيرات الظل */
.shadow-soft {
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
}

/* تأثيرات التدرج */
.gradient-border-animated {
    position: relative;
    border: double 1px transparent;
    background-image: linear-gradient(white, white),
        linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    background-origin: border-box;
    background-clip: padding-box, border-box;
}

/* تأثيرات التحويم */
.hover-lift {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
}

/* تأثيرات التركيز */
.focus-glow:focus {
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

/* أنيميشن النبض */
@keyframes pulse-subtle {

    0%,
    100% {
        opacity: 1;
    }

    50% {
        opacity: 0.7;
    }
}

.animate-pulse-subtle {
    animation: pulse-subtle 2s ease-in-out infinite;
}

/* تأثيرات الإدخال */
input:disabled,
select:disabled,
textarea:disabled {
    background-color: #f9fafb;
    cursor: not-allowed;
    opacity: 0.7;
}

/* تحسين مظهر شريط التمرير في textarea */
textarea::-webkit-scrollbar {
    width: 6px;
}

textarea::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

textarea::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

textarea::-webkit-scrollbar-thumb:hover {
    background: #a1a1a1;
}

/* تأثيرات النافذة المنبثقة */
.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}

.modal-content-enter-active,
.modal-content-leave-active {
    transition: all 0.3s ease;
}

.modal-content-enter-from {
    opacity: 0;
    transform: scale(0.9);
}

.modal-content-leave-to {
    opacity: 0;
    transform: scale(0.9);
}
</style>