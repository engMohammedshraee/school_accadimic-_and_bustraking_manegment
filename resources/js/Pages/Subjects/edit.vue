<!-- resources/js/Pages/Subjects/Edit.vue -->
<template>

  <Head :title="`تعديل مادة: ${subject.name}`" />
  <DashboardLayouts>
    <Banner></Banner>
    <div dir="rtl">
      <!-- Header -->
      <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
          <div>
            <div class="flex items-center gap-3 mb-2">
              <div class="p-2 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
              </div>
              <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                تعديل المادة: <span class="text-blue-600 dark:text-blue-400">{{ subject.name }}</span>
              </h1>
            </div>
            <p class="text-gray-600 dark:text-gray-400">
              آخر تحديث: {{ formatDate(subject.updated_at) }}
            </p>
          </div>
          <div class="flex items-center gap-3">
            <button @click="$inertia.visit(route('subjects.show', subject.id))"
              class="flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700 transition-all">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
              عرض التفاصيل
            </button>
            <button @click="$inertia.visit(route('subjects.index'))"
              class="flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700 transition-all">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
              رجوع للقائمة
            </button>
          </div>
        </div>

        <!-- Subject Info Card -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
          <div
            class="bg-gradient-to-r from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-900/10 rounded-xl p-4 border border-blue-100 dark:border-blue-900/30">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600 dark:text-gray-400">الصف الدراسي</p>
                <p class="text-lg font-bold text-gray-900 dark:text-white mt-1">{{ subject.grade?.name || 'غير محدد' }}
                </p>
              </div>
              <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                  viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                </svg>
              </div>
            </div>
          </div>

          <div
            class="bg-gradient-to-r from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-900/10 rounded-xl p-4 border border-purple-100 dark:border-purple-900/30">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600 dark:text-gray-400">الشعبة</p>
                <p class="text-lg font-bold text-gray-900 dark:text-white mt-1">{{ subject.section?.name || 'غير محدد'
                  }}</p>
              </div>
              <div class="p-2 bg-purple-100 dark:bg-purple-900/30 rounded-lg">
                <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor"
                  viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
              </div>
            </div>
          </div>

          <div
            class="bg-gradient-to-r from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-900/10 rounded-xl p-4 border border-green-100 dark:border-green-900/30">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600 dark:text-gray-400">الحصص الأسبوعية</p>
                <p class="text-lg font-bold text-gray-900 dark:text-white mt-1">{{ subject.weekly_hours || 0 }}</p>
              </div>
              <div class="p-2 bg-green-100 dark:bg-green-900/30 rounded-lg">
                <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor"
                  viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
            </div>
          </div>

          <div
            class="bg-gradient-to-r from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-900/10 rounded-xl p-4 border border-amber-100 dark:border-amber-900/30">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600 dark:text-gray-400">المعلم المسؤول</p>
                <p class="text-lg font-bold text-gray-900 dark:text-white mt-1 truncate">
                  {{ subject.teacher?.user?.name || 'غير محدد' }}
                </p>
              </div>
              <div class="p-2 bg-amber-100 dark:amber-900/30 rounded-lg">
                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor"
                  viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Form Container -->
      <div
        class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
        <!-- Form Progress -->
        <div
          class="px-8 py-4 border-b border-gray-100 dark:border-gray-700 bg-gradient-to-r from-blue-50 to-purple-50 dark:from-gray-900 dark:to-gray-800">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
              <div class="flex items-center gap-2">
                <div
                  class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-bold">
                  1</div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">المعلومات الأساسية</span>
              </div>
              <div class="w-12 h-0.5 bg-gray-300 dark:bg-gray-600"></div>
              <div class="flex items-center gap-2">
                <div
                  class="w-8 h-8 rounded-full bg-gray-300 dark:bg-gray-700 text-gray-600 dark:text-gray-400 flex items-center justify-center text-sm font-bold">
                  2</div>
                <span class="text-sm font-medium text-gray-500 dark:text-gray-500">التعيينات</span>
              </div>
            </div>
            <div class="text-sm text-gray-600 dark:text-gray-400">
              الخطوة 1 من 2
            </div>
          </div>
        </div>

        <!-- Horizontal Form Grid -->
        <div class="p-6">
          <form @submit.prevent="submitForm">
            <!-- First Row: Name and Basic Info -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
              <!-- Subject Name -->
              <div class="lg:col-span-2">
                <label class="block mb-2 text-sm font-semibold text-gray-900 dark:text-white">
                  اسم المادة *
                  <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                  </div>
                  <input v-model="form.name" type="text"
                    class="w-full pl-12 pr-4 py-3.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                    placeholder="أدخل اسم المادة" required>
                  <div class="absolute right-3 top-1/2 transform -translate-y-1/2 text-xs text-gray-500">
                    {{ form.name.length || 0 }}/50
                  </div>
                </div>
                <p v-if="form.errors.name" class="mt-1.5 text-xs text-red-600 dark:text-red-400">
                  {{ form.errors.name }}
                </p>
              </div>

              <!-- Grade -->
              <div>
                <label class="block mb-2 text-sm font-semibold text-gray-900 dark:text-white">
                  الصف الدراسي *
                  <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 14l9-5-9-5-9 5 9 5z" />
                    </svg>
                  </div>
                  <select v-model="form.grade_id" @change="onGradeChange"
                    class="w-full pl-12 pr-10 py-3.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none cursor-pointer transition-all"
                    required>
                    <option value="" disabled>اختر الصف</option>
                    <option v-for="grade in grades" :key="grade.id" :value="grade.id"
                      :selected="grade.id == subject.grade_id">
                      {{ grade.name }}
                    </option>
                  </select>
                  <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </div>
                </div>
              </div>

              <!-- Section -->
              <div>
                <label class="block mb-2 text-sm font-semibold text-gray-900 dark:text-white">
                  الشعبة *
                  <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                  </div>
                  <select v-model="form.section_id" :disabled="!form.grade_id"
                    class="w-full pl-12 pr-10 py-3.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none cursor-pointer transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                    required>
                    <option value="" disabled>
                      {{ form.grade_id ? 'اختر الشعبة' : 'اختر الصف أولاً' }}
                    </option>
                    <option v-for="section in availableSections" :key="section.id" :value="section.id"
                      :selected="section.id == subject.section_id">
                      {{ section.name }}
                    </option>
                  </select>
                  <div v-if="loadingSections" class="absolute inset-y-0 right-10 flex items-center">
                    <div class="w-4 h-4 border-2 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                  </div>
                  <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </div>
                </div>
              </div>
            </div>

            <!-- Second Row: Teacher, Hours, and Description -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
              <!-- Teacher -->
              <div>
                <label class="block mb-2 text-sm font-semibold text-gray-900 dark:text-white">
                  المعلم المسؤول
                  <span class="text-xs font-normal text-gray-500 dark:text-gray-400">(اختياري)</span>
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                  </div>
                  <select v-model="form.teacher_id"
                    class="w-full pl-12 pr-10 py-3.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none cursor-pointer transition-all">
                    <option value="">اختر المعلم</option>
                    <option v-for="teacher in teachers" :key="teacher.id" :value="teacher.id"
                      :selected="teacher.id == subject.teacher_id">
                      {{ teacher.user?.name || 'معلم' }}
                    </option>
                  </select>
                  <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </div>
                </div>
              </div>

              <!-- Weekly Hours -->
              <div>
                <label class="block mb-2 text-sm font-semibold text-gray-900 dark:text-white">
                  الحصص الأسبوعية *
                  <span class="text-red-500">*</span>
                </label>
                <div class="flex items-center gap-3">
                  <button type="button" @click="form.weekly_hours = Math.max(0, form.weekly_hours - 1)"
                    class="p-2.5 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                    <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor"
                      viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                    </svg>
                  </button>
                  <div class="flex-1">
                    <input v-model="form.weekly_hours" type="number" min="0" max="50"
                      class="w-full text-center py-3.5 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                    <div class="mt-1 text-xs text-center text-gray-500">
                      {{ form.weekly_hours }} حصة/أسبوع
                    </div>
                  </div>
                  <button type="button" @click="form.weekly_hours = Math.min(50, form.weekly_hours + 1)"
                    class="p-2.5 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                    <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor"
                      viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Description -->
              <div class="lg:col-span-2">
                <label class="block mb-2 text-sm font-semibold text-gray-900 dark:text-white">
                  وصف المادة
                  <span class="text-xs font-normal text-gray-500 dark:text-gray-400">(اختياري)</span>
                </label>
                <div class="relative">
                  <textarea v-model="form.description" rows="3"
                    class="w-full p-4 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all resize-none"
                    placeholder="أدخل وصفاً مختصراً للمادة..." maxlength="500"></textarea>
                  <div class="absolute bottom-2 right-2 text-xs text-gray-500">
                    {{ form.description?.length || 0 }}/500
                  </div>
                </div>
              </div>
            </div>

            <!-- School Info and Actions Row -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 pt-8 border-t border-gray-100 dark:border-gray-700">
              <!-- School Info -->
              <div class="lg:col-span-2">
                <div
                  class="flex items-center gap-4 p-4 bg-gradient-to-r from-blue-50 to-purple-50 dark:from-gray-900 dark:to-gray-800 rounded-xl border border-blue-100 dark:border-blue-900/30">
                  <div class="p-3 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                      viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                  </div>
                  <div class="flex-1">
                    <h3 class="font-bold text-gray-800 dark:text-white text-sm">{{ school?.name }}</h3>
                    <div class="flex items-center gap-4 mt-1">
                      <span class="text-xs text-gray-600 dark:text-gray-400">
                        <span class="font-medium text-gray-800 dark:text-gray-300">{{ grades.length }}</span> فصل
                      </span>
                      <span class="text-xs text-gray-600 dark:text-gray-400">
                        <span class="font-medium text-gray-800 dark:text-gray-300">{{ teachers.length }}</span> معلم
                      </span>
                      <span class="text-xs text-gray-600 dark:text-gray-400">
                        <span class="font-medium text-gray-800 dark:text-gray-300">ID: {{ subject.id }}</span>
                      </span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Form Actions -->
              <div class="lg:col-span-2">
                <div class="flex items-center justify-end gap-4">
                  <button type="button" @click="resetToOriginal"
                    class="px-6 py-3.5 text-sm font-medium text-gray-700 bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-all">
                    استعادة القيم الأصلية
                  </button>
                  <button type="submit" :disabled="form.processing || !form.isDirty"
                    class="flex items-center gap-2 px-8 py-3.5 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl hover:from-blue-700 hover:to-purple-700 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800 transition-all shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed"
                    :class="{ 'from-green-600 to-green-700 hover:from-green-700 hover:to-green-800': form.isDirty }">
                    <svg v-if="form.processing" class="w-5 h-5 animate-spin" fill="none" stroke="currentColor"
                      viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    {{ form.processing ? 'جاري التحديث...' : (form.isDirty ? 'حفظ التعديلات' : 'لم يتم التعديل') }}
                  </button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Quick Stats -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        <div
          class="bg-gradient-to-r from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-900/10 rounded-xl p-5 border border-blue-100 dark:border-blue-900/30">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 dark:text-gray-400">تاريخ الإنشاء</p>
              <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ formatDate(subject.created_at) }}</p>
            </div>
            <div class="p-3 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
              <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
          </div>
        </div>

        <div
          class="bg-gradient-to-r from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-900/10 rounded-xl p-5 border border-purple-100 dark:border-purple-900/30">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 dark:text-gray-400">آخر تحديث</p>
              <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ formatDate(subject.updated_at) }}</p>
            </div>
            <div class="p-3 bg-purple-100 dark:bg-purple-900/30 rounded-lg">
              <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
            </div>
          </div>
        </div>

        <div
          class="bg-gradient-to-r from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-900/10 rounded-xl p-5 border border-green-100 dark:border-green-900/30">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 dark:text-gray-400">الحالة</p>
              <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                <span class="px-3 py-1 rounded-full text-sm"
                  :class="subject.status ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400'">
                  {{ subject.status ? 'نشط' : 'غير نشط' }}
                </span>
              </p>
            </div>
            <div class="p-3 bg-green-100 dark:bg-green-900/30 rounded-lg">
              <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </div>
      </div>

      <!-- Success Notification -->
      <div v-if="showSuccess" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 max-w-md w-full mx-4 shadow-2xl">
          <div class="text-center">
            <div
              class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-green-100 dark:bg-green-900/30 mb-6">
              <svg class="h-10 w-10 text-green-600 dark:text-green-400" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">تم التحديث بنجاح!</h3>
            <p class="text-gray-600 dark:text-gray-400 mb-6">
              تم تحديث المادة "{{ form.name }}" بنجاح
            </p>
            <div class="flex gap-3">
              <button @click="showSuccess = false"
                class="flex-1 px-4 py-3 text-sm font-medium text-gray-700 bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                البقاء هنا
              </button>
              <Link :href="route('subjects.show', subject.id)"
                class="flex-1 px-4 py-3 text-sm font-medium text-white bg-blue-600 rounded-xl hover:bg-blue-700 transition-colors text-center">
              عرض التفاصيل
              </Link>
            </div>
          </div>
        </div>
      </div>

    </div>

  </DashboardLayouts>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import Banner from '@/Components/Banner.vue'
import axios from 'axios'

const props = defineProps({
  subject: Object,
  school: Object,
  currentSections: {
    type: Array,
    default: () => []
  }
})

// Form State
const form = useForm({
  name: props.subject.name,
  grade_id: props.subject.grade_id,
  section_id: props.subject.section_id,
  teacher_id: props.subject.teacher_id,
  description: props.subject.description || '',
  weekly_hours: props.subject.weekly_hours || 0,
  _method: 'PUT' // مهم لتعريف أن هذه عملية تحديث
})

// UI State
const showSuccess = ref(false)
const loadingSections = ref(false)
const dynamicSections = ref(props.currentSections)
const originalForm = ref({ ...form.data() })

// Computed Properties
const grades = computed(() => {
  return props.school?.grades || []
})

const teachers = computed(() => {
  return props.school?.teachers || []
})

const availableSections = computed(() => {
  // إذا تم تغيير الصف، استخدم الشعب الديناميكية
  // وإلا استخدم الشعب الأصلية أو الشعب الحالية
  return form.grade_id && dynamicSections.value.length > 0
    ? dynamicSections.value
    : props.currentSections
})

// Methods
const onGradeChange = async (event) => {
  const grade_id = event.target.value
  form.section_id = null

  if (!grade_id) {
    dynamicSections.value = []
    return
  }

  // إذا كان الصف هو نفسه الصف الأصلي، استخدم الشعب الأصلية
  if (grade_id == props.subject.grade_id) {
    dynamicSections.value = props.currentSections
    form.section_id = props.subject.section_id
    return
  }

  // جلب الشعب الجديدة
  loadingSections.value = true
  try {
    const { data } = await axios.get(route("students.getsections", grade_id))
    dynamicSections.value = data
  } catch (error) {
    console.error("Failed to load sections", error)
    dynamicSections.value = []
  } finally {
    loadingSections.value = false
  }
}

const submitForm = () => {
  form.put(route('subjects.update', props.subject.id), {
    preserveScroll: true,
    // onSuccess: () => {
    //   showSuccess.value = true
    //   // تحديث القيم الأصلية بعد الحفظ الناجح
    //   originalForm.value = {...form.data()}
    // },
    // onError: (errors) => {
    //   console.error('Form errors:', errors)
    // }
  })
}

const resetToOriginal = () => {
  form.reset()
  form.name = originalForm.value.name
  form.grade_id = originalForm.value.grade_id
  form.section_id = originalForm.value.section_id
  form.teacher_id = originalForm.value.teacher_id
  form.description = originalForm.value.description
  form.weekly_hours = originalForm.value.weekly_hours

  // إعادة تحميل الشعب الأصلية إذا كان الصف هو الأصلي
  if (form.grade_id == props.subject.grade_id) {
    dynamicSections.value = props.currentSections
  } else {
    onGradeChange({ target: { value: form.grade_id } })
  }
}

const formatDate = (dateString) => {
  if (!dateString) return 'غير محدد'
  const date = new Date(dateString)
  return date.toLocaleDateString('ar-SA', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

// Initialize sections on mount
onMounted(() => {
  // تحميل الشعب إذا كان الصف مختلف عن الأصلي
  if (form.grade_id && form.grade_id !== props.subject.grade_id) {
    onGradeChange({ target: { value: form.grade_id } })
  }
})
</script>

<style scoped>
/* Custom styling */
select,
input,
textarea {
  font-size: 0.95rem;
}

input:focus,
select:focus,
textarea:focus {
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

select {
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
  background-position: right 0.5rem center;
  background-repeat: no-repeat;
  background-size: 1.5em 1.5em;
  padding-right: 2.5rem;
}

select::-ms-expand {
  display: none;
}

input[type="number"]::-webkit-inner-spin-button,
input[type="number"]::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

* {
  transition: all 0.2s ease-in-out;
}

button:hover {
  transform: translateY(-1px);
}

/* Highlight changes */
input:focus,
select:focus,
textarea:focus {
  border-color: #3b82f6;
  background-color: rgba(59, 130, 246, 0.05);
}
</style>