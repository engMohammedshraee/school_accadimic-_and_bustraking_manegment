<!-- resources/js/Pages/MonthlyMarks/Index.vue -->
<template>
  <Head title="الدرجات الشهرية" />
  <DashboardLayouts>
    <Banner>
      <template #title>
        <div class="flex items-center gap-3">
          <ChartBarIcon class="w-6 h-6" />
          نظام الدرجات الشهرية
        </div>
      </template>
    </Banner>

    <div dir="rtl" class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
      <!-- Header Stats -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl p-6 text-white shadow-lg">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm opacity-90">إجمالي الطلاب</p>
              <p class="text-2xl font-bold mt-2">{{ stats?.total_students || students.length || 0 }}</p>
            </div>
            <UsersIcon class="w-10 h-10 opacity-80" />
          </div>
        </div>
        
        <div class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl p-6 text-white shadow-lg">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm opacity-90">إجمالي الشهور</p>
              <p class="text-2xl font-bold mt-2">{{ stats?.total_months || 0 }}</p>
            </div>
            <CalendarIcon class="w-10 h-10 opacity-80" />
          </div>
        </div>
        
        <div class="bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl p-6 text-white shadow-lg">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm opacity-90">إجمالي المواد</p>
              <p class="text-2xl font-bold mt-2">{{ subjects?.length || 0 }}</p>
            </div>
            <BookOpenIcon class="w-10 h-10 opacity-80" />
          </div>
        </div>
        
        <div class="bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl p-6 text-white shadow-lg">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm opacity-90">إجمالي المراحل</p>
              <p class="text-2xl font-bold mt-2">{{ stages?.length || 0 }}</p>
            </div>
            <AcademicCapIcon class="w-10 h-10 opacity-80" />
          </div>
        </div>
      </div>

      <!-- Main Filter Card -->
      <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden mb-8">
        <!-- Card Header -->
        <div class="bg-gradient-to-r from-indigo-50 to-purple-50 border-b border-gray-200 px-6 py-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              <AdjustmentsHorizontalIcon class="w-6 h-6 text-indigo-600" />
              <h2 class="text-xl font-bold text-gray-800">تصفية وعرض الدرجات</h2>
            </div>
            <div class="flex items-center gap-2">
              <button
                @click="resetFilters"
                class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800 flex items-center gap-2"
              >
                <ArrowPathIcon class="w-4 h-4" />
                إعادة تعيين
              </button>
            </div>
          </div>
          <p class="text-sm text-gray-600 mt-2">حدد الفلاتر للبحث عن الدرجات أو إدخال درجات جديدة</p>
        </div>

        <!-- Filter Form -->
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-6">
            <!-- Month -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                <div class="flex items-center gap-2">
                  <CalendarDaysIcon class="w-4 h-4 text-gray-500" />
                  الشهر
                </div>
              </label>
              <div class="relative">
                <select
                  v-model="filters.month_number"
                  class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 appearance-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200 bg-white"
                >
                  <option value="">اختر الشهر</option>
                  <option v-for="month in months" :value="month.value" :key="month.value">
                    {{ month.label }}
                  </option>
                </select>
                <ChevronDownIcon class="absolute left-3 top-3 w-4 h-4 text-gray-400 pointer-events-none" />
              </div>
            </div>

            <!-- Academic Year -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                <div class="flex items-center gap-2">
                  <CalendarIcon class="w-4 h-4 text-gray-500" />
                  السنة الدراسية
                </div>
              </label>
              <div class="relative">
                <input
                  type="text"
                  v-model="filters.academic_year"
                  placeholder="مثال: 2024-2025"
                  class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                />
                <CalendarIcon class="absolute left-3 top-3 w-4 h-4 text-gray-400" />
              </div>
            </div>

            <!-- Term -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                <div class="flex items-center gap-2">
                  <AcademicCapIcon class="w-4 h-4 text-gray-500" />
                  الفصل الدراسي
                </div>
              </label>
              <div class="relative">
                <select
                  v-model="filters.term"
                  class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 appearance-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200 bg-white"
                >
                  <option value="">اختر الفصل</option>
                  <option value="1">الفصل الأول</option>
                  <option value="2">الفصل الثاني</option>
                </select>
                <ChevronDownIcon class="absolute left-3 top-3 w-4 h-4 text-gray-400 pointer-events-none" />
              </div>
            </div>

            <!-- Stage -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                <div class="flex items-center gap-2">
                  <BuildingLibraryIcon class="w-4 h-4 text-gray-500" />
                  المرحلة الدراسية
                </div>
              </label>
              <div class="relative">
                <select
                  v-model="filters.stage_id"
                  @change="loadGrades"
                  :disabled="loading.grades"
                  class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 appearance-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                  :class="loading.grades ? 'bg-gray-100' : 'bg-white'"
                >
                  <option value="">اختر المرحلة</option>
                  <option v-for="stage in stages" :value="stage.id" :key="stage.id">
                    {{ stage.name }}
                  </option>
                </select>
                <ChevronDownIcon class="absolute left-3 top-3 w-4 h-4 text-gray-400 pointer-events-none" />
                <ArrowPathIcon v-if="loading.grades" class="absolute right-3 top-3 w-4 h-4 text-indigo-500 animate-spin" />
              </div>
            </div>

            <!-- Grade -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                <div class="flex items-center gap-2">
                  <UserGroupIcon class="w-4 h-4 text-gray-500" />
                  الصف الدراسي
                </div>
              </label>
              <div class="relative">
                <select
                  v-model="filters.grade_id"
                  @change="loadSections"
                  :disabled="!filters.stage_id || loading.sections"
                  class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 appearance-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                  :class="!filters.stage_id || loading.sections ? 'bg-gray-100' : 'bg-white'"
                >
                  <option value="">اختر الصف</option>
                  <option v-for="grade in grades" :value="grade.id" :key="grade.id">
                    {{ grade.name }}
                  </option>
                </select>
                <ChevronDownIcon class="absolute left-3 top-3 w-4 h-4 text-gray-400 pointer-events-none" />
                <ArrowPathIcon v-if="loading.sections" class="absolute right-3 top-3 w-4 h-4 text-indigo-500 animate-spin" />
              </div>
            </div>

            <!-- Section -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                <div class="flex items-center gap-2">
                  <UsersIcon class="w-4 h-4 text-gray-500" />
                  الشعبة
                </div>
              </label>
              <div class="relative">
                <select
                  v-model="filters.section_id"
                  @change="loadSubjects"
                  :disabled="!filters.grade_id || loading.subjects"
                  class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 appearance-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                  :class="!filters.grade_id || loading.subjects ? 'bg-gray-100' : 'bg-white'"
                >
                  <option value="">اختر الشعبة</option>
                  <option v-for="section in sections" :value="section.id" :key="section.id">
                    {{ section.name }}
                  </option>
                </select>
                <ChevronDownIcon class="absolute left-3 top-3 w-4 h-4 text-gray-400 pointer-events-none" />
                <ArrowPathIcon v-if="loading.subjects" class="absolute right-3 top-3 w-4 h-4 text-indigo-500 animate-spin" />
              </div>
            </div>

            <!-- Subject -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                <div class="flex items-center gap-2">
                  <BookOpenIcon class="w-4 h-4 text-gray-500" />
                  المادة الدراسية
                </div>
              </label>
              <div class="relative">
                <select
                  v-model="filters.subject_id"
                  @change="loadStudents"
                  :disabled="!filters.section_id || loading.subjects"
                  class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 appearance-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                  :class="!filters.section_id ? 'bg-gray-100' : 'bg-white'"
                >
                  <option value="">اختر المادة</option>
                  <option v-for="subject in subjects" :value="subject.id" :key="subject.id">
                    {{ subject.name }}
                  </option>
                </select>
                <ChevronDownIcon class="absolute left-3 top-3 w-4 h-4 text-gray-400 pointer-events-none" />
                <ArrowPathIcon v-if="loading.students" class="absolute right-3 top-3 w-4 h-4 text-indigo-500 animate-spin" />
              </div>
            </div>

            <!-- Actions -->
            <!-- <div class="lg:col-span-2 flex items-end gap-4">
              <button
                @click="searchGrades"
                :disabled="!isSearchValid || loading.search"
                :class="[
                  'flex-1 px-6 py-3 rounded-lg font-medium transition duration-200 flex items-center justify-center gap-2',
                  isSearchValid && !loading.search
                    ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white hover:from-indigo-600 hover:to-purple-700 shadow-md hover:shadow-lg'
                    : 'bg-gray-200 text-gray-500 cursor-not-allowed'
                ]"
              >
                <template v-if="loading.search">
                  <ArrowPathIcon class="w-4 h-4 animate-spin" />
                  جاري البحث...
                </template>
                <template v-else>
                  <MagnifyingGlassIcon class="w-4 h-4" />
                  بحث عن الدرجات
                </template>
              </button>
              
              <button
                @click="goToCreate"
                :disabled="!isCreateValid"
                :class="[
                  'flex-1 px-6 py-3 rounded-lg font-medium transition duration-200 flex items-center justify-center gap-2',
                  isCreateValid
                    ? 'bg-gradient-to-r from-emerald-500 to-green-600 text-white hover:from-emerald-600 hover:to-green-700 shadow-md hover:shadow-lg'
                    : 'bg-gray-200 text-gray-500 cursor-not-allowed'
                ]"
              >
                <PlusIcon class="w-4 h-4" />
                إدخال درجات جديدة
              </button>
            </div> -->
          </div>

          <!-- Quick Stats -->
          <div v-if="isAnyFilterSelected" class="bg-gray-50 rounded-xl p-4 border border-gray-200">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                  <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                  <span class="text-sm text-gray-700">المرحلة: {{ selectedStageName }}</span>
                </div>
                <div class="flex items-center gap-2" v-if="selectedGradeName">
                  <div class="w-3 h-3 rounded-full bg-green-500"></div>
                  <span class="text-sm text-gray-700">الصف: {{ selectedGradeName }}</span>
                </div>
                <div class="flex items-center gap-2" v-if="selectedSectionName">
                  <div class="w-3 h-3 rounded-full bg-purple-500"></div>
                  <span class="text-sm text-gray-700">الشعبة: {{ selectedSectionName }}</span>
                </div>
                <div class="flex items-center gap-2" v-if="selectedSubjectName">
                  <div class="w-3 h-3 rounded-full bg-orange-500"></div>
                  <span class="text-sm text-gray-700">المادة: {{ selectedSubjectName }}</span>
                </div>
                <div class="flex items-center gap-2" v-if="students.length > 0">
                  <div class="w-3 h-3 rounded-full bg-cyan-500"></div>
                  <span class="text-sm text-gray-700">الطلاب: {{ students.length }}</span>
                </div>
              </div>
              <div class="text-sm text-gray-600">
                {{ getCurrentDate() }}
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Students Table Section -->
      <div v-if="showStudentsTable" class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 mb-8">
        <!-- Table Header -->
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200 px-6 py-4">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between">
            <div>
              <h3 class="text-lg font-semibold text-gray-800">قائمة الطلاب</h3>
              <p class="text-sm text-gray-600 mt-1">إجمالي الطلاب: {{ students.length }} طالب</p>
            </div>
            <div class="mt-3 sm:mt-0">
              <div class="flex items-center gap-4">
                <button
                  @click="loadStudents"
                  class="px-4 py-2 text-sm text-indigo-600 hover:text-indigo-800 flex items-center gap-2"
                >
                  <ArrowPathIcon class="w-4 h-4" />
                  تحديث القائمة
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Students Table -->
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="bg-gray-50">
                <th class="py-4 px-6 text-right font-semibold text-gray-700 border-b border-gray-200 min-w-[60px]">
                  #
                </th>
                <th class="py-4 px-6 text-right font-semibold text-gray-700 border-b border-gray-200 min-w-[200px]">
                  <div class="flex items-center gap-2">
                    <UserIcon class="w-4 h-4 text-gray-500" />
                    اسم الطالب
                  </div>
                </th>
                <th class="py-4 px-6 text-right font-semibold text-gray-700 border-b border-gray-200 min-w-[150px]">
                  <div class="flex items-center gap-2">
                    <IdentificationIcon class="w-4 h-4 text-gray-500" />
                    رقم الطالب
                  </div>
                </th>
                <th class="py-4 px-6 text-right font-semibold text-gray-700 border-b border-gray-200 min-w-[120px]">
                  <div class="flex items-center gap-2">
                    <PhoneIcon class="w-4 h-4 text-gray-500" />
                    الهاتف
                  </div>
                </th>
                <th class="py-4 px-6 text-right font-semibold text-gray-700 border-b border-gray-200 min-w-[100px]">
                  <div class="flex items-center gap-2">
                    <UserCircleIcon class="w-4 h-4 text-gray-500" />
                    الجنس
                  </div>
                </th>
                <th class="py-4 px-6 text-right font-semibold text-gray-700 border-b border-gray-200 min-w-[150px]">
                  <div class="flex items-center gap-2">
                    <AcademicCapIcon class="w-4 h-4 text-gray-500" />
                    الصف / الشعبة
                  </div>
                </th>
                <th class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[150px]">
                  <div class="flex flex-col items-center gap-1">
                    <ClipboardDocumentCheckIcon class="w-4 h-4 text-gray-500" />
                    <span>الحالة</span>
                  </div>
                </th>
                <th class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[150px]">
                  <div class="flex flex-col items-center gap-1">
                    <Cog6ToothIcon class="w-4 h-4 text-gray-500" />
                    <span>الإجراءات</span>
                  </div>
                </th>
              </tr>
            </thead>
            <tbody>
              <tr 
                v-for="(student, index) in students" 
                :key="student.id"
                :class="[
                  'border-b border-gray-100 hover:bg-gray-50 transition duration-150',
                  index % 2 === 0 ? 'bg-white' : 'bg-gray-50/50'
                ]"
              >
                <!-- Index -->
                <td class="py-4 px-6 text-center text-gray-500">
                  {{ index + 1 }}
                </td>

                <!-- Student Name -->
                <td class="py-4 px-6 text-gray-800 font-medium">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full overflow-hidden bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center">
                      <img 
                        v-if="student.user?.photo" 
                        :src="student.user.photo" 
                        :alt="student.user.name"
                        class="w-full h-full object-cover"
                      >
                      <UserIcon v-else class="w-5 h-5 text-indigo-600" />
                    </div>
                    <div>
                      <div class="font-medium">{{ student.user?.name || student.name }}</div>
                      <div class="text-xs text-gray-500">{{ student.user?.email || 'لا يوجد بريد' }}</div>
                    </div>
                  </div>
                </td>

                <!-- Student ID -->
                <td class="py-4 px-6">
                  <div class="font-medium text-gray-800">{{ student.id }}</div>
                  <div class="text-xs text-gray-500">{{ student.user?.phone || 'لا يوجد هاتف' }}</div>
                </td>

                <!-- Phone -->
                <td class="py-4 px-6">
                  <div class="flex items-center gap-2">
                    <PhoneIcon class="w-4 h-4 text-gray-400" />
                    <span class="text-gray-800">{{ student.user?.phone || 'لا يوجد' }}</span>
                  </div>
                </td>

                <!-- Gender -->
                <td class="py-4 px-6">
                  <div class="flex items-center gap-2">
                    <UserCircleIcon class="w-4 h-4" :class="student.user?.gender === 'male' ? 'text-blue-500' : 'text-pink-500'" />
                    <span :class="[
                      'px-2 py-1 rounded-full text-xs font-medium',
                      student.user?.gender === 'male' 
                        ? 'bg-blue-100 text-blue-800'
                        : 'bg-pink-100 text-pink-800'
                    ]">
                      {{ student.user?.gender === 'male' ? 'ذكر' : student.user?.gender === 'female' ? 'أنثى' : 'غير محدد' }}
                    </span>
                  </div>
                </td>

                <!-- Grade/Section -->
                <td class="py-4 px-6">
                  <div class="space-y-1">
                    <div class="flex items-center gap-2">
                      <AcademicCapIcon class="w-4 h-4 text-gray-400" />
                      <span class="text-sm font-medium text-gray-800">{{ student.grade?.name || 'غير محدد' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                      <UsersIcon class="w-4 h-4 text-gray-400" />
                      <span class="text-xs text-gray-600">{{ student.section?.name || 'غير محدد' }}</span>
                    </div>
                  </div>
                </td>

                <!-- Status -->
                <td class="py-4 px-6 text-center">
                  <div 
                    :class="[
                      'text-sm px-3 py-1 rounded-full font-medium inline-block',
                      getStudentStatusClass(student)
                    ]"
                  >
                    {{ getStudentStatus(student) }}
                  </div>
                </td>

                <!-- Actions -->
                <td class="py-4 px-6 text-center">
                  <div class="flex items-center justify-center gap-2">
                    <button
                      @click="viewStudentGrades(student)"
                      class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition duration-200"
                      title="عرض الدرجات"
                    >
                      <EyeIcon class="w-4 h-4" />
                    </button>
                    <button
                      @click="addGradesForStudent(student)"
                      class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition duration-200"
                      title="إضافة درجات"
                    >
                      <PlusIcon class="w-4 h-4" />
                    </button>
                    <button
                      @click="viewStudentDetails(student)"
                      class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition duration-200"
                      title="تفاصيل الطالب"
                    >
                      <DocumentTextIcon class="w-4 h-4" />
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Empty Students State -->
        <div v-if="students.length === 0 && filters.subject_id" class="text-center py-12">
          <div class="max-w-md mx-auto">
            <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
              <UserGroupIcon class="w-10 h-10 text-gray-400" />
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">لا توجد طلاب</h3>
            <p class="text-gray-600 mb-6">لم يتم العثور على طلاب في هذه الشعبة</p>
          </div>
        </div>

        <!-- Students Table Footer -->
        <div v-if="students.length > 0" class="bg-gray-50 border-t border-gray-200 px-6 py-4">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between">
            <div class="text-sm text-gray-600 mb-4 sm:mb-0">
              <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                  <div class="w-2 h-2 rounded-full bg-green-500"></div>
                  <span>نشط: {{ activeStudentsCount }}</span>
                </div>
                <div class="flex items-center gap-2">
                  <div class="w-2 h-2 rounded-full bg-yellow-500"></div>
                  <span>متوقف: {{ inactiveStudentsCount }}</span>
                </div>
                <div class="flex items-center gap-2">
                  <div class="w-2 h-2 rounded-full bg-red-500"></div>
                  <span>ملغي: {{ cancelledStudentsCount }}</span>
                </div>
              </div>
            </div>
            <div class="flex items-center gap-4">
              <div class="text-sm text-gray-600">
                عرض {{ students.length }} طالب
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Results Section -->
      <div v-if="showResults">
        <!-- Results Header -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-6 border border-gray-100">
          <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div>
              <h3 class="text-xl font-bold text-gray-800 mb-2">نتائج البحث</h3>
              <div class="flex flex-wrap gap-3">
                <div class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-sm flex items-center gap-2">
                  <CalendarIcon class="w-3 h-3" />
                  الشهر: {{ filters.month_number }}
                </div>
                <div class="bg-green-50 text-green-700 px-3 py-1 rounded-full text-sm flex items-center gap-2">
                  <CalendarIcon class="w-3 h-3" />
                  السنة: {{ filters.academic_year }}
                </div>
                <div class="bg-purple-50 text-purple-700 px-3 py-1 rounded-full text-sm flex items-center gap-2">
                  <AcademicCapIcon class="w-3 h-3" />
                  الفصل: {{ filters.term === '1' ? 'الأول' : 'الثاني' }}
                </div>
                <div class="bg-orange-50 text-orange-700 px-3 py-1 rounded-full text-sm flex items-center gap-2">
                  <BookOpenIcon class="w-3 h-3" />
                  المادة: {{ selectedSubjectName }}
                </div>
              </div>
            </div>
            <div class="mt-4 md:mt-0">
              <button
                @click="exportToExcel"
                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition duration-200 flex items-center gap-2"
              >
                <ArrowDownTrayIcon class="w-4 h-4" />
                تصدير Excel
              </button>
            </div>
          </div>
        </div>

        <!-- Grades Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
          <!-- Table Header -->
          <div class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200 px-6 py-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between">
              <div>
                <h3 class="text-lg font-semibold text-gray-800">الدرجات الشهرية للطلاب</h3>
                <p class="text-sm text-gray-600 mt-1">إجمالي الدرجات: {{ monthlyGrades.length }}</p>
              </div>
              <div class="mt-3 sm:mt-0">
                <div class="flex items-center gap-4">
                  <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                    <span class="text-sm text-gray-600">ناجح</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                    <span class="text-sm text-gray-600">مقبول</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    <span class="text-sm text-gray-600">راسب</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Table -->
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead>
                <tr class="bg-gray-50">
                  <th class="py-4 px-6 text-right font-semibold text-gray-700 border-b border-gray-200 min-w-[200px] sticky right-0 bg-gray-50 z-10">
                    <div class="flex items-center gap-2">
                      <UserIcon class="w-4 h-4 text-gray-500" />
                      اسم الطالب
                    </div>
                  </th>
                  <th class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[120px]">
                    <div class="flex flex-col items-center gap-1">
                      <DocumentTextIcon class="w-4 h-4 text-blue-500" />
                      <span>تحريري</span>
                    </div>
                  </th>
                  <th class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[120px]">
                    <div class="flex flex-col items-center gap-1">
                      <MicrophoneIcon class="w-4 h-4 text-green-500" />
                      <span>شفوي</span>
                    </div>
                  </th>
                  <th class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[120px]">
                    <div class="flex flex-col items-center gap-1">
                      <HomeIcon class="w-4 h-4 text-orange-500" />
                      <span>واجب</span>
                    </div>
                  </th>
                  <th class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[120px]">
                    <div class="flex flex-col items-center gap-1">
                      <CheckCircleIcon class="w-4 h-4 text-purple-500" />
                      <span>حضور</span>
                    </div>
                  </th>
                  <th class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[120px]">
                    <div class="flex flex-col items-center gap-1">
                      <CalculatorIcon class="w-4 h-4 text-red-500" />
                      <span>المجموع</span>
                    </div>
                  </th>
                  <th class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[150px]">
                    <div class="flex flex-col items-center gap-1">
                      <ChartBarIcon class="w-4 h-4 text-indigo-500" />
                      <span>النسبة</span>
                    </div>
                  </th>
                  <th class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[150px]">
                    <div class="flex flex-col items-center gap-1">
                      <ExclamationTriangleIcon class="w-4 h-4 text-gray-500" />
                      <span>الحالة</span>
                    </div>
                  </th>
                  <th class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[150px]">
                    <div class="flex flex-col items-center gap-1">
                      <Cog6ToothIcon class="w-4 h-4 text-gray-500" />
                      <span>الإجراءات</span>
                    </div>
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr 
                  v-for="(grade, index) in monthlyGrades" 
                  :key="grade.id"
                  :class="[
                    'border-b border-gray-100 hover:bg-gray-50 transition duration-150',
                    index % 2 === 0 ? 'bg-white' : 'bg-gray-50/50'
                  ]"
                >
                  <!-- Student Name -->
                  <td class="py-4 px-6 text-gray-800 font-medium sticky right-0 bg-inherit z-10">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center">
                        <UserIcon class="w-4 h-4 text-indigo-600" />
                      </div>
                      <div>
                        <div class="font-medium">{{ grade.student_name }}</div>
                        <div class="text-xs text-gray-500">{{ grade.student_id }}</div>
                      </div>
                    </div>
                  </td>

                  <!-- Written -->
                  <td class="py-4 px-6 text-center">
                    <div class="font-semibold text-gray-800">{{ grade.written || 0 }}</div>
                  </td>

                  <!-- Oral -->
                  <td class="py-4 px-6 text-center">
                    <div class="font-semibold text-gray-800">{{ grade.oral || 0 }}</div>
                  </td>

                  <!-- Homework -->
                  <td class="py-4 px-6 text-center">
                    <div class="font-semibold text-gray-800">{{ grade.homework || 0 }}</div>
                  </td>

                  <!-- Attendance -->
                  <td class="py-4 px-6 text-center">
                    <div class="font-semibold text-gray-800">{{ grade.attendance || 0 }}</div>
                  </td>

                  <!-- Total -->
                  <td class="py-4 px-6 text-center">
                    <div class="text-xl font-bold text-gray-800">
                      {{ calculateTotal(grade) }}
                    </div>
                  </td>

                  <!-- Percentage -->
                  <td class="py-4 px-6 text-center">
                    <div 
                      :class="[
                        'text-sm px-3 py-1 rounded-full font-medium',
                        getPercentageClass(grade)
                      ]"
                    >
                      {{ calculatePercentage(grade) }}%
                    </div>
                  </td>

                  <!-- Status -->
                  <td class="py-4 px-6 text-center">
                    <div 
                      :class="[
                        'text-sm px-3 py-1 rounded-full font-medium',
                        getStatusClass(grade)
                      ]"
                    >
                      {{ getStatus(grade) }}
                    </div>
                  </td>

                  <!-- Actions -->
                  <td class="py-4 px-6 text-center">
                    <div class="flex items-center justify-center gap-2">
                      <button
                        @click="editGrade(grade)"
                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition duration-200"
                        title="تعديل"
                      >
                        <PencilIcon class="w-4 h-4" />
                      </button>
                      <button
                        @click="deleteGrade(grade)"
                        class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition duration-200"
                        title="حذف"
                      >
                        <TrashIcon class="w-4 h-4" />
                      </button>
                      <button
                        @click="viewDetails(grade)"
                        class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition duration-200"
                        title="تفاصيل"
                      >
                        <EyeIcon class="w-4 h-4" />
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Empty State -->
          <div v-if="monthlyGrades.length === 0" class="text-center py-12">
            <div class="max-w-md mx-auto">
              <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                <ExclamationTriangleIcon class="w-10 h-10 text-gray-400" />
              </div>
              <h3 class="text-lg font-semibold text-gray-800 mb-2">لا توجد نتائج</h3>
              <p class="text-gray-600 mb-6">لم يتم العثور على درجات للبحث المحدد</p>
              <button
                @click="goToCreate"
                class="px-6 py-2 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-lg hover:from-indigo-600 hover:to-purple-700 transition duration-200"
              >
                إدخال درجات جديدة
              </button>
            </div>
          </div>

          <!-- Table Footer -->
          <div v-if="monthlyGrades.length > 0" class="bg-gray-50 border-t border-gray-200 px-6 py-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between">
              <div class="text-sm text-gray-600 mb-4 sm:mb-0">
                <div class="flex items-center gap-4">
                  <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-green-500"></div>
                    <span>ناجح: {{ passedCount }}</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-yellow-500"></div>
                    <span>مقبول: {{ acceptableCount }}</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-red-500"></div>
                    <span>راسب: {{ failedCount }}</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                    <span>المعدل: {{ averagePercentage }}%</span>
                  </div>
                </div>
              </div>
              <div class="flex items-center gap-4">
                <div class="text-sm text-gray-600">
                  عرض {{ monthlyGrades.length }} من {{ totalResults }} نتيجة
                </div>
                <div class="flex gap-2">
                  <button
                    @click="prevPage"
                    :disabled="currentPage === 1"
                    class="px-3 py-1 border border-gray-300 rounded-lg disabled:opacity-50"
                  >
                    السابق
                  </button>
                  <button
                    @click="nextPage"
                    :disabled="currentPage * perPage >= totalResults"
                    class="px-3 py-1 border border-gray-300 rounded-lg disabled:opacity-50"
                  >
                    التالي
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Initial State -->
      <div v-else-if="!showStudentsTable" class="text-center py-16">
        <div class="max-w-md mx-auto">
          <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-gradient-to-br from-purple-100 to-pink-100 flex items-center justify-center">
            <ChartBarIcon class="w-12 h-12 text-purple-500" />
          </div>
          <h3 class="text-xl font-semibold text-gray-800 mb-2">مرحباً في نظام الدرجات الشهرية</h3>
          <p class="text-gray-600 mb-8">حدد المرحلة والصف والشعبة والمادة لعرض الطلاب وإدخال الدرجات</p>
          <div class="grid grid-cols-2 gap-4">
            <div class="bg-blue-50 p-4 rounded-xl">
              <UserGroupIcon class="w-8 h-8 text-blue-500 mx-auto mb-2" />
              <h4 class="font-medium text-blue-700">عرض الطلاب</h4>
              <p class="text-sm text-blue-600 mt-1">عرض قائمة الطلاب حسب المادة</p>
            </div>
            <div class="bg-green-50 p-4 rounded-xl">
              <PlusIcon class="w-8 h-8 text-green-500 mx-auto mb-2" />
              <h4 class="font-medium text-green-700">إدخال درجات</h4>
              <p class="text-sm text-green-600 mt-1">إضافة درجات شهرية جديدة</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>

<script setup>
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue';
import Banner from '@/Components/Banner.vue';
import { Head, router } from '@inertiajs/vue3';
import { reactive, ref, computed, onMounted, watch } from 'vue';
import axios from 'axios';

const props = defineProps({
  stages: Array,
  stats: Object
});

// Reactive state
const filters = reactive({
  month_number: '',
  academic_year: '',
  term: '',
  stage_id: '',
  grade_id: '',
  section_id: '',
  subject_id: ''
});

const loading = reactive({
  grades: false,
  sections: false,
  subjects: false,
  students: false,
  search: false
});

const grades = ref([]);
const sections = ref([]);
const subjects = ref([]);
const students = ref([]);
const monthlyGrades = ref([]);
const showStudentsTable = ref(false);
const showResults = ref(false);
const hasSearched = ref(false);
const currentPage = ref(1);
const perPage = ref(20);
const totalResults = ref(0);

// Months data
const months = [
  { value: 1, label: 'شهر 1' },
  { value: 2, label: 'شهر 2' },
  { value: 3, label: 'شهر 3' },
  { value: 4, label: 'شهر 4' },
  { value: 5, label: 'شهر 5' },
  { value: 6, label: 'شهر 6' },
  { value: 7, label: 'شهر 7' },
  { value: 8, label: 'شهر 8' },
  { value: 9, label: 'شهر 9' },
  { value: 10, label: 'شهر 10' },
  { value: 11, label: 'شهر 11' },
  { value: 12, label: 'شهر 12' }
];

// Computed properties
const isSearchValid = computed(() => {
  return filters.month_number && 
         filters.academic_year && 
         filters.term && 
         filters.subject_id;
});

const isCreateValid = computed(() => {
  return filters.month_number && 
         filters.academic_year && 
         filters.term && 
         filters.subject_id &&
         filters.section_id;
});

const isAnyFilterSelected = computed(() => {
  return filters.month_number || 
         filters.academic_year || 
         filters.term || 
         filters.stage_id;
});

const selectedStageName = computed(() => {
  if (!filters.stage_id) return '';
  const stage = props.stages.find(s => s.id == filters.stage_id);
  return stage ? stage.name : '';
});

const selectedGradeName = computed(() => {
  if (!filters.grade_id) return '';
  const grade = grades.value.find(g => g.id == filters.grade_id);
  return grade ? grade.name : '';
});

const selectedSectionName = computed(() => {
  if (!filters.section_id) return '';
  const section = sections.value.find(s => s.id == filters.section_id);
  return section ? section.name : '';
});

const selectedSubjectName = computed(() => {
  if (!filters.subject_id) return '';
  const subject = subjects.value.find(s => s.id == filters.subject_id);
  return subject ? subject.name : '';
});

const activeStudentsCount = computed(() => {
  return students.value.filter(student => student.status === 'active').length;
});

const inactiveStudentsCount = computed(() => {
  return students.value.filter(student => student.status === 'inactive').length;
});

const cancelledStudentsCount = computed(() => {
  return students.value.filter(student => student.status === 'cancelled').length;
});

const passedCount = computed(() => {
  return monthlyGrades.value.filter(grade => {
    const total = calculateTotal(grade);
    return total >= 50;
  }).length;
});

const acceptableCount = computed(() => {
  return monthlyGrades.value.filter(grade => {
    const total = calculateTotal(grade);
    return total >= 40 && total < 50;
  }).length;
});

const failedCount = computed(() => {
  return monthlyGrades.value.filter(grade => {
    const total = calculateTotal(grade);
    return total < 40;
  }).length;
});

const averagePercentage = computed(() => {
  if (monthlyGrades.value.length === 0) return 0;
  const total = monthlyGrades.value.reduce((sum, grade) => {
    return sum + calculatePercentage(grade);
  }, 0);
  return (total / monthlyGrades.value.length).toFixed(1);
});

// Methods
const getCurrentDate = () => {
  const now = new Date();
  return now.toLocaleDateString('ar-EG', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
};

const loadGrades = async () => {
  if (!filters.stage_id) {
    grades.value = [];
    filters.grade_id = '';
    resetDependentFilters();
    return;
  }

  loading.grades = true;
  try {
    const response = await axios.get(route('students.getgrades', filters.stage_id));
    grades.value = response.data;
    filters.grade_id = '';
    resetDependentFilters();
  } catch (error) {
    console.error('Error loading grades:', error);
    grades.value = [];
    resetDependentFilters();
  } finally {
    loading.grades = false;
  }
};

const loadSections = async () => {
  if (!filters.grade_id) {
    sections.value = [];
    filters.section_id = '';
    resetDependentFilters();
    return;
  }

  loading.sections = true;
  try {
    const response = await axios.get(route('students.getsections', filters.grade_id));
    sections.value = response.data;
    filters.section_id = '';
    resetDependentFilters();
  } catch (error) {
    console.error('Error loading sections:', error);
    sections.value = [];
    resetDependentFilters();
  } finally {
    loading.sections = false;
  }
};

const loadSubjects = async () => {
  if (!filters.section_id) {
    subjects.value = [];
    filters.subject_id = '';
    resetDependentFilters();
    return;
  }

  loading.subjects = true;
  try {
    const response = await axios.get(route('section.subject', filters.section_id));
    subjects.value = response.data;
    filters.subject_id = '';
    students.value = [];
    showStudentsTable.value = false;
  } catch (error) {
    console.error('Error loading subjects:', error);
    subjects.value = [];
    resetDependentFilters();
  } finally {
    loading.subjects = false;
  }
};

const loadStudents = async () => {
//     console.log('loadStudents called');
//   console.log('section_id:', filters.section_id);
//   console.log('subject_id:', filters.subject_id);
  if (!filters.section_id || !filters.subject_id) {
    students.value = [];
    showStudentsTable.value = false;
    return;
  }

  loading.students = true;
  try {
    // استدعاء الرابط لجلب الطلاب بناءً على الشعبة
    const response = await axios.get(route('sections.show', filters.section_id));
    students.value = response.data;
    showStudentsTable.value = true;
  } catch (error) {
    console.error('Error loading students:', error);
    students.value = [];
    showStudentsTable.value = false;
  } finally {
    loading.students = false;
  }
};

const resetDependentFilters = () => {
  subjects.value = [];
  filters.subject_id = '';
  students.value = [];
  showStudentsTable.value = false;
  monthlyGrades.value = [];
  showResults.value = true;
};

const getStudentStatus = (student) => {
  return student.status === 'active' ? 'نشط' : 
         student.status === 'inactive' ? 'متوقف' : 
         student.status === 'cancelled' ? 'ملغي' : 'غير محدد';
};

const getStudentStatusClass = (student) => {
  switch (student.status) {
    case 'active': return 'bg-green-100 text-green-800';
    case 'inactive': return 'bg-yellow-100 text-yellow-800';
    case 'cancelled': return 'bg-red-100 text-red-800';
    default: return 'bg-gray-100 text-gray-800';
  }
};

const viewStudentGrades = (student) => {
  router.get(route('students.grades', student.id));
};

const addGradesForStudent = (student) => {
  if (!isCreateValid.value) {
    alert('يرجى تعبئة جميع الحقول المطلوبة أولاً');
    return;
  }
  
  const queryParams = {
    month_number: filters.month_number,
    academic_year: filters.academic_year,
    term: filters.term,
    subject_id: filters.subject_id,
    section_id: filters.section_id,
    student_id: student.id
  };

  router.get(route('monthlymarks.create'), queryParams);
};

const viewStudentDetails = (student) => {
  router.get(route('students.show', student.id));
};

const searchGrades = async () => {
  if (!isSearchValid.value) return;

  loading.search = true;
  hasSearched.value = true;
  
  try {
    const params = {
      month_number: filters.month_number,
      academic_year: filters.academic_year,
      term: filters.term,
      subject_id: filters.subject_id,
      section_id: filters.section_id,
      page: currentPage.value,
      per_page: perPage.value
    };

    const response = await axios.get(route('monthlymarks.search'), { params });
    monthlyGrades.value = response.data.data || response.data;
    totalResults.value = response.data.total || monthlyGrades.value.length;
    showResults.value = true;
  } catch (error) {
    console.error('Error searching grades:', error);
    monthlyGrades.value = [];
  } finally {
    loading.search = false;
  }
};

const goToCreate = () => {
  if (!isCreateValid.value) return;

  const queryParams = {
    month_number: filters.month_number,
    academic_year: filters.academic_year,
    term: filters.term,
    subject_id: filters.subject_id,
    section_id: filters.section_id
  };

  router.get(route('monthlymarks.create'), queryParams);
};

const resetFilters = () => {
  filters.month_number = '';
  filters.academic_year = '';
  filters.term = '';
  filters.stage_id = '';
  filters.grade_id = '';
  filters.section_id = '';
  filters.subject_id = '';
  
  grades.value = [];
  sections.value = [];
  subjects.value = [];
  students.value = [];
  monthlyGrades.value = [];
  showStudentsTable.value = false;
  showResults.value = false;
  hasSearched.value = false;
  currentPage.value = 1;
};

const calculateTotal = (grade) => {
  const written = parseFloat(grade.written) || 0;
  const oral = parseFloat(grade.oral) || 0;
  const homework = parseFloat(grade.homework) || 0;
  const attendance = parseFloat(grade.attendance) || 0;
  return written + oral + homework + attendance;
};

const calculatePercentage = (grade) => {
  const total = calculateTotal(grade);
  return ((total / 100) * 100).toFixed(1);
};

const getPercentageClass = (grade) => {
  const percentage = calculatePercentage(grade);
  if (percentage >= 85) return 'bg-green-100 text-green-800';
  if (percentage >= 70) return 'bg-blue-100 text-blue-800';
  if (percentage >= 50) return 'bg-yellow-100 text-yellow-800';
  return 'bg-red-100 text-red-800';
};

const getStatus = (grade) => {
  const percentage = calculatePercentage(grade);
  if (percentage >= 50) return 'ناجح';
  if (percentage >= 40) return 'مقبول';
  return 'راسب';
};

const getStatusClass = (grade) => {
  const percentage = calculatePercentage(grade);
  if (percentage >= 50) return 'bg-green-100 text-green-800';
  if (percentage >= 40) return 'bg-yellow-100 text-yellow-800';
  return 'bg-red-100 text-red-800';
};

const editGrade = (grade) => {
  router.get(route('monthlymarks.edit', grade.id));
};

const deleteGrade = async (grade) => {
  if (confirm('هل أنت متأكد من حذف هذه الدرجة؟')) {
    try {
      await axios.delete(route('monthlymarks.destroy', grade.id));
      monthlyGrades.value = monthlyGrades.value.filter(g => g.id !== grade.id);
    } catch (error) {
      console.error('Error deleting grade:', error);
    }
  }
};

const viewDetails = (grade) => {
  router.get(route('monthlymarks.show', grade.id));
};

const exportToExcel = () => {
  // Implement export to Excel functionality
  alert('سيتم تنزيل ملف Excel');
};

const prevPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--;
    searchGrades();
  }
};

const nextPage = () => {
  if (currentPage.value * perPage.value < totalResults.value) {
    currentPage.value++;
    searchGrades();
  }
};

// Watchers
watch(() => filters.academic_year, (newYear) => {
  if (!newYear) return;
  
  // Auto format academic year
  if (newYear.match(/^\d{4}$/)) {
    filters.academic_year = `${newYear}-${parseInt(newYear) + 1}`;
  }
});

watch(() => filters.subject_id, (newSubjectId) => {
  if (newSubjectId && filters.section_id) {
    loadStudents();
  }
});

// Initialize
onMounted(() => {
  const currentYear = new Date().getFullYear();
  filters.academic_year = `${currentYear}-${currentYear + 1}`;
  filters.month_number = new Date().getMonth() + 1;
});
</script>

<style>
@keyframes slide-up {
  from {
    transform: translateY(100%);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

.animate-slide-up {
  animation: slide-up 0.3s ease-out;
}

/* Custom scrollbar */
.overflow-x-auto::-webkit-scrollbar {
  height: 8px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: #555;
}

/* Sticky column fix */
.sticky-right-0 {
  position: sticky;
  right: 0;
  z-index: 10;
}

/* Student photo styles */
.avatar-img {
  object-fit: cover;
  object-position: center;
}
</style>