<template>
  <Head title="المواد الدراسية" />
  <DashboardLayouts >
    <Banner></Banner>
    <div dir="rtl">
       <!-- Header Section -->
    <div class="mb-8">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
          <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-3">
            <div class="p-2 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
              </svg>
            </div>
            المواد الدراسية
          </h1>
          <p class="text-gray-600 dark:text-gray-400 mt-2">
            إدارة وعرض جميع المواد الدراسية في النظام
          </p>
        </div>
        <div class="flex items-center gap-3">
          <button 
            @click="$inertia.visit(route('subjects.create'))"
            class="flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg hover:from-blue-700 hover:to-purple-700 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800 transition-all shadow-lg hover:shadow-xl"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            إضافة مادة جديدة
          </button>
        </div>
      </div>
 
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-900/10 rounded-xl p-5 border border-blue-100 dark:border-blue-900/30">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 dark:text-gray-400">إجمالي المواد</p>
              <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ subjects.length }}</p>
            </div>
            <div class="p-3 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
              <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-gradient-to-r from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-900/10 rounded-xl p-5 border border-green-100 dark:border-green-900/30">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 dark:text-gray-400">المواد النشطة</p>
              <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ activeSubjects }}</p>
            </div>
            <div class="p-3 bg-green-100 dark:bg-green-900/30 rounded-lg">
              <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-gradient-to-r from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-900/10 rounded-xl p-5 border border-purple-100 dark:border-purple-900/30">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 dark:text-gray-400">مع معلم</p>
              <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ assignedSubjects }}</p>
            </div>
            <div class="p-3 bg-purple-100 dark:bg-purple-900/30 rounded-lg">
              <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-gradient-to-r from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-900/10 rounded-xl p-5 border border-amber-100 dark:border-amber-900/30">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm text-gray-600 dark:text-gray-400">متوسط الحصص</p>
              <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ averageHours }}</p>
            </div>
            <div class="p-3 bg-amber-100 dark:bg-amber-900/30 rounded-lg">
              <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
      <!-- Table Header -->
      <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">
        <div class="flex  sm:flex-row sm:items-center sm:justify-between gap-4">
          <div class=" flex items-center gap-4">
            <div class="relative  max-w-sm">
              <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
              </div>
              <input
                v-model="searchQuery"
                type="text"
                class="w-50 pl-10 pr-4 py-2.5 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                placeholder="ابحث عن مادة..."
              >
            </div>
            
            <div>
              <select 
              v-model="filterGrade"
              class=" px-4 py-2.5 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            >
              <option value="" selected>جميع الصفوف</option>
              <option v-for="grade in uniqueGrades" :key="grade.id" :value="grade.id">
                {{ grade.name }}
              </option>
            </select>
            </div>
            
          </div>
          
          <div class="flex items-center gap-3">
            <div class="text-sm text-gray-600 dark:text-gray-400">
              عرض {{ filteredSubjects.length }} من {{ subjects.length }}
            </div>
            <button 
              @click="refreshData"
              class="p-2.5 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors"
              title="تحديث"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Subjects Table -->
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 dark:bg-gray-900/50">
            <tr>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider cursor-pointer" @click="sortBy('name')">
                <div class="flex items-center  gap-1">
                  اسم المادة
                  <svg v-if="sortColumn === 'name'" class="w-4 h-4" :class="{ 'rotate-180': sortDirection === 'desc' }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                  </svg>
                </div>
              </th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                الصف / الشعبة
              </th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                المعلم المسؤول
              </th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider cursor-pointer" @click="sortBy('weekly_hours')">
                <div class="flex items-center  gap-1">
                  الحصص
                  <svg v-if="sortColumn === 'weekly_hours'" class="w-4 h-4" :class="{ 'rotate-180': sortDirection === 'desc' }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                  </svg>
                </div>
              </th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider cursor-pointer" @click="sortBy('status')">
                <div class="flex items-center  gap-1">
                  الحالة
                  <svg v-if="sortColumn === 'status'" class="w-4 h-4" :class="{ 'rotate-180': sortDirection === 'desc' }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                  </svg>
                </div>
              </th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                الإجراءات
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            <tr v-for="subject in filteredSubjects" :key="subject.id" class="hover:bg-gray-50 dark:hover:bg-gray-900/30 transition-colors">
              <!-- Subject Name -->
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" :class="getSubjectColor(subject.name)">
                      <span class="text-white font-bold">{{ getSubjectInitial(subject.name) }}</span>
                    </div>
                  </div>
                  <div>
                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                      {{ subject.name }}
                    </div>
                    <div v-if="subject.description" class="text-xs text-gray-500 dark:text-gray-400 truncate max-w-xs">
                      {{ subject.description }}
                    </div>
                  </div>
                </div>
              </td>

              <!-- Grade & Section -->
              <td class="px-6 py-4">
                <div class="text-right">
                  <div class="text-sm font-medium text-gray-900 dark:text-white">
                    {{ subject.grade?.name || 'غير محدد' }}
                  </div>
                  <div class="text-xs text-gray-500 dark:text-gray-400">
                    {{ subject.section?.name || 'غير محدد' }}
                  </div>
                </div>
              </td>

              <!-- Teacher -->
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div v-if="subject.teacher" class="flex-shrink-0">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center">
                      <span class="text-white text-xs font-bold">
                        {{ getInitials(subject.teacher.user?.name) }}
                      </span>
                    </div>
                  </div>
                  <div>
                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                      {{ subject.teacher?.user?.name || 'غير معين' }}
                    </div>
                    <div v-if="subject.teacher" class="text-xs text-gray-500 dark:text-gray-400">
                      {{ subject.teacher.specialization || 'تخصص' }}
                    </div>
                  </div>
                </div>
              </td>

              <!-- Weekly Hours -->
              <td class="px-6 py-4">
                <div class="text-right">
                  <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full" :class="getHoursColor(subject.weekly_hours)">
                    <span class="text-sm font-medium">{{ subject.weekly_hours }}</span>
                    <span class="text-xs">حصه/أسبوع</span>
                  </div>
                </div>
              </td>

              <!-- Status -->
              <td class="px-6 py-4">
                <div class="text-right">
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium" :class="getStatusClasses(subject.status)">
                    <span class="w-2 h-2 rounded-full mr-2" :class="getStatusDotClass(subject.status)"></span>
                    {{ getStatusText(subject.status) }}
                  </span>
                </div>
              </td>

              <!-- Actions -->
              <td class="px-6 py-4">
                <div class="flex items-center  gap-2">
                  <a :href="route('monthlymarks.show',subject.id)">
                     <button 
                    class="p-2 text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-colors"
                    title=" ادخال الدرجات الشهرية"
                  >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                  </button>

                  </a>
                   <a :href="route('monthlymarks.show',subject.id)">
                     <button 
                    class="p-2 text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-colors"
                    title=" عرض الدرجات الشهرية"
                  >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>عرض الدرجات الشهري
                  </button>

                  </a>
                 
                  
                  <button 
                    @click="editSubject(subject)"
                    class="p-2 text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300 hover:bg-green-50 dark:hover:bg-green-900/20 rounded-lg transition-colors"
                    title="تعديل"
                  >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                  </button>
                  
                  <button 
                    @click="deleteSubject(subject)"
                    class="p-2 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors"
                    title="حذف"
                  >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                  </button>
                </div>
              </td>
            </tr>

            <!-- Empty State -->
            <tr v-if="filteredSubjects.length === 0">
              <td colspan="6" class="px-6 py-12 text-center">
                <div class="flex flex-col items-center justify-center">
                  <div class="w-16 h-16 mb-4 text-gray-400">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                  </div>
                  <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">لا توجد مواد دراسية</h3>
                  <p class="text-gray-600 dark:text-gray-400 mb-4">لم يتم إضافة أي مواد دراسية بعد</p>
                  <button 
                    @click="$inertia.visit(route('subjects.create'))"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    إضافة أول مادة
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="filteredSubjects.length > 0" class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div class="text-sm text-gray-700 dark:text-gray-400">
            عرض
            <select v-model="itemsPerPage" class="mx-2 px-2 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700">
              <option>5</option>
              <option>10</option>
              <option>20</option>
              <option>50</option>
            </select>
            سجل في الصفحة
          </div>
          
          <div class="flex items-center gap-2">
            <button 
              @click="currentPage = 1"
              :disabled="currentPage === 1"
              class="px-3 py-1.5 text-sm rounded-lg border border-gray-300 dark:border-gray-600 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              الأولى
            </button>
            <button 
              @click="prevPage"
              :disabled="currentPage === 1"
              class="px-3 py-1.5 text-sm rounded-lg border border-gray-300 dark:border-gray-600 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              السابق
            </button>
            
            <div class="flex items-center gap-1">
              <span 
                v-for="page in visiblePages" 
                :key="page"
                @click="currentPage = page"
                class="px-3 py-1.5 text-sm rounded-lg cursor-pointer transition-colors"
                :class="currentPage === page 
                  ? 'bg-blue-600 text-white' 
                  : 'border border-gray-300 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700'"
              >
                {{ page }}
              </span>
              <span v-if="showEllipsis" class="px-2">...</span>
            </div>
            
            <button 
              @click="nextPage"
              :disabled="currentPage === totalPages"
              class="px-3 py-1.5 text-sm rounded-lg border border-gray-300 dark:border-gray-600 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              التالي
            </button>
            <button 
              @click="currentPage = totalPages"
              :disabled="currentPage === totalPages"
              class="px-3 py-1.5 text-sm rounded-lg border border-gray-300 dark:border-gray-600 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              الأخيرة
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Subject Details Modal -->
    <div v-if="selectedSubject" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" @click="selectedSubject = null"></div>
        
        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-2xl text-right overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
          <div class="px-6 pt-6 pb-4">
            <div class="flex items-center justify-between mb-6">
              <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                تفاصيل المادة الدراسية
              </h3>
              <button @click="selectedSubject = null" class="text-gray-400 hover:text-gray-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
            
            <div class="space-y-6">
              <!-- Subject Header -->
              <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-blue-50 to-purple-50 dark:from-gray-900 dark:to-gray-800 rounded-xl">
                <div class="w-16 h-16 rounded-xl flex items-center justify-center" :class="getSubjectColor(selectedSubject.name)">
                  <span class="text-white text-2xl font-bold">{{ getSubjectInitial(selectedSubject.name) }}</span>
                </div>
                <div>
                  <h4 class="text-xl font-bold text-gray-900 dark:text-white">{{ selectedSubject.name }}</h4>
                  <p class="text-gray-600 dark:text-gray-400">{{ selectedSubject.description || 'لا يوجد وصف' }}</p>
                </div>
              </div>
              
              <!-- Details Grid -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Academic Info -->
                <div class="space-y-4">
                  <div>
                    <h5 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">المعلومات الأكاديمية</h5>
                    <div class="space-y-3">
                      <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">الصف الدراسي:</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ selectedSubject.grade?.name || 'غير محدد' }}</span>
                      </div>
                      <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">الشعبة:</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ selectedSubject.section?.name || 'غير محدد' }}</span>
                      </div>
                      <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">الحصص الأسبوعية:</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300">
                          {{ selectedSubject.weekly_hours }} حصة
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Teacher Info -->
                <div class="space-y-4">
                  <h5 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">المعلم المسؤول</h5>
                  <div v-if="selectedSubject.teacher" class="flex items-center gap-4 p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center">
                      <span class="text-white font-bold">{{ getInitials(selectedSubject.teacher.user?.name) }}</span>
                    </div>
                    <div>
                      <h6 class="font-medium text-gray-900 dark:text-white">{{ selectedSubject.teacher.user?.name }}</h6>
                      <p class="text-sm text-gray-600 dark:text-gray-400">{{ selectedSubject.teacher.specialization || 'تخصص' }}</p>
                      <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">{{ selectedSubject.teacher.degree || 'درجة' }}</p>
                    </div>
                  </div>
                  <div v-else class="p-4 bg-gray-50 dark:bg-gray-900/50 rounded-xl text-center">
                    <p class="text-gray-500 dark:text-gray-400">لم يتم تعيين معلم بعد</p>
                  </div>
                </div>
              </div>
              
              <!-- Status & Dates -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <h5 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">حالة المادة</h5>
                  <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium" :class="getStatusClasses(selectedSubject.status)">
                    <span class="w-2 h-2 rounded-full mr-2" :class="getStatusDotClass(selectedSubject.status)"></span>
                    {{ getStatusText(selectedSubject.status) }}
                  </span>
                </div>
                <div>
                  <h5 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">تاريخ الإنشاء</h5>
                  <p class="text-sm text-gray-900 dark:text-white">
                    {{ formatDate(selectedSubject.created_at) }}
                  </p>
                </div>
              </div>
            </div>
          </div>
          
          <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-200 dark:border-gray-700">
            <div class="flex  gap-3">
              <button 
                @click="editSubject(selectedSubject)"
                class="px-6 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300"
              >
                <svg class="w-4 h-4 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                تعديل المادة
              </button>
              <button 
                @click="selectedSubject = null"
                class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600"
              >
                إغلاق
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    </div>
   
  </DashboardLayouts>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import Banner from '@/Components/Banner.vue'
import { Head, useForm } from '@inertiajs/vue3'

const props = defineProps({
  subjects: Array,
})

// State
const searchQuery = ref('')
const filterGrade = ref('')
const sortColumn = ref('name')
const sortDirection = ref('asc')
const currentPage = ref(1)
const itemsPerPage = ref(10)
const selectedSubject = ref(null)

// Computed Properties
const uniqueGrades = computed(() => {
  const grades = props.subjects.map(s => s.grade).filter(Boolean)
  return [...new Map(grades.map(g => [g.id, g])).values()]
})

const filteredSubjects = computed(() => {
  let filtered = [...props.subjects]

  // Apply search filter
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    filtered = filtered.filter(subject =>
      subject.name.toLowerCase().includes(query)
      //  ||
      // subject.description?.toLowerCase().includes(query) ||
      // subject.teacher?.user?.name.toLowerCase().includes(query)
    )
  }

  // Apply grade filter
  if (filterGrade.value) {
    filtered = filtered.filter(subject => 
      subject.grade?.id == filterGrade.value
    )
  }

  // Apply sorting
  filtered.sort((a, b) => {
    let aValue = a[sortColumn.value]
    let bValue = b[sortColumn.value]

    // Handle nested properties
    if (sortColumn.value === 'teacher.user.name') {
      aValue = a.teacher?.user?.name || ''
      bValue = b.teacher?.user?.name || ''
    }

    if (sortDirection.value === 'asc') {
      return aValue > bValue ? 1 : -1
    } else {
      return aValue < bValue ? 1 : -1
    }
  })

  return filtered
})

const paginatedSubjects = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + itemsPerPage.value
  return filteredSubjects.value.slice(start, end)
})

const totalPages = computed(() => {
  return Math.ceil(filteredSubjects.value.length / itemsPerPage.value)
})

const visiblePages = computed(() => {
  const pages = []
  const maxVisible = 5
  let start = Math.max(1, currentPage.value - Math.floor(maxVisible / 2))
  let end = Math.min(totalPages.value, start + maxVisible - 1)

  if (end - start + 1 < maxVisible) {
    start = Math.max(1, end - maxVisible + 1)
  }

  for (let i = start; i <= end; i++) {
    pages.push(i)
  }

  return pages
})

const showEllipsis = computed(() => {
  return totalPages.value > 5 && currentPage.value < totalPages.value - 2
})

const activeSubjects = computed(() => {
  return props.subjects.filter(s => s.status === 'active').length
})

const assignedSubjects = computed(() => {
  return props.subjects.filter(s => s.teacher).length
})

const averageHours = computed(() => {
  if (props.subjects.length === 0) return 0
  const total = props.subjects.reduce((sum, s) => sum + (s.weekly_hours || 0), 0)
  return Math.round(total / props.subjects.length)
})

// Methods
const sortBy = (column) => {
  if (sortColumn.value === column) {
    sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc'
  } else {
    sortColumn.value = column
    sortDirection.value = 'asc'
  }
}

const prevPage = () => {
  if (currentPage.value > 1) currentPage.value--
}

const nextPage = () => {
  if (currentPage.value < totalPages.value) currentPage.value++
}

const getSubjectColor = (name) => {
  const colors = [
    'bg-gradient-to-r from-blue-500 to-blue-600',
    'bg-gradient-to-r from-purple-500 to-purple-600',
    'bg-gradient-to-r from-green-500 to-green-600',
    'bg-gradient-to-r from-red-500 to-red-600',
    'bg-gradient-to-r from-yellow-500 to-yellow-600',
    'bg-gradient-to-r from-indigo-500 to-indigo-600',
    'bg-gradient-to-r from-pink-500 to-pink-600',
    'bg-gradient-to-r from-teal-500 to-teal-600'
  ]
  const index = name.charCodeAt(0) % colors.length
  return colors[index]
}

const getSubjectInitial = (name) => {
  return name.charAt(0).toUpperCase()
}

const getInitials = (name) => {
  if (!name) return '?'
  return name.split(' ').map(n => n[0]).join('').toUpperCase()
}

const getHoursColor = (hours) => {
  if (hours <= 2) return 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300'
  if (hours <= 4) return 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300'
  if (hours <= 6) return 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300'
  return 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300'
}

const getStatusClasses = (status) => {
  switch (status) {
    case 'active':
      return 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300'
    case 'inactive':
      return 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300'
    default:
      return 'bg-gray-100 dark:bg-gray-900/30 text-gray-800 dark:text-gray-300'
  }
}

const getStatusDotClass = (status) => {
  switch (status) {
    case 'active':
      return 'bg-green-500'
    case 'inactive':
      return 'bg-red-500'
    default:
      return 'bg-gray-500'
  }
}

const getStatusText = (status) => {
  switch (status) {
    case 'active':
      return 'نشط'
    case 'inactive':
      return 'غير نشط'
    default:
      return status || 'غير محدد'
  }
}

const formatDate = (dateString) => {
  if (!dateString) return 'غير محدد'
  const date = new Date(dateString)
  return date.toLocaleDateString('ar-SA', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

const viewSubject = (subject) => {
  selectedSubject.value = subject
}

const editSubject = (subject) => {
  window.location.href = route('subjects.edit', subject.id)
}

const deleteSubject = (subject) => {
  if (confirm(`هل أنت متأكد من حذف المادة "${subject.name}"؟`)) {
    useForm({}).delete(route('subjects.destroy', subject.id), {
      preserveScroll: true,
      onSuccess: () => {
        // Show success message
      }
    })
  }
}

const refreshData = () => {
  window.location.reload()
}

// Lifecycle
onMounted(() => {
  // Any initialization code
})
</script>

<style scoped>
/* Custom styles */
.rotate-180 {
  transform: rotate(180deg);
}

/* Smooth transitions */
tr {
  transition: all 0.2s ease-in-out;
}

/* Better hover effects */
button:hover {
  transform: translateY(-1px);
}

/* Custom scrollbar for table */
.overflow-x-auto::-webkit-scrollbar {
  height: 6px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: #555;
}
</style>