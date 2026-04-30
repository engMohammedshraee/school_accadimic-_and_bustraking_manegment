<template>
    <DashboardLayouts>
        <Banner></Banner>
    <div dir="rtl" class="min-h-screen bg-gradient-to-br from-gray-50 to-red-50/20 p-4 md:p-6">
        <div class="max-w-6xl mx-auto">
            
            <!-- Header -->
            <div class="mb-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <Link 
                                :href="route('expenses.index')"
                                class="p-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors"
                            >
                                <el-icon :size="20" class="text-gray-600">
                                    <ArrowRight />
                                </el-icon>
                            </Link>
                            <div class="p-2 bg-gradient-to-r from-red-500 to-orange-500 rounded-xl shadow-md">
                                <el-icon :size="24" color="white">
                                    <DocumentAdd />
                                </el-icon>
                            </div>
                            <div>
                                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 bg-gradient-to-r from-gray-900 to-red-700 bg-clip-text text-transparent">
                                    إنشاء سند صرف جديد
                                </h1>
                                <p class="text-gray-600 mt-1 text-sm md:text-base">إضافة سند صرف مالي للطالب</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <div class="text-sm text-gray-600 bg-white/80 backdrop-blur-sm px-4 py-2 rounded-xl border border-gray-200">
                            <span class="font-bold text-red-600">{{ student?.user?.name || 'غير محدد' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Student Info -->
                <div class="bg-gradient-to-r from-white to-blue-50 rounded-2xl shadow-lg p-6 mb-6 border border-blue-200">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg">
                                <el-icon :size="20" color="white">
                                    <User />
                                </el-icon>
                            </div>
                            <h3 class="text-lg font-bold text-blue-900">معلومات الطالب</h3>
                        </div>
                        <span class="text-sm font-medium text-gray-500">رقم الطالب: {{ student?.id }}</span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Student Card -->
                        <div class="flex items-center gap-3 p-4 bg-white rounded-xl border border-blue-100">
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                                <span class="text-white font-bold text-lg">
                                    {{ getInitials(student?.user?.name) }}
                                </span>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-gray-900">{{ student?.user?.name }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ student?.email || 'لا يوجد بريد' }}</p>
                            </div>
                        </div>
                        
                        <!-- Grade Info -->
                        <div class="p-4 bg-white rounded-xl border border-blue-100">
                            <p class="text-sm text-gray-500 mb-2">الصف الدراسي</p>
                            <p class="text-sm font-bold text-gray-900">{{ student?.grade?.name || 'غير محدد' }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ student?.classroom?.name || 'غير محدد' }}</p>
                        </div>
                        
                        <!-- Account Info -->
                        <div class="p-4 bg-white rounded-xl border border-blue-100">
                            <p class="text-sm text-gray-500 mb-2">الحالة المالية</p>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-gray-600">عدد السندات:</span>
                                <span class="text-sm font-bold text-blue-600">{{ student?.expenses?.length || 0 }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-600">آخر معاملة:</span>
                                <span class="text-xs text-gray-500">{{ getLastTransaction() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Form -->
            <div class="bg-gradient-to-r from-white to-gray-50 rounded-2xl shadow-xl overflow-hidden border border-gray-200/50">
                <!-- Form Header -->
                <div class="px-6 py-4 bg-gradient-to-r from-red-50 to-orange-50 border-b border-red-200">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-gradient-to-r from-red-500 to-orange-500 rounded-lg">
                            <el-icon :size="20" color="white">
                                <Coin />
                            </el-icon>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-red-900">تفاصيل سند الصرف</h3>
                            <p class="text-sm text-red-700">أدخل معلومات سند الصرف المالي</p>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <form @submit.prevent="submitForm" class="p-6">
                    <div class="space-y-6">
                        <!-- Amount Section -->
                        <div class="bg-gradient-to-r from-red-50 to-orange-50 rounded-xl p-5 border border-red-200">
                            <div class="flex items-center gap-3 mb-4">
                                <el-icon :size="20" class="text-red-600">
                                    <Money />
                                </el-icon>
                                <h4 class="text-lg font-bold text-red-900">المبلغ المالي</h4>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Amount -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-3">
                                        <span class="flex items-center gap-2">
                                            <el-icon :size="18" class="text-gray-500">
                                                <Coin />
                                            </el-icon>
                                            مبلغ الصرف (ر.س)
                                        </span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                            <span class="text-gray-500 font-medium">ر.س</span>
                                        </div>
                                        <input
                                            type="number"
                                            v-model="form.amount"
                                            required
                                            min="0"
                                            step="0.01"
                                            placeholder="0.00"
                                            :class="['w-full pr-16 pl-4 py-3 bg-white border-2 rounded-xl focus:ring-2 focus:ring-red-200 transition-all duration-300',
                                                     form.errors.amount ? 'border-red-300 focus:border-red-500' : 'border-gray-200 focus:border-red-500']"
                                        />
                                    </div>
                                    <p v-if="form.errors.amount" class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                        <el-icon :size="16">
                                            <Warning />
                                        </el-icon>
                                        {{ form.errors.amount }}
                                    </p>
                                </div>

                                <!-- Date -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-3">
                                        <span class="flex items-center gap-2">
                                            <el-icon :size="18" class="text-gray-500">
                                                <Calendar />
                                            </el-icon>
                                            تاريخ السند
                                        </span>
                                    </label>
                                    <input
                                        type="date"
                                        v-model="form.date"
                                        required
                                        :class="['w-full px-4 py-3 bg-white border-2 rounded-xl focus:ring-2 focus:ring-red-200 transition-all duration-300',
                                                 form.errors.date ? 'border-red-300 focus:border-red-500' : 'border-gray-200 focus:border-red-500']"
                                    />
                                    <p v-if="form.errors.date" class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                        <el-icon :size="16">
                                            <Warning />
                                        </el-icon>
                                        {{ form.errors.date }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Description Section -->
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-5 border border-gray-200">
                            <div class="flex items-center gap-3 mb-4">
                                <el-icon :size="20" class="text-gray-600">
                                    <Document />
                                </el-icon>
                                <h4 class="text-lg font-bold text-gray-900">وصف السند</h4>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">
                                    <span class="flex items-center gap-2">
                                        <el-icon :size="18" class="text-gray-500">
                                            <Edit />
                                        </el-icon>
                                        الوصف التفصيلي
                                    </span>
                                </label>
                                <div class="relative">
                                    <textarea
                                        v-model="form.description"
                                        rows="4"
                                        placeholder="أدخل وصفاً مفصلاً لسبب الصرف..."
                                        :maxlength="500"
                                        :class="['w-full px-4 py-3 bg-white border-2 rounded-xl focus:ring-2 focus:ring-red-200 transition-all duration-300 resize-none',
                                                 form.errors.description ? 'border-red-300 focus:border-red-500' : 'border-gray-200 focus:border-red-500']"
                                    ></textarea>
                                    <div class="absolute bottom-2 left-2 text-xs text-gray-400">
                                        {{ form.description?.length || 0 }}/500
                                    </div>
                                </div>
                                <p v-if="form.errors.description" class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                    <el-icon :size="16">
                                        <Warning />
                                    </el-icon>
                                    {{ form.errors.description }}
                                </p>
                                
                                <!-- Quick Descriptions -->
                                <div class="mt-4">
                                    <p class="text-sm text-gray-600 mb-2">أوصاف شائعة:</p>
                                    <div class="flex flex-wrap gap-2">
                                        <button
                                            type="button"
                                            v-for="desc in commonDescriptions"
                                            :key="desc"
                                            @click="form.description = desc"
                                            class="text-xs px-3 py-2 bg-red-50 text-red-800 rounded-lg hover:bg-red-100 transition-colors duration-200 border border-red-100"
                                        >
                                            {{ desc }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden Fields -->
                        <input type="hidden" v-model="form.student_id" />
                        <input type="hidden" v-model="form.id" />

                        <!-- Summary Card -->
                        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-5 border border-blue-200">
                            <div class="flex items-center gap-3 mb-4">
                                <el-icon :size="20" class="text-blue-600">
                                    <DocumentChecked />
                                </el-icon>
                                <h4 class="text-lg font-bold text-blue-900">ملخص العملية</h4>
                            </div>
                            
                            <div class="bg-white rounded-lg p-4 border border-blue-100">
                                <div class="space-y-4">
                                    <!-- Student Info -->
                                    <div class="flex items-center justify-between pb-3 border-b border-blue-50">
                                        <span class="text-sm text-gray-600">الطالب</span>
                                        <span class="text-sm font-bold text-gray-900">{{ student?.user?.name }}</span>
                                    </div>
                                    
                                    <!-- Amount -->
                                    <div class="flex items-center justify-between pb-3 border-b border-blue-50">
                                        <span class="text-sm text-gray-600">مبلغ الصرف</span>
                                        <span class="text-lg font-bold text-red-600">{{ formatCurrency(form.amount || 0) }}</span>
                                    </div>
                                    
                                    <!-- Date -->
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">تاريخ التنفيذ</span>
                                        <span class="text-sm font-medium text-gray-900">{{ formatDate(form.date) }}</span>
                                    </div>
                                    
                                    <!-- Note -->
                                    <div class="mt-4 p-3 bg-blue-50 rounded-lg border border-blue-100">
                                        <p class="text-sm text-blue-700 flex items-start gap-2">
                                            <el-icon :size="16" class="mt-0.5">
                                                <InfoFilled />
                                            </el-icon>
                                            <span>سيتم خصم هذا المبلغ من حساب الطالب وإضافته إلى حساب الصندوق</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div v-if="form.processing" class="flex items-center gap-2 text-sm text-gray-600">
                                    <div class="w-4 h-4 border-2 border-red-500 border-t-transparent rounded-full animate-spin"></div>
                                    جاري إنشاء السند...
                                </div>
                                <div v-if="form.recentlySuccessful" class="flex items-center gap-2 text-sm text-green-600 bg-green-50 px-3 py-1.5 rounded-lg">
                                    <el-icon :size="16">
                                        <CircleCheck />
                                    </el-icon>
                                    تم إنشاء السند بنجاح!
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-3">
                                <Link
                                    :href="route('expenses.index')"
                                    class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 hover:shadow-md transition-all duration-300"
                                >
                                    إلغاء
                                </Link>
                                
                                <button
                                    type="submit"
                                    :disabled="form.processing || !form.amount || form.amount <= 0"
                                    :class="['px-5 py-2.5 text-sm font-medium rounded-xl transition-all duration-300 flex items-center gap-2',
                                             form.processing || !form.amount || form.amount <= 0
                                             ? 'bg-gradient-to-r from-gray-400 to-gray-500 text-white cursor-not-allowed'
                                             : 'bg-gradient-to-r from-red-500 to-orange-500 text-white hover:from-red-600 hover:to-orange-600 hover:shadow-lg']"
                                >
                                    <el-icon v-if="form.processing" :size="18" class="animate-spin">
                                        <Loading />
                                    </el-icon>
                                    <el-icon v-else :size="18">
                                        <CircleCheck />
                                    </el-icon>
                                    {{ form.processing ? 'جاري الحفظ...' : 'إنشاء السند' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </DashboardLayouts>
</template>

<script setup>
import { ref } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import { 
    DocumentAdd, ArrowRight, User, Money, Coin, Calendar,
    Edit, Document, DocumentChecked, InfoFilled, CircleCheck,
    Loading, Warning
} from '@element-plus/icons-vue'

import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import Banner from '@/Components/Banner.vue'
const props = defineProps({
    student: {
        type: Object,
        default: () => ({})
    }
})

// Initialize form
const form = useForm({
    student_id: props.student?.id || '',
    stage_id:props.student?.stage_id,
    grade_id:props.student?.grade_id,
    amount: '',
    date: new Date().toISOString().split('T')[0],
    description: ''
})

// Common descriptions
const commonDescriptions = [
    'رسوم التسجيل والنشاط',
    'شراء كتب ومقررات دراسية',
    'مصاريف الرحلات التعليمية',
    'رسوم الاختبارات والتقييم',
    'مصاريف الأنشطة الرياضية',
    'تجهيزات معامل وحاسوب',
    'مصاريف صيانة وتجهيزات',
    'مكافآت وتحفيزات طلابية'
]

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

const getLastTransaction = () => {
    if (!props.student?.expenses || props.student.expenses.length === 0) {
        return 'لا توجد معاملات سابقة'
    }
    
    const lastExpense = props.student.expenses.reduce((latest, expense) => {
        return new Date(expense.date) > new Date(latest.date) ? expense : latest
    })
    
    return formatDate(lastExpense.date)
}

const submitForm = () => {
    form.post(route('expenses.store'), {
        preserveScroll: true,
        onSuccess: () => {
            // Reset form on success
            form.reset()
        }
    })
}
</script>

<style scoped>
/* تحسين التنسيق للأجهزة الصغيرة */
@media (max-width: 768px) {
    .grid-cols-1 {
        grid-template-columns: 1fr;
    }
    
    .md\:grid-cols-3 {
        grid-template-columns: 1fr;
    }
    
    .md\:grid-cols-2 {
        grid-template-columns: 1fr;
    }
}

/* تحسين مظهر الحقول */
input, textarea {
    font-size: 14px;
}

/* منع scroll أفقي */
body {
    overflow-x: hidden;
}

/* تحسين responsive للزر */
@media (max-width: 640px) {
    .flex-col {
        flex-direction: column;
        align-items: stretch;
    }
    
    .flex-col .gap-3 {
        gap: 0.75rem;
    }
}
</style>