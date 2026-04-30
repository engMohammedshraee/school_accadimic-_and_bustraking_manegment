<!-- resources/js/Pages/Buses/Create.vue -->
<script setup>
import { ref, computed, watch, onUnmounted } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    supervisors: Array,
    status: String
});

// متغيرات لعرض حالة رفع الملفات
const uploading = ref({
    license: false,
    guarantee: false,
    criminal_record: false,
    contract: false
});

const form = useForm({
    // بيانات الباص
    plate_number: "",
    capacity: "",
    busAdmin_id: "",
    
    // بيانات السائق
    name: "",
    email: "",
    phone: "",
    password: "",
    photo: null,
    
    // المرفقات الأربعة (الوثائق)
    license_file: null,      // رخصة القيادة
    guarantee_file: null,    // ضمان السائق
    criminal_record_file: null, // شهادة لا سوابق
    contract_file: null      // عقد العمل
});

const previewUrls = ref({
    license: null,
    guarantee: null,
    criminal_record: null,
    contract: null
});

const isImageFile = (file) => file && file.type.startsWith('image/');

// دوال لمعالجة الملفات
const handleFileUpload = (event, type) => {
    const file = event.target.files[0];
    if (file) {
        uploading.value[type] = true;
        form[`${type}_file`] = file;

        if (previewUrls.value[type]) {
            URL.revokeObjectURL(previewUrls.value[type]);
        }
        previewUrls.value[type] = isImageFile(file) ? URL.createObjectURL(file) : null;

        uploading.value[type] = false;
    }
};

// إزالة ملف
const removeFile = (type) => {
    form[`${type}_file`] = null;
    if (previewUrls.value[type]) {
        URL.revokeObjectURL(previewUrls.value[type]);
        previewUrls.value[type] = null;
    }
    const input = document.getElementById(`${type}_input`);
    if (input) input.value = '';
};

// دالة التحقق من وجود ملف
const hasFile = (type) => {
    return form[`${type}_file`] !== null;
};

// دالة الحصول على اسم الملف
const getFileName = (type) => {
    const file = form[`${type}_file`];
    return file ? file.name : '';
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
    // تحويل الملفات إلى FormData للرفع
    const formData = new FormData();
    
    // إضافة البيانات النصية
    formData.append('plate_number', form.plate_number);
    formData.append('capacity', form.capacity);
    formData.append('busAdmin_id', form.busAdmin_id);
    formData.append('name', form.name);
    formData.append('email', form.email);
    formData.append('phone', form.phone);
    formData.append('password', form.password);
    
    // إضافة الصورة الشخصية إن وجدت
    if (form.photo) {
        formData.append('photo', form.photo);
    }
    
    // إضافة المرفقات الأربعة إن وجدت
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
    
    // إرسال البيانات كـ FormData
    form.post(route('buses.store'), {
        data: formData,
        headers: {
            'Content-Type': 'multipart/form-data'
        },
        forceFormData: true
    });
};
</script>

<template>
    <Head title="إنشاء حافلة جديدة" />

    <DashboardLayouts>
        <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-blue-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 shadow-xl">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center py-6">
                        <div>
                            <h2 class="font-bold text-2xl text-white leading-tight flex items-center">
                                <span class="ml-3">🚌</span>
                                إنشاء حافلة جديدة
                            </h2>
                            <p class="text-blue-100 mt-1">أضف حافلة جديدة مع وثائق السائق</p>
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

            <!-- Form Container -->
            <div class="py-2">
                <div dir="rtl" class="mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="bg-white/90 backdrop-blur-sm dark:bg-gray-800/90 rounded-2xl shadow-2xl overflow-hidden border border-gray-200/50 dark:border-gray-700/50">
                        
                        <!-- Form -->
                        <div class="p-2">
                            <form @submit.prevent="submit" enctype="multipart/form-data" class="space-y-8">
                                <!-- معلومات الباص -->
                                <div>
                                    <div class="mb-6 pb-4 border-b border-gray-200 dark:border-gray-700">
                                        <h4 class="text-lg font-semibold text-gray-800 dark:text-white flex items-center">
                                            <span class="w-3 h-3 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full ml-2"></span>
                                            معلومات الباص الأساسية
                                        </h4>
                                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">المعلومات الأساسية للحافلة</p>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <!-- رقم لوحة الباص -->
                                        <div class="group">
                                            <InputLabel for="plate_number" value="رقم لوحة الباص" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <div class="relative">
                                                <input
                                                    id="plate_number"
                                                    type="text"
                                                    class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-green-500 rounded-xl"
                                                    v-model="form.plate_number"
                                                    required
                                                />
                                            </div>
                                            <InputError class="mt-2" :message="form.errors.plate_number" />
                                        </div>

                                        <!-- سعة الباص -->
                                        <div class="group">
                                            <InputLabel for="capacity" value="سعة الباص (راكب)" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <div class="relative">
                                                <input
                                                    id="capacity"
                                                    type="number"
                                                    class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-purple-500 rounded-xl"
                                                    v-model="form.capacity"
                                                    required
                                                    min="1"
                                                    max="100"
                                                />
                                            </div>
                                            <InputError class="mt-2" :message="form.errors.capacity" />
                                        </div>

                                        <!-- مشرف الباص -->
                                        <div class="group">
                                            <InputLabel for="busAdmin_id" value="مشرف الباص" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <div class="relative">
                                                <select
                                                    id="busAdmin_id"
                                                    v-model="form.busAdmin_id"
                                                    class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-amber-500 rounded-xl bg-white dark:bg-gray-800"
                                                    required
                                                >
                                                    <option value="">اختر مشرف الباص</option>
                                                    <option v-for="supervisor in supervisors" :key="supervisor.id" :value="supervisor.id">
                                                        {{ supervisor.user.name }}
                                                    </option>
                                                </select>
                                            </div>
                                            <InputError class="mt-2" :message="form.errors.busAdmin_id" />
                                        </div>
                                    </div>
                                </div>

                                <!-- قسم السائق -->
                                <div class="mt-10 pt-8 border-t border-gray-200 dark:border-gray-700">
                                    <div class="mb-6">
                                        <h4 class="text-lg font-semibold text-gray-800 dark:text-white flex items-center">
                                            <span class="w-3 h-3 bg-gradient-to-r from-orange-500 to-red-600 rounded-full ml-2"></span>
                                            معلومات السائق
                                        </h4>
                                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">بيانات السائق وحسابه</p>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <!-- اسم السائق -->
                                        <div class="group">
                                            <InputLabel for="name" value="اسم السائق" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <input
                                                id="name"
                                                type="text"
                                                class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 rounded-xl"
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
                                                class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 rounded-xl"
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
                                                class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 rounded-xl"
                                                v-model="form.phone"
                                                required
                                            />
                                            <InputError :message="form.errors.phone" />
                                        </div>

                                        <!-- كلمة المرور -->
                                        <div class="group">
                                            <InputLabel for="password" value="كلمة المرور" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <input
                                                id="password"
                                                type="password"
                                                class="mt-1 block w-full pr-4 py-3 border-2 border-gray-300 rounded-xl"
                                                v-model="form.password"
                                                required
                                            />
                                            <InputError :message="form.errors.password" />
                                        </div>

                                        <!-- الصورة الشخصية -->
                                        <div class="group">
                                            <InputLabel for="photo" value="الصورة الشخصية" class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <input
                                                id="photo"
                                                type="file"
                                                accept="image/*"
                                                class="mt-1 block w-full pr-4 py-2 border-2 border-gray-300 rounded-xl"
                                                @input="form.photo = $event.target.files[0]"
                                            />
                                            <InputError :message="form.errors.photo" />
                                            <div v-if="photoPreview" class="mt-3">
                                                <img
                                                    :src="photoPreview"
                                                    alt="معاينة الصورة"
                                                    class="w-[40px] h-[40px] object-cover rounded-full border border-gray-300"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- قسم وثائق السائق (المرفقات الأربعة) -->
                                <div class="mt-10 pt-8 border-t-2 border-dashed border-gray-300 dark:border-gray-600">
                                    <div class="mb-6">
                                        <h4 class="text-lg font-semibold text-gray-800 dark:text-white flex items-center">
                                            <span class="w-3 h-3 bg-gradient-to-r from-green-500 to-teal-600 rounded-full ml-2"></span>
                                            📎 وثائق السائق
                                        </h4>
                                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">الوثائق المطلوبة للسائق (صورة أو PDF)</p>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <!-- 1. رخصة القيادة -->
                                        <div class="border rounded-xl p-4 bg-gray-50 dark:bg-gray-800/50">
                                            <label class="block font-bold mb-2 text-gray-800 dark:text-white">
                                                🚗 رخصة القيادة
                                                <span class="text-red-500 text-sm">*</span>
                                            </label>
                                            <div class="flex items-center gap-3">
                                                <input
                                                    :id="'license_input'"
                                                    type="file"
                                                    accept="image/*,application/pdf"
                                                    class="flex-1 text-sm"
                                                    @change="handleFileUpload($event, 'license')"
                                                />
                                                <div v-if="uploading.license" class="text-blue-500">
                                                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div v-if="hasFile('license')" class="mt-2 text-green-600 text-sm flex items-center justify-between">
                                                <span>✅ {{ getFileName('license') }}</span>
                                                <button type="button" @click="removeFile('license')" class="text-red-500 hover:text-red-700">✖</button>
                                            </div>
                                            <div v-if="previewUrls.license" class="mt-3">
                                                <img
                                                    :src="previewUrls.license"
                                                    alt="معاينة رخصة القيادة"
                                                    class="w-[40px] h-[40px] object-cover rounded-xl border border-gray-300"
                                                />
                                            </div>
                                            <p class="text-gray-400 text-xs mt-2">يسمح: JPG, PNG, PDF | حد أقصى 5MB</p>
                                        </div>

                                        <!-- 2. ضمان السائق -->
                                        <div class="border rounded-xl p-4 bg-gray-50 dark:bg-gray-800/50">
                                            <label class="block font-bold mb-2 text-gray-800 dark:text-white">
                                                💰 ضمان السائق
                                                <span class="text-red-500 text-sm">*</span>
                                            </label>
                                            <div class="flex items-center gap-3">
                                                <input
                                                    :id="'guarantee_input'"
                                                    type="file"
                                                    accept="image/*,application/pdf"
                                                    class="flex-1 text-sm"
                                                    @change="handleFileUpload($event, 'guarantee')"
                                                />
                                                <div v-if="uploading.guarantee" class="text-blue-500">
                                                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div v-if="hasFile('guarantee')" class="mt-2 text-green-600 text-sm flex items-center justify-between">
                                                <span>✅ {{ getFileName('guarantee') }}</span>
                                                <button type="button" @click="removeFile('guarantee')" class="text-red-500 hover:text-red-700">✖</button>
                                            </div>
                                            <div v-if="previewUrls.guarantee" class="mt-3">
                                                <img
                                                    :src="previewUrls.guarantee"
                                                    alt="معاينة ضمان السائق"
                                                    class="w-[40px] h-[40px] object-cover rounded-xl border border-gray-300"
                                                />
                                            </div>
                                            <p class="text-gray-400 text-xs mt-2">يسمح: JPG, PNG, PDF | حد أقصى 5MB</p>
                                        </div>

                                        <!-- 3. شهادة لا سوابق -->
                                        <div class="border rounded-xl p-4 bg-gray-50 dark:bg-gray-800/50">
                                            <label class="block font-bold mb-2 text-gray-800 dark:text-white">
                                                🔒 شهادة لا سوابق (الأمن)
                                                <span class="text-red-500 text-sm">*</span>
                                            </label>
                                            <div class="flex items-center gap-3">
                                                <input
                                                    :id="'criminal_record_input'"
                                                    type="file"
                                                    accept="image/*,application/pdf"
                                                    class="flex-1 text-sm"
                                                    @change="handleFileUpload($event, 'criminal_record')"
                                                />
                                                <div v-if="uploading.criminal_record" class="text-blue-500">
                                                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div v-if="hasFile('criminal_record')" class="mt-2 text-green-600 text-sm flex items-center justify-between">
                                                <span>✅ {{ getFileName('criminal_record') }}</span>
                                                <button type="button" @click="removeFile('criminal_record')" class="text-red-500 hover:text-red-700">✖</button>
                                            </div>
                                            <div v-if="previewUrls.criminal_record" class="mt-3">
                                                <img
                                                    :src="previewUrls.criminal_record"
                                                    alt="معاينة شهادة لا سوابق"
                                                    class="w-[40px] h-[40px] object-cover rounded-xl border border-gray-300"
                                                />
                                            </div>
                                            <p class="text-gray-400 text-xs mt-2">يسمح: JPG, PNG, PDF | حد أقصى 5MB</p>
                                        </div>

                                        <!-- 4. عقد العمل -->
                                        <div class="border rounded-xl p-4 bg-gray-50 dark:bg-gray-800/50">
                                            <label class="block font-bold mb-2 text-gray-800 dark:text-white">
                                                📄 عقد العمل مع المدرسة
                                                <span class="text-red-500 text-sm">*</span>
                                            </label>
                                            <div class="flex items-center gap-3">
                                                <input
                                                    :id="'contract_input'"
                                                    type="file"
                                                    accept="image/*,application/pdf"
                                                    class="flex-1 text-sm"
                                                    @change="handleFileUpload($event, 'contract')"
                                                />
                                                <div v-if="uploading.contract" class="text-blue-500">
                                                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div v-if="hasFile('contract')" class="mt-2 text-green-600 text-sm flex items-center justify-between">
                                                <span>✅ {{ getFileName('contract') }}</span>
                                                <button type="button" @click="removeFile('contract')" class="text-red-500 hover:text-red-700">✖</button>
                                            </div>
                                            <div v-if="previewUrls.contract" class="mt-3">
                                                <img
                                                    :src="previewUrls.contract"
                                                    alt="معاينة عقد العمل"
                                                    class="w-[40px] h-[40px] object-cover rounded-xl border border-gray-300"
                                                />
                                            </div>
                                            <p class="text-gray-400 text-xs mt-2">يسمح: JPG, PNG, PDF | حد أقصى 5MB</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- أزرار الإرسال -->
                                <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center justify-end space-x-4 rtl:space-x-reverse">
                                        <Link
                                            :href="route('buses.index')"
                                            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-800 rounded-xl font-semibold text-gray-700 dark:text-gray-300 hover:shadow-lg hover:scale-105 transition-all duration-300"
                                        >
                                            إلغاء
                                        </Link>

                                        <PrimaryButton
                                            :class="{ 'opacity-25': form.processing }"
                                            :disabled="form.processing"
                                            class="px-8 py-3 text-lg rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 bg-gradient-to-r from-blue-500 to-indigo-600"
                                        >
                                            <span v-if="form.processing" class="flex items-center">
                                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                جاري الحفظ...
                                            </span>
                                            <span v-else class="flex items-center">
                                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                حفظ الباص والوثائق
                                            </span>
                                        </PrimaryButton>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>