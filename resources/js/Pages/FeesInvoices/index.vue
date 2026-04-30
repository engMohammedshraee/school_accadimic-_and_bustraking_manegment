<template>
    <DashboardLayouts>
        <Banner />
        
        <div dir="rtl" class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50/30 p-4 md:p-6">
            <div class="max-w-7xl mx-auto">
                
                <!-- Page Header -->
                <div class="mb-8">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                        <div>
                            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">فواتير الرسوم الدراسية</h1>
                            <p class="text-gray-600 mt-2 text-sm md:text-base">عرض وإدارة جميع فواتير الرسوم للطلاب</p>
                        </div>
                        
                        <div class="flex flex-wrap gap-3">
                            <Link 
                                href="#"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-sm"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span>فاتورة جديدة</span>
                            </Link>
                            
                            <button
                                @click="exportToExcel"
                                class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-200"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <span>تصدير</span>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500">إجمالي الفواتير</p>
                                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ Fee_invoices.length }}</p>
                                </div>
                                <div class="p-3 bg-blue-50 rounded-lg">
                                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500">إجمالي المبالغ</p>
                                    <p class="text-2xl font-bold text-emerald-600 mt-1">{{ totalAmount }} ر.س</p>
                                </div>
                                <div class="p-3 bg-emerald-50 rounded-lg">
                                    <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500">عدد الطلاب</p>
                                    <p class="text-2xl font-bold text-purple-600 mt-1">{{ uniqueStudents }}</p>
                                </div>
                                <div class="p-3 bg-purple-50 rounded-lg">
                                    <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-gray-500">متوسط الفاتورة</p>
                                    <p class="text-2xl font-bold text-amber-600 mt-1">{{ averageAmount }} ر.س</p>
                                </div>
                                <div class="p-3 bg-amber-50 rounded-lg">
                                    <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                    <!-- Table Header -->
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex-1">
                                <div class="relative max-w-xs">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <input
                                        v-model="searchQuery"
                                        type="text"
                                        placeholder="بحث في الفواتير..."
                                        class="w-full pr-10 pl-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    />
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm text-gray-600">فرز حسب:</span>
                                    <select 
                                        v-model="sortBy"
                                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    >
                                        <option value="created_at_desc">الأحدث أولاً</option>
                                        <option value="created_at_asc">الأقدم أولاً</option>
                                        <option value="amount_desc">الأعلى مبلغاً</option>
                                        <option value="amount_asc">الأقل مبلغاً</option>
                                    </select>
                                </div>
                                
                                <div class="flex items-center gap-2">
                                    <span class="text-sm text-gray-600">عرض:</span>
                                    <select 
                                        v-model="itemsPerPage"
                                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    >
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table Container -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <div class="flex items-center gap-2">
                                            <input 
                                                type="checkbox" 
                                                v-model="selectAll"
                                                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                            />
                                            <span>اسم الطالب</span>
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        المبلغ
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        المرحلة الدراسية
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        الصف
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        البيان
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        تاريخ الإنشاء
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        العمليات
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <!-- Loading State -->
                                <tr v-if="loading">
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500 mb-4"></div>
                                            <p class="text-gray-600">جاري تحميل البيانات...</p>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Empty State -->
                                <tr v-else-if="filteredInvoices.length === 0">
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            <p class="text-gray-500 text-lg mb-2">لا توجد فواتير</p>
                                            <p class="text-gray-400 mb-4">ابدأ بإضافة فاتورة جديدة</p>
                                            <Link 
                                                :href="route('Fees_invoices.create')"
                                                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                إضافة فاتورة جديدة
                                            </Link>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Invoices List -->
                                <tr 
                                    v-for="invoice in paginatedInvoices" 
                                    :key="invoice.id"
                                    :class="['hover:bg-gray-50 transition-colors duration-150', selectedInvoices.includes(invoice.id) ? 'bg-blue-50' : '']"
                                >
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <input 
                                                type="checkbox" 
                                                :value="invoice.id"
                                                v-model="selectedInvoices"
                                                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 ml-3"
                                            />
                                            <div class="flex items-center gap-3">
                                                <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center">
                                                    <span class="text-white font-medium text-sm">
                                                        {{ getInitials(invoice.student?.user?.name || '') }}
                                                    </span>
                                                </div>
                                                <div class="text-right">
                                                    <p class="text-sm font-medium text-gray-900">
                                                        {{ invoice.student?.user?.name || 'غير محدد' }}
                                                    </p>
                                                    <p class="text-xs text-gray-500">
                                                        {{ invoice.student?.id ? `رقم: ${invoice.student.id}` : '' }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-right">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-emerald-100 text-emerald-800">
                                                {{ formatCurrency(invoice.amount) }}
                                            </span>
                                        </div>
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                                {{ invoice.stage?.name || 'غير محدد' }}
                                            </span>
                                        </div>
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                            {{ invoice.grade?.name || 'غير محدد' }}
                                        </span>
                                    </td>
                                    
                                    <td class="px-6 py-4">
                                        <div class="max-w-xs">
                                            <p class="text-sm text-gray-900 truncate" :title="invoice.description">
                                                {{ invoice.description || 'لا يوجد وصف' }}
                                            </p>
                                        </div>
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ formatDate(invoice.created_at) }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ formatTime(invoice.created_at) }}
                                        </div>
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex items-center gap-2 justify-end">
                                            <!-- View Button -->
                                            <Link 
                                                :href="route('Fees_Invoices.show', invoice.student_id)"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 text-sm bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg transition-colors duration-200"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                <span>اضافة فاتورة</span>
                                            </Link>
                                            
                                            <!-- Edit Button -->
                                            <Link 
                                                :href="route('Fees_Invoices.edit', invoice.id)"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 text-sm bg-amber-50 text-amber-700 hover:bg-amber-100 rounded-lg transition-colors duration-200"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                <span>تعديل</span>
                                            </Link>
                                            
                                            <!-- Delete Button -->
                                            <button
                                                @click="confirmDelete(invoice)"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 text-sm bg-red-50 text-red-700 hover:bg-red-100 rounded-lg transition-colors duration-200"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                <span>حذف</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Table Footer -->
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <!-- Selected Items Actions -->
                            <div v-if="selectedInvoices.length > 0" class="flex items-center gap-3">
                                <span class="text-sm text-gray-700">
                                    تم اختيار {{ selectedInvoices.length }} فاتورة
                                </span>
                                <button
                                    @click="bulkDelete"
                                    class="inline-flex items-center gap-2 px-3 py-1.5 text-sm bg-red-50 text-red-700 hover:bg-red-100 rounded-lg transition-colors"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    حذف المحدد
                                </button>
                            </div>
                            <div v-else></div>
                            
                            <!-- Pagination -->
                            <div class="flex items-center justify-between md:justify-end gap-4">
                                <div class="text-sm text-gray-700">
                                    عرض {{ startItem }}-{{ endItem }} من {{ filteredInvoices.length }}
                                </div>
                                
                                <div class="flex items-center gap-2">
                                    <button
                                        @click="prevPage"
                                        :disabled="currentPage === 1"
                                        :class="['px-3 py-1.5 rounded-lg border', currentPage === 1 ? 'border-gray-200 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700 hover:bg-gray-50']"
                                    >
                                        السابق
                                    </button>
                                    
                                    <div class="flex items-center gap-1">
                                        <button
                                            v-for="page in visiblePages"
                                            :key="page"
                                            @click="goToPage(page)"
                                            :class="['w-8 h-8 rounded-lg text-sm', currentPage === page ? 'bg-blue-500 text-white' : 'text-gray-700 hover:bg-gray-100']"
                                        >
                                            {{ page }}
                                        </button>
                                    </div>
                                    
                                    <button
                                        @click="nextPage"
                                        :disabled="currentPage === totalPages"
                                        :class="['px-3 py-1.5 rounded-lg border', currentPage === totalPages ? 'border-gray-200 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700 hover:bg-gray-50']"
                                    >
                                        التالي
                                    </button>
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
import { Link, router  } from '@inertiajs/vue3'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import Banner from '@/Components/Banner.vue'

const props = defineProps({
    Fee_invoices:Object
})

// State
const searchQuery = ref('')
const sortBy = ref('created_at_desc')
const itemsPerPage = ref(10)
const currentPage = ref(1)
const selectedInvoices = ref([])
const loading = ref(false)

// Computed Properties
const totalAmount = computed(() => {
    return props.Fee_invoices.reduce((sum, invoice) => sum + parseFloat(invoice.amount || 0), 0)
})

const averageAmount = computed(() => {
    return props.Fee_invoices.length > 0 
        ? (totalAmount.value / props.Fee_invoices.length).toFixed(2)
        : 0
})

const uniqueStudents = computed(() => {
    const studentIds = new Set(props.Fee_invoices.map(invoice => invoice.student_id))
    return studentIds.size
})

const filteredInvoices = computed(() => {
    let result = [...props.Fee_invoices]
    
    // Apply search
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase()
        result = result.filter(invoice => 
            (invoice.student?.user?.name || '').toLowerCase().includes(query) ||
            (invoice.description || '').toLowerCase().includes(query) ||
            (invoice.stage?.name || '').toLowerCase().includes(query) ||
            (invoice.grade?.name || '').toLowerCase().includes(query) ||
            invoice.amount.toString().includes(query)
        )
    }
    
    // Apply sorting
    switch (sortBy.value) {
        case 'created_at_desc':
            result.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
            break
        case 'created_at_asc':
            result.sort((a, b) => new Date(a.created_at) - new Date(b.created_at))
            break
        case 'amount_desc':
            result.sort((a, b) => parseFloat(b.amount) - parseFloat(a.amount))
            break
        case 'amount_asc':
            result.sort((a, b) => parseFloat(a.amount) - parseFloat(b.amount))
            break
    }
    
    return result
})

const totalPages = computed(() => {
    return Math.ceil(filteredInvoices.value.length / itemsPerPage.value)
})

const startItem = computed(() => {
    return (currentPage.value - 1) * itemsPerPage.value + 1
})

const endItem = computed(() => {
    const end = currentPage.value * itemsPerPage.value
    return end > filteredInvoices.value.length ? filteredInvoices.value.length : end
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

const paginatedInvoices = computed(() => {
    const start = (currentPage.value - 1) * itemsPerPage.value
    const end = start + itemsPerPage.value
    return filteredInvoices.value.slice(start, end)
})

const selectAll = computed({
    get: () => {
        return selectedInvoices.value.length === paginatedInvoices.value.length && 
               paginatedInvoices.value.length > 0
    },
    set: (value) => {
        if (value) {
            selectedInvoices.value = paginatedInvoices.value.map(invoice => invoice.id)
        } else {
            selectedInvoices.value = []
        }
    }
})

// Methods
const formatCurrency = (amount) => {
    return new Intl.NumberFormat('ar-SA', {
        style: 'currency',
        currency: 'SAR',
        minimumFractionDigits: 2
    }).format(amount)
}

const formatDate = (dateString) => {
    const date = new Date(dateString)
    return date.toLocaleDateString('ar-SA')
}

const formatTime = (dateString) => {
    const date = new Date(dateString)
    return date.toLocaleTimeString('ar-SA', { hour: '2-digit', minute: '2-digit' })
}

const getInitials = (name) => {
    if (!name) return '?'
    return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2)
}

const prevPage = () => {
    if (currentPage.value > 1) {
        currentPage.value--
    }
}

const nextPage = () => {
    if (currentPage.value < totalPages.value) {
        currentPage.value++
    }
}

const goToPage = (page) => {
    currentPage.value = page
}

const confirmDelete = (invoice) => {
    if (confirm(`هل أنت متأكد من حذف فاتورة ${invoice.student?.user?.name} بقيمة ${formatCurrency(invoice.amount)}؟`)) {
        deleteInvoice(invoice.id)
    }
}

const deleteInvoice=(id)=>{
    router.delete(route('Fees_Invoices.destroy', id), {
        onStart: () => { loading.value = true },
        onFinish: () => { loading.value = false },
        onError: (errors) => {
            alert('حدث خطأ أثناء الحذف')
            console.error(errors)
        }
    })
   
}

const bulkDelete = async () => {
    if (selectedInvoices.value.length === 0) return
    
    if (confirm(`هل أنت متأكد من حذف ${selectedInvoices.value.length} فاتورة؟`)) {
        loading.value = true
        try {
            await axios.post(route('Fees_invoices.destroy'), {
                ids: selectedInvoices.value
            })
            window.location.reload()
        } catch (error) {
            alert('حدث خطأ أثناء الحذف')
            console.error(error)
        } finally {
            loading.value = false
        }
    }
}

const exportToExcel = () => {
    alert('سيتم تطوير خاصية التصدير قريباً')
}

// Lifecycle
onMounted(() => {
    console.log('Invoices loaded:', props.Fee_invoices)
})
</script>

<style scoped>
/* Custom styles if needed */
</style>