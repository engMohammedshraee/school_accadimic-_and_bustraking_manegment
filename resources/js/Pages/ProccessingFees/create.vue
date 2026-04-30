<!-- resources/js/Pages/ProcessingFees/Create.vue -->
<template>
    <DashboardLayouts >
        <div dir="rtl" class="py-6 px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <Link 
                                :href="route('processing_fees.index')"
                                class="p-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors"
                            >
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                            </Link>
                            <h1 class="text-2xl font-bold text-gray-900">إنشاء سند استبعاد رسوم:<span class="text-2xl font-bold text-red-500" >{{ processingfees.student.user.name }}</span></h1>
                        </div>
                        <p class="text-gray-600">إضافة سند استبعاد رسوم للطالب</p>
                    </div>
                    
                    <div class="flex gap-3">
                        <div class="bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
                            <p class="text-sm text-gray-500">الرصيد الحالي</p>
                            <p :class="['text-xl font-bold', totaldebit >= 0 ? 'text-emerald-600' : 'text-red-600']">
                                {{ formatCurrency(Math.abs(totaldebit)) }}
                                <span class="text-sm font-normal">
                                    {{ totaldebit >= 0 ? '(مدين)' : '(دائن)' }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Student Info Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-6">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                                <span class="text-white text-xl font-bold">
                                    {{ getInitials(student?.user?.name) }}
                                </span>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ student?.user?.name }}</h3>
                                <p class="text-sm text-gray-500">{{ student?.email }}</p>
                            </div>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                                <span class="text-sm text-gray-600">رقم الطالب</span>
                                <span class="font-mono font-bold text-gray-900">{{ student?.id }}</span>
                            </div>
                            
                            <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                                <span class="text-sm text-gray-600">الصف الدراسي</span>
                                <span class="font-medium text-gray-900">{{ student?.grade_id || 'غير محدد' }}</span>
                            </div>
                            
                            <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                                <span class="text-sm text-gray-600">الفصل</span>
                                <span class="font-medium text-gray-900">{{ student?.stage_id || 'غير محدد' }}</span>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">عدد السندات السابقة</span>
                                <span class="font-medium text-blue-600">{{ student?.studentAccounts?.length || 0 }}</span>
                            </div>
                        </div>
                        
                        <!-- Quick Stats -->
                        <div class="mt-8 p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg border border-blue-200">
                            <h4 class="text-sm font-semibold text-blue-900 mb-3">ملخص الرصيد</h4>
                            <div class="space-y-2">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-blue-700">المدينون (ديون)</span>
                                    <span class="text-sm font-bold text-blue-900">
                                        {{ formatCurrency(student?.studentAccounts?.filter(a => a.type === 'receipt').reduce((sum, a) => sum + a.debit, 0) || 0) }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-blue-700">الدائنون (مدفوعات)</span>
                                    <span class="text-sm font-bold text-blue-900">
                                        {{ formatCurrency(student?.studentAccounts?.filter(a => a.type === 'payment').reduce((sum, a) => sum + a.credit, 0) || 0) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Form Section -->
                <div class="lg:col-span-2">
                    <form @submit.prevent="submitForm">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                            <!-- Form Header -->
                            <div class="px-6 py-4 bg-gradient-to-r from-emerald-50 to-emerald-100 border-b border-emerald-200">
                                <div class="flex items-center gap-3">
                                    <svg class="w-6 h-6 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2h6a2 2 0 002-2V6a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                    </svg>
                                    <h3 class="text-lg font-semibold text-emerald-900">تفاصيل السند</h3>
                                </div>
                            </div>
                            
                            <!-- Form Content -->
                            <div class="p-6">
                                <div class="space-y-6">
                                    <!-- Hidden Fields -->
                                    <!-- <input type="hidden" v-model="form.student_id" />
                                    <input type="hidden" v-model="form.stage_id" />
                                    <input type="hidden" v-model="form.grade_id" /> -->
                                    
                                    <!-- Amount Field -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            <span class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" clip-rule="evenodd"/>
                                                </svg>
                                                مبلغ الاستبعاد (ر.س)
                                            </span>
                                        </label>
                                        <el-input
                                            v-model="form.amount"
                                            type="number"
                                            placeholder="0.00"
                                            :min="0"
                                            :step="0.01"
                                            required
                                            :class="{ 'is-error': form.errors.amount }"
                                        >
                                            <template #prefix>
                                                <span class="text-gray-500">ر.س</span>
                                            </template>
                                        </el-input>
                                        <p v-if="form.errors.amount" class="mt-2 text-sm text-red-600">
                                            {{ form.errors.amount }}
                                        </p>
                                        <div class="mt-2 text-sm text-gray-500">
                                            سيتم خصم هذا المبلغ من رصيد الطالب الحالي: {{ formatCurrency(totaldebit) }}
                                        </div>
                                    </div>
                                    
                                    <!-- Description Field -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            <span class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                                </svg>
                                                وصف السند
                                            </span>
                                        </label>
                                        <el-input
                                            v-model="form.description"
                                            type="textarea"
                                            :rows="4"
                                            placeholder="أدخل وصفاً مفصلاً لسبب استبعاد الرسوم..."
                                            :maxlength="500"
                                            :class="{ 'is-error': form.errors.description }"
                                        />
                                        <div class="flex justify-between mt-2">
                                            <p v-if="form.errors.description" class="text-sm text-red-600">
                                                {{ form.errors.description }}
                                            </p>
                                            <div class="text-xs text-gray-400">
                                                {{ form.description?.length || 0 }}/500
                                            </div>
                                        </div>
                                        
                                        <!-- Common Descriptions -->
                                        <div class="mt-3">
                                            <p class="text-sm text-gray-600 mb-2">أوصاف شائعة:</p>
                                            <div class="flex flex-wrap gap-2">
                                                <el-button
                                                    v-for="desc in commonDescriptions"
                                                    :key="desc"
                                                    type="info"
                                                    size="small"
                                                    @click="form.description = desc"
                                                >
                                                    {{ desc }}
                                                </el-button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Summary Card -->
                                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-lg p-4 border border-gray-200">
                                        <h4 class="text-sm font-semibold text-gray-900 mb-3">ملخص العملية</h4>
                                        <div class="space-y-2">
                                            <div class="flex justify-between items-center">
                                                <span class="text-sm text-gray-600">الرصيد الحالي</span>
                                                <span class="font-medium" :class="totaldebit >= 0 ? 'text-emerald-600' : 'text-red-600'">
                                                    {{ formatCurrency(totaldebit) }}
                                                </span>
                                            </div>
                                            <div class="flex justify-between items-center">
                                                <span class="text-sm text-gray-600">مبلغ الاستبعاد</span>
                                                <span class="font-medium text-red-600">-{{ formatCurrency(form.amount) }}</span>
                                            </div>
                                            <div class="border-t border-gray-200 pt-2 mt-2">
                                                <div class="flex justify-between items-center">
                                                    <span class="text-sm font-semibold text-gray-900">الرصيد الجديد</span>
                                                    <span class="font-bold text-lg" :class="newBalance >= 0 ? 'text-emerald-600' : 'text-red-600'">
                                                        {{ formatCurrency(newBalance) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Form Actions -->
                                <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end gap-3">
                                    <Link
                                        :href="route('processing_fees.index')"
                                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                    >
                                        إلغاء
                                    </Link>
                                    
                                    <el-button
                                        type="success"
                                        native-type="submit"
                                        :loading="form.processing"
                                        :disabled="!form.amount || form.amount <= 0"
                                        class="px-4 py-2"
                                    >
                                        <template #loading>
                                            <span class="flex items-center gap-2">
                                                <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                </svg>
                                                جاري الحفظ...
                                            </span>
                                        </template>
                                        <span v-if="!form.processing">إنشاء السند</span>
                                    </el-button>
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
import { ref, computed } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'

const props = defineProps({
    processingfees: {
        type: Object,
        default: () => ({})
    }
})

// استخراج البيانات من الـ props
const student = computed(() => props.processingfees?.student || {})
const totaldebit = computed(() => props.processingfees?.totaldebit || 0)

// نموذج البيانات
const form = useForm({
  
    student_id: props.processingfees?.student.id  || '',
    stage_id: props.processingfees?.student.stage_id || '',
    grade_id: props.processingfees?.student.grade_id || '',
    amount: '',
    description: ''
})

// الأوصاف الشائعة
const commonDescriptions = [
    'استبعاد رسوم التسجيل المتأخر',
    'خصم خاص لنشاط طلابي',
    'تخفيض على رسوم الرحلات',
    'إعفاء من رسوم الكتب',
    'مكافأة تفوق دراسي',
    'خصم لمشاركة في مسابقة',
    'إعفاء من رسوم الأنشطة'
]

// الحسابات
const newBalance = computed(() => {
    const current = parseFloat(totaldebit.value) || 0
    const deduction = parseFloat(form.amount) || 0
    return current - deduction
})

// Methods
const formatCurrency = (amount) => {
    const num = parseFloat(amount) || 0
    return new Intl.NumberFormat('ar-SA', {
        style: 'currency',
        currency: 'SAR',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(num)
}

const getInitials = (name) => {
    if (!name) return '??'
    return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2)
}

const submitForm = () => {
    form.post(route('processing_fees.store'), {
        preserveScroll: true,
        onSuccess: () => {
            // سيتم عرض رسالة النجاح من خلال Inertia
        },
        onError: () => {
            // سيتم عرض الأخطاء تلقائياً
        }
    })
}
</script>

<style scoped>
/* تخصيصات Element Plus */
:deep(.el-input.is-error .el-input__wrapper) {
    box-shadow: 0 0 0 1px #f87171 inset;
}

:deep(.el-textarea.is-error .el-textarea__inner) {
    box-shadow: 0 0 0 1px #f87171 inset;
}

/* تحسين مظهر زر الإلغاء */
a.bg-white {
    transition: all 0.2s ease;
}

a.bg-white:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}
</style>