<template>
    <DashboardLayouts>
        <div dir="rtl" class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50/30 p-4 md:p-6">
            <div class="max-w-4xl mx-auto">
                
                <!-- Page Header -->
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <Link 
                                    :href="route('Fees_Invoices.index')"
                                    class="inline-flex items-center gap-2 text-gray-600 hover:text-blue-600 transition-colors"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                    </svg>
                                    <span>رجوع للقائمة</span>
                                </Link>
                                <span class="text-gray-400">/</span>
                                <span class="text-gray-600">تعديل الفاتورة</span>
                            </div>
                            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">تعديل فاتورة الرسوم</h1>
                            <p class="text-gray-600 mt-2 text-sm md:text-base">تعديل بيانات فاتورة الطالب {{ fee_invoice?.student?.user?.name }}</p>
                        </div>
                        
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                رقم الفاتورة: #{{ fee_invoice?.id }}
                            </span>
                        </div>
                    </div>

                    <!-- fee_invoice Info Card -->
                    <div class="bg-white rounded-xl shadow-md p-6 mb-6 border border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Student Info -->
                            <div class="md:col-span-2">
                                <h3 class="text-lg font-bold text-gray-900 mb-4">معلومات الطالب</h3>
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                                            <span class="text-white font-bold text-lg">
                                                {{ getInitials(fee_invoice?.student?.user?.name) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="text-xl font-bold text-gray-900">{{ fee_invoice?.student?.user?.name }}</h4>
                                        <div class="grid grid-cols-2 gap-4 mt-3">
                                            <div>
                                                <p class="text-sm text-gray-500">رقم الطالب</p>
                                                <p class="font-medium text-gray-900">{{ fee_invoice?.student?.id }}</p>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-500">الصف</p>
                                                <p class="font-medium text-gray-900">{{ fee_invoice?.grade?.name }}</p>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-500">المرحلة</p>
                                                <p class="font-medium text-gray-900">{{ fee_invoice?.stage?.name }}</p>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-500">تاريخ الإنشاء</p>
                                                <p class="font-medium text-gray-900">{{ formatDate(fee_invoice?.created_at) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- fee_invoice Summary -->
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-5 border border-gray-200">
                                <h3 class="text-lg font-bold text-gray-900 mb-4">ملخص الفاتورة</h3>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">نوع الرسوم:</span>
                                        <span class="font-bold text-gray-900">{{ fee_invoice?.description }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">المبلغ الحالي:</span>
                                        <span class="text-2xl font-bold text-emerald-600">{{ formatCurrency(fee_invoice?.amount) }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">الحالة:</span>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                            <svg class="w-3 h-3 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                            نشطة
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Form -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                    <!-- Form Header -->
                    <div class="px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-700">
                        <h2 class="text-lg md:text-xl font-bold text-white">تعديل بيانات الفاتورة</h2>
                        <p class="text-blue-100 text-sm mt-1">تعديل معلومات فاتورة الرسوم</p>
                    </div>

                    <!-- Form -->
                    <form @submit.prevent="submitForm" class="p-6">
                        <!-- Display Errors -->
                        <div v-if="form.errors" class="mb-6">
                            <div v-for="(error, field) in form.errors" :key="field" 
                                 class="mb-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                                <div class="flex items-center gap-2 text-red-700">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>{{ error }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Form Fields -->
                        <div class="space-y-6">
                            <!-- fee_invoice Date -->
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-2">
                                    تاريخ الفاتورة
                                    <span class="text-red-500 mr-1">*</span>
                                </label>
                               <div class="w-1/5">
                                    <el-date-picker v-model="form.invoice_date" type="date" placeholder="اختر التاريخ"
                                        format="YYYY-MM-DD" value-format="YYYY-MM-DD" class="w-full" :clearable="false"
                                        size="large" required />
                                </div>
                                <p v-if="form.errors?.invoice_date" class="mt-1 text-sm text-red-600">
                                    {{ form.errors.invoice_date }}
                                </p>
                            </div>

                            <!-- Fee Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-2">
                                    نوع الرسوم
                                    <span class="text-red-500 mr-1">*</span>
                                </label>
                                <div class="relative">
                                 
                                    <select 
                                    v-model="form.fee_id"
                                    name="" id=""
                                     :class="['w-full px-4 py-3 border rounded-lg appearance-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500', form.errors?.fee_id ? 'border-red-500' : 'border-gray-300']"
                                        required>
                                        <option  :value="form.fee_id">
                                            {{ form.description }}
                                        </option>
                                        <option v-for="fee in props.fees" :key="fee.id" :value="fee.id">
                                            {{ fee.title }}
                                        </option>
                                    </select>
                                        
                                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                </div>
                                <p v-if="form.errors?.fee_id" class="mt-1 text-sm text-red-600">
                                    {{ form.errors.fee_id }}
                                </p>
                            </div>

                            <!-- Amount -->
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-2">
                                    المبلغ
                                    <span class="text-red-500 mr-1">*</span>
                                </label>
                                <div class="relative">
                                    <input
                                        type="number"
                                        v-model="form.amount"
                                        step="0.01"
                                        min="0"
                                        placeholder="0.00"
                                        :class="['w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-12', form.errors?.amount ? 'border-red-500' : 'border-gray-300']"
                                        required
                                    />
                                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                                        ر.س
                                    </span>
                                </div>
                                <p v-if="form.errors?.amount" class="mt-1 text-sm text-red-600">
                                    {{ form.errors.amount }}
                                </p>
                                <div class="mt-2 text-sm text-gray-500">
                                    <p>المبلغ الأصلي: <span class="font-medium">{{ formatCurrency(originalAmount) }}</span></p>
                                    <p>الفرق: <span :class="['font-bold', amountDifference >= 0 ? 'text-emerald-600' : 'text-red-600']">
                                        {{ amountDifference >= 0 ? '+' : '' }}{{ formatCurrency(amountDifference) }}
                                    </span></p>
                                </div>
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-2">
                                    البيان
                                </label>
                                <textarea
                                    v-model="form.description"
                                    rows="3"
                                    placeholder="أدخل وصفاً تفصيلياً للرسوم..."
                                    :class="['w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500', form.errors?.description ? 'border-red-500' : 'border-gray-300']"
                                ></textarea>
                                <p v-if="form.errors?.description" class="mt-1 text-sm text-red-600">
                                    {{ form.errors.description }}
                                </p>
                                <div class="mt-1 text-sm text-gray-500">
                                    {{ form.description?.length || 0 }} / 500 حرف
                                </div>
                            </div>

                            <!-- Hidden Fields -->
                          
                            <!-- Form Actions -->
                            <div class="mt-8 pt-6 border-t border-gray-200">
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div class="space-y-2">
                                        <div class="text-lg font-bold text-gray-900">
                                            المبلغ الجديد: <span class="text-blue-600">{{ formatCurrency(form.amount) }}</span>
                                        </div>
                                        <div v-if="amountDifference !== 0" class="text-sm" :class="amountDifference > 0 ? 'text-emerald-600' : 'text-red-600'">
                                            <span v-if="amountDifference > 0">زيادة بمقدار {{ formatCurrency(amountDifference) }}</span>
                                            <span v-else>تخفيض بمقدار {{ formatCurrency(Math.abs(amountDifference)) }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="flex gap-3">
                                        <button
                                            type="button"
                                            @click="resetForm"
                                            class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200"
                                        >
                                            إعادة تعيين
                                        </button>
                                        <button
                                            type="button"
                                            @click="confirmDelete"
                                            class="px-6 py-3 bg-red-50 text-red-700 border border-red-200 rounded-lg hover:bg-red-100 transition-colors duration-200"
                                        >
                                            حذف الفاتورة
                                        </button>
                                        <button
                                            type="submit"
                                            :disabled="form.processing"
                                            class="px-8 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-lg hover:from-emerald-600 hover:to-teal-700 transition-all duration-300 shadow-md hover:shadow-lg disabled:opacity-70 disabled:cursor-not-allowed"
                                        >
                                            <span v-if="form.processing" class="flex items-center gap-2">
                                                <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                </svg>
                                                جاري التحديث...
                                            </span>
                                            <span v-else class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                حفظ التعديلات
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Change Log -->
                <div v-if="fee_invoice?.logs && fee_invoice.logs.length > 0" class="mt-6">
                    <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">سجل التعديلات</h3>
                        <div class="space-y-4">
                            <div v-for="log in fee_invoice.logs" :key="log.id" class="flex items-start gap-4 p-3 bg-gray-50 rounded-lg">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 bg-gradient-to-br from-gray-400 to-gray-600 rounded-full flex items-center justify-center">
                                        <span class="text-white text-sm">تعديل</span>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <p class="font-medium text-gray-900">{{ log.user?.name || 'نظام' }}</p>
                                        <span class="text-sm text-gray-500">{{ formatDateTime(log.created_at) }}</span>
                                    </div>
                                    <p class="text-gray-600 text-sm mt-1">{{ log.details }}</p>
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
import { Link, useForm } from '@inertiajs/vue3'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'

const props = defineProps({
    fee_invoice: Object,
    fees:Object
})

// Initialize form with current fee_invoice data
const form = useForm({
    invoice_date: new Date().toISOString().split('T')[0],
    fee_id: props.fee_invoice?.fee_id || '',
    amount: props.fee_invoice?.amount || 0,
    description: props.fee_invoice?.description || '',
   
})

// Store original amount for comparison
const originalAmount = ref(props.fee_invoice?.amount || 0)

// Computed properties
const amountDifference = computed(() => {
    const newAmount = parseFloat(form.amount) || 0
    return newAmount - originalAmount.value
})

// Formatting functions
const formatCurrency = (amount) => {
    if (!amount) return '0.00 ر.س'
    return new Intl.NumberFormat('ar-SA', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(amount) + ' ر.س'
}

const formatDate = (dateString) => {
    if (!dateString) return ''
    const date = new Date(dateString)
    return date.toLocaleDateString('ar-SA', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    })
}

const formatDateTime = (dateString) => {
    if (!dateString) return ''
    const date = new Date(dateString)
    return date.toLocaleDateString('ar-SA', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    })
}

const getInitials = (name) => {
    if (!name) return '?'
    return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2)
}

// Form methods
const submitForm = () => {
    form.put(route('Fees_Invoices.update', props.fee_invoice?.id), {
        preserveScroll: true,
      
    })
}

const resetForm = () => {
    form.reset()
    form.fee_invoice_date = props.fee_invoice?.fee_invoice_date || ''
    form.fee_id = props.fee_invoice?.fee_id || ''
    form.amount = props.fee_invoice?.amount || 0
    form.description = props.fee_invoice?.description || ''
}

const confirmDelete = () => {
    if (confirm('هل أنت متأكد من حذف هذه الفاتورة؟ هذا الإجراء لا يمكن التراجع عنه.')) {
        deletefee_invoice()
    }
}

const deletefee_invoice = () => {
    if (confirm('تأكيد الحذف: هل أنت متأكد من حذف الفاتورة؟')) {
        form.delete(route('Fees_Invoices.destroy', props.fee_invoice?.id), {
            preserveScroll: true,
            onSuccess: () => {
                // Redirect to index page
                window.location.href = route('Fees_Invoices.index')
            }
        })
    }
}

// Lifecycle
onMounted(() => {
    console.log('fee_invoice data:', props.fee_invoice)
    console.log('Available fee_invoice.fees:', props.fee_invoice.fees)
})
</script>

<style scoped>
/* Custom styles */
input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(0.5);
}
</style>