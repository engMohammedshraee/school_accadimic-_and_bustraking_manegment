<template>
    <Head title="سندات الصرف" />
    <DashboardLayouts>
        <Banner></Banner>
    <div dir="rtl" class="min-h-screen bg-gradient-to-br from-gray-50 to-red-50/20 p-4 md:p-6">
        <div class="max-w-7xl mx-auto">
            
            <!-- Header -->
            <div class="mb-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="p-2 bg-gradient-to-r from-red-500 to-orange-500 rounded-xl shadow-md">
                                <el-icon :size="24" color="white">
                                    <Money />
                                </el-icon>
                            </div>
                            <div>
                                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 bg-gradient-to-r from-gray-900 to-red-700 bg-clip-text text-transparent">
                                    سندات الصرف
                                </h1>
                                <p class="text-gray-600 mt-1 text-sm md:text-base">إدارة جميع سندات الصرف المالية</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <div class="text-sm text-gray-600 bg-white/80 backdrop-blur-sm px-4 py-2 rounded-xl border border-gray-200">
                            إجمالي السندات: <span class="font-bold text-gray-900">{{ expenses.length }}</span>
                        </div>
                        <div class="text-sm text-gray-600 bg-white/80 backdrop-blur-sm px-4 py-2 rounded-xl border border-gray-200">
                            الإجمالي: <span class="font-bold text-red-600">{{ formatCurrency(totalAmount) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Summary Stats -->
                <div class="bg-gradient-to-r from-white to-gray-50 rounded-2xl shadow-lg p-6 mb-6 border border-gray-200/50 backdrop-blur-sm">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <!-- Total Expenses -->
                        <div class="relative p-4 bg-gradient-to-br from-red-50 to-orange-50 rounded-xl border border-red-100 hover:shadow-md transition-shadow duration-300">
                            <div class="absolute top-4 left-4 w-10 h-10 bg-gradient-to-r from-red-500 to-orange-500 rounded-lg flex items-center justify-center">
                                <el-icon :size="20" color="white">
                                    <Document />
                                </el-icon>
                            </div>
                            <div class="text-right mr-14">
                                <p class="text-sm text-gray-600 mb-1">إجمالي السندات</p>
                                <p class="text-2xl font-bold text-gray-900">{{ expenses.length }}</p>
                            </div>
                        </div>
                        
                        <!-- Total Amount -->
                        <div class="relative p-4 bg-gradient-to-br from-orange-50 to-amber-50 rounded-xl border border-orange-100 hover:shadow-md transition-shadow duration-300">
                            <div class="absolute top-4 left-4 w-10 h-10 bg-gradient-to-r from-orange-500 to-amber-500 rounded-lg flex items-center justify-center">
                                <el-icon :size="20" color="white">
                                    <Coin />
                                </el-icon>
                            </div>
                            <div class="text-right mr-14">
                                <p class="text-sm text-gray-600 mb-1">إجمالي المبالغ</p>
                                <p class="text-2xl font-bold text-red-700">{{ formatCurrency(totalAmount) }}</p>
                            </div>
                        </div>
                        
                        <!-- Today's Expenses -->
                        <div class="relative p-4 bg-gradient-to-br from-amber-50 to-yellow-50 rounded-xl border border-amber-100 hover:shadow-md transition-shadow duration-300">
                            <div class="absolute top-4 left-4 w-10 h-10 bg-gradient-to-r from-amber-500 to-yellow-500 rounded-lg flex items-center justify-center">
                                <el-icon :size="20" color="white">
                                    <Calendar />
                                </el-icon>
                            </div>
                            <div class="text-right mr-14">
                                <p class="text-sm text-gray-600 mb-1">سندات اليوم</p>
                                <p class="text-2xl font-bold text-amber-700">{{ todayExpenses }}</p>
                            </div>
                        </div>
                        
                        <!-- Last Update -->
                        <div class="relative p-4 bg-gradient-to-br from-gray-50 to-slate-50 rounded-xl border border-gray-100 hover:shadow-md transition-shadow duration-300">
                            <div class="absolute top-4 left-4 w-10 h-10 bg-gradient-to-r from-gray-600 to-slate-700 rounded-lg flex items-center justify-center">
                                <el-icon :size="20" color="white">
                                    <Clock />
                                </el-icon>
                            </div>
                            <div class="text-right mr-14">
                                <p class="text-sm text-gray-600 mb-1">آخر تحديث</p>
                                <p class="text-lg font-bold text-gray-900">{{ formatDate(lastUpdated) }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ formatTime(lastUpdated) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Filter -->
            <div class="bg-gradient-to-r from-white to-gray-50 rounded-2xl shadow-lg p-6 mb-6 border border-gray-200/50 backdrop-blur-sm">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Search -->
                    <div class="md:col-span-2">
                        <div class="relative group">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <el-icon :size="20" class="text-gray-400 group-focus-within:text-red-500">
                                    <Search />
                                </el-icon>
                            </div>
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="ابحث في السندات (اسم الطالب، رقم السند، الوصف)..."
                                class="w-full pr-12 pl-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all duration-300 shadow-sm hover:shadow-md"
                            />
                            <div v-if="searchQuery" 
                                 @click="searchQuery = ''"
                                 class="absolute inset-y-0 left-0 flex items-center pl-3 cursor-pointer hover:text-red-500 transition-colors">
                                <el-icon :size="20">
                                    <Close />
                                </el-icon>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Date Filter -->
                    <div>
                        <el-date-picker
                            v-model="dateFilter"
                            type="daterange"
                            range-separator="إلى"
                            start-placeholder="تاريخ البداية"
                            end-placeholder="تاريخ النهاية"
                            format="YYYY-MM-DD"
                            value-format="YYYY-MM-DD"
                            class="w-full"
                            :clearable="true"
                        />
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="bg-gradient-to-r from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200/50 backdrop-blur-sm">
                <!-- Table Header -->
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-gray-100/80 border-b border-gray-200/50">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900">قائمة سندات الصرف</h3>
                        <div class="flex items-center gap-3">
                            <span class="text-sm text-gray-600">
                                عرض {{ filteredExpenses.length }} سند
                            </span>
                            <button
                                @click="exportToExcel"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-500 to-orange-500 text-white rounded-xl hover:from-red-600 hover:to-orange-600 hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-300"
                            >
                                <el-icon :size="18">
                                    <Download />
                                </el-icon>
                                <span>تصدير Excel</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Table Container -->
                <div class="overflow-x-auto max-h-[600px] overflow-y-auto custom-scrollbar">
                    <table class="min-w-full divide-y divide-gray-200/50">
                        <thead class="bg-gray-50/90 backdrop-blur-sm sticky top-0 z-20">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    #
                                </th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <el-icon :size="16">
                                            <User />
                                        </el-icon>
                                        الطالب
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <el-icon :size="16">
                                            <Document />
                                        </el-icon>
                                        رقم السند
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <el-icon :size="16">
                                            <Calendar />
                                        </el-icon>
                                        التاريخ
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <el-icon :size="16">
                                            <Coin />
                                        </el-icon>
                                        المبلغ
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <el-icon :size="16">
                                            <DocumentAdd />
                                        </el-icon>
                                        الوصف
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center gap-2">
                                        <el-icon :size="16">
                                            <Operation />
                                        </el-icon>
                                        العمليات
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200/50">
                            <!-- Empty State -->
                            <tr v-if="filteredExpenses.length === 0">
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-20 h-20 bg-gradient-to-r from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-4">
                                            <el-icon :size="32" class="text-gray-400">
                                                <Document />
                                            </el-icon>
                                        </div>
                                        <p class="text-gray-500 text-lg mb-2">لا توجد سندات صرف</p>
                                        <p class="text-gray-400">
                                            {{ searchQuery || dateFilter ? 'لم يتم العثور على سندات تطابق معايير البحث' : 'لم يتم إنشاء أي سندات صرف حتى الآن' }}
                                        </p>
                                        <div v-if="searchQuery || dateFilter" class="mt-4">
                                            <button
                                                @click="clearFilters"
                                                class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-50 to-orange-50 text-red-600 rounded-lg hover:shadow-md transition-all duration-300"
                                            >
                                                <el-icon :size="16">
                                                    <Close />
                                                </el-icon>
                                                مسح الفلاتر
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Expenses List -->
                            <tr 
                                v-for="(expense, index) in filteredExpenses" 
                                :key="expense.id"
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
                                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-md group-hover:scale-105 transition-transform duration-300">
                                                <span class="text-white font-bold text-sm">
                                                    {{ getInitials(expense.student?.user?.name) }}
                                                </span>
                                            </div>
                                            <div v-if="expense.student?.grade" 
                                                 class="absolute -bottom-1 -right-1 w-6 h-6 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center border-2 border-white">
                                                <span class="text-white text-xs font-bold">
                                                    {{ expense.student.grade.name?.charAt(0) || '?' }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-bold text-gray-900 group-hover:text-blue-700 transition-colors">
                                                {{ expense.student?.user?.name || 'غير محدد' }}
                                            </p>
                                            <div class="flex items-center gap-2 text-xs text-gray-500 mt-1">
                                                <span class="inline-flex items-center gap-1 bg-gray-100 px-2 py-0.5 rounded-lg">
                                                    <el-icon :size="12">
                                                        <UserFilled />
                                                    </el-icon>
                                                    {{ expense.student?.id || 'N/A' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Expense Number -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-right">
                                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 border border-gray-300/50 group-hover:from-gray-200 group-hover:to-gray-300 transition-all duration-300">
                                            <el-icon :size="16">
                                                <Document />
                                            </el-icon>
                                            #{{ expense.id }}
                                        </span>
                                    </div>
                                </td>
                                
                                <!-- Date -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-right">
                                        <div class="inline-flex flex-col items-end bg-gradient-to-r from-blue-50 to-blue-100 px-4 py-2 rounded-xl border border-blue-200">
                                            <p class="text-sm font-bold text-blue-900">
                                                {{ formatDate(expense.date) }}
                                            </p>
                                            <p class="text-xs text-blue-700 mt-1">
                                                <el-icon :size="12" class="inline ml-1">
                                                    <Clock />
                                                </el-icon>
                                                {{ formatTime(expense.created_at) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Amount -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-right">
                                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold bg-gradient-to-r from-red-100 to-orange-100 text-red-900 border border-red-300/50 group-hover:from-red-200 group-hover:to-orange-200 transition-all duration-300 shadow-sm">
                                            <el-icon :size="16">
                                                <Coin />
                                            </el-icon>
                                            {{ formatCurrency(expense.amount) }}
                                        </span>
                                    </div>
                                </td>
                                
                                <!-- Description -->
                                <td class="px-6 py-4">
                                    <div class="max-w-xs">
                                        <p class="text-sm text-gray-900 group-hover:text-gray-700 transition-colors truncate" :title="expense.description">
                                            {{ expense.description || 'لا يوجد وصف' }}
                                        </p>
                                        <p v-if="expense.description && expense.description.length > 50" class="text-xs text-gray-500 mt-1">
                                            {{ expense.description.length }} حرف
                                        </p>
                                    </div>
                                </td>
                                
                                <!-- Actions -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center gap-2 justify-end">
                                        <!-- View Button -->
                                        <Link 
                                            :href="route('expenses.show', expense.student_id)"
                                            class="inline-flex items-center gap-2 px-3 py-1.5 text-sm bg-gradient-to-r from-blue-50 to-blue-100 text-blue-700 hover:from-blue-100 hover:to-blue-200 hover:text-blue-800 rounded-xl border border-blue-200 transition-all duration-300 group/action"
                                        >
                                            <el-icon :size="14" class="group-hover/action:scale-110 transition-transform">
                                                <View />
                                            </el-icon>
                                            <span>إنشاء</span>
                                        </Link>
                                        
                                        <!-- Edit Button -->
                                        <Link 
                                            :href="route('expenses.edit', expense.id)"
                                            class="inline-flex items-center gap-2 px-3 py-1.5 text-sm bg-gradient-to-r from-amber-50 to-orange-50 text-amber-700 hover:from-amber-100 hover:to-orange-100 hover:text-amber-800 rounded-xl border border-amber-200 transition-all duration-300 group/action"
                                        >
                                            <el-icon :size="14" class="group-hover/action:scale-110 transition-transform">
                                                <Edit />
                                            </el-icon>
                                            <span>تعديل</span>
                                        </Link>
                                        
                                        <!-- Print Button -->
                                        <button
                                            @click="printExpense(expense)"
                                            class="inline-flex items-center gap-2 px-3 py-1.5 text-sm bg-gradient-to-r from-gray-50 to-gray-100 text-gray-700 hover:from-gray-100 hover:to-gray-200 hover:text-gray-800 rounded-xl border border-gray-200 transition-all duration-300 group/action"
                                        >
                                            <el-icon :size="14" class="group-hover/action:scale-110 transition-transform">
                                                <Printer />
                                            </el-icon>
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
                                <div class="w-3 h-3 bg-gradient-to-r from-red-500 to-orange-500 rounded-full"></div>
                                <p class="text-sm font-medium text-gray-900">
                                    <span class="bg-gradient-to-r from-red-50 to-orange-50 px-3 py-1.5 rounded-lg border border-red-200">
                                        {{ filteredExpenses.length }} سند | إجمالي: {{ formatCurrency(filteredTotalAmount) }}
                                    </span>
                                </p>
                            </div>
                            <p v-if="filteredExpenses.length > 0" class="text-xs text-gray-500 flex items-center gap-2">
                                <el-icon :size="12">
                                    <Calendar />
                                </el-icon>
                                أقدم سند: {{ formatDate(oldestExpense) }} | 
                                أحدث سند: {{ formatDate(newestExpense) }}
                            </p>
                        </div>
                        
                        <div class="flex items-center gap-3">
                            <Link 
                                :href="route('students.index')"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-500 to-orange-500 text-white rounded-xl hover:from-red-600 hover:to-orange-600 hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-300"
                            >
                                <el-icon :size="18">
                                    <Plus />
                                </el-icon>
                                <span>إنشاء سند جديد</span>
                            </Link>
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
import { Head, Link } from '@inertiajs/vue3'
import { 
    Money, Document, Coin, Calendar, Clock, Search, Close,
    Download, User, DocumentAdd, Operation, UserFilled, View,
    Edit, Printer, Plus
} from '@element-plus/icons-vue'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import Banner from '@/Components/Banner.vue'

const props = defineProps({
    expenses: {
        type: Array,
        default: () => []
    }
})

// State
const searchQuery = ref('')
const dateFilter = ref('')

// Computed Properties
const totalAmount = computed(() => {
    return props.expenses.reduce((sum, expense) => sum + parseFloat(expense.amount || 0), 0)
})

const todayExpenses = computed(() => {
    const today = new Date().toISOString().split('T')[0]
    return props.expenses.filter(e => e.date === today).length
})

const lastUpdated = computed(() => {
    if (props.expenses.length === 0) return new Date()
    const dates = props.expenses.map(e => new Date(e.updated_at || e.created_at))
    return new Date(Math.max(...dates))
})

const filteredExpenses = computed(() => {
    let result = [...props.expenses]
    
    // تطبيق البحث
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase()
        result = result.filter(expense => 
            (expense.student?.user?.name || '').toLowerCase().includes(query) ||
            (expense.description || '').toLowerCase().includes(query) ||
            expense.id.toString().includes(query) ||
            (expense.student?.id?.toString() || '').includes(query)
        )
    }
    
    // تطبيق فلترة التاريخ
    if (dateFilter.value && dateFilter.value.length === 2) {
        const [startDate, endDate] = dateFilter.value
        result = result.filter(expense => {
            const expenseDate = expense.date
            return expenseDate >= startDate && expenseDate <= endDate
        })
    }
    
    // الترتيب حسب التاريخ (الأحدث أولاً)
    result.sort((a, b) => new Date(b.date) - new Date(a.date))
    
    return result
})

const filteredTotalAmount = computed(() => {
    return filteredExpenses.value.reduce((sum, expense) => sum + parseFloat(expense.amount || 0), 0)
})

const oldestExpense = computed(() => {
    if (filteredExpenses.value.length === 0) return null
    const dates = filteredExpenses.value.map(e => new Date(e.date))
    return new Date(Math.min(...dates))
})

const newestExpense = computed(() => {
    if (filteredExpenses.value.length === 0) return null
    const dates = filteredExpenses.value.map(e => new Date(e.date))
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

const clearFilters = () => {
    searchQuery.value = ''
    dateFilter.value = ''
}

const exportToExcel = () => {
    if (filteredExpenses.value.length === 0) {
        alert('لا توجد بيانات للتصدير')
        return
    }
    
    alert(`سيتم تصدير ${filteredExpenses.value.length} سند إلى Excel`)
    // هنا يمكنك إضافة كود التصدير الفعلي
}

const printExpense = (expense) => {
    alert(`طباعة سند الصرف #${expense.id}`)
    // هنا يمكنك إضافة كود الطباعة الفعلي
}

// Lifecycle
onMounted(() => {
    console.log('Expenses data:', props.expenses)
})
</script>

<style scoped>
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
    background: linear-gradient(135deg, #ef4444 0%, #f97316 100%);
    border-radius: 4px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #dc2626 0%, #ea580c 100%);
}

/* تأثيرات التحويم */
.hover-lift {
    transition: transform 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-2px);
}

/* تثبيت رأس الجدول */
thead {
    position: sticky;
    top: 0;
    z-index: 20;
}
</style>