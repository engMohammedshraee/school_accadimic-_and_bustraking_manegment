<template>
    <DashboardLayouts >
        <Banner></Banner>
       
        <div dir="rtl" class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50/30 p-4 md:p-6">
            <div class="max-w-7xl mx-auto">

                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">إنشاء فاتورة رسوم</h1>
                            <p class="text-gray-600 mt-2 text-sm md:text-base">لطالب: {{ student.user.name }}</p>
                        </div>
                        <Link :href="route('student.grade', student.grade_id)"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-500 border border-gray-200 rounded-lg text-white hover:bg-blue-500 hover:border-gray-300 transition-all duration-200 shadow-sm">
                            <span>العودة← </span>
                        </Link>
                    </div>

                    <!-- Student Info Card -->
                    <div class="bg-white rounded-xl shadow-md p-4 md:p-6 mb-6 border border-gray-100">
                        <div class="flex flex-col md:flex-row items-start md:items-center gap-4">
                            <div
                                class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                                <User class="w-6 h-6 text-white" />
                            </div>
                            <div class="flex-1">
                                <h3 class="text-lg md:text-xl font-bold text-gray-900">{{ student.user.name }}</h3>
                                <div class="flex flex-wrap gap-3 mt-2">
                                    <div class="flex items-center gap-2">
                                        <User class="w-4 h-4 text-blue-500" />
                                        <span class="text-gray-600 text-sm">رقم: {{ student.id }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <School class="w-4 h-4 text-emerald-500" />
                                        <span class="text-gray-600 text-sm">الصف: {{ student.grade?.name }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <OfficeBuilding class="w-4 h-4 text-purple-500" />
                                        <span class="text-gray-600 text-sm">المرحلة: {{ student.stage?.name }}</span>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="text-center md:text-right">
                                <div class="text-sm text-gray-500 mb-1">الحالة المالية</div>
                                <div class="text-xl md:text-2xl font-bold text-emerald-600">0</div>
                            </div> -->
                        </div>
                    </div>
                </div>

                <!-- Main Form -->
                <div class="w-full">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                        <!-- Form Header -->
                        <div class="px-5 py-4 bg-gradient-to-r from-blue-600 to-blue-700">
                            <h2 class="text-lg md:text-xl font-bold text-white">تفاصيل الفاتورة</h2>
                            <p class="text-blue-100 text-sm mt-1">أضف رسوم متعددة للطالب في نفس الوقت</p>
                        </div>

                        <!-- Invoice Form -->
                        <form @submit.prevent="submitForm" class="p-5 md:p-6">
                            <!-- Date -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-800 mb-2">
                                    تاريخ الفاتورة
                                    <span class="text-red-500 mr-1">*</span>
                                </label>
                                <div class="w-1/5">
                                    <el-date-picker v-model="form.invoice_date" type="date" placeholder="اختر التاريخ"
                                        format="YYYY-MM-DD" value-format="YYYY-MM-DD" class="w-full" :clearable="false"
                                        size="large" required />
                                </div>
                            </div>

                            <!-- Invoice Items Header -->
                            <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-200">
                                <h3 class="text-base md:text-lg font-semibold text-gray-900">الرسوم المضافة</h3>
                                <button type="button" @click="addFeeItem"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-sm">
                                    <Plus class="w-4 h-4" />
                                    <span class="text-sm">إضافة رسوم جديدة</span>
                                </button>
                            </div>

                            <!-- Fee Items -->
                            <div class="space-y-4">
                                <div v-for="(item, index) in form.fees" :key="index"
                                    class="relative bg-gradient-to-r from-gray-50 to-white border border-gray-200 rounded-xl p-4 hover:border-blue-300 transition-all duration-300">

                                    <!-- Item Header with Delete Button -->
                                    <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
                                        <div class="flex items-center gap-2">
                                            <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                                            <span class="text-sm font-medium text-gray-700">رسوم {{ index + 1 }}</span>
                                        </div>
                                        <button v-if="form.fees.length > 1" type="button" @click="removeFeeItem(index)"
                                            class="flex items-center gap-1 px-3 py-1.5 text-sm bg-red-50 text-red-600 hover:bg-red-100 rounded-lg transition-colors duration-200 border border-red-200">
                                            <Trash class="w-4 h-4" />
                                            <span>حذف</span>
                                        </button>
                                    </div>

                                    <!-- Fee Form Fields -->
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <!-- Fee Type -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-800 mb-2">
                                                نوع الرسوم
                                                <span class="text-red-500 mr-1">*</span>
                                            </label>
                                            <select v-model="item.fee_id" @change="updateAmount(index)"
                                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-800"
                                                required>
                                                <option value="">اختر نوع الرسوم</option>
                                                <option v-for="fee in fees" :key="fee.id" :value="fee.id"
                                                    class="text-gray-800">
                                                    {{ fee.title }} 
                                                </option>
                                            </select>
                                        </div>

                                        <!-- Amount -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-800 mb-2">
                                                المبلغ
                                                <span class="text-red-500 mr-1">*</span>
                                            </label>
                                            <div class="relative">
                                                <input v-model="item.amount" type="number" 
                                                    placeholder="0.00"
                                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-800 pr-12"
                                                    required />
                                                <span
                                                    class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-sm">
                                                    
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Description -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-800 mb-2">
                                                البيان
                                            </label>
                                            <input v-model="item.description" type="text"
                                                placeholder="أدخل وصفاً للرسوم"
                                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-800" />
                                        </div>
                                    </div>

                                    <!-- Selected Fee Info -->
                                    <!-- <div v-if="getSelectedFee(item.fee_id)" class="mt-4 pt-3 border-t border-gray-100">
                                        <div class="flex items-center justify-between text-sm">
                                            <div class="text-gray-600">نوع الرسوم المختار:</div>
                                            <div class="text-blue-600 font-semibold">
                                                {{ getSelectedFee(item.fee_id)?.title }}
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                            </div>

                            <!-- Empty State -->
                            <div v-if="form.fees.length === 0"
                                class="text-center py-8 border-2 border-dashed border-gray-300 rounded-xl bg-gray-50">
                                <DocumentText class="w-12 h-12 text-gray-400 mx-auto mb-3" />
                                <p class="text-gray-500 mb-4">لم تقم بإضافة أي رسوم بعد</p>
                                <button type="button" @click="addFeeItem"
                                    class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                                    إضافة أول رسوم
                                </button>
                            </div>

                            <!-- Summary -->
                            <div class="mt-8 pt-6 border-t border-gray-200">
                                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                                    <div>
                                        <div class="text-lg font-bold text-gray-900">
                                            الإجمالي:
                                            <span class="text-blue-600 text-xl md:text-2xl mr-2">
                                                {{ totalAmount }} ر.س
                                            </span>
                                        </div>
                                        <!-- <div class="text-sm text-gray-500 mt-1">
                                            {{ form.fees.length }} نوع رسوم مضافة
                                        </div> -->
                                    </div>

                                    <div class="flex gap-3">
                                        <button type="button" @click="resetForm"
                                            class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 text-sm md:text-base">
                                            إعادة تعيين
                                        </button>
                                        <button type="submit" :disabled="isSubmitting || form.fees.length === 0"
                                            class="px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-lg hover:from-emerald-600 hover:to-teal-700 transition-all duration-300 shadow-md hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed text-sm md:text-base">
                                            <span v-if="isSubmitting" class="flex items-center gap-2">
                                                <Loading class="w-4 h-4 animate-spin" />
                                                جاري الحفظ...
                                            </span>
                                            <span v-else class="flex items-center gap-2">
                                                <Check class="w-4 h-4" />
                                                حفظ الفاتورة
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import Banner from '@/Components/Banner.vue'


const props = defineProps({
    student: Object,
    fees: Array,
    error: {
        type: String,
        default: ''
    }
})

// Initialize form
const form = useForm({
    invoice_date: new Date().toISOString().split('T')[0],
    student_id: props.student.id,
    grade_id: props.student.grade_id,
    stage_id: props.student.stage_id,
    fees: [
        {
            fee_id: '',
            amount: '',
            description: ''
        }
    ]
})

const isSubmitting = ref(false)

// Computed
const totalAmount = computed(() => {
    return form.fees.reduce((sum, item) => {
        return sum + (parseFloat(item.amount) || 0)
    }, 0).toFixed(2)
})

// Methods
const addFeeItem = () => {
    form.fees.push({
        fee_id: '',
        amount: '',
        description: ''
    })
}

const removeFeeItem = (index) => {
    if (form.fees.length > 1) {
        form.fees.splice(index, 1)
    } else {
        // إذا كان العنصر الأخير، فقط أعد تعيينه
        form.fees[index] = {
            fee_id: '',
            amount: '',
            description: ''
        }
    }
}

const updateAmount = (index) => {
    const feeId = form.fees[index].fee_id
    const fee = props.fees.find(f => f.id === feeId)
    if (fee) {
        form.fees[index].amount = fee.amount
        form.fees[index].description = form.fees[index].description || fee.title
    }
}

const getSelectedFee = (feeId) => {
    return props.fees.find(f => f.id === feeId)
}

const submitForm = () => {
    isSubmitting.value = true

    // فلترة الرسوم الفارغة
    const validFees = form.fees.filter(fee => fee.fee_id && fee.amount)

    if (validFees.length === 0) {
        alert('يرجى إضافة على الأقل رسوم واحدة صالحة')
        isSubmitting.value = false
        return
    }

    const formData = {
        invoice_date: form.invoice_date,
        student_id: form.student_id,
        grade_id: form.grade_id,
        stage_id: form.stage_id,
        fees: validFees
    }

    form.post(route('Fees_Invoices.store'), {
        preserveScroll: true,
        onSuccess: () => {
            // Success handling
        },
        onError: (errors) => {
            console.error('Errors:', errors)
        },
        onFinish: () => {
            isSubmitting.value = false
        }
    })
}

const resetForm = () => {
    form.fees = [{
        fee_id: '',
        amount: '',
        description: ''
    }]
    form.invoice_date = new Date().toISOString().split('T')[0]
}
</script>

<style scoped>
/* تحسينات للخطوط */
* {
    font-family: 'Segoe UI', 'Cairo', sans-serif;
}

/* تحسينات للأجهزة المحمولة */
@media (max-width: 768px) {
    .grid-cols-1 {
        grid-template-columns: 1fr;
    }

    .text-3xl {
        font-size: 1.5rem;
    }

    .text-xl {
        font-size: 1.25rem;
    }
}

/* تحسينات للظلال والتدرجات */
.shadow-lg {
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.border-gray-100 {
    border-color: #f3f4f6;
}

/* تحسينات للأزرار */
button:disabled {
    cursor: not-allowed;
    opacity: 0.6;
}

/* تحسينات للإدخالات */
input:focus,
select:focus {
    outline: none;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
}

/* تحسينات للبطاقات */
.bg-gradient-to-r {
    background-size: 200% 100%;
    background-position: 100% 0;
    transition: background-position 0.3s ease;
}

.bg-gradient-to-r:hover {
    background-position: 0 0;
}

/* تحسينات للرسوم المتحركة */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.fade-in {
    animation: fadeIn 0.3s ease-out;
}

/* تحسينات للتمرير */
::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>