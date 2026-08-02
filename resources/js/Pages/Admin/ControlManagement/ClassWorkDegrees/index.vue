<template>
    <Head title="إدخال المحصلة الفصلية" />

    <DashboardLayouts>
        <Banner>
            <template #title>
                <div class="flex items-center gap-3">
                    <BookOpenIcon class="w-6 h-6" />
                    إدخال المحصلة الفصلية
                </div>
            </template>
        </Banner>

        <div dir="rtl" class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-6 px-4 sm:px-6 lg:px-8">
            <!-- Premium Header Section with Breadcrumbs and Actions -->
            <div class="mb-8">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <!-- Breadcrumb Navigation -->
                    <div class="flex items-center gap-2 text-sm text-gray-500">
                        <span class="font-mono">الرئيسية</span>
                        <ChevronLeftIcon class="w-4 h-4" />
                        <span class="font-mono">النتائج</span>
                        <ChevronLeftIcon class="w-4 h-4" />
                        <span class="text-indigo-600 font-semibold">المحصلة الفصلية</span>
                    </div>

                    <!-- Quick Action Buttons -->
                    <div class="flex items-center gap-3">
                        <!-- Export Dropdown -->
                        <div class="relative" v-click-outside="closeExportDropdown">
                            <button @click="toggleExportDropdown" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-all duration-200 shadow-sm">
                                <DownloadIcon class="w-4 h-4 text-gray-600" />
                                <span class="text-sm font-medium text-gray-700">تصدير</span>
                                <ChevronDownIcon class="w-4 h-4 text-gray-400" />
                            </button>
                            <div v-if="exportDropdownOpen" class="absolute left-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 z-20 overflow-hidden">
                                <button @click="exportData('excel')" class="w-full px-4 py-2.5 text-right text-sm hover:bg-gray-50 flex items-center gap-2">
                                    <DocumentTextIcon class="w-4 h-4 text-green-600" />
                                    تصدير إلى Excel
                                </button>
                                <button @click="exportData('pdf')" class="w-full px-4 py-2.5 text-right text-sm hover:bg-gray-50 flex items-center gap-2">
                                    <DocumentTextIcon class="w-4 h-4 text-red-600" />
                                    تصدير إلى PDF
                                </button>
                            </div>
                        </div>

                        <!-- Print Button -->
                        <button @click="printReport" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-all duration-200 shadow-sm">
                            <PrinterIcon class="w-4 h-4 text-gray-600" />
                            <span class="text-sm font-medium text-gray-700">طباعة</span>
                        </button>

                        <!-- Refresh Button -->
                        <button @click="refreshData" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-all duration-200 shadow-sm">
                            <ArrowPathIcon class="w-4 h-4 text-gray-600" :class="{'animate-spin': refreshing}" />
                            <span class="text-sm font-medium text-gray-700">تحديث</span>
                        </button>
                    </div>
                </div>

                <!-- Page Title with Stats -->
                <div class="mt-6 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl shadow-xl p-6 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-16 translate-x-16"></div>
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full translate-y-12 -translate-x-12"></div>
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="p-2 bg-white/20 rounded-xl backdrop-blur-sm">
                                <ClipboardDocumentListIcon class="w-5 h-5" />
                            </div>
                            <span class="text-indigo-100 text-sm font-mono">{{ currentYear }}</span>
                        </div>
                        <h1 class="text-3xl font-bold mb-2">إدخال المحصلة الفصلية</h1>
                        <p class="text-indigo-100 text-sm max-w-lg">حساب ورفع أعمال الفصل للطلاب بناءً على متوسطات الشهور</p>
                    </div>
                </div>
            </div>

            <!-- Enhanced Filters Card -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl mb-8 border border-white/50 overflow-hidden transition-all duration-300 hover:shadow-2xl print-hide">
                <div class="bg-gray-50/80 px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center justify-between flex-wrap gap-3">
                        <div class="flex items-center gap-2 text-gray-700">
                            <FunnelIcon class="w-4 h-4" />
                            <span class="font-medium">فلتر البيانات المتقدم</span>
                            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">اختر الترم والصف والشعبة والمادة</span>
                        </div>
                        <button v-if="hasActiveFilters" @click="resetFilters" class="text-xs text-indigo-600 hover:text-indigo-800 flex items-center gap-1">
                            <XMarkIcon class="w-3 h-3" />
                            إعادة تعيين
                        </button>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        <!-- Term -->
                        <div>
                            <label class="block mb-1.5 text-sm font-semibold text-gray-700">الترم</label>
                            <div class="relative">
                                <select v-model="form.term" class="w-full rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-all duration-200 appearance-none">
                                    <option value="1">الترم الأول</option>
                                    <option value="2">الترم الثاني</option>
                                </select>
                                <ChevronDownIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" />
                            </div>
                        </div>

                        <!-- Grade -->
                        <div>
                            <label class="block mb-1.5 text-sm font-semibold text-gray-700">الصف</label>
                            <el-select @change="loadSections" v-model="grade_id" placeholder="اختر الصف" class="w-full" popper-class="modern-select-dropdown">
                                <el-option v-for="clas in clases" :key="clas.id" :label="clas.name" :value="clas.id" />
                            </el-select>
                        </div>

                        <!-- Section with Search -->
                        <div>
                            <label class="block mb-1.5 text-sm font-semibold text-gray-700">الشعبة</label>
                            <el-select @change="loadSubjects" v-model="section_id" filterable placeholder="اختر الشعبة" class="w-full" popper-class="modern-select-dropdown">
                                <el-option v-for="section in sections" :key="section.id" :label="section.name" :value="section.id" />
                                <template #empty>
                                    <div class="p-4 text-center text-gray-400">لا توجد شعب متاحة</div>
                                </template>
                            </el-select>
                        </div>

                        <!-- Subject -->
                        <div>
                            <label class="block mb-1.5 text-sm font-semibold text-gray-700">المادة</label>
                            <el-select v-model="form.subject_assignment_id" filterable placeholder="اختر المادة" class="w-full" popper-class="modern-select-dropdown">
                                <el-option v-for="subject in subjects" :key="subject.id" :label="subject.subject.name" :value="subject.id" />
                                <template #empty>
                                    <div class="p-4 text-center text-gray-400">لا توجد مواد متاحة</div>
                                </template>
                            </el-select>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button @click="validateAndShowTable" :disabled="!isFormValid" :class="[
                            'px-8 py-2.5 rounded-xl font-semibold transition-all duration-200 flex items-center gap-2 shadow-md',
                            isFormValid ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white hover:shadow-lg transform hover:-translate-y-0.5' : 'bg-gray-200 text-gray-500 cursor-not-allowed'
                        ]">
                            <EyeIcon class="w-4 h-4" />
                            عرض الجدول والبيانات
                        </button>
                    </div>
                </div>
            </div>

            <!-- Premium Table Section -->
            <div v-if="showTable" class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 transition-all duration-500">
                <!-- Table Header with Stats and Actions -->
                <div class="bg-gradient-to-r from-gray-50 to-white border-b border-gray-200 px-6 py-4 print-hide">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                                <TableCellsIcon class="w-5 h-5 text-indigo-500" />
                                جدول المحصلة الفصلية
                            </h3>
                            <p class="text-sm text-gray-500 mt-1 flex items-center gap-2">
                                <UsersIcon class="w-3.5 h-3.5" />
                                {{ students.length }} طالب مسجل
                                <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                <BookOpenIcon class="w-3.5 h-3.5" />
                                المادة: <span class="font-bold text-gray-700">{{ getSelectedSubjectName }}</span>
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <!-- Search Input -->
                            <div class="relative">
                                <MagnifyingGlassIcon class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                                <input type="text" v-model="searchQuery" placeholder="بحث عن طالب..." class="pr-9 pl-4 py-2 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-all text-sm w-48 sm:w-64">
                            </div>
                            <!-- Column Filter Button -->
                            <button @click="showColumnFilter = !showColumnFilter" class="p-2 rounded-xl hover:bg-gray-100 transition-colors">
                                <AdjustmentsHorizontalIcon class="w-5 h-5 text-gray-500" />
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Column Filters Panel -->
                <div v-if="showColumnFilter" class="px-6 py-3 bg-gray-50 border-b border-gray-100 flex flex-wrap gap-4 text-sm print-hide">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" v-model="visibleColumns.name" class="rounded text-indigo-600"> اسم الطالب
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" v-model="visibleColumns.coursework" class="rounded text-indigo-600"> أعمال الفصل
                    </label>
                </div>

                <!-- Loading Skeleton -->
                <div v-if="loading" class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="py-4 px-5 text-right font-bold text-gray-700">الطالب</th>
                                <th class="py-4 px-5 text-center font-bold text-gray-700">أعمال الفصل</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="i in 5" :key="i" class="border-b border-gray-100">
                                <td class="py-4 px-5"><div class="h-5 bg-gray-200 rounded animate-pulse w-32"></div></td>
                                <td class="py-4 px-5"><div class="h-10 bg-gray-200 rounded animate-pulse w-24 mx-auto"></div></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Actual Table -->
                <div class="overflow-x-auto">
                    <table class="w-full print-table">
                        <thead class="sticky top-0 bg-gray-50 z-10">
                            <tr class="border-b border-gray-200">
                                <th v-if="visibleColumns.name" class="py-4 px-5 text-right font-bold text-gray-700">الطالب</th>
                                <th v-if="visibleColumns.coursework" class="py-4 px-5 text-center font-bold text-gray-700">أعمال الفصل</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="student in filteredStudents" :key="student.id" class="border-b border-gray-100 hover:bg-indigo-50/30 transition-all duration-150 group">
                                <td v-if="visibleColumns.name" class="py-4 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-indigo-100 to-purple-100 flex items-center justify-center text-indigo-600 font-bold text-sm print-hide">
                                            {{ student.user.name.charAt(0) }}
                                        </div>
                                        <div class="font-semibold text-gray-800">{{ student.user.name }}</div>
                                    </div>
                                </td>
                                <td v-if="visibleColumns.coursework" class="py-4 px-5">
                                    <el-input-number v-model="student.coursework_score" :min="0" :max="20" :step="0.5" class="modern-input-number print-hide" controls-position="right" />
                                    <span class="print-only font-bold text-lg">{{ student.coursework_score }}</span>
                                </td>
                            </tr>
                            <tr v-if="filteredStudents.length === 0">
                                <td :colspan="visibleColumnsCount" class="py-16 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                                            <MagnifyingGlassIcon class="w-6 h-6 text-gray-400" />
                                        </div>
                                        <p class="text-gray-500">لا توجد نتائج تطابق بحثك</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Footer with Class Average and Submit -->
                <div class="bg-gray-50 border-t border-gray-200 px-6 py-4 print-hide">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="text-sm text-gray-600 flex items-center gap-2">
                                <ChartBarIcon class="w-4 h-4" />
                                معدل الفصل:
                                <span class="font-bold text-lg text-indigo-600">{{ classAverage }}</span>
                            </div>
                            <div class="h-8 w-px bg-gray-200 hidden sm:block"></div>
                            <div class="text-sm text-gray-500">
                                آخر تحديث: {{ lastUpdated }}
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <!-- Bulk Actions -->
                            <button @click="bulkUpdate" class="px-4 py-2 rounded-xl text-sm font-medium border border-gray-200 bg-white hover:bg-gray-50 transition flex items-center gap-2">
                                <PencilSquareIcon class="w-4 h-4" />
                                تعديل جماعي
                            </button>
                            <button @click="submit" :disabled="submitting" class="px-7 py-2 rounded-xl font-semibold bg-gradient-to-r from-emerald-500 to-green-600 text-white shadow-md hover:shadow-lg transform transition-all duration-200 hover:-translate-y-0.5 disabled:opacity-50 disabled:hover:translate-y-0 flex items-center gap-2">
                                <ArrowPathIcon v-if="submitting" class="w-4 h-4 animate-spin" />
                                <CheckIcon v-else class="w-4 h-4" />
                                {{ submitting ? 'جاري الحفظ...' : 'حفظ المحصلة' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State when no table shown -->
            <div v-else class="bg-white rounded-2xl shadow-xl p-12 text-center border border-gray-100">
                <div class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <TableCellsIcon class="w-10 h-10 text-indigo-400" />
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">لا توجد بيانات معروضة</h3>
                <p class="text-gray-500 max-w-md mx-auto">قم بتحديد الترم والصف والشعبة والمادة ثم اضغط على "عرض الجدول والبيانات" لبدء إدخال المحصلة</p>
                <button @click="scrollToFilters" class="mt-6 text-indigo-600 text-sm font-medium flex items-center gap-1 mx-auto">
                    الذهاب إلى الفلتر
                    <ArrowLeftIcon class="w-4 h-4" />
                </button>
            </div>

            <!-- Success/Error Toast Notifications -->
            <div v-if="showSuccessToast" class="fixed bottom-4 left-4 bg-emerald-500 text-white px-4 py-2 rounded-xl shadow-lg flex items-center gap-2 animate-slide-up z-50">
                <CheckCircleIcon class="w-5 h-5" />
                تم حفظ المحصلة بنجاح
            </div>
        </div>

        <!-- Print Template Component (Hidden in UI, Visible only in print) -->
        <div class="print-report-container" style="display: none;">
            <div class="academic-report">
                <!-- Report Header -->
                <div class="report-header">
                    <div class="school-info">
                        <div class="school-logo-placeholder">
                            <!-- Placeholder for school logo - can be customized -->
                            <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="60" height="60" rx="12" fill="#4F46E5"/>
                                <path d="M30 15L45 22.5V37.5L30 45L15 37.5V22.5L30 15Z" stroke="white" stroke-width="2" fill="none"/>
                                <text x="30" y="38" text-anchor="middle" fill="white" font-size="16" font-weight="bold">S</text>
                            </svg>
                        </div>
                        <div class="school-name">
                            <h2>{{ schoolName }}</h2>
                            <p>{{ schoolAddress }}</p>
                        </div>
                    </div>
                    <div class="report-title">
                        <h1>Classwork Final Results</h1>
                        <h3>المحصلة الفصلية - أعمال الفصل</h3>
                    </div>
                </div>

                <!-- Report Details -->
                <div class="report-details">
                    <div class="details-grid">
                        <div class="detail-item">
                            <span class="detail-label">الكلية/المدرسة:</span>
                            <span class="detail-value">{{ schoolName }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">المرحلة/الصف:</span>
                            <span class="detail-value">{{ getGradeName }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">القسم/الشعبة:</span>
                            <span class="detail-value">{{ getSectionName }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">المادة:</span>
                            <span class="detail-value">{{ getSelectedSubjectName }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">الترم:</span>
                            <span class="detail-value">{{ form.term === '1' ? 'الترم الأول' : 'الترم الثاني' }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">العام الدراسي:</span>
                            <span class="detail-value">{{ form.academic_year }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">تاريخ الطباعة:</span>
                            <span class="detail-value">{{ printDate }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">عدد الطلاب:</span>
                            <span class="detail-value">{{ students.length }} طالب/طالبة</span>
                        </div>
                    </div>
                </div>

                <!-- Results Table -->
                <table class="print-results-table">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th align="right">اسم الطالب</th>
                            <th width="150" align="center">أعمال الفصل</th>
                            <th width="150" align="center">التقدير</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(student, index) in filteredStudents" :key="student.id">
                            <td align="center">{{ index + 1 }}</td>
                            <td>{{ student.user.name }}</td>
                            <td align="center">{{ student.coursework_score }}</td>
                            <td align="center">{{ getGradeLetter(student.coursework_score) }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="summary-row">
                            <td colspan="2" align="left"><strong>الملخص</strong></td>
                            <td align="center"><strong>المعدل: {{ classAverage }}</strong></td>
                            <td align="center"><strong>{{ getAverageGradeLetter }}</strong></td>
                        </tr>
                    </tfoot>
                </table>

                <!-- Footer Section -->
                <div class="report-footer">
                    <div class="signature-section">
                        <div class="signature-line">
                            <span>توقيع المدرس</span>
                            <div class="line"></div>
                        </div>
                        <div class="signature-line">
                            <span>توقيع رئيس القسم</span>
                            <div class="line"></div>
                        </div>
                        <div class="signature-line">
                            <span>ختم المدرسة</span>
                            <div class="line"></div>
                        </div>
                    </div>
                    <div class="page-number">
                        الصفحة <span class="page-number-current"></span> من <span class="page-number-total"></span>
                    </div>
                    <div class="print-date-footer">
                        تم الطباعة بواسطة: {{ currentUser }} | تاريخ: {{ printDate }}
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<script setup>
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import Banner from "@/Components/Banner.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { ref, computed, onMounted, watch, nextTick } from "vue";
import axios from "axios";


// Define props properly
const props = defineProps({
    clases: {
        type: Object,
        required: true,
        default: () => ({})
    }
});

// State
const students = ref([]);
const sections = ref([]);
const subjects = ref([]);
const showTable = ref(false);
const submitting = ref(false);
const loading = ref(false);
const refreshing = ref(false);
const section_id = ref(null);
const grade_id = ref(null);
const currentYear = ref("");
const searchQuery = ref("");
const showColumnFilter = ref(false);
const exportDropdownOpen = ref(false);
const showSuccessToast = ref(false);
const lastUpdated = ref(new Date().toLocaleTimeString('ar-EG'));

// Print-related state
const schoolName = ref("المدرسة النموذجية");
const schoolAddress = ref("الرياض - المملكة العربية السعودية");
const currentUser = ref("");

// Column Visibility
const visibleColumns = ref({
    name: true,
    coursework: true,
});
const visibleColumnsCount = computed(() => Object.values(visibleColumns.value).filter(v => v).length);
const hasActiveFilters = computed(() => form.term || grade_id.value || section_id.value || form.subject_assignment_id);
const filteredStudents = computed(() => {
    if (!searchQuery.value) return students.value;
    return students.value.filter(s => s.user.name.includes(searchQuery.value));
});

// Form
const form = useForm({
    term: "",
    subject_assignment_id: "",
    academic_year: "",
    section_id: "",
    students: [],
});

const isFormValid = computed(() => form.term && grade_id.value && section_id.value && form.subject_assignment_id);
const getSelectedSubjectName = computed(() => {
    const selected = subjects.value.find(s => s.id === form.subject_assignment_id);
    return selected?.subject?.name || "غير محدد";
});
const getGradeName = computed(() => {
    // Safely access props.clases
    if (!props.clases || !grade_id.value) return "غير محدد";
    const grade = props.clases.find(c => c.id === grade_id.value);
    return grade?.name || "غير محدد";
});
const getSectionName = computed(() => {
    const section = sections.value.find(s => s.id === section_id.value);
    return section?.name || "غير محدد";
});
const classAverage = computed(() => {
    if (students.value.length === 0) return 0;
    const total = students.value.reduce((sum, s) => sum + Number(s.coursework_score), 0);
    return (total / students.value.length).toFixed(2);
});
const printDate = computed(() => {
    const now = new Date();
    return now.toLocaleDateString('ar-EG', { year: 'numeric', month: 'long', day: 'numeric' });
});
const getAverageGradeLetter = computed(() => {
    return getGradeLetter(classAverage.value);
});

// Helper Functions
const getGradeLetter = (score) => {
    const numScore = Number(score);
    if (numScore >= 17.5) return 'ممتاز';
    if (numScore >= 15) return 'جيد جداً';
    if (numScore >= 12.5) return 'جيد';
    if (numScore >= 10) return 'مقبول';
    return 'ضعيف';
};

// Methods
const loadSections = async () => {
    sections.value = [];
    subjects.value = [];
    section_id.value = null;
    form.subject_assignment_id = "";
    if (!grade_id.value) return;
    try {
        const { data } = await axios.get(route("students.getsections", grade_id.value));
        sections.value = data;
    } catch (e) { 
        console.error(e);
        // Handle error gracefully
    }
};

const loadSubjects = async () => {
    subjects.value = [];
    form.subject_assignment_id = "";
    if (!section_id.value) return;
    try {
        const { data } = await axios.get(route("controll.sectionassiment", section_id.value));
        subjects.value = data;
    } catch (e) { 
        console.error(e);
    }
};

const loadStudents = async () => {
    loading.value = true;
    students.value = [];
    try {
        const response = await axios.get(route("classwork.fetch"), {
            params: {
                section_id: section_id.value,
                subject_assignment_id: form.subject_assignment_id,
                term_id: form.term,
                academic_year: form.academic_year,
            }
        });
        students.value = response.data.map(student => {
            const totalSum = student.monthly_grades.reduce((sum, grade) => sum + Number(grade.total), 0);
            const monthsCount = student.monthly_grades.length;
            const average = monthsCount > 0 ? totalSum / monthsCount : 0;
            const coursework = average / 5;
            return { ...student, coursework_score: coursework.toFixed(2) };
        });
    } catch (e) { 
        console.error(e);
    } finally { 
        loading.value = false; 
    }
};

const validateAndShowTable = async () => {
    if (!isFormValid.value) return;
    await loadStudents();
    showTable.value = true;
};

const submit = () => {
    submitting.value = true;
    form.students = students.value.map(student => ({
        student_id: student.id,
        coursework_score: student.coursework_score,
    }));
    form.post(route("classwork.store"), {
        onSuccess: () => {
            submitting.value = false;
            showSuccessToast.value = true;
            setTimeout(() => { showSuccessToast.value = false; }, 3000);
            lastUpdated.value = new Date().toLocaleTimeString('ar-EG');
        },
        onError: () => { 
            submitting.value = false;
            // Show error toast
            alert("حدث خطأ أثناء حفظ البيانات");
        },
        onFinish: () => { 
            submitting.value = false; 
        }
    });
};

const refreshData = async () => {
    refreshing.value = true;
    if (showTable.value && isFormValid.value) {
        await loadStudents();
    }
    setTimeout(() => { refreshing.value = false; }, 500);
};

const resetFilters = () => {
    form.term = "";
    grade_id.value = null;
    section_id.value = null;
    form.subject_assignment_id = "";
    sections.value = [];
    subjects.value = [];
    showTable.value = false;
};

const bulkUpdate = () => {
    const firstScore = students.value[0]?.coursework_score || 10;
    students.value.forEach(s => s.coursework_score = firstScore);
};

const printReport = async () => {
    if (!showTable.value || students.value.length === 0) {
        alert("الرجاء تحميل البيانات أولاً قبل الطباعة");
        return;
    }
    
    // Get current user info
    currentUser.value = localStorage.getItem('user_name') || 'مسؤول النظام';
    
    // Wait for DOM to update
    await nextTick();
    
    // Get the print template
    const printContent = document.querySelector('.print-report-container')?.innerHTML;
    if (!printContent) {
        alert("حدث خطأ في تجهيز التقرير");
        return;
    }
    
    // Create print window
    const printWindow = window.open('', '_blank', 'width=1200,height=800');
    if (!printWindow) {
        alert("الرجاء السماح للنوافذ المنبثقة لطباعة التقرير");
        return;
    }
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <title>تقرير المحصلة الفصلية - ${getSelectedSubjectName.value} - ${getGradeName.value} - ${getSectionName.value}</title>
            <meta charset="UTF-8">
            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                
                body {
                    font-family: 'Segoe UI', 'Tahoma', 'Arial', sans-serif;
                    background: white;
                }
                
                .academic-report {
                    padding: 20px;
                    max-width: 1100px;
                    margin: 0 auto;
                }
                
                .report-header {
                    margin-bottom: 30px;
                    border-bottom: 2px solid #333;
                    padding-bottom: 20px;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    flex-wrap: wrap;
                    gap: 20px;
                }
                
                .school-info {
                    display: flex;
                    align-items: center;
                    gap: 15px;
                }
                
                .school-logo-placeholder svg {
                    width: 60px;
                    height: 60px;
                }
                
                .school-name h2 {
                    margin: 0;
                    font-size: 16px;
                    color: #333;
                }
                
                .school-name p {
                    margin: 5px 0 0;
                    font-size: 12px;
                    color: #666;
                }
                
                .report-title {
                    text-align: center;
                }
                
                .report-title h1 {
                    margin: 0;
                    font-size: 24px;
                    color: #000;
                    font-weight: bold;
                }
                
                .report-title h3 {
                    margin: 5px 0 0;
                    font-size: 16px;
                    color: #555;
                    font-weight: normal;
                }
                
                .report-details {
                    margin-bottom: 25px;
                    background: #f9f9f9;
                    padding: 15px;
                    border: 1px solid #ddd;
                }
                
                .details-grid {
                    display: grid;
                    grid-template-columns: repeat(2, 1fr);
                    gap: 10px;
                }
                
                .detail-item {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 5px 0;
                    border-bottom: 1px dotted #ccc;
                }
                
                .detail-label {
                    font-weight: bold;
                    color: #333;
                    font-size: 13px;
                }
                
                .detail-value {
                    color: #555;
                    font-size: 13px;
                }
                
                .print-results-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 25px;
                    font-size: 13px;
                }
                
                .print-results-table th {
                    background: #f0f0f0;
                    border: 1px solid #333;
                    padding: 10px;
                    font-weight: bold;
                    text-align: center;
                }
                
                .print-results-table td {
                    border: 1px solid #999;
                    padding: 8px;
                }
                
                .print-results-table tbody tr:hover {
                    background: #f9f9f9;
                }
                
                .summary-row {
                    background: #f0f0f0;
                    font-weight: bold;
                }
                
                .report-footer {
                    margin-top: 30px;
                    padding-top: 20px;
                    border-top: 1px solid #333;
                }
                
                .signature-section {
                    display: flex;
                    justify-content: space-between;
                    margin-bottom: 20px;
                    flex-wrap: wrap;
                    gap: 20px;
                }
                
                .signature-line {
                    text-align: center;
                    flex: 1;
                    min-width: 150px;
                }
                
                .signature-line span {
                    display: block;
                    margin-bottom: 5px;
                    font-size: 12px;
                }
                
                .signature-line .line {
                    border-top: 1px solid #000;
                    width: 100%;
                    height: 1px;
                }
                
                .page-number {
                    text-align: center;
                    font-size: 11px;
                    color: #666;
                    margin-top: 20px;
                }
                
                .print-date-footer {
                    text-align: center;
                    font-size: 10px;
                    color: #888;
                    margin-top: 10px;
                }
                
                @media print {
                    body {
                        margin: 0;
                        padding: 0;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                    
                    .no-print {
                        display: none !important;
                    }
                    
                    .academic-report {
                        padding: 0;
                    }
                    
                    @page {
                        size: A4;
                        margin: 2cm;
                    }
                    
                    .print-results-table tr {
                        page-break-inside: avoid;
                    }
                }
                
                @media (max-width: 768px) {
                    .details-grid {
                        grid-template-columns: 1fr;
                    }
                    
                    .report-header {
                        flex-direction: column;
                        text-align: center;
                    }
                    
                    .school-info {
                        justify-content: center;
                    }
                    
                    .signature-section {
                        flex-direction: column;
                    }
                }
                
                .print-button {
                    display: block;
                    margin: 20px auto;
                    padding: 10px 20px;
                    font-size: 14px;
                    cursor: pointer;
                    background: #4F46E5;
                    color: white;
                    border: none;
                    border-radius: 8px;
                }
                
                .print-button:hover {
                    background: #4338CA;
                }
            </style>
        </head>
        <body>
            <div class="academic-report">
                <div class="report-header">
                    <div class="school-info">
                        <div class="school-logo-placeholder">
                            <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="60" height="60" rx="12" fill="#4F46E5"/>
                                <path d="M30 15L45 22.5V37.5L30 45L15 37.5V22.5L30 15Z" stroke="white" stroke-width="2" fill="none"/>
                                <text x="30" y="38" text-anchor="middle" fill="white" font-size="16" font-weight="bold">S</text>
                            </svg>
                        </div>
                        <div class="school-name">
                            <h2>${schoolName.value}</h2>
                            <p>${schoolAddress.value}</p>
                        </div>
                    </div>
                    <div class="report-title">
                        <h1>Classwork Final Results</h1>
                        <h3>المحصلة الفصلية - أعمال الفصل</h3>
                    </div>
                </div>

                <div class="report-details">
                    <div class="details-grid">
                        <div class="detail-item">
                            <span class="detail-label">الكلية/المدرسة:</span>
                            <span class="detail-value">${schoolName.value}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">المرحلة/الصف:</span>
                            <span class="detail-value">${getGradeName.value}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">القسم/الشعبة:</span>
                            <span class="detail-value">${getSectionName.value}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">المادة:</span>
                            <span class="detail-value">${getSelectedSubjectName.value}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">الترم:</span>
                            <span class="detail-value">${form.term === '1' ? 'الترم الأول' : 'الترم الثاني'}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">العام الدراسي:</span>
                            <span class="detail-value">${form.academic_year}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">تاريخ الطباعة:</span>
                            <span class="detail-value">${printDate.value}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">عدد الطلاب:</span>
                            <span class="detail-value">${students.value.length} طالب/طالبة</span>
                        </div>
                    </div>
                </div>

                <table class="print-results-table">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th align="right">اسم الطالب</th>
                            <th width="150" align="center">أعمال الفصل</th>
                            <th width="150" align="center">التقدير</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${filteredStudents.value.map((student, index) => `
                            <tr>
                                <td align="center">${index + 1}</td>
                                <td>${student.user.name}</td>
                                <td align="center">${student.coursework_score}</td>
                                <td align="center">${getGradeLetter(student.coursework_score)}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                    <tfoot>
                        <tr class="summary-row">
                            <td colspan="2" align="left"><strong>الملخص</strong></td>
                            <td align="center"><strong>المعدل: ${classAverage.value}</strong></td>
                            <td align="center"><strong>${getAverageGradeLetter.value}</strong></td>
                        </tr>
                    </tfoot>
                </table>

                <div class="report-footer">
                    <div class="signature-section">
                        <div class="signature-line">
                            <span>توقيع المدرس</span>
                            <div class="line"></div>
                        </div>
                        <div class="signature-line">
                            <span>توقيع رئيس القسم</span>
                            <div class="line"></div>
                        </div>
                        <div class="signature-line">
                            <span>ختم المدرسة</span>
                            <div class="line"></div>
                        </div>
                    </div>
                    <div class="page-number">
                        الصفحة 1 من 1
                    </div>
                    <div class="print-date-footer">
                        تم الطباعة بواسطة: ${currentUser.value} | تاريخ: ${printDate.value}
                    </div>
                </div>
            </div>
            <button class="print-button" onclick="window.print(); setTimeout(() => window.close(), 1000);">
                طباعة التقرير
            </button>
        </body>
        </html>
    `);
    printWindow.document.close();
};

const exportData = (type) => {
    console.log(`Exporting as ${type}`);
    exportDropdownOpen.value = false;
    // You can implement Excel/PDF export here
};

const toggleExportDropdown = () => { 
    exportDropdownOpen.value = !exportDropdownOpen.value; 
};

const closeExportDropdown = () => { 
    exportDropdownOpen.value = false; 
};

const scrollToFilters = () => {
    document.querySelector('.bg-white/80')?.scrollIntoView({ behavior: 'smooth' });
};

// Lifecycle
onMounted(() => {
    const year = new Date().getFullYear();
    currentYear.value = `${year}-${year + 1}`;
    form.academic_year = currentYear.value;
    
    // Get current user from localStorage or session
    currentUser.value = localStorage.getItem('user_name') || 'مسؤول النظام';
});
</script>

<style scoped>
/* Custom animations */
@keyframes slide-up {
    from { transform: translateY(100%); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
.animate-slide-up {
    animation: slide-up 0.3s ease-out;
}

/* Modern Input Number Styling */
:deep(.modern-input-number .el-input-number__decrease),
:deep(.modern-input-number .el-input-number__increase) {
    background-color: #f3f4f6;
    border-radius: 8px;
    margin: 2px;
}
:deep(.modern-input-number .el-input__wrapper) {
    border-radius: 12px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}
:deep(.modern-select-dropdown) {
    border-radius: 16px;
    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
    border: 1px solid rgba(255,255,255,0.2);
}

/* Print-specific styles */
@media print {
    /* Hide all UI elements during printing */
    .print-hide {
        display: none !important;
    }
    
    /* Hide sidebar, navigation, and other UI elements */
    .dashboard-layouts-sidebar,
    .dashboard-layouts-nav,
    .bg-gradient-to-r,
    .shadow-xl,
    .backdrop-blur-sm,
    button:not(.print-only),
    .el-select,
    .el-input-number,
    .bg-white\/80,
    .bg-gray-50,
    .fixed,
    .sticky,
    .hover\:bg-indigo-50\/30,
    .group:hover,
    [class*="print-hide"] {
        display: none !important;
    }
    
    /* Show print-only elements */
    .print-only {
        display: block !important;
    }
    
    /* Ensure table is visible */
    .print-table {
        display: table !important;
    }
    
    /* Hide background decorations */
    .absolute {
        display: none !important;
    }
    
    /* Remove shadows and gradients */
    .shadow-xl,
    .shadow-md,
    .shadow-sm {
        box-shadow: none !important;
    }
    
    /* Ensure black and white friendly */
    .bg-indigo-600,
    .bg-purple-600,
    .bg-gradient-to-r {
        background: #f0f0f0 !important;
        color: #000 !important;
    }
    
    /* Remove animations */
    .transition-all,
    .duration-200,
    .duration-300,
    .animate-spin,
    .animate-slide-up {
        animation: none !important;
        transition: none !important;
    }
    
    /* Reset borders for print */
    .border,
    .border-b,
    .border-t,
    .border-gray-100,
    .border-gray-200 {
        border-color: #ccc !important;
    }
}

/* Print report container - hidden in UI */
.print-report-container {
    display: none;
}

/* Responsive design for mobile */
@media (max-width: 768px) {
    .details-grid {
        grid-template-columns: 1fr !important;
    }
    
    .signature-section {
        flex-direction: column;
        gap: 20px;
    }
    
    .signature-line {
        width: 100%;
    }
}
</style>