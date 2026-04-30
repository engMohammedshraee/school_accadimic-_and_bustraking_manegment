<!-- resources/js/Pages/Buses/Show.vue -->
<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue';
import Banner from '@/Components/Banner.vue';

const props = defineProps({
    bus: Object
});

// حالة عرض الصور والوثائق
const activeTab = ref('bus-info');
const showDocumentModal = ref(false);
const selectedDocument = ref(null);

// أنواع الوثائق وأسمائها بالعربية
const documentTypes = {
    license: { name: 'رخصة القيادة', icon: 'fa-regular fa-id-card', color: 'blue' },
    guarantee: { name: 'ضمان السائق', icon: 'fa-solid fa-file-invoice-dollar', color: 'green' },
    criminal_record: { name: 'شهادة لا سوابق', icon: 'fa-solid fa-shield-haltered', color: 'red' },
    contract: { name: 'عقد العمل', icon: 'fa-solid fa-file-signature', color: 'purple' }
};

// عرض الوثيقة في نافذة منبثقة
const viewDocument = (document) => {
    selectedDocument.value = document;
    showDocumentModal.value = true;
};

// إغلاق النافذة المنبثقة
const closeModal = () => {
    showDocumentModal.value = false;
    selectedDocument.value = null;
};

// تحميل الوثيقة
const downloadDocument = (document) => {
    window.print(document.url);
};

// الحصول على مسار الصورة الكامل
const getImageUrl = (path) => {
    if (!path) return null;
    if (path.startsWith('http')) return path;
    return '/storage/' + path;
};

// حالة الباص بالعربية
const getStatusText = (status) => {
    const statusMap = {
        'active': 'نشط',
        'inactive': 'غير نشط',
        'maintenance': 'تحت الصيانة'
    };
    return statusMap[status] || status;
};

// لون حالة الباص
const getStatusColor = (status) => {
    const colorMap = {
        'active': 'bg-green-100 text-green-800',
        'inactive': 'bg-red-100 text-red-800',
        'maintenance': 'bg-yellow-100 text-yellow-800'
    };
    return colorMap[status] || 'bg-gray-100 text-gray-800';
};

// تنسيق التاريخ
const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ar-SA');
};

// تجهيز بيانات السائق من العلاقة
const driver = props.bus?.driver || null;

// تجهيز الوثائق
const documents = ref({});
if (driver && driver.documents && driver.documents.length > 0) {
    driver.documents.forEach(doc => {
        documents.value[doc.document_type] = {
            id: doc.id,
            file_path: doc.file_path,
            url: '/storage/' + doc.file_path,
            document_type: doc.document_type
        };
    });
}

// تجهيز بيانات مشرف الباص
const busadmin = props.bus?.busadmin || null;
const busadminUser = busadmin?.user || null;

// تجهيز بيانات المدرسة
const school = props.bus?.school || null;

// عدد الطلاب
const studentsCount = props.bus?.students_count || 0;
</script>

<template>
    <Head :title="`تفاصيل الباص - ${bus.plate_number}`" />

    <DashboardLayouts>
        <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-blue-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
            <Banner />
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 shadow-xl">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center py-6">
                        <div>
                            <h2 class="font-bold text-2xl text-white leading-tight flex items-center">
                                <span class="ml-3">🚌</span>
                                تفاصيل الباص
                            </h2>
                            <p class="text-blue-100 mt-1">رقم اللوحة: {{ bus.plate_number }}</p>
                        </div>
                        <Link
                            :href="route('buses.index')"
                            class="inline-flex items-center px-5 py-2.5 bg-white/20 backdrop-blur-sm text-white border border-white/30 rounded-xl font-medium text-sm hover:bg-white/30 hover:shadow-lg transition-all duration-300 hover:scale-105"
                        >
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            العودة للقائمة
                        </Link>
                    </div>
                </div>
            </div>

            <div class="py-2">
                <div dir="rtl" class="mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <!-- Tabs -->
                    <div class="mb-6 flex space-x-2 rtl:space-x-reverse border-b border-gray-200 dark:border-gray-700">
                        <button
                            @click="activeTab = 'bus-info'"
                            :class="[
                                'px-6 py-3 text-sm font-medium rounded-t-lg transition-all duration-200',
                                activeTab === 'bus-info'
                                    ? 'bg-blue-600 text-white shadow-lg'
                                    : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-400'
                            ]"
                        >
                            🚍 معلومات الباص
                        </button>
                        <button
                            @click="activeTab = 'driver-info'"
                            :class="[
                                'px-6 py-3 text-sm font-medium rounded-t-lg transition-all duration-200',
                                activeTab === 'driver-info'
                                    ? 'bg-blue-600 text-white shadow-lg'
                                    : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-400'
                            ]"
                        >
                            👤 معلومات السائق
                        </button>
                        <button
                            @click="activeTab = 'documents'"
                            :class="[
                                'px-6 py-3 text-sm font-medium rounded-t-lg transition-all duration-200',
                                activeTab === 'documents'
                                    ? 'bg-blue-600 text-white shadow-lg'
                                    : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-400'
                            ]"
                        >
                            📎 الوثائق والمرفقات
                        </button>
                    </div>

                    <!-- Tab: معلومات الباص -->
                    <div v-if="activeTab === 'bus-info'" class="bg-white/90 backdrop-blur-sm dark:bg-gray-800/90 rounded-2xl shadow-2xl overflow-hidden border border-gray-200/50 dark:border-gray-700/50">
                        <div class="p-8">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                <!-- رقم اللوحة -->
                                <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-5 border border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-car-side text-blue-500 text-xl ml-2"></i>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">رقم اللوحة</div>
                                    </div>
                                    <div class="text-xl font-bold text-gray-800 dark:text-white">{{ bus.plate_number }}</div>
                                </div>
                                
                                <!-- رقم الباص -->
                                <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-5 border border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-hashtag text-purple-500 text-xl ml-2"></i>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">رقم الباص</div>
                                    </div>
                                    <div class="text-xl font-bold text-gray-800 dark:text-white">{{ bus.bus_number || '—' }}</div>
                                </div>
                                
                                <!-- السعة -->
                                <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-5 border border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-users text-green-500 text-xl ml-2"></i>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">السعة</div>
                                    </div>
                                    <div class="text-xl font-bold text-gray-800 dark:text-white">{{ bus.capacity }} راكب</div>
                                </div>
                                
                                <!-- عدد الطلاب -->
                                <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-5 border border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-child text-orange-500 text-xl ml-2"></i>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">عدد الطلاب المسجلين</div>
                                    </div>
                                    <div class="text-xl font-bold text-gray-800 dark:text-white">{{ studentsCount }} طالب</div>
                                </div>
                                
                                <!-- الحالة -->
                                <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-5 border border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-circle-info text-yellow-500 text-xl ml-2"></i>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">الحالة</div>
                                    </div>
                                    <span :class="['inline-block px-3 py-1 rounded-full text-sm font-medium', getStatusColor(bus.status)]">
                                        {{ getStatusText(bus.status) }}
                                    </span>
                                </div>
                                
                                <!-- المدرسة -->
                                <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-5 border border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-school text-indigo-500 text-xl ml-2"></i>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">المدرسة</div>
                                    </div>
                                    <div class="text-lg font-semibold text-gray-800 dark:text-white">{{ school?.name || '—' }}</div>
                                </div>
                                
                                <!-- مشرف الباص -->
                                <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-5 border border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-user-tie text-amber-500 text-xl ml-2"></i>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">مشرف الباص</div>
                                    </div>
                                    <div class="text-lg font-semibold text-gray-800 dark:text-white">
                                        {{ busadminUser?.name || '—' }}
                                        <span v-if="busadminUser?.phone" class="text-sm text-gray-500 block mt-1">
                                            <i class="fas fa-phone ml-1"></i> {{ busadminUser.phone }}
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- تاريخ الإنشاء -->
                                <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-5 border border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-calendar-plus text-teal-500 text-xl ml-2"></i>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">تاريخ الإضافة</div>
                                    </div>
                                    <div class="text-lg font-semibold text-gray-800 dark:text-white">{{ formatDate(bus.created_at) }}</div>
                                </div>
                                
                                <!-- آخر تحديث -->
                                <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-5 border border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-calendar-edit text-teal-500 text-xl ml-2"></i>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">آخر تحديث</div>
                                    </div>
                                    <div class="text-lg font-semibold text-gray-800 dark:text-white">{{ formatDate(bus.updated_at) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab: معلومات السائق -->
                    <div v-if="activeTab === 'driver-info'" class="bg-white/90 backdrop-blur-sm dark:bg-gray-800/90 rounded-2xl shadow-2xl overflow-hidden border border-gray-200/50 dark:border-gray-700/50">
                        <div class="p-8">
                            <div v-if="driver" class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                <!-- صورة السائق (إن وجدت) -->
                                <div class="flex flex-col items-center">
                                    <div class="w-48 h-48 rounded-full overflow-hidden bg-gradient-to-br from-blue-500 to-indigo-600 shadow-lg">
                                        <img 
                                            v-if="driver.photo" 
                                            :src="'/Storage/' + driver.photo" 
                                            :alt="driver.name"
                                            class="w-full h-full object-cover"
                                        />
                                        <div v-else class="w-full h-full flex items-center justify-center text-6xl text-white">
                                            👤
                                        </div>
                                    </div>
                                    <h3 class="mt-4 text-xl font-bold text-gray-800 dark:text-white">{{ driver.name }}</h3>
                                    <span class="text-sm text-gray-500">{{ driver.email || 'لا يوجد بريد إلكتروني' }}</span>
                                </div>
                                
                                <!-- معلومات السائق -->
                                <div class="md:col-span-2 space-y-4">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-4">
                                            <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">
                                                <i class="fas fa-phone ml-1 text-green-500"></i> رقم الجوال
                                            </div>
                                            <div class="text-lg font-semibold text-gray-800 dark:text-white">{{ driver.phone || '—' }}</div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-4">
                                            <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">
                                                <i class="fas fa-envelope ml-1 text-blue-500"></i> البريد الإلكتروني
                                            </div>
                                            <div class="text-lg font-semibold text-gray-800 dark:text-white">{{ driver.email || '—' }}</div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-4">
                                            <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">
                                                <i class="fas fa-venus-mars ml-1 text-purple-500"></i> الجنس
                                            </div>
                                            <div class="text-lg font-semibold text-gray-800 dark:text-white">
                                                {{ driver.gender === 'male' ? 'ذكر' : driver.gender === 'female' ? 'أنثى' : '—' }}
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-4">
                                            <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">
                                                <i class="fas fa-cake-candles ml-1 text-pink-500"></i> تاريخ الميلاد
                                            </div>
                                            <div class="text-lg font-semibold text-gray-800 dark:text-white">{{ formatDate(driver.birthdate) }}</div>
                                        </div>
                                        
                                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-4 md:col-span-2">
                                            <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">
                                                <i class="fas fa-location-dot ml-1 text-red-500"></i> العنوان
                                            </div>
                                            <div class="text-lg font-semibold text-gray-800 dark:text-white">{{ driver.address || '—' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="text-center py-12">
                                <div class="text-6xl mb-4">❌</div>
                                <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400">لا توجد بيانات للسائق</h3>
                                <p class="text-gray-500 mt-2">لم يتم ربط سائق بهذا الباص</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tab: الوثائق والمرفقات -->
                    <div v-if="activeTab === 'documents'" class="bg-white/90 backdrop-blur-sm dark:bg-gray-800/90 rounded-2xl shadow-2xl overflow-hidden border border-gray-200/50 dark:border-gray-700/50">
                        <div class="p-8">
                            <div v-if="driver && driver.documents && driver.documents.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- عرض الوثائق الموجودة -->
                                <div 
                                    v-for="doc in driver.documents" 
                                    :key="doc.id"
                                    class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 rounded-xl p-5 border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-all duration-300 group"
                                >
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center">
                                            <i :class="[
                                                'text-3xl ml-3',
                                                doc.document_type === 'license' ? 'text-blue-500' : '',
                                                doc.document_type === 'guarantee' ? 'text-green-500' : '',
                                                doc.document_type === 'criminal_record' ? 'text-red-500' : '',
                                                doc.document_type === 'contract' ? 'text-purple-500' : ''
                                            ]"></i>
                                            <div>
                                                <h4 class="font-bold text-gray-800 dark:text-white">
                                                    {{ documentTypes[doc.document_type]?.name || doc.document_type }}
                                                </h4>
                                                <p class="text-xs text-gray-500 mt-1">{{ doc.file_path?.split('/').pop() || 'ملف' }}</p>
                                            </div>
                                        </div>
                                       
                                    </div>
                                    <!-- عرض الصورة إذا كانت صورة -->
                                    <div v-if="doc.file_path?.match(/\.(jpg|jpeg|png|gif|webp)$/i)" class="mb-4">
                                        <img :src="'/storage/' + doc.file_path" :alt="doc.file_path" class="w-40 h-40 object-cover rounded-lg shadow-md border border-gray-200 dark:border-gray-600">
                                    </div>
                                    <div class="flex justify-between items-center mt-4 pt-3 border-t border-gray-200 dark:border-gray-700">
                                        <span class="text-xs text-gray-500">
                                            <i class="fas fa-file ml-1"></i>
                                            {{ doc.file_path?.split('.').pop()?.toUpperCase() || 'ملف' }}
                                        </span>
                                        <a 
                                            :href="'/storage/' + doc.file_path" 
                                            download
                                            class="text-blue-600 hover:text-blue-800 text-sm flex items-center transition-colors"
                                        >
                                            <i class="fas fa-download ml-1"></i>
                                            تحميل
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div v-else-if="!driver" class="text-center py-12">
                                <i class="fas fa-exclamation-triangle text-6xl text-yellow-500 mb-4"></i>
                                <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400">لا توجد وثائق لعرضها</h3>
                                <p class="text-gray-500 mt-2">لم يتم ربط سائق بهذا الباص</p>
                            </div>
                            
                            <div v-else class="text-center py-12">
                                <i class="fas fa-folder-open text-6xl text-gray-400 mb-4"></i>
                                <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400">لا توجد وثائق مرفوعة</h3>
                                <p class="text-gray-500 mt-2">لم يتم رفع أي وثائق للسائق بعد</p>
                            </div>
                        </div>
                    </div>

                    <!-- Modal لعرض الوثيقة -->
                    <div 
                        v-if="showDocumentModal" 
                        class="fixed inset-0 bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 transition-all duration-300"
                        @click.self="closeModal"
                    >
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden">
                            <!-- Modal Header -->
                            <div class="flex justify-between items-center p-5 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-900 dark:to-gray-800">
                                <div class="flex items-center">
                                    <i class="fas fa-file-alt text-2xl text-blue-500 ml-3"></i>
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                                            {{ documentTypes[selectedDocument?.document_type]?.name || 'وثيقة' }}
                                        </h3>
                                        <p class="text-sm text-gray-500">{{ selectedDocument?.file_path?.split('/').pop() || '' }}</p>
                                    </div>
                                </div>
                                <button 
                                    @click="closeModal"
                                    class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition-colors"
                                >
                                    <i class="fas fa-times text-xl"></i>
                                </button>
                            </div>
                            
                            <!-- Modal Body - عرض الملف -->
                            <div class="p-6 overflow-auto max-h-[70vh] bg-gray-100 dark:bg-gray-900">
                                <!-- عرض الصور -->
                                <div v-if="selectedDocument?.file_path?.match(/\.(jpg|jpeg|png|gif|webp)$/i)" class="text-center">
                                    <img :src="selectedDocument.url" :alt="selectedDocument.file_path" class="max-w-full max-h-[60vh] mx-auto rounded-lg shadow-lg">
                                </div>
                                <!-- عرض PDF -->
                                <div v-else-if="selectedDocument?.file_path?.match(/\.(pdf)$/i)" class="text-center">
                                    <iframe :src="selectedDocument.url" class="w-full h-[60vh] rounded-lg border-0"></iframe>
                                </div>
                                <!-- عرض ملفات أخرى -->
                                <div v-else class="text-center py-12">
                                    <i class="fas fa-file text-6xl text-gray-400 mb-4"></i>
                                    <p class="text-gray-600 dark:text-gray-400 mb-4">لا يمكن معاينة هذا الملف مباشرة</p>
                                    <button 
                                        @click="downloadDocument(selectedDocument)"
                                        class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-colors"
                                    >
                                        <i class="fas fa-download ml-2"></i>
                                        تحميل الملف
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Modal Footer -->
                            <div class="flex justify-end p-5 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                                <button 
                                    @click="downloadDocument(selectedDocument)"
                                    class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors ml-3"
                                >
                                    <i class="fas fa-download ml-1"></i>
                                    تحميل الملف
                                </button>
                                <button 
                                    @click="closeModal"
                                    class="px-5 py-2 bg-gray-300 hover:bg-gray-400 dark:bg-gray-700 dark:hover:bg-gray-600 rounded-lg transition-colors"
                                >
                                    <i class="fas fa-times ml-1"></i>
                                    إغلاق
                                </button>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<style scoped>
/* تأثيرات إضافية */
.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 300ms;
}

/* تخصيص شريط التمرير */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* تأثير التحويم على البطاقات */
.group:hover {
    transform: translateY(-2px);
}
</style>