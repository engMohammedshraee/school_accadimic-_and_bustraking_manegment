<!-- resources/js/Pages/ProcessingFees/Index.vue -->
<template>
    <DashboardLayouts>
        <Banner></Banner>
        <div dir="rtl" class="py-6 px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">سندات استبعاد الرسوم</h1>
                        <p class="text-gray-600 mt-2">إدارة جميع سندات استبعاد الرسوم للمدرسة</p>
                    </div>

                    <div class="flex gap-3">
                        <div class="bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
                            <p class="text-sm text-gray-500">إجمالي السندات</p>
                            <p class="text-xl font-bold text-emerald-600">{{ processingfees.length }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <!-- Table Header -->
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">قائمة السندات</h3>
                        <div class="flex items-center gap-2">
                            <el-input v-model="searchQuery" placeholder="ابحث..." :prefix-icon="Search" class="w-64"
                                clearable />
                        </div>
                    </div>
                </div>

                <!-- Table Content -->
                <div class="overflow-x-auto">
                    <el-table :data="filteredProcessingFees" :default-sort="{ prop: 'date', order: 'descending' }"
                        stripe class="w-full">
                        <el-table-column prop="id" label="رقم السند" width="100" sortable>
                            <template #default="{ row }">
                                <span class="font-mono bg-gray-100 text-gray-800 px-2 py-1 rounded text-sm">
                                    #{{ row.id }}
                                </span>
                            </template>
                        </el-table-column>

                        <el-table-column prop="student.user.name" label="الطالب" sortable>
                            <template #default="{ row }">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center">
                                        <span class="text-white text-xs font-bold">
                                            {{ getInitials(row.student.user.name) }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ row.student.user.name }}</p>
                                        <p class="text-xs text-gray-500">رقم: {{ row.student.id }}</p>
                                    </div>
                                </div>
                            </template>
                        </el-table-column>

                        <el-table-column prop="amount" label="المبلغ" width="120" sortable>
                            <template #default="{ row }">
                                <div class="flex items-center gap-1">
                                    <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2h6a2 2 0 002-2V6a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="font-bold text-red-600">{{ formatCurrency(row.amount) }}</span>
                                </div>
                            </template>
                        </el-table-column>

                        <el-table-column prop="date" label="التاريخ" width="120" sortable>
                            <template #default="{ row }">
                                <span class="text-gray-600">{{ formatDate(row.date) }}</span>
                            </template>
                        </el-table-column>

                        <el-table-column prop="description" label="الوصف">
                            <template #default="{ row }">
                                <p class="text-sm text-gray-700 truncate max-w-xs">{{ row.description || 'لا يوجد وصف'
                                    }}</p>
                            </template>
                        </el-table-column>

                        <el-table-column label="الإجراءات" width="150" fixed="right">
                            <template #default="{ row }">
                                <div class="flex items-center gap-2">
                                    <!-- يمكنك إضافة أيقونات للإجراءات هنا -->
                                    <el-tooltip content="عرض التفاصيل" placement="top">
                                        <el-button type="primary" size="small" :icon="View" circle
                                            @click="viewDetails(row.id)" />
                                    </el-tooltip>
                                    <el-tooltip content=" تعديل" placement="top">
                                         <a :href="route('processing_fees.edit',row.id)">
                                        

                                    </a>
                                    </el-tooltip>
                                   


                                    <el-tooltip content="طباعة السند" placement="top">
                                        <el-button type="info" size="small" :icon="Printer" circle
                                            @click="printReceipt(row.id)" />
                                    </el-tooltip>
                                </div>
                            </template>
                        </el-table-column>
                    </el-table>
                </div>

                <!-- Empty State -->
                <div v-if="filteredProcessingFees.length === 0" class="text-center py-12">
                    <div class="flex flex-col items-center justify-center">
                        <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="text-gray-500 text-lg mb-2">لا توجد سندات استبعاد رسوم</p>
                        <p class="text-gray-400">لم يتم إنشاء أي سندات حتى الآن</p>
                    </div>
                </div>

                <!-- Table Footer -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <p class="text-sm text-gray-600">
                                عرض {{ filteredProcessingFees.length }} من {{ processingfees.length }} سند
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <el-button type="success" :icon="Plus" @click="createNew">
                                إنشاء سند جديد
                            </el-button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import { Search, Plus, View, Printer } from '@element-plus/icons-vue'
import Banner from '@/Components/Banner.vue'

const props = defineProps({
    processingfees: {
        type: Array,
        default: () => []
    }
})

// State
const searchQuery = ref('')

// Computed
const filteredProcessingFees = computed(() => {
    if (!searchQuery.value) return props.processingfees

    const query = searchQuery.value.toLowerCase()
    return props.processingfees.filter(fee =>
        fee.student?.user?.name?.toLowerCase().includes(query) ||
        fee.description?.toLowerCase().includes(query) ||
        fee.id.toString().includes(query) ||
        fee.student?.id?.toString().includes(query)
    )
})

// Methods
const formatCurrency = (amount) => {
    if (!amount && amount !== 0) return '0.00 ر.س'
    return new Intl.NumberFormat('ar-SA', {
        style: 'currency',
        currency: 'SAR',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(amount)
}

const formatDate = (dateString) => {
    if (!dateString) return '--'
    const date = new Date(dateString)
    return date.toLocaleDateString('ar-SA')
}

const getInitials = (name) => {
    if (!name) return '??'
    return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2)
}

const createNew = () => {
    // سيتم التوجيه من خلال زر في القائمة الجانبية أو صفحة الطلاب
    router.visit(route('students.index'))
}

const viewDetails = (id) => {
    // يمكنك إضافة modal أو صفحة تفاصيل
    // console.log('View details for:', id)
    router.get('processing_fees.edit', 1)
}

const printReceipt = (id) => {
    window.open(`/processing-fees/${id}/print`, '_blank')
}
</script>

<style scoped>
/* تخصيصات إضافية */
:deep(.el-table) {
    --el-table-border-color: #e5e7eb;
    --el-table-header-bg-color: #f9fafb;
}

:deep(.el-table th) {
    background-color: #f9fafb;
    font-weight: 600;
    color: #374151;
}

:deep(.el-table .cell) {
    padding: 12px 0;
}
</style>