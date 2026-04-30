<template>
    <DashboardLayouts>
        <div dir="rtl" class="min-h-screen bg-gradient-to-br from-gray-50 to-indigo-50/20 p-4 md:p-6">
            <div class="max-w-7xl mx-auto">
                
                <!-- Page Header -->
                <div class="mb-8">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                        <div class="relative">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="p-2 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-xl">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <div>
                                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent">
                                        سندات القبض
                                    </h1>
                                    <p class="text-gray-600 mt-1 text-sm md:text-base">إدارة جميع سندات القبض المالية للمدرسة</p>
                                </div>
                            </div>
                            
                            <div v-if="school" class="mt-3">
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-800 border border-indigo-100">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ school.name }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-2 text-sm text-gray-600 bg-white/80 backdrop-blur-sm px-4 py-2 rounded-xl border border-gray-200">
                                <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                                <span>إجمالي السندات: <span class="font-bold text-gray-900">{{ totalReceipts }}</span></span>
                            </div>
                            <div class="flex items-center gap-2 text-sm text-gray-600 bg-white/80 backdrop-blur-sm px-4 py-2 rounded-xl border border-gray-200">
                                <div class="w-2 h-2 bg-purple-500 rounded-full animate-pulse"></div>
                                <span>الطلاب: <span class="font-bold text-gray-900">{{ uniqueStudents }}</span></span>
                            </div>
                        </div>
                    </div>

                    <!-- Summary Stats -->
                 
                </div>

                <!-- Search and Filter Section -->
                <div class="bg-gradient-to-r from-white to-gray-50 rounded-2xl shadow-lg p-6 mb-6 border border-gray-200/50 backdrop-blur-sm">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <!-- Search Input -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    بحث متقدم
                                </span>
                            </label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400 group-focus-within:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <input
                                    v-model="searchQuery"
                                    type="text"
                                    placeholder="ابحث في السندات (اسم الطالب، رقم السند، الوصف)..."
                                    class="w-full pr-12 pl-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-300 shadow-sm hover:shadow-md"
                                />
                                <div v-if="searchQuery" 
                                     @click="searchQuery = ''"
                                     class="absolute inset-y-0 left-0 flex items-center pl-3 cursor-pointer hover:text-red-500 transition-colors">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Student Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    تصفية حسب الطالب
                                </span>
                            </label>
                            <div class="relative">
                                <select 
                                    v-model="selectedStudent"
                                    class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-300 appearance-none shadow-sm hover:shadow-md"
                                >
                                    <option value="">جميع الطلاب</option>
                                    <option v-for="student in allStudents" :key="student.id" :value="student.id">
                                        {{ student.name }} ({{ student.id }})
                                    </option>
                                </select>
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Stats Cards -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <!-- Today's Receipts -->
                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200 hover:shadow-md transition-shadow duration-300">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-medium text-blue-800 mb-1">سندات اليوم</p>
                                    <p class="text-xl font-bold text-blue-900">{{ todayReceipts }}</p>
                                </div>
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-2 text-xs text-blue-700">
                                <span :class="['inline-flex items-center gap-1', todayReceipts > 0 ? 'text-blue-700' : 'text-blue-500']">
                                    {{ todayReceipts > 0 ? '📈 نشاط جيد اليوم' : 'لا توجد سندات اليوم' }}
                                </span>
                            </div>
                        </div>
                        
                        <!-- This Month Receipts -->
                        <div class="bg-gradient-to-r from-emerald-50 to-green-100 rounded-xl p-4 border border-emerald-200 hover:shadow-md transition-shadow duration-300">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-medium text-emerald-800 mb-1">هذا الشهر</p>
                                    <p class="text-xl font-bold text-emerald-900">{{ thisMonthReceipts }}</p>
                                </div>
                                <div class="w-10 h-10 bg-gradient-to-r from-emerald-500 to-green-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-2 text-xs text-emerald-700">
                                {{ monthName }} {{ new Date().getFullYear() }}
                            </div>
                        </div>
                        
                        <!-- Highest Amount -->
                        <div class="bg-gradient-to-r from-purple-50 to-violet-100 rounded-xl p-4 border border-purple-200 hover:shadow-md transition-shadow duration-300">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-medium text-purple-800 mb-1">أعلى مبلغ</p>
                                    <p class="text-xl font-bold text-purple-900">{{ formatCurrency(highestAmount) }}</p>
                                </div>
                                <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-violet-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-2 text-xs text-purple-700">
                                أعلى قيمة تم تحصيلها
                            </div>
                        </div>
                        
                        <!-- Monthly Average -->
                        <div class="bg-gradient-to-r from-amber-50 to-orange-100 rounded-xl p-4 border border-amber-200 hover:shadow-md transition-shadow duration-300">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-medium text-amber-800 mb-1">متوسط شهري</p>
                                    <p class="text-xl font-bold text-amber-900">{{ formatCurrency(monthlyAverage) }}</p>
                                </div>
                                <div class="w-10 h-10 bg-gradient-to-r from-amber-500 to-orange-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="mt-2 text-xs text-amber-700">
                                متوسط الشهر الحالي
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="bg-gradient-to-r from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200/50 backdrop-blur-sm">
                    <!-- Table Header -->
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-gray-100/80 border-b border-gray-200/50">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-lg">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">قائمة سندات القبض</h3>
                                    <p class="text-sm text-gray-600">
                                        عرض {{ filteredReceipts.length }} سند
                                        <span v-if="filteredTotalAmount > 0" class="text-emerald-600 font-bold mr-2">
                                            | إجمالي: {{ formatCurrency(filteredTotalAmount) }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-3">
                                <button
                                    @click="printReport"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border-2 border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 hover:border-indigo-300 hover:shadow-md transition-all duration-300 group"
                                >
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                    </svg>
                                    <span class="font-medium">طباعة</span>
                                </button>
                                
                                <button
                                    @click="exportToExcel"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-emerald-500 to-green-500 text-white rounded-xl hover:from-emerald-600 hover:to-green-600 hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-300"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span class="font-medium">تصدير Excel</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Table Container -->
                    <div class="overflow-x-auto max-h-[600px] overflow-y-auto custom-scrollbar">
                        <table class="min-w-full divide-y divide-gray-200/50">
                            <thead class="bg-gray-50/90 backdrop-blur-sm sticky top-0 z-20">
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-gray-100 to-gray-50">
                                        #
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-gray-100 to-gray-50">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            الطالب
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-gray-100 to-gray-50">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            رقم السند
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-gray-100 to-gray-50">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            التاريخ
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-gray-100 to-gray-50">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            المبلغ
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-gray-100 to-gray-50">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            الوصف
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-gray-100 to-gray-50">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                                            </svg>
                                            العمليات
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200/50">
                                <!-- Empty State -->
                                <tr v-if="filteredReceipts.length === 0">
                                    <td colspan="7" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-20 h-20 bg-gradient-to-r from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-4">
                                                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                            <p class="text-gray-500 text-lg mb-2 font-medium">لا توجد سندات قبض</p>
                                            <p class="text-gray-400 max-w-md">
                                                {{ searchQuery || selectedStudent ? 'لم يتم العثور على سندات تطابق معايير البحث' : 'لا توجد سندات متاحة للعرض حالياً' }}
                                            </p>
                                            <div v-if="searchQuery || selectedStudent" class="mt-4">
                                                <button
                                                    @click="clearFilters"
                                                    class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-indigo-50 to-purple-50 text-indigo-600 rounded-lg hover:shadow-md transition-all duration-300"
                                                >
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                    مسح الفلاتر
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Receipts List -->
                                <tr 
                                    v-for="(receipt, index) in filteredReceipts" 
                                    :key="receipt.id"
                                    class="hover:bg-gradient-to-r hover:from-gray-50/50 hover:to-white transition-all duration-300 group"
                                >
                                    <!-- Index -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center justify-center w-8 h-8 bg-gradient-to-br from-gray-100 to-gray-200 text-gray-700 rounded-lg font-medium group-hover:scale-110 transition-transform duration-300">
                                            {{ index + 1 }}
                                        </span>
                                    </td>
                                    
                                    <!-- Student Info -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="flex-shrink-0 relative">
                                                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-md group-hover:scale-105 transition-transform duration-300">
                                                    <span class="text-white font-bold text-sm">
                                                        {{ getInitials(receipt.student?.user?.name || '') }}
                                                    </span>
                                                </div>
                                                <div v-if="receipt.student?.grade" 
                                                     class="absolute -bottom-1 -right-1 w-6 h-6 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center border-2 border-white">
                                                    <span class="text-white text-xs font-bold">
                                                        {{ receipt.student.grade.name.charAt(0) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm font-bold text-gray-900 group-hover:text-indigo-700 transition-colors">
                                                    {{ receipt.student?.user?.name || 'غير محدد' }}
                                                </p>
                                                <div class="flex items-center gap-2 text-xs text-gray-500 mt-1">
                                                    <span class="inline-flex items-center gap-1 bg-gray-100 px-2 py-1 rounded-lg">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M10 2a5 5 0 00-5 5v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2H7V7a3 3 0 016 0v2h1V7a5 5 0 00-5-5z"/>
                                                        </svg>
                                                        {{ receipt.student?.id || 'N/A' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Receipt Number -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-right">
                                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 border border-gray-300/50 group-hover:from-gray-200 group-hover:to-gray-300 transition-all duration-300">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                                                </svg>
                                                #{{ receipt.id }}
                                            </span>
                                        </div>
                                    </td>
                                    
                                    <!-- Date -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-right">
                                            <div class="inline-flex flex-col items-end bg-gradient-to-r from-blue-50 to-blue-100 px-4 py-2 rounded-xl border border-blue-200">
                                                <p class="text-sm font-bold text-blue-900">
                                                    {{ formatDate(receipt.date) }}
                                                </p>
                                                <p class="text-xs text-blue-700 mt-1">
                                                    <svg class="w-3 h-3 inline ml-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                    </svg>
                                                    {{ formatTime(receipt.created_at) }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Amount -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-right">
                                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold bg-gradient-to-r from-emerald-100 to-green-100 text-emerald-900 border border-emerald-300/50 group-hover:from-emerald-200 group-hover:to-green-200 transition-all duration-300 shadow-sm">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2h6a2 2 0 002-2V6a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                                </svg>
                                                {{ formatCurrency(receipt.debit) }}
                                            </span>
                                        </div>
                                    </td>
                                    
                                    <!-- Description -->
                                    <td class="px-6 py-4">
                                        <div class="max-w-xs">
                                            <p class="text-sm text-gray-900 group-hover:text-gray-700 transition-colors truncate" :title="receipt.description">
                                                {{ receipt.description || 'لا يوجد وصف' }}
                                            </p>
                                            <p v-if="receipt.description && receipt.description.length > 50" class="text-xs text-gray-500 mt-1">
                                                {{ receipt.description.length }} حرف
                                            </p>
                                        </div>
                                    </td>
                                    
                                    <!-- Actions -->
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex items-center gap-2 justify-end">
                                            <!-- View Button -->
                                            <Link 
                                                :href="route('receipt_fees.edit', receipt.id)"
                                                class="inline-flex items-center gap-2 px-4 py-2 text-sm bg-gradient-to-r from-blue-50 to-blue-100 text-blue-700 hover:from-blue-100 hover:to-blue-200 hover:text-blue-800 rounded-xl border border-blue-200 transition-all duration-300 group/action"
                                            >
                                                <svg class="w-4 h-4 group-hover/action:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                <span>عرض</span>
                                            </Link>
                                            
                                            <!-- Print Button -->
                                            <button
                                                @click="printReceipt(receipt)"
                                                class="inline-flex items-center gap-2 px-4 py-2 text-sm bg-gradient-to-r from-gray-50 to-gray-100 text-gray-700 hover:from-gray-100 hover:to-gray-200 hover:text-gray-800 rounded-xl border border-gray-200 transition-all duration-300 group/action"
                                            >
                                                <svg class="w-4 h-4 group-hover/action:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                                </svg>
                                                <span>طباعة</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary Footer -->
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-50/80 to-gray-100/50 border-t border-gray-200/50 backdrop-blur-sm">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="space-y-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-3 h-3 bg-gradient-to-r from-emerald-500 to-green-500 rounded-full"></div>
                                    <p class="text-sm font-medium text-gray-900">
                                        <span class="bg-gradient-to-r from-emerald-50 to-green-50 px-3 py-1.5 rounded-lg border border-emerald-200">
                                            {{ filteredReceipts.length }} سند | إجمالي: {{ formatCurrency(filteredTotalAmount) }}
                                        </span>
                                    </p>
                                </div>
                                <p v-if="filteredReceipts.length > 0" class="text-xs text-gray-500 flex items-center gap-2">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                    </svg>
                                    أقدم سند: {{ formatDate(oldestReceipt) }} | 
                                    أحدث سند: {{ formatDate(newestReceipt) }}
                                </p>
                            </div>
                            
                            <div class="flex items-center gap-3">
                                <div v-if="selectedStudent && filteredReceipts.length > 0" 
                                     class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-purple-50 to-violet-50 text-purple-800 rounded-xl border border-purple-200">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="font-bold">{{ getStudentName(selectedStudent) }}:</span>
                                    <span class="font-bold text-purple-900">{{ formatCurrency(studentTotalAmount) }}</span>
                                </div>
                                
                                <div class="text-xs text-gray-500 bg-white/80 px-3 py-1.5 rounded-lg border border-gray-200">
                                    تم التحميل في: {{ formatTime(new Date()) }}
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
import { ref, computed, onMounted } from 'vue'
import { Link } from '@inertiajs/vue3'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'

const props = defineProps({
    recipts: {
        type: Array,
        default: () => []
    }
})

// State
const searchQuery = ref('')
const selectedStudent = ref('')

// Month name for display
const monthName = computed(() => {
    const date = new Date()
    return date.toLocaleDateString('ar-SA', { month: 'long' })
})

// Extract data from nested structure
const school = computed(() => {
    return props.recipts[0] || null
})

const allReceipts = computed(() => {
    if (!school.value || !school.value.receipt_students) return []
    
    return school.value.receipt_students.map(receipt => ({
        ...receipt,
        student: receipt.student || {}
    }))
})

// Computed Properties
const totalReceipts = computed(() => allReceipts.value.length)

const totalAmount = computed(() => {
    return allReceipts.value.reduce((sum, receipt) => sum + parseFloat(receipt.Debit || 0), 0)
})

const averageAmount = computed(() => {
    return allReceipts.value.length > 0 
        ? (totalAmount.value / allReceipts.value.length).toFixed(2)
        : 0
})

const uniqueStudents = computed(() => {
    const studentIds = new Set(allReceipts.value.map(receipt => receipt.student_id))
    return studentIds.size
})

const allStudents = computed(() => {
    const students = new Map()
    allReceipts.value.forEach(receipt => {
        if (receipt.student && receipt.student.id) {
            students.set(receipt.student.id, {
                id: receipt.student.id,
                name: receipt.student.user?.name || 'غير معروف',
                grade: receipt.student.grade?.name
            })
        }
    })
    return Array.from(students.values())
})

const lastUpdated = computed(() => {
    if (allReceipts.value.length === 0) return new Date()
    const dates = allReceipts.value.map(r => new Date(r.updated_at || r.created_at))
    return new Date(Math.max(...dates))
})

// Quick Stats
const todayReceipts = computed(() => {
    const today = new Date().toISOString().split('T')[0]
    return allReceipts.value.filter(r => r.date === today).length
})

const thisMonthReceipts = computed(() => {
    const now = new Date()
    const currentMonth = now.getMonth()
    const currentYear = now.getFullYear()
    
    return allReceipts.value.filter(r => {
        const receiptDate = new Date(r.date)
        return receiptDate.getMonth() === currentMonth && 
               receiptDate.getFullYear() === currentYear
    }).length
})

const highestAmount = computed(() => {
    if (allReceipts.value.length === 0) return 0
    return Math.max(...allReceipts.value.map(r => parseFloat(r.Debit || 0)))
})

const monthlyAverage = computed(() => {
    const now = new Date()
    const currentMonth = now.getMonth()
    const currentYear = now.getFullYear()
    
    const monthReceipts = allReceipts.value.filter(r => {
        const receiptDate = new Date(r.date)
        return receiptDate.getMonth() === currentMonth && 
               receiptDate.getFullYear() === currentYear
    })
    
    if (monthReceipts.length === 0) return 0
    const total = monthReceipts.reduce((sum, r) => sum + parseFloat(r.Debit || 0), 0)
    return total / monthReceipts.length
})

// Filter and sort
const filteredReceipts = computed(() => {
    let result = [...allReceipts.value]
    
    // Apply search
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase()
        result = result.filter(receipt => 
            (receipt.student?.user?.name || '').toLowerCase().includes(query) ||
            (receipt.description || '').toLowerCase().includes(query) ||
            receipt.id.toString().includes(query) ||
            (receipt.student?.id?.toString() || '').includes(query)
        )
    }
    
    // Apply student filter
    if (selectedStudent.value) {
        result = result.filter(receipt => receipt.student_id == selectedStudent.value)
    }
    
    // Sort by date (newest first)
    result.sort((a, b) => new Date(b.date) - new Date(a.date))
    
    return result
})

const filteredTotalAmount = computed(() => {
    return filteredReceipts.value.reduce((sum, receipt) => sum + parseFloat(receipt.Debit || 0), 0)
})

const studentTotalAmount = computed(() => {
    if (!selectedStudent.value) return 0
    return filteredReceipts.value
        .filter(r => r.student_id == selectedStudent.value)
        .reduce((sum, r) => sum + parseFloat(r.Debit || 0), 0)
})

const oldestReceipt = computed(() => {
    if (filteredReceipts.value.length === 0) return null
    const dates = filteredReceipts.value.map(r => new Date(r.date))
    return new Date(Math.min(...dates))
})

const newestReceipt = computed(() => {
    if (filteredReceipts.value.length === 0) return null
    const dates = filteredReceipts.value.map(r => new Date(r.date))
    return new Date(Math.max(...dates))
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

const formatTime = (dateString) => {
    if (!dateString) return ''
    const date = new Date(dateString)
    return date.toLocaleTimeString('ar-SA', { hour: '2-digit', minute: '2-digit' })
}

const getInitials = (name) => {
    if (!name) return '?'
    return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2)
}

const getStudentName = (studentId) => {
    const student = allStudents.value.find(s => s.id == studentId)
    return student ? student.name : 'طالب غير معروف'
}

const clearFilters = () => {
    searchQuery.value = ''
    selectedStudent.value = ''
}

const printReceipt = (receipt) => {
    window.open(route('receipt_fees.print', receipt.id), '_blank')
}

const printReport = () => {
    window.print()
}

const exportToExcel = () => {
    if (filteredReceipts.value.length === 0) {
        alert('لا توجد بيانات للتصدير')
        return
    }
    
    // Create Excel data
    const data = filteredReceipts.value.map(receipt => ({
        'رقم السند': receipt.id,
        'اسم الطالب': receipt.student?.user?.name || 'غير محدد',
        'رقم الطالب': receipt.student?.id || '',
        'الصف': receipt.student?.grade?.name || '',
        'التاريخ': formatDate(receipt.date),
        'المبلغ': receipt.Debit,
        'الوصف': receipt.description || '',
        'أنشئ في': formatDate(receipt.created_at)
    }))
    
    alert(`سيتم تصدير ${data.length} سند إلى Excel`)
    // Add actual export code here
}

// Lifecycle
onMounted(() => {
    console.log('Received data structure:', props.recipts)
    console.log('School:', school.value)
    console.log('All receipts:', allReceipts.value)
    console.log('Total receipts:', totalReceipts.value)
})
</script>

<style scoped>
/* تثبيت رأس الجدول */
thead {
    position: sticky;
    top: 0;
    z-index: 20;
}

/* تخصيص شريط التمرير */
.custom-scrollbar {
    scrollbar-width: thin;
    scrollbar-color: #c1c1c1 #f1f1f1;
}

.custom-scrollbar::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 4px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
}

/* تأثيرات التدرج اللوني */
.gradient-border {
    position: relative;
    border: double 1px transparent;
    background-image: linear-gradient(white, white), 
                      linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    background-origin: border-box;
    background-clip: padding-box, border-box;
}

/* تأثيرات الظل */
.shadow-glow {
    box-shadow: 0 4px 20px rgba(102, 126, 234, 0.1);
}

/* تأثيرات عند التحويم */
.hover-lift {
    transition: transform 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-2px);
}

/* أنيميشن النبض */
@keyframes pulse-subtle {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.8;
    }
}

.animate-pulse-subtle {
    animation: pulse-subtle 2s ease-in-out infinite;
}

/* طباعة */
@media print {
    .no-print {
        display: none !important;
    }
    
    body {
        background: white !important;
    }
    
    .bg-gradient-to-br,
    .shadow-lg,
    .shadow-sm,
    .shadow-md {
        box-shadow: none !important;
        background: white !important;
    }
    
    table {
        width: 100% !important;
        border-collapse: collapse !important;
    }
    
    th, td {
        border: 1px solid #ddd !important;
        padding: 8px !important;
        font-size: 12px !important;
    }
    
    .max-h-\[600px\] {
        max-height: none !important;
        overflow: visible !important;
    }
    
    /* إخفاء العناصر غير الضرورية للطباعة */
    button, .bg-gradient-to-r, .backdrop-blur-sm {
        display: none !important;
    }
}
</style>