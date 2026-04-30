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
                <div
                    class="bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl p-6 text-white shadow-lg"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm opacity-90">إجمالي الطلاب</p>
                            <p class="text-2xl font-bold mt-2">
                                {{ stats?.total_students || 0 }}
                            </p>
                        </div>
                        <UsersIcon class="w-10 h-10 opacity-80" />
                    </div>
                </div>

                <div
                    class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl p-6 text-white shadow-lg"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm opacity-90">إجمالي الدرجات</p>
                            <p class="text-2xl font-bold mt-2">
                                {{
                                    schoolmonthlymarks?.monthlymarks?.length ||
                                    0
                                }}
                            </p>
                        </div>
                        <DocumentChartBarIcon class="w-10 h-10 opacity-80" />
                    </div>
                </div>

                <div
                    class="bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl p-6 text-white shadow-lg"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm opacity-90">متوسط النسب</p>
                            <p class="text-2xl font-bold mt-2">
                                {{ averagePercentage }}%
                            </p>
                        </div>
                        <ChartBarIcon class="w-10 h-10 opacity-80" />
                    </div>
                </div>

                <div
                    class="bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl p-6 text-white shadow-lg"
                >
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm opacity-90">إجمالي المراحل</p>
                            <p class="text-2xl font-bold mt-2">
                                {{ stages?.length || 0 }}
                            </p>
                        </div>
                        <AcademicCapIcon class="w-10 h-10 opacity-80" />
                    </div>
                </div>
            </div>

            <!-- Main Filter Card -->
            <div
                class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden mb-8"
            >
                <div
                    class="bg-gradient-to-r from-indigo-50 to-purple-50 border-b border-gray-200 px-6 py-4"
                >
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <AdjustmentsHorizontalIcon
                                class="w-6 h-6 text-indigo-600"
                            />
                            <h2 class="text-xl font-bold text-gray-800">
                                تصفية وعرض الدرجات
                            </h2>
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
                    <p class="text-sm text-gray-600 mt-2">
                        حدد الفلاتر للبحث عن الدرجات حسب المرحلة والصف والشعبة
                        والمادة
                    </p>
                </div>

                <div class="p-6">
                    <div
                        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6"
                    >
                        <!-- Month -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                <div class="flex items-center gap-2">
                                    <CalendarDaysIcon
                                        class="w-4 h-4 text-gray-500"
                                    />
                                    الشهر
                                </div>
                            </label>
                            <div class="relative">
                                <select
                                    v-model="filters.month_number"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 appearance-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200 bg-white"
                                >
                                    <option value="">جميع الشهور</option>
                                    <option
                                        v-for="month in months"
                                        :value="month.value"
                                        :key="month.value"
                                    >
                                        {{ month.label }}
                                    </option>
                                </select>
                                <ChevronDownIcon
                                    class="absolute left-3 top-3 w-4 h-4 text-gray-400 pointer-events-none"
                                />
                            </div>
                        </div>

                        <!-- Academic Year -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                <div class="flex items-center gap-2">
                                    <CalendarIcon
                                        class="w-4 h-4 text-gray-500"
                                    />
                                    السنة الدراسية
                                </div>
                            </label>
                            <div class="relative">
                                <select
                                    v-model="filters.academic_year"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 appearance-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200 bg-white"
                                >
                                    <option value="">جميع السنوات</option>
                                    <option
                                        v-for="year in academicYears"
                                        :value="year"
                                        :key="year"
                                    >
                                        {{ year }}
                                    </option>
                                </select>
                                <ChevronDownIcon
                                    class="absolute left-3 top-3 w-4 h-4 text-gray-400 pointer-events-none"
                                />
                            </div>
                        </div>

                        <!-- Term -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                <div class="flex items-center gap-2">
                                    <AcademicCapIcon
                                        class="w-4 h-4 text-gray-500"
                                    />
                                    الفصل الدراسي
                                </div>
                            </label>
                            <div class="relative">
                                <select
                                    v-model="filters.term"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 appearance-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200 bg-white"
                                >
                                    <option value="">جميع الفصول</option>
                                    <option value="1">الفصل الأول</option>
                                    <option value="2">الفصل الثاني</option>
                                </select>
                                <ChevronDownIcon
                                    class="absolute left-3 top-3 w-4 h-4 text-gray-400 pointer-events-none"
                                />
                            </div>
                        </div>

                        <!-- Stage -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                <div class="flex items-center gap-2">
                                    <BuildingLibraryIcon
                                        class="w-4 h-4 text-gray-500"
                                    />
                                    المرحلة الدراسية
                                </div>
                            </label>
                            <div class="relative">
                                <select
                                    v-model="filters.stage_id"
                                    @change="loadGrades"
                                    :disabled="loading.grades"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 appearance-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                                    :class="
                                        loading.grades
                                            ? 'bg-gray-100'
                                            : 'bg-white'
                                    "
                                >
                                    <option value="">اختر المرحلة</option>
                                    <option
                                        v-for="stage in stages"
                                        :value="stage.id"
                                        :key="stage.id"
                                    >
                                        {{ stage.name }}
                                    </option>
                                </select>
                                <ChevronDownIcon
                                    class="absolute left-3 top-3 w-4 h-4 text-gray-400 pointer-events-none"
                                />
                                <ArrowPathIcon
                                    v-if="loading.grades"
                                    class="absolute right-3 top-3 w-4 h-4 text-indigo-500 animate-spin"
                                />
                            </div>
                        </div>

                        <!-- Grade -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                <div class="flex items-center gap-2">
                                    <UserGroupIcon
                                        class="w-4 h-4 text-gray-500"
                                    />
                                    الصف الدراسي
                                </div>
                            </label>
                            <div class="relative">
                                <select
                                    v-model="filters.grade_id"
                                    @change="loadSections"
                                    :disabled="
                                        !filters.stage_id || loading.sections
                                    "
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 appearance-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                                    :class="
                                        !filters.stage_id || loading.sections
                                            ? 'bg-gray-100'
                                            : 'bg-white'
                                    "
                                >
                                    <option value="">اختر الصف</option>
                                    <option
                                        v-for="grade in grades"
                                        :value="grade.id"
                                        :key="grade.id"
                                    >
                                        {{ grade.name }}
                                    </option>
                                </select>
                                <ChevronDownIcon
                                    class="absolute left-3 top-3 w-4 h-4 text-gray-400 pointer-events-none"
                                />
                                <ArrowPathIcon
                                    v-if="loading.sections"
                                    class="absolute right-3 top-3 w-4 h-4 text-indigo-500 animate-spin"
                                />
                            </div>
                        </div>

                        <!-- Section -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                <div class="flex items-center gap-2">
                                    <UsersIcon class="w-4 h-4 text-gray-500" />
                                    الشعبة
                                </div>
                            </label>
                            <div class="relative">
                                <select
                                    v-model="filters.section_id"
                                    @change="loadSubjects"
                                    :disabled="
                                        !filters.grade_id || loading.subjects
                                    "
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 appearance-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                                    :class="
                                        !filters.grade_id || loading.subjects
                                            ? 'bg-gray-100'
                                            : 'bg-white'
                                    "
                                >
                                    <option value="">اختر الشعبة</option>
                                    <option
                                        v-for="section in sections"
                                        :value="section.id"
                                        :key="section.id"
                                    >
                                        {{ section.name }}
                                    </option>
                                </select>
                                <ChevronDownIcon
                                    class="absolute left-3 top-3 w-4 h-4 text-gray-400 pointer-events-none"
                                />
                                <ArrowPathIcon
                                    v-if="loading.subjects"
                                    class="absolute right-3 top-3 w-4 h-4 text-indigo-500 animate-spin"
                                />
                            </div>
                        </div>

                        <!-- Subject -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 mb-2"
                            >
                                <div class="flex items-center gap-2">
                                    <BookOpenIcon
                                        class="w-4 h-4 text-gray-500"
                                    />
                                    المادة الدراسية
                                </div>
                            </label>
                            <div class="relative">
                                <select
                                    v-model="filters.subject_id"
                                    :disabled="
                                        !filters.section_id || loading.subjects
                                    "
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-10 appearance-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
                                    :class="
                                        !filters.section_id
                                            ? 'bg-gray-100'
                                            : 'bg-white'
                                    "
                                >
                                    <option value="">اختر المادة</option>
                                    <option
                                        v-for="subject in subjects"
                                        :value="subject.id"
                                        :key="subject.id"
                                    >
                                        {{ subject.name }}
                                    </option>
                                </select>
                                <ChevronDownIcon
                                    class="absolute left-3 top-3 w-4 h-4 text-gray-400 pointer-events-none"
                                />
                            </div>
                        </div>

                        <!-- Search Button -->
                        <div class="flex items-end">
                            <button
                                @click="applyFilters"
                                :disabled="loading.search"
                                :class="[
                                    'w-full px-6 py-3 rounded-lg transition duration-200 flex items-center justify-center gap-2 shadow-md hover:shadow-lg',
                                    loading.search
                                        ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                                        : 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white hover:from-indigo-600 hover:to-purple-700',
                                ]"
                            >
                                <template v-if="loading.search">
                                    <ArrowPathIcon
                                        class="w-4 h-4 animate-spin"
                                    />
                                    جاري البحث...
                                </template>
                                <template v-else>
                                    <MagnifyingGlassIcon class="w-4 h-4" />
                                    بحث وتصفية
                                </template>
                            </button>
                        </div>
                    </div>

                    <!-- Active Filters -->
                    <div
                        v-if="hasActiveFilters"
                        class="bg-gray-50 rounded-xl p-4 border border-gray-200 mt-4"
                    >
                        <div class="flex items-center justify-between">
                            <div class="flex flex-wrap gap-2">
                                <div
                                    v-for="(filter, key) in activeFilters"
                                    :key="key"
                                    class="bg-white border border-gray-200 rounded-full px-3 py-1 text-sm flex items-center gap-2"
                                >
                                    <span class="text-gray-600"
                                        >{{ filter.label }}:</span
                                    >
                                    <span class="font-medium text-gray-800">{{
                                        filter.value
                                    }}</span>
                                    <button
                                        @click="removeFilter(key)"
                                        class="text-gray-400 hover:text-red-500"
                                    >
                                        <XMarkIcon class="w-3 h-3" />
                                    </button>
                                </div>
                            </div>
                            <div class="text-sm text-gray-600">
                                {{ filteredGrades.length }} نتيجة
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grades Table Section -->
            <div
                class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100"
            >
                <!-- Table Header -->
                <div
                    class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200 px-6 py-4"
                >
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between"
                    >
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">
                                الدرجات الشهرية
                            </h3>
                            <p class="text-sm text-gray-600 mt-1">
                                عرض {{ filteredGrades.length }} من
                                {{ allGrades.length }} درجة
                                <span
                                    v-if="hasActiveFilters"
                                    class="text-indigo-600 font-medium"
                                >
                                    (نتائج البحث)
                                </span>
                            </p>
                        </div>
                        <div class="mt-3 sm:mt-0">
                            <div class="flex items-center gap-4">
                                <button
                                    @click="exportToExcel"
                                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition duration-200 flex items-center gap-2"
                                >
                                    <ArrowDownTrayIcon class="w-4 h-4" />
                                    تصدير Excel
                                </button>
                                <button
                                    @click="goToCreate"
                                    :disabled="!canCreate"
                                    :class="[
                                        'px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2',
                                        canCreate
                                            ? 'bg-gradient-to-r from-emerald-500 to-green-600 text-white hover:from-emerald-600 hover:to-green-700'
                                            : 'bg-gray-200 text-gray-500 cursor-not-allowed',
                                    ]"
                                >
                                    <PlusIcon class="w-4 h-4" />
                                    إضافة درجات جديدة
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50">
                                <th
                                    class="py-4 px-6 text-right font-semibold text-gray-700 border-b border-gray-200 min-w-[200px]"
                                >
                                    <div class="flex items-center gap-2">
                                        <UserIcon
                                            class="w-4 h-4 text-gray-500"
                                        />
                                        اسم الطالب
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[120px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <AcademicCapIcon
                                            class="w-4 h-4 text-gray-500"
                                        />
                                        <span>المادة</span>
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[100px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <CalendarDaysIcon
                                            class="w-4 h-4 text-gray-500"
                                        />
                                        <span>الشهر</span>
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[100px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <DocumentTextIcon
                                            class="w-4 h-4 text-blue-500"
                                        />
                                        <span>تحريري</span>
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[100px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <MicrophoneIcon
                                            class="w-4 h-4 text-green-500"
                                        />
                                        <span>شفوي</span>
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[100px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <HomeIcon
                                            class="w-4 h-4 text-orange-500"
                                        />
                                        <span>واجب</span>
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[100px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <CheckCircleIcon
                                            class="w-4 h-4 text-purple-500"
                                        />
                                        <span>حضور</span>
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[100px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <CalculatorIcon
                                            class="w-4 h-4 text-red-500"
                                        />
                                        <span>المجموع</span>
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[100px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <ChartBarIcon
                                            class="w-4 h-4 text-indigo-500"
                                        />
                                        <span>النسبة</span>
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[120px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <ExclamationTriangleIcon
                                            class="w-4 h-4 text-gray-500"
                                        />
                                        <span>الحالة</span>
                                    </div>
                                </th>
                                <th
                                    class="py-4 px-6 text-center font-semibold text-gray-700 border-b border-gray-200 min-w-[150px]"
                                >
                                    <div
                                        class="flex flex-col items-center gap-1"
                                    >
                                        <Cog6ToothIcon
                                            class="w-4 h-4 text-gray-500"
                                        />
                                        <span>الإجراءات</span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(grade, index) in paginatedGrades"
                                :key="grade.id"
                                :class="[
                                    'border-b border-gray-100 hover:bg-gray-50 transition duration-150',
                                    index % 2 === 0
                                        ? 'bg-white'
                                        : 'bg-gray-50/50',
                                ]"
                            >
                                <!-- Student Name -->
                                <td class="py-4 px-6 text-gray-800 font-medium">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full overflow-hidden bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center"
                                        >
                                            <img
                                                v-if="
                                                    grade.student?.user?.photo
                                                "
                                                :src="grade.student.user.photo"
                                                :alt="grade.student.user.name"
                                                class="w-full h-full object-cover"
                                            />
                                            <UserIcon
                                                v-else
                                                class="w-5 h-5 text-indigo-600"
                                            />
                                        </div>
                                        <div>
                                            <div class="font-medium">
                                                {{
                                                    grade.student?.user?.name ||
                                                    "غير محدد"
                                                }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                الصف:
                                                {{
                                                    getGradeName(grade.grade_id)
                                                }}
                                                | الشعبة:
                                                {{
                                                    getSectionName(
                                                        grade.section_id,
                                                    )
                                                }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Subject -->
                                <td class="py-4 px-6 text-center">
                                    <div
                                        class="text-sm font-medium text-gray-800"
                                    >
                                        {{ getSubjectName(grade.subject_id) }}
                                    </div>
                                </td>

                                <!-- Month -->
                                <td class="py-4 px-6 text-center">
                                    <div
                                        class="text-sm font-medium text-gray-800"
                                    >
                                        {{ grade.month_number }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ grade.academic_year }}
                                    </div>
                                </td>

                                <!-- Written -->
                                <td class="py-4 px-6 text-center">
                                    <div
                                        class="text-lg font-bold"
                                        :class="
                                            getGradeColor(
                                                grade.written,
                                                'written',
                                            )
                                        "
                                    >
                                        {{ grade.written || 0 }}
                                    </div>
                                </td>

                                <!-- Oral -->
                                <td class="py-4 px-6 text-center">
                                    <div
                                        class="text-lg font-bold"
                                        :class="
                                            getGradeColor(grade.oral, 'oral')
                                        "
                                    >
                                        {{ grade.oral || 0 }}
                                    </div>
                                </td>

                                <!-- Homework -->
                                <td class="py-4 px-6 text-center">
                                    <div
                                        class="text-lg font-bold"
                                        :class="
                                            getGradeColor(
                                                grade.homework,
                                                'homework',
                                            )
                                        "
                                    >
                                        {{ grade.homework || 0 }}
                                    </div>
                                </td>

                                <!-- Attendance -->
                                <td class="py-4 px-6 text-center">
                                    <div
                                        class="text-lg font-bold"
                                        :class="
                                            getGradeColor(
                                                grade.attendance,
                                                'attendance',
                                            )
                                        "
                                    >
                                        {{ grade.attendance || 0 }}
                                    </div>
                                </td>

                                <!-- Total -->
                                <td class="py-4 px-6 text-center">
                                    <div
                                        class="text-xl font-bold text-gray-800"
                                    >
                                        {{ calculateTotal(grade) }}
                                    </div>
                                </td>

                                <!-- Percentage -->
                                <td class="py-4 px-6 text-center">
                                    <div
                                        :class="[
                                            'text-sm px-3 py-1 rounded-full font-medium',
                                            getPercentageClass(grade),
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
                                            getStatusClass(grade),
                                        ]"
                                    >
                                        {{ getStatus(grade) }}
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td class="py-4 px-6 text-center">
                                    <div
                                        class="flex items-center justify-center gap-2"
                                    >
                                        <button
                                            @click="editGrade(grade)"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition duration-200"
                                            title="تعديل"
                                        >
                                            <PencilIcon class="w-4 h-4" />
                                        </button>
                                        <el-button
                                        
                                            type="danger"
                                            circle
                                            plain
                                            size="small"
                                        >
                                            <el-icon><Edit /></el-icon>
                                        </el-button>
                                        <button
                                            @click="geststudentmakrs(grade.student.id)"
                                            class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition duration-200"
                                            title="عرض درجات الطالب"
                                        >
                                             <el-button
                                        
                                            type="danger"
                                            circle
                                            plain
                                            size="larg"
                                        >
                                            <el-icon><View class=" w-4 h-4" /></el-icon>
                                        </el-button>
                                        </button>
                                     
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div
                    v-if="filteredGrades.length === 0"
                    class="text-center py-16"
                >
                    <div class="max-w-md mx-auto">
                        <div
                            class="w-20 h-20 mx-auto mb-4 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center"
                        >
                            <DocumentMagnifyingGlassIcon
                                class="w-10 h-10 text-gray-400"
                            />
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">
                            {{
                                hasActiveFilters
                                    ? "لا توجد نتائج"
                                    : "لا توجد درجات"
                            }}
                        </h3>
                        <p class="text-gray-600 mb-6">
                            {{
                                hasActiveFilters
                                    ? "لم يتم العثور على درجات للبحث المحدد"
                                    : "لم يتم إضافة أي درجات شهرية بعد"
                            }}
                        </p>
                        <button
                            @click="goToCreate"
                            :disabled="!canCreate"
                            :class="[
                                'px-6 py-2 rounded-lg transition duration-200',
                                canCreate
                                    ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white hover:from-indigo-600 hover:to-purple-700'
                                    : 'bg-gray-300 text-gray-500 cursor-not-allowed',
                            ]"
                        >
                            إضافة درجات جديدة
                        </button>
                    </div>
                </div>

                <!-- Table Footer -->
                <div
                    v-if="filteredGrades.length > 0"
                    class="bg-gray-50 border-t border-gray-200 px-6 py-4"
                >
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between"
                    >
                        <div class="text-sm text-gray-600 mb-4 sm:mb-0">
                            <div class="flex items-center gap-4">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-2 h-2 rounded-full bg-green-500"
                                    ></div>
                                    <span>ناجح: {{ passedCount }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-2 h-2 rounded-full bg-yellow-500"
                                    ></div>
                                    <span>مقبول: {{ acceptableCount }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-2 h-2 rounded-full bg-red-500"
                                    ></div>
                                    <span>راسب: {{ failedCount }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-2 h-2 rounded-full bg-blue-500"
                                    ></div>
                                    <span
                                        >المعدل: {{ averagePercentage }}%</span
                                    >
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="text-sm text-gray-600">
                                عرض {{ startIndex + 1 }}-{{ endIndex }} من
                                {{ filteredGrades.length }}
                            </div>
                            <div class="flex gap-2">
                                <button
                                    @click="prevPage"
                                    :disabled="currentPage === 1"
                                    class="px-3 py-1 border border-gray-300 rounded-lg disabled:opacity-50 hover:bg-gray-100"
                                >
                                    السابق
                                </button>
                                <div
                                    class="px-3 py-1 border border-gray-300 rounded-lg bg-white"
                                >
                                    {{ currentPage }}
                                </div>
                                <button
                                    @click="nextPage"
                                    :disabled="
                                        currentPage * perPage >=
                                        filteredGrades.length
                                    "
                                    class="px-3 py-1 border border-gray-300 rounded-lg disabled:opacity-50 hover:bg-gray-100"
                                >
                                    التالي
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
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import Banner from "@/Components/Banner.vue";
import { Head, router, useForm } from "@inertiajs/vue3";
import { reactive, ref, computed, onMounted, watchEffect } from "vue";
import axios from "axios";

const props = defineProps({
    stages: Array,
    schoolmonthlymarks: Object,
});

// Reactive state
const filters = reactive({
    month_number: "",
    academic_year: "",
    term: "",
    stage_id: "",
    grade_id: "",
    section_id: "",
    subject_id: "",
});
const form = useForm({
    stage_id: '',
    grade_id: '',
    section_id: '',
    academic_year: '',
    month_number: '',
    term: ''
});
watchEffect(()=>{
  form.stage_id = filters.stage_id;
    form.grade_id = filters.grade_id;
    form.section_id = filters.section_id;
    form.academic_year = filters.academic_year;
    form.month_number = filters.month_number;
    form.term = filters.term;
})


const geststudentmakrs = (student_id) => {
      if (!form.section_id || !form.grade_id ||
   !form.stage_id || !form.month_number ||
    !form.academic_year) {
        alert('يرجى اختيار الشعبة والصف والمرحة والسنة الاكاديمية والشهر أولاً');
        return;
    }

    form.get(route('studentmontlymarks', student_id), {
        preserveScroll: true,
      
    });
};
const loading = reactive({
    grades: false,
    sections: false,
    subjects: false,
    search: false,
});

const grades = ref([]);
const sections = ref([]);
const subjects = ref([]);
const currentPage = ref(1);
const perPage = ref(20);

// Months data
const months = [
    { value: 1, label: "شهر 1" },
    { value: 2, label: "شهر 2" },
    { value: 3, label: "شهر 3" },
    { value: 4, label: "شهر 4" },
    { value: 5, label: "شهر 5" },
    { value: 6, label: "شهر 6" },
    { value: 7, label: "شهر 7" },
    { value: 8, label: "شهر 8" },
    { value: 9, label: "شهر 9" },
    { value: 10, label: "شهر 10" },
    { value: 11, label: "شهر 11" },
    { value: 12, label: "شهر 12" },
];

// Extract data from props
const allGrades = computed(() => {
    return props.schoolmonthlymarks?.monthlymarks || [];
});

// Extract unique values for filters
const academicYears = computed(() => {
    const years = new Set();
    allGrades.value.forEach((grade) => {
        if (grade.academic_year) years.add(grade.academic_year);
    });
    return Array.from(years).sort().reverse();
});

// Computed properties
const hasActiveFilters = computed(() => {
    return Object.values(filters).some((value) => value !== "");
});

const activeFilters = computed(() => {
    const filtersList = [];

    if (filters.month_number) {
        const month = months.find((m) => m.value == filters.month_number);
        if (month)
            filtersList.push({
                key: "month_number",
                label: "الشهر",
                value: month.label,
            });
    }

    if (filters.academic_year) {
        filtersList.push({
            key: "academic_year",
            label: "السنة",
            value: filters.academic_year,
        });
    }

    if (filters.term) {
        filtersList.push({
            key: "term",
            label: "الفصل",
            value: filters.term === "1" ? "الأول" : "الثاني",
        });
    }

    if (filters.stage_id) {
        const stage = props.stages.find((s) => s.id == filters.stage_id);
        if (stage)
            filtersList.push({
                key: "stage_id",
                label: "المرحلة",
                value: stage.name,
            });
    }

    if (filters.grade_id) {
        const grade = grades.value.find((g) => g.id == filters.grade_id);
        if (grade)
            filtersList.push({
                key: "grade_id",
                label: "الصف",
                value: grade.name,
            });
    }

    if (filters.section_id) {
        const section = sections.value.find((s) => s.id == filters.section_id);
        if (section)
            filtersList.push({
                key: "section_id",
                label: "الشعبة",
                value: section.name,
            });
    }

    if (filters.subject_id) {
        const subject = subjects.value.find((s) => s.id == filters.subject_id);
        if (subject)
            filtersList.push({
                key: "subject_id",
                label: "المادة",
                value: subject.name,
            });
    }

    return filtersList;
});

const canCreate = computed(() => {
    return (
        filters.month_number &&
        filters.academic_year &&
        filters.term &&
        filters.subject_id &&
        filters.section_id
    );
});

const filteredGrades = computed(() => {
    let grades = allGrades.value;

    if (filters.month_number) {
        grades = grades.filter(
            (grade) => grade.month_number == filters.month_number,
        );
    }

    if (filters.academic_year) {
        grades = grades.filter(
            (grade) => grade.academic_year == filters.academic_year,
        );
    }

    if (filters.term) {
        // يمكنك تعديل هذا الجزء حسب هيكل البيانات الخاص بك
        grades = grades.filter((grade) => {
            // إذا كان لديك حقل للفصل الدراسي في جدول الدرجات
            return grade.term == filters.term || true; // تعديل حسب البيانات
        });
    }

    if (filters.stage_id) {
        grades = grades.filter((grade) => grade.stage_id == filters.stage_id);
    }

    if (filters.grade_id) {
        grades = grades.filter((grade) => grade.grade_id == filters.grade_id);
    }

    if (filters.section_id) {
        grades = grades.filter(
            (grade) => grade.section_id == filters.section_id,
        );
    }

    if (filters.subject_id) {
        grades = grades.filter(
            (grade) => grade.subject_id == filters.subject_id,
        );
    }

    return grades;
});

const paginatedGrades = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    const end = start + perPage.value;
    return filteredGrades.value.slice(start, end);
});

const startIndex = computed(() => {
    return (currentPage.value - 1) * perPage.value;
});

const endIndex = computed(() => {
    return Math.min(
        currentPage.value * perPage.value,
        filteredGrades.value.length,
    );
});

const passedCount = computed(() => {
    return filteredGrades.value.filter((grade) => {
        const total = calculateTotal(grade);
        return total >= 50;
    }).length;
});

const acceptableCount = computed(() => {
    return filteredGrades.value.filter((grade) => {
        const total = calculateTotal(grade);
        return total >= 40 && total < 50;
    }).length;
});

const failedCount = computed(() => {
    return filteredGrades.value.filter((grade) => {
        const total = calculateTotal(grade);
        return total < 40;
    }).length;
});

const averagePercentage = computed(() => {
    if (filteredGrades.value.length === 0) return 0;
    const total = filteredGrades.value.reduce((sum, grade) => {
        return sum + calculatePercentage(grade);
    }, 0);
    return (total / filteredGrades.value.length).toFixed(1);
});

// Methods
const loadGrades = async () => {
    if (!filters.stage_id) {
        grades.value = [];
        sections.value = [];
        subjects.value = [];
        filters.grade_id = "";
        filters.section_id = "";
        filters.subject_id = "";
        return;
    }

    loading.grades = true;
    try {
        const response = await axios.get(
            route("students.getgrades", filters.stage_id),
        );
        grades.value = response.data;
        filters.grade_id = "";
        sections.value = [];
        subjects.value = [];
        filters.section_id = "";
        filters.subject_id = "";
    } catch (error) {
        console.error("Error loading grades:", error);
        grades.value = [];
    } finally {
        loading.grades = false;
    }
};

const loadSections = async () => {
    if (!filters.grade_id) {
        sections.value = [];
        subjects.value = [];
        filters.section_id = "";
        filters.subject_id = "";
        return;
    }

    loading.sections = true;
    try {
        const response = await axios.get(
            route("students.getsections", filters.grade_id),
        );
        sections.value = response.data;
        filters.section_id = "";
        subjects.value = [];
        filters.subject_id = "";
    } catch (error) {
        console.error("Error loading sections:", error);
        sections.value = [];
    } finally {
        loading.sections = false;
    }
};

const loadSubjects = async () => {
    if (!filters.section_id) {
        subjects.value = [];
        filters.subject_id = "";
        return;
    }

    loading.subjects = true;
    try {
        const response = await axios.get(
            route("section.subject", filters.section_id),
        );
        subjects.value = response.data;
        filters.subject_id = "";
    } catch (error) {
        console.error("Error loading subjects:", error);
        subjects.value = [];
    } finally {
        loading.subjects = false;
    }
};

const getGradeName = (gradeId) => {
    const grade = grades.value.find((g) => g.id == gradeId);
    return grade ? grade.name : `الصف ${gradeId}`;
};

const getSectionName = (sectionId) => {
    const section = sections.value.find((s) => s.id == sectionId);
    return section ? section.name : `الشعبة ${sectionId}`;
};

const getSubjectName = (subjectId) => {
    const subject = subjects.value.find((s) => s.id == subjectId);
    return subject ? subject.name : `المادة ${subjectId}`;
};

const applyFilters = async () => {
    loading.search = true;
    currentPage.value = 1;

    // إضافة تأخير بسيط لتحسين تجربة المستخدم
    setTimeout(() => {
        loading.search = false;
    }, 500);
};

const removeFilter = (filterKey) => {
    filters[filterKey] = "";

    // إذا تم إزالة مرحلة، أعد تعيين الفصول والشعب والمواد
    if (filterKey === "stage_id") {
        filters.grade_id = "";
        filters.section_id = "";
        filters.subject_id = "";
        grades.value = [];
        sections.value = [];
        subjects.value = [];
    }

    // إذا تم إزالة صف، أعد تعيين الشعب والمواد
    if (filterKey === "grade_id") {
        filters.section_id = "";
        filters.subject_id = "";
        sections.value = [];
        subjects.value = [];
    }

    // إذا تم إزالة شعبة، أعد تعيين المواد
    if (filterKey === "section_id") {
        filters.subject_id = "";
        subjects.value = [];
    }

    applyFilters();
};

const resetFilters = () => {
    filters.month_number = "";
    filters.academic_year = "";
    filters.term = "";
    filters.stage_id = "";
    filters.grade_id = "";
    filters.section_id = "";
    filters.subject_id = "";

    grades.value = [];
    sections.value = [];
    subjects.value = [];
    currentPage.value = 1;

    applyFilters();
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
    // Assuming max score is 100
    return Math.min((total / 100) * 100, 100).toFixed(1);
};

const getGradeColor = (value, type) => {
    const maxScores = {
        written: 40,
        oral: 20,
        homework: 20,
        attendance: 20,
    };

    const percentage = (value / maxScores[type]) * 100;

    if (percentage >= 85) return "text-green-600";
    if (percentage >= 70) return "text-blue-600";
    if (percentage >= 50) return "text-yellow-600";
    return "text-red-600";
};

const getPercentageClass = (grade) => {
    const percentage = calculatePercentage(grade);
    if (percentage >= 85) return "bg-green-100 text-green-800";
    if (percentage >= 70) return "bg-blue-100 text-blue-800";
    if (percentage >= 50) return "bg-yellow-100 text-yellow-800";
    return "bg-red-100 text-red-800";
};

const getStatus = (grade) => {
    const percentage = calculatePercentage(grade);
    if (percentage >= 50) return "ناجح";
    if (percentage >= 40) return "مقبول";
    return "راسب";
};

const getStatusClass = (grade) => {
    const percentage = calculatePercentage(grade);
    if (percentage >= 50) return "bg-green-100 text-green-800";
    if (percentage >= 40) return "bg-yellow-100 text-yellow-800";
    return "bg-red-100 text-red-800";
};

const editGrade = (grade) => {
    router.get(route("monthlymarks.edit", grade.id));
};

const deleteGrade = async (grade) => {
    if (confirm("هل أنت متأكد من حذف هذه الدرجة؟" + grase)) {
        try {
            await axios.delete(route("monthlymarks.destroy", grade.id));
            // Reload the page to refresh data
            router.reload();
        } catch (error) {
            console.error("Error deleting grade:", error);
            alert("حدث خطأ أثناء حذف الدرجة");
        }
    }
};

const viewDetails = (grade) => {
    router.get(route("monthlymarks.show", grade.id));
};

const goToCreate = () => {
    if (!canCreate.value) {
        alert("يرجى اختيار الشهر والسنة والفصل الدراسي والمادة والشعبة أولاً");
        return;
    }

    const queryParams = {
        month_number: filters.month_number,
        academic_year: filters.academic_year,
        term: filters.term,
        subject_id: filters.subject_id,
        section_id: filters.section_id,
        stage_id: filters.stage_id,
        grade_id: filters.grade_id,
    };

    router.get(route("monthlymarks.create"), queryParams);
};

const exportToExcel = () => {
    alert("سيتم تنزيل ملف Excel");
};

const prevPage = () => {
    if (currentPage.value > 1) {
        currentPage.value--;
    }
};

const nextPage = () => {
    if (currentPage.value * perPage.value < filteredGrades.value.length) {
        currentPage.value++;
    }
};

// Initialize
onMounted(() => {
    // Set default academic year to current school year
    if (props.schoolmonthlymarks?.current_session) {
        filters.academic_year = props.schoolmonthlymarks.current_session;
    }

    // Set current month
    const currentMonth = new Date().getMonth() + 1;
    filters.month_number = currentMonth;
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
</style>
