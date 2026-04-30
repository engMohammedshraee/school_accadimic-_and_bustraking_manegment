<!-- resources/js/Pages/Buses/Edit.vue -->
<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    bus: Object,
    supervisors: Array,
    status: String
});

// باقي الكود كما هو...
// (keep all your existing script code here)

// حالة عرض الوثائق
const uploading = ref({
    license: false,
    guarantee: false,
    criminal_record: false,
    contract: false
});

// حالة حذف الوثائق
const deleting = ref({
    license: false,
    guarantee: false,
    criminal_record: false,
    contract: false
});

// الوثائق الموجودة حالياً
const existingDocuments = ref({
    license: null,
    guarantee: null,
    criminal_record: null,
    contract: null
});

// تجهيز بيانات السائق من الباص
const driver = props.bus?.driver || null;

// تجهيز الوثائق الموجودة
if (driver && driver.documents && driver.documents.length > 0) {
    driver.documents.forEach(doc => {
        existingDocuments.value[doc.document_type] = {
            id: doc.id,
            file_path: doc.file_path,
            file_name: doc.file_name,
            url: '/storage/' + doc.file_path,
            document_type: doc.document_type
        };
    });
}

// نموذج التعديل
const form = useForm({
    plate_number: props.bus?.plate_number || "",
    capacity: props.bus?.capacity || "",
    busAdmin_id: props.bus?.busadmin?.id || "",
    bus_number: props.bus?.bus_number || "",
    status: props.bus?.status || "active",
    driver_id: driver?.id || null,
    name: driver?.name || "",
    email: driver?.email || "",
    phone: driver?.phone || "",
    password: "",
    photo: null,
    license_file: null,
    guarantee_file: null,
    criminal_record_file: null,
    contract_file: null,
    delete_license: false,
    delete_guarantee: false,
    delete_criminal_record: false,
    delete_contract: false,
    _method: 'PUT'
});

// دوال لمعالجة الملفات
const handleFileUpload = (event, type) => {
    const file = event.target.files[0];
    if (file) {
        uploading.value[type] = true;
        form[`${type}_file`] = file;
        uploading.value[type] = false;
    }
};

const removeFile = (type) => {
    form[`${type}_file`] = null;
    const input = document.getElementById(`${type}_input`);
    if (input) input.value = '';
};

const deleteExistingDocument = async (type) => {
    if (confirm(`هل أنت متأكد من حذف ${documentTypes[type]?.name}؟`)) {
        deleting.value[type] = true;
        form[`delete_${type}`] = true;
        existingDocuments.value[type] = null;
        deleting.value[type] = false;
    }
};

const hasNewFile = (type) => {
    return form[`${type}_file`] !== null;
};

const getNewFileName = (type) => {
    const file = form[`${type}_file`];
    return file ? file.name : '';
};

const documentTypes = {
    license: { name: 'رخصة القيادة', icon: 'fas fa-id-card', color: 'blue' },
    guarantee: { name: 'ضمان السائق', icon: 'fas fa-file-invoice-dollar', color: 'green' },
    criminal_record: { name: 'شهادة لا سوابق', icon: 'fas fa-shield-alt', color: 'red' },
    contract: { name: 'عقد العمل', icon: 'fas fa-file-signature', color: 'purple' }
};

const getStatusText = (status) => {
    const statusMap = {
        'active': 'نشط',
        'inactive': 'غير نشط',
        'maintenance': 'تحت الصيانة'
    };
    return statusMap[status] || status;
};

const getImageUrl = (path) => {
    if (!path) return null;
    if (path.startsWith('http')) return path;
    return '/storage/' + path;
};

const photoPreview = ref(null);

watch(
    () => form.photo,
    (file) => {
        if (photoPreview.value) {
            URL.revokeObjectURL(photoPreview.value);
        }
        photoPreview.value = file ? URL.createObjectURL(file) : null;
    }
);

onUnmounted(() => {
    if (photoPreview.value) {
        URL.revokeObjectURL(photoPreview.value);
    }
});

const submit = () => {
    const formData = new FormData();
    formData.append('_method', 'PUT');
    formData.append('plate_number', form.plate_number);
    formData.append('capacity', form.capacity);
    formData.append('busAdmin_id', form.busAdmin_id);
    formData.append('bus_number', form.bus_number);
    formData.append('status', form.status);
    formData.append('driver_id', form.driver_id);
    formData.append('name', form.name);
    formData.append('email', form.email);
    formData.append('phone', form.phone);
    
    if (form.password) {
        formData.append('password', form.password);
    }
    
    if (form.photo) {
        formData.append('photo', form.photo);
    }
    
    if (form.license_file) {
        formData.append('license_file', form.license_file);
    }
    if (form.guarantee_file) {
        formData.append('guarantee_file', form.guarantee_file);
    }
    if (form.criminal_record_file) {
        formData.append('criminal_record_file', form.criminal_record_file);
    }
    if (form.contract_file) {
        formData.append('contract_file', form.contract_file);
    }
    
    if (form.delete_license) {
        formData.append('delete_license', '1');
    }
    if (form.delete_guarantee) {
        formData.append('delete_guarantee', '1');
    }
    if (form.delete_criminal_record) {
        formData.append('delete_criminal_record', '1');
    }
    if (form.delete_contract) {
        formData.append('delete_contract', '1');
    }
    
    form.post(route('buses.update', props.bus.id), {
        data: formData,
        headers: {
            'Content-Type': 'multipart/form-data'
        },
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {}
    });
};
</script>

<template>
    <Head title="تعديل بيانات الحافلة" />

    <DashboardLayouts>
        <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-blue-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
            
            <!-- Fixed Header -->
            <div class="fixed top-16 left-0 right-3 z-50 bg-gradient-to-r from-amber-600 to-orange-700 shadow-xl">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center py-4 sm:py-6">
                        <div>
                            <h2 class="font-bold text-xl sm:text-2xl text-white leading-tight flex items-center">
                                <span class="ml-3">✏️</span>
                                تعديل بيانات الحافلة
                            </h2>
                            <p class="text-amber-100 mt-1 text-sm">رقم اللوحة: {{ bus.plate_number }}</p>
                        </div>
                        <Link
                            :href="route('buses.show', bus.id)"
                            class="inline-flex items-center px-4 py-2 sm:px-5 sm:py-2.5 bg-white/20 backdrop-blur-sm text-white border border-white/30 rounded-xl font-medium text-sm hover:bg-white/30 hover:shadow-lg transition-all duration-300 hover:scale-105"
                        >
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            العودة للتفاصيل
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Scrollable Form Container with padding for fixed header -->
            <div class="pt-28 sm:pt-32 lg:pt-36 pb-8">
                <div dir="rtl" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    
                    <!-- بطاقة التعديل الرئيسية -->
                    <div class="bg-white/90 backdrop-blur-sm dark:bg-gray-800/90 rounded-2xl shadow-2xl overflow-hidden border border-gray-200/50 dark:border-gray-700/50">
                        
                        <!-- Form with max height and scroll -->
                        <div class="p-4 sm:p-6 lg:p-8 max-h-[calc(100vh-180px)] overflow-y-auto custom-scroll">
                            <form @submit.prevent="submit" enctype="multipart/form-data" class="space-y-8">
                                
                                <!-- معلومات الباص -->
                                <div>
                                    <div class="mb-6 pb-4 border-b border-gray-200 dark:border-gray-700">
                                        <h4 class="text-lg font-semibold text-gray-800 dark:text-white flex items-center">
                                            <span class="w-3 h-3 bg-gradient-to-r from-amber-500 to-orange-600 rounded-full ml-2"></span>
                                            معلومات الباص الأساسية
                                        </h4>
                                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">تعديل المعلومات الأساسية للحافلة</p>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                                        <!-- رقم لوحة الباص -->
                                        <div class="group">
                                            <InputLabel for="plate_number" value="رقم لوحة الباص" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <input
                                                id="plate_number"
                                                type="text"
                                                class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 rounded-xl transition-all duration-300"
                                                v-model="form.plate_number"
                                                required
                                            />
                                            <InputError class="mt-2" :message="form.errors.plate_number" />
                                        </div>

                                        <!-- رقم الباص -->
                                        <div class="group">
                                            <InputLabel for="bus_number" value="رقم الباص الداخلي" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <input
                                                id="bus_number"
                                                type="number"
                                                class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 rounded-xl transition-all duration-300"
                                                v-model="form.bus_number"
                                            />
                                            <InputError class="mt-2" :message="form.errors.bus_number" />
                                        </div>

                                        <!-- سعة الباص -->
                                        <div class="group">
                                            <InputLabel for="capacity" value="سعة الباص (راكب)" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <input
                                                id="capacity"
                                                type="number"
                                                class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 rounded-xl transition-all duration-300"
                                                v-model="form.capacity"
                                                required
                                                min="1"
                                                max="100"
                                            />
                                            <InputError class="mt-2" :message="form.errors.capacity" />
                                        </div>

                                        <!-- حالة الباص -->
                                        <div class="group">
                                            <InputLabel for="status" value="حالة الباص" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <select
                                                id="status"
                                                v-model="form.status"
                                                class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 rounded-xl bg-white dark:bg-gray-800"
                                            >
                                                <option value="active">🟢 نشط</option>
                                                <option value="inactive">🔴 غير نشط</option>
                                                <option value="maintenance">🟡 تحت الصيانة</option>
                                            </select>
                                            <InputError class="mt-2" :message="form.errors.status" />
                                        </div>

                                        <!-- مشرف الباص -->
                                        <div class="md:col-span-2 lg:col-span-4">
                                            <InputLabel for="busAdmin_id" value="مشرف الباص" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <select
                                                id="busAdmin_id"
                                                v-model="form.busAdmin_id"
                                                class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 rounded-xl bg-white dark:bg-gray-800"
                                            >
                                                <option value="">اختر مشرف الباص</option>
                                                <option v-for="supervisor in supervisors" :key="supervisor.id" :value="supervisor.id">
                                                    {{ supervisor.user?.name || supervisor.name }} - {{ supervisor.id }}
                                                </option>
                                            </select>
                                            <InputError class="mt-2" :message="form.errors.busAdmin_id" />
                                        </div>
                                    </div>
                                </div>

                                <!-- قسم السائق -->
                                <div class="mt-10 pt-8 border-t border-gray-200 dark:border-gray-700">
                                    <div class="mb-6">
                                        <h4 class="text-lg font-semibold text-gray-800 dark:text-white flex items-center">
                                            <span class="w-3 h-3 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full ml-2"></span>
                                            👤 معلومات السائق
                                        </h4>
                                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">تعديل بيانات السائق</p>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <!-- اسم السائق -->
                                        <div class="group">
                                            <InputLabel for="name" value="اسم السائق" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <input
                                                id="name"
                                                type="text"
                                                class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-blue-500 rounded-xl"
                                                v-model="form.name"
                                                required
                                            />
                                            <InputError :message="form.errors.name" />
                                        </div>

                                        <!-- البريد الإلكتروني -->
                                        <div class="group">
                                            <InputLabel for="email" value="البريد الإلكتروني" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <input
                                                id="email"
                                                type="email"
                                                class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-blue-500 rounded-xl"
                                                v-model="form.email"
                                                required
                                            />
                                            <InputError :message="form.errors.email" />
                                        </div>

                                        <!-- رقم الجوال -->
                                        <div class="group">
                                            <InputLabel for="phone" value="رقم الجوال" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <input
                                                id="phone"
                                                type="tel"
                                                class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-blue-500 rounded-xl"
                                                v-model="form.phone"
                                                required
                                            />
                                            <InputError :message="form.errors.phone" />
                                        </div>

                                        <!-- كلمة المرور (اختيارية) -->
                                        <div class="group">
                                            <InputLabel for="password" value="كلمة المرور الجديدة (اختياري)" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <input
                                                id="password"
                                                type="password"
                                                class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-blue-500 rounded-xl"
                                                v-model="form.password"
                                                placeholder="اتركه فارغاً إذا لم تريد التغيير"
                                            />
                                            <p class="text-xs text-gray-400 mt-1">اتركه فارغاً إذا لم ترد تغيير كلمة المرور</p>
                                            <InputError :message="form.errors.password" />
                                        </div>

                                        <!-- الصورة الشخصية -->
                                        <div class="group md:col-span-2">
                                            <InputLabel for="photo" value="الصورة الشخصية" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            
                                            <div class="mb-3 flex items-center gap-3">
                                                <img
                                                    v-if="photoPreview"
                                                    :src="photoPreview"
                                                    alt="معاينة الصورة الجديدة"
                                                    class="w-[40px] h-[40px] rounded-full object-cover border-2 border-blue-500"
                                                />
                                                <img
                                                    v-else-if="driver?.photo"
                                                    :src="getImageUrl(driver.photo)"
                                                    alt="الصورة الحالية"
                                                    class="w-[40px] h-[40px] rounded-full object-cover border-2 border-blue-500"
                                                />
                                                <span class="text-sm text-gray-500">الصورة الشخصية</span>
                                            </div>
                                            
                                            <input
                                                id="photo"
                                                type="file"
                                                accept="image/*"
                                                class="mt-1 block w-full pr-4 py-2 border-2 border-gray-300 rounded-xl"
                                                @input="form.photo = $event.target.files[0]"
                                            />
                                            <InputError :message="form.errors.photo" />
                                        </div>
                                    </div>
                                </div>

                                <!-- قسم وثائق السائق -->
                                <div class="mt-10 pt-8 border-t-2 border-dashed border-gray-300 dark:border-gray-600">
                                    <div class="mb-6">
                                        <h4 class="text-lg font-semibold text-gray-800 dark:text-white flex items-center">
                                            <span class="w-3 h-3 bg-gradient-to-r from-green-500 to-teal-600 rounded-full ml-2"></span>
                                            📎 وثائق السائق
                                        </h4>
                                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">تعديل الوثائق المرفقة للسائق</p>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        
                                        <!-- 1. رخصة القيادة -->
                                        <div class="border rounded-xl p-4 bg-gray-50 dark:bg-gray-800/50">
                                            <label class="block font-bold mb-2 text-gray-800 dark:text-white">
                                                <i class="fas fa-id-card text-blue-500 ml-2"></i>
                                                رخصة القيادة
                                            </label>
                                            
                                            <div v-if="existingDocuments.license && !form.delete_license" class="mb-3 p-3 bg-green-50 dark:bg-green-900/20 rounded-lg flex justify-between items-center">
                                                <div class="flex items-center gap-2">
                                                    <i class="fas fa-check-circle text-green-500"></i>
                                                    <span class="text-sm text-gray-600 dark:text-gray-300">{{ existingDocuments.license.file_name || 'ملف موجود' }}</span>
                                                </div>
                                                <button 
                                                    type="button"
                                                    @click="deleteExistingDocument('license')"
                                                    :disabled="deleting.license"
                                                    class="text-red-500 hover:text-red-700 text-sm"
                                                >
                                                    <i class="fas fa-trash" :class="{'animate-pulse': deleting.license}"></i>
                                                    حذف
                                                </button>
                                            </div>
                                            
                                            <div class="mt-2">
                                                <input
                                                    :id="'license_input'"
                                                    type="file"
                                                    accept="image/*,application/pdf"
                                                    class="w-full text-sm"
                                                    @change="handleFileUpload($event, 'license')"
                                                />
                                                <div v-if="uploading.license" class="text-blue-500 text-sm mt-1">
                                                    <i class="fas fa-spinner fa-spin"></i> جاري الرفع...
                                                </div>
                                                <div v-if="hasNewFile('license')" class="mt-2 text-green-600 text-sm flex items-center justify-between">
                                                    <span>✅ {{ getNewFileName('license') }}</span>
                                                    <button type="button" @click="removeFile('license')" class="text-red-500">✖</button>
                                                </div>
                                            </div>
                                            <p class="text-gray-400 text-xs mt-2">يسمح: JPG, PNG, PDF | حد أقصى 5MB</p>
                                        </div>

                                        <!-- 2. ضمان السائق -->
                                        <div class="border rounded-xl p-4 bg-gray-50 dark:bg-gray-800/50">
                                            <label class="block font-bold mb-2 text-gray-800 dark:text-white">
                                                <i class="fas fa-file-invoice-dollar text-green-500 ml-2"></i>
                                                ضمان السائق
                                            </label>
                                            
                                            <div v-if="existingDocuments.guarantee && !form.delete_guarantee" class="mb-3 p-3 bg-green-50 dark:bg-green-900/20 rounded-lg flex justify-between items-center">
                                                <div class="flex items-center gap-2">
                                                    <i class="fas fa-check-circle text-green-500"></i>
                                                    <span class="text-sm text-gray-600 dark:text-gray-300">{{ existingDocuments.guarantee.file_name || 'ملف موجود' }}</span>
                                                </div>
                                                <button 
                                                    type="button"
                                                    @click="deleteExistingDocument('guarantee')"
                                                    class="text-red-500 hover:text-red-700 text-sm"
                                                >
                                                    <i class="fas fa-trash"></i> حذف
                                                </button>
                                            </div>
                                            
                                            <div class="mt-2">
                                                <input
                                                    :id="'guarantee_input'"
                                                    type="file"
                                                    accept="image/*,application/pdf"
                                                    class="w-full text-sm"
                                                    @change="handleFileUpload($event, 'guarantee')"
                                                />
                                                <div v-if="uploading.guarantee" class="text-blue-500 text-sm mt-1">
                                                    <i class="fas fa-spinner fa-spin"></i> جاري الرفع...
                                                </div>
                                                <div v-if="hasNewFile('guarantee')" class="mt-2 text-green-600 text-sm flex items-center justify-between">
                                                    <span>✅ {{ getNewFileName('guarantee') }}</span>
                                                    <button type="button" @click="removeFile('guarantee')" class="text-red-500">✖</button>
                                                </div>
                                            </div>
                                            <p class="text-gray-400 text-xs mt-2">يسمح: JPG, PNG, PDF | حد أقصى 5MB</p>
                                        </div>

                                        <!-- 3. شهادة لا سوابق -->
                                        <div class="border rounded-xl p-4 bg-gray-50 dark:bg-gray-800/50">
                                            <label class="block font-bold mb-2 text-gray-800 dark:text-white">
                                                <i class="fas fa-shield-alt text-red-500 ml-2"></i>
                                                شهادة لا سوابق
                                            </label>
                                            
                                            <div v-if="existingDocuments.criminal_record && !form.delete_criminal_record" class="mb-3 p-3 bg-green-50 dark:bg-green-900/20 rounded-lg flex justify-between items-center">
                                                <div class="flex items-center gap-2">
                                                    <i class="fas fa-check-circle text-green-500"></i>
                                                    <span class="text-sm text-gray-600 dark:text-gray-300">{{ existingDocuments.criminal_record.file_name || 'ملف موجود' }}</span>
                                                </div>
                                                <button 
                                                    type="button"
                                                    @click="deleteExistingDocument('criminal_record')"
                                                    class="text-red-500 hover:text-red-700 text-sm"
                                                >
                                                    <i class="fas fa-trash"></i> حذف
                                                </button>
                                            </div>
                                            
                                            <div class="mt-2">
                                                <input
                                                    :id="'criminal_record_input'"
                                                    type="file"
                                                    accept="image/*,application/pdf"
                                                    class="w-full text-sm"
                                                    @change="handleFileUpload($event, 'criminal_record')"
                                                />
                                                <div v-if="uploading.criminal_record" class="text-blue-500 text-sm mt-1">
                                                    <i class="fas fa-spinner fa-spin"></i> جاري الرفع...
                                                </div>
                                                <div v-if="hasNewFile('criminal_record')" class="mt-2 text-green-600 text-sm flex items-center justify-between">
                                                    <span>✅ {{ getNewFileName('criminal_record') }}</span>
                                                    <button type="button" @click="removeFile('criminal_record')" class="text-red-500">✖</button>
                                                </div>
                                            </div>
                                            <p class="text-gray-400 text-xs mt-2">يسمح: JPG, PNG, PDF | حد أقصى 5MB</p>
                                        </div>

                                        <!-- 4. عقد العمل -->
                                        <div class="border rounded-xl p-4 bg-gray-50 dark:bg-gray-800/50">
                                            <label class="block font-bold mb-2 text-gray-800 dark:text-white">
                                                <i class="fas fa-file-signature text-purple-500 ml-2"></i>
                                                عقد العمل
                                            </label>
                                            
                                            <div v-if="existingDocuments.contract && !form.delete_contract" class="mb-3 p-3 bg-green-50 dark:bg-green-900/20 rounded-lg flex justify-between items-center">
                                                <div class="flex items-center gap-2">
                                                    <i class="fas fa-check-circle text-green-500"></i>
                                                    <span class="text-sm text-gray-600 dark:text-gray-300">{{ existingDocuments.contract.file_name || 'ملف موجود' }}</span>
                                                </div>
                                                <button 
                                                    type="button"
                                                    @click="deleteExistingDocument('contract')"
                                                    class="text-red-500 hover:text-red-700 text-sm"
                                                >
                                                    <i class="fas fa-trash"></i> حذف
                                                </button>
                                            </div>
                                            
                                            <div class="mt-2">
                                                <input
                                                    :id="'contract_input'"
                                                    type="file"
                                                    accept="image/*,application/pdf"
                                                    class="w-full text-sm"
                                                    @change="handleFileUpload($event, 'contract')"
                                                />
                                                <div v-if="uploading.contract" class="text-blue-500 text-sm mt-1">
                                                    <i class="fas fa-spinner fa-spin"></i> جاري الرفع...
                                                </div>
                                                <div v-if="hasNewFile('contract')" class="mt-2 text-green-600 text-sm flex items-center justify-between">
                                                    <span>✅ {{ getNewFileName('contract') }}</span>
                                                    <button type="button" @click="removeFile('contract')" class="text-red-500">✖</button>
                                                </div>
                                            </div>
                                            <p class="text-gray-400 text-xs mt-2">يسمح: JPG, PNG, PDF | حد أقصى 5MB</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- أزرار الإرسال -->
                                <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex flex-col sm:flex-row items-center justify-end gap-3 sm:space-x-4 rtl:space-x-reverse">
                                        <Link
                                            :href="route('buses.show', bus.id)"
                                            class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-800 rounded-xl font-semibold text-gray-700 dark:text-gray-300 hover:shadow-lg hover:scale-105 transition-all duration-300"
                                        >
                                            <i class="fas fa-times ml-2"></i>
                                            إلغاء
                                        </Link>

                                        <PrimaryButton
                                            :class="{ 'opacity-25': form.processing }"
                                            :disabled="form.processing"
                                            class="w-full sm:w-auto px-8 py-3 text-lg rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 border-none"
                                        >
                                            <span v-if="form.processing" class="flex items-center justify-center">
                                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                جاري الحفظ...
                                            </span>
                                            <span v-else class="flex items-center justify-center">
                                                <i class="fas fa-save ml-2"></i>
                                                تحديث البيانات
                                            </span>
                                        </PrimaryButton>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- معلومات توجيهية -->
                    <div class="mt-6 p-6 bg-gradient-to-r from-amber-50 to-orange-50 dark:from-gray-800 dark:to-gray-900 rounded-2xl border border-amber-100 dark:border-gray-700 shadow-lg">
                        <div class="flex items-start gap-4">
                            <div class="p-2 bg-amber-100 dark:bg-amber-900 rounded-lg">
                                <i class="fas fa-lightbulb text-amber-600 dark:text-amber-400 text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800 dark:text-white">نصائح مهمة للتعديل</h4>
                                <ul class="mt-2 text-gray-600 dark:text-gray-300 text-sm space-y-1">
                                    <li class="flex items-center gap-2">
                                        <i class="fas fa-check-circle text-green-500 text-xs"></i>
                                        يمكنك تعديل رقم اللوحة مع مراعاة عدم تكراره
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <i class="fas fa-check-circle text-green-500 text-xs"></i>
                                        إذا لم ترد تغيير كلمة المرور اترك الحقل فارغاً
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <i class="fas fa-check-circle text-green-500 text-xs"></i>
                                        لرفع وثيقة جديدة اضغط على اختيار ملف، وسيتم استبدال القديمة تلقائياً
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <i class="fas fa-check-circle text-green-500 text-xs"></i>
                                        يمكنك حذف أي وثيقة موجودة بالضغط على زر حذف
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<style scoped>
.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 300ms;
}

input:focus, select:focus {
    outline: none;
}

/* Custom scrollbar for the form */
.custom-scroll {
    scrollbar-width: thin;
    scrollbar-color: #c1c1c1 #f1f1f1;
}

.custom-scroll::-webkit-scrollbar {
    width: 6px;
}

.custom-scroll::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.custom-scroll::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}

.custom-scroll::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>