<template>
    <DashboardLayouts>
        <Banner></Banner>
        <div dir="rtl" class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50/30 p-4 md:p-6">
            <div class="max-w-4xl mx-auto">
                
                <!-- Page Header -->
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <a 
                                    :href="route('students.show', student.id)"
                                    class="inline-flex items-center gap-2 text-gray-600 hover:text-blue-600 transition-colors"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                    </svg>
                                    <span>رجوع للطالب</span>
                                </a>
                                <span class="text-gray-400">/</span>
                                <span class="text-gray-600">سند قبض جديد</span>
                            </div>
                            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">إنشاء سند قبض</h1>
                            <p class="text-gray-600 mt-2 text-sm md:text-base">تسجيل سند قبض مالي للطالب {{ student.user?.name }}</p>
                        </div>
                        
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-emerald-100 text-emerald-800">
                                <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2h6a2 2 0 002-2V6a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                </svg>
                                سند قبض
                            </span>
                        </div>
                    </div>

                    <!-- Student Info Card -->
                    <div class="bg-white rounded-xl shadow-md p-6 mb-6 border border-gray-200">
                        <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                            <div class="flex-shrink-0">
                                <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                                    <span class="text-white font-bold text-xl">
                                        {{ getInitials(student.user?.name) }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900">{{ student.user?.name }}</h3>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
                                    <div>
                                        <p class="text-sm text-gray-500">رقم الطالب</p>
                                        <p class="font-medium text-gray-900">{{ student.id }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">الصف</p>
                                        <p class="font-medium text-gray-900">{{ student.grade?.name }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">المرحلة</p>
                                        <p class="font-medium text-gray-900">{{ student.stage?.name }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">الحالة المالية</p>
                                        <p class="font-medium text-emerald-600">{{ student.balance || 0 }} ر.س</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-xl p-4 border border-emerald-200">
                                <div class="text-center">
                                    <p class="text-sm text-emerald-800 mb-1">الرصيد الحالي</p>
                                    <!-- <p class="text-2xl font-bold text-emerald-700">{{ calculateStudentBalance() }} ر.س</p> -->
                                    <p class="text-2xl font-bold text-emerald-700">10000</p>
                                   
                                    <p class="text-xs text-emerald-600 mt-1">إجمالي الديون</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Receipt Form -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                    <!-- Form Header -->
                    <div class="px-6 py-4 bg-gradient-to-r from-emerald-500 to-emerald-600">
                        <h2 class="text-lg md:text-xl font-bold text-white">بيانات سند القبض</h2>
                        <p class="text-emerald-100 text-sm mt-1">أدخل بيانات سند القبض للطالب</p>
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
                            <!-- Date -->
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-2">
                                    تاريخ السند
                                    <span class="text-red-500 mr-1">*</span>
                                </label>
                                <input
                                    type="date"
                                    v-model="form.date"
                                    :class="['w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500', form.errors?.date ? 'border-red-500' : 'border-gray-300']"
                                    required
                                />
                                <p v-if="form.errors?.date" class="mt-1 text-sm text-red-600">
                                    {{ form.errors.date }}
                                </p>
                            </div>

                            <!-- Amount (Debit) -->
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-2">
                                    مبلغ السند
                                    <span class="text-red-500 mr-1">*</span>
                                </label>
                                <div class="relative">
                                    <input
                                        type="number"
                                        v-model="form.debit"
                                        step="0.01"
                                        min="0.01"
                                        max="999999.99"
                                        placeholder="0.00"
                                        :class="['w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 pr-12', form.errors?.debit ? 'border-red-500' : 'border-gray-300']"
                                        required
                                        @input="validateAmount"
                                    />
                                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                                        ر.س
                                    </span>
                                </div>
                                <p v-if="form.errors?.debit" class="mt-1 text-sm text-red-600">
                                    {{ form.errors.debit }}
                                </p>
                                
                                <!-- Amount Validation Messages -->
                                <div class="mt-2 space-y-1">
                                    <p v-if="amountTooHigh" class="text-sm text-amber-600 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        المبلغ أكبر من الرصيد الحالي
                                    </p>
                                    <div v-if="form.debit > 0" class="text-sm text-gray-600">
                                        <p>الرصيد بعد السداد: <span :class="['font-bold', remainingBalance >= 0 ? 'text-emerald-600' : 'text-red-600']">
                                            {{ formatCurrency(remainingBalance) }}
                                        </span></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Methods -->
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-3">
                                    طريقة الدفع
                                </label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    <button
                                        type="button"
                                        @click="selectPaymentMethod('cash')"
                                        :class="['p-4 border rounded-lg text-center transition-all duration-200', paymentMethod === 'cash' ? 'bg-emerald-50 border-emerald-500 text-emerald-700 ring-2 ring-emerald-500 ring-opacity-50' : 'border-gray-300 hover:border-emerald-300 hover:bg-emerald-50']"
                                    >
                                        <div class="flex flex-col items-center">
                                            <svg class="w-6 h-6 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                            <span class="text-sm font-medium">نقداً</span>
                                        </div>
                                    </button>
                                    
                                    <button
                                        type="button"
                                        @click="selectPaymentMethod('bank')"
                                        :class="['p-4 border rounded-lg text-center transition-all duration-200', paymentMethod === 'bank' ? 'bg-emerald-50 border-emerald-500 text-emerald-700 ring-2 ring-emerald-500 ring-opacity-50' : 'border-gray-300 hover:border-emerald-300 hover:bg-emerald-50']"
                                    >
                                        <div class="flex flex-col items-center">
                                            <svg class="w-6 h-6 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                            </svg>
                                            <span class="text-sm font-medium">تحويل بنكي</span>
                                        </div>
                                    </button>
                                    
                                    <button
                                        type="button"
                                        @click="selectPaymentMethod('check')"
                                        :class="['p-4 border rounded-lg text-center transition-all duration-200', paymentMethod === 'check' ? 'bg-emerald-50 border-emerald-500 text-emerald-700 ring-2 ring-emerald-500 ring-opacity-50' : 'border-gray-300 hover:border-emerald-300 hover:bg-emerald-50']"
                                    >
                                        <div class="flex flex-col items-center">
                                            <svg class="w-6 h-6 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span class="text-sm font-medium">شيك</span>
                                        </div>
                                    </button>
                                    
                                    <button
                                        type="button"
                                        @click="selectPaymentMethod('other')"
                                        :class="['p-4 border rounded-lg text-center transition-all duration-200', paymentMethod === 'other' ? 'bg-emerald-50 border-emerald-500 text-emerald-700 ring-2 ring-emerald-500 ring-opacity-50' : 'border-gray-300 hover:border-emerald-300 hover:bg-emerald-50']"
                                    >
                                        <div class="flex flex-col items-center">
                                            <svg class="w-6 h-6 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                            </svg>
                                            <span class="text-sm font-medium">أخرى</span>
                                        </div>
                                    </button>
                                </div>
                                
                                <!-- Additional Payment Details -->
                                <div v-if="paymentMethod !== 'cash'" class="mt-4">
                                    <input
                                        v-model="paymentDetails"
                                        type="text"
                                        :placeholder="getPaymentPlaceholder()"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                                    />
                                </div>
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-2">
                                    وصف السند
                                    <span class="text-red-500 mr-1">*</span>
                                </label>
                                <textarea
                                    v-model="form.description"
                                    rows="3"
                                    placeholder="أدخل وصفاً تفصيلياً للسند (مثال: سداد رسوم الفصل الدراسي الأول، دفعة شهرية، إلخ)..."
                                    :class="['w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500', form.errors?.description ? 'border-red-500' : 'border-gray-300']"
                                    required
                                ></textarea>
                                <div class="flex justify-between mt-1">
                                    <p v-if="form.errors?.description" class="text-sm text-red-600">
                                        {{ form.errors.description }}
                                    </p>
                                    <div class="text-sm text-gray-500">
                                        {{ form.description?.length || 0 }} / 500 حرف
                                    </div>
                                </div>
                                
                                <!-- Quick Descriptions -->
                                <div class="mt-3">
                                    <p class="text-sm text-gray-600 mb-2">وصف سريع:</p>
                                    <div class="flex flex-wrap gap-2">
                                        <button
                                            type="button"
                                            v-for="desc in quickDescriptions"
                                            :key="desc"
                                            @click="form.description = desc"
                                            class="px-3 py-1.5 text-sm bg-gray-100 text-gray-700 hover:bg-gray-200 rounded-lg transition-colors"
                                        >
                                            {{ desc }}
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Receipt Preview -->
                            <div class="mt-8 p-4 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl border border-gray-300">
                                <h3 class="text-lg font-bold text-gray-900 mb-4">معاينة السند</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-500">رقم السند:</p>
                                        <p class="font-medium text-gray-900">سيتم إنشاؤه تلقائياً</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">التاريخ:</p>
                                        <p class="font-medium text-gray-900">{{ formatDate(form.date) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">الطالب:</p>
                                        <p class="font-medium text-gray-900">{{ student.user?.name }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">المبلغ:</p>
                                        <p class="text-xl font-bold text-emerald-600">{{ formatCurrency(form.debit) }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden Fields -->
                            <input type="hidden" v-model="form.student_id" />

                            <!-- Form Actions -->
                            <div class="mt-8 pt-6 border-t border-gray-200">
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div class="space-y-2">
                                        <div class="text-lg font-bold text-gray-900">
                                            إجمالي المبلغ: <span class="text-emerald-600">{{ formatCurrency(form.debit) }}</span>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            الرصيد المتبقي: {{ formatCurrency(remainingBalance) }}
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
                                            type="submit"
                                            class="px-8 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-lg hover:from-emerald-600 hover:to-teal-700 transition-all duration-300 shadow-md hover:shadow-lg disabled:opacity-70 disabled:cursor-not-allowed"
                                        >
                                            <span v-if="form.processing" class="flex items-center gap-2">
                                                <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                </svg>
                                                جاري الإنشاء...
                                            </span>
                                            <span v-else class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                إنشاء سند القبض
                                            </span>
                                        </button>
                                    </div>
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
import { ref, computed, onMounted } from 'vue'
import { useForm } from '@inertiajs/vue3'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import Banner from '@/Components/Banner.vue'

const props = defineProps({
    student: Object,
})

// Form
const form = useForm({
    student_id: props.student.id,
    date: new Date().toISOString().split('T')[0],
    debit: '',
    credit: '', // سيتم تركها فارغة لسند القبض
    description: '',
})

// State
const paymentMethod = ref('cash')
const paymentDetails = ref('')
// const studentBalance = ref(0) // سيتم حسابها من البيانات

// Computed
// const amountTooHigh = computed(() => {
//     return parseFloat(form.debit) > studentBalance.value
// })

// const remainingBalance = computed(() => {
//     const debit = parseFloat(form.debit) || 0
//     return studentBalance.value - debit
// })

const isFormValid = computed(() => {
    return form.debit && form.debit > 0 && !amountTooHigh.value && form.description
})

// Quick descriptions
const quickDescriptions = [
    'سداد رسوم الفصل الدراسي',
    'دفعة شهرية',
    'سداد باقي الرسوم',
    'مقابل خدمات تعليمية',
    'سداد بونص الطالب'
]

// Methods
const formatCurrency = (amount) => {
    if (!amount && amount !== 0) return '0.00 ر.س'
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

const getInitials = (name) => {
    if (!name) return '?'
    return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2)
}

// const calculateStudentBalance = () => {
//     // هنا يمكنك حساب رصيد الطالب الحقيقي من قاعدة البيانات
//     // هذا مثال، قم بتعديله حسب نظامك
//     return 5000 // مثال: 5000 ر.س رصيد للطالب
// }

const selectPaymentMethod = (method) => {
    paymentMethod.value = method
    paymentDetails.value = ''
}

const getPaymentPlaceholder = () => {
    const placeholders = {
        'bank': 'رقم الحساب / اسم البنك',
        'check': 'رقم الشيك / اسم البنك',
        'other': 'أدخل تفاصيل طريقة الدفع'
    }
    return placeholders[paymentMethod.value] || ''
}

// const validateAmount = () => {
//     // تحقق من أن المبلغ ليس أكبر من الرصيد
//     if (parseFloat(form.debit) > studentBalance.value) {
//         form.setError('debit', 'المبلغ أكبر من رصيد الطالب الحالي')
//     } else {
//         form.clearErrors('debit')
//     }
// }

const submitForm = () => {
    // إضافة طريقة الدفع للوصف
    const fullDescription = `${form.description} (دفع ${paymentMethod.value}${paymentDetails.value ? ': ' + paymentDetails.value : ''})`
    
    form.transform((data) => ({
        ...data,
        description: fullDescription,
        credit: 0 // تأكيد أن credit = 0 لسند القبض
    })).post(route('receipt_fees.store'), {
        preserveScroll: true,
      
    })
}

const resetForm = () => {
    form.reset()
    form.date = new Date().toISOString().split('T')[0]
    form.student_id = props.student.id
    paymentMethod.value = 'cash'
    paymentDetails.value = ''
}

// Lifecycle
// onMounted(() => {
//     console.log('Student data:', props.student)
//     // حساب رصيد الطالب عند تحميل الصفحة
//     studentBalance.value = calculateStudentBalance()
// })
</script>

<style scoped>
/* Custom styles */
input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(0.5);
}

button[type="button"]:focus {
    outline: none;
    ring: 2px;
    ring-color: #10b981;
}
</style>