<script setup>
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue';
import Banner from '@/Components/Banner.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    school_info: Object
});
const form = useForm({

    name: props.school_info.name || '',
    email: props.school_info.email || '',
    // password: '',
    phone: props.school_info.phone || '',
    addres: props.school_info.addres || '',
    longitude: props.school_info.longitude || '',
    latitude: props.school_info.latitude || '',
    logo_image: null,
    current_session: props.school_info.current_session || '',
    academic_year: props.school_info.current_session || '',
    start_first_term: props.school_info.start_first_term || '',
    end_first_term: props.school_info.end_first_term || '',
    start_second_term: props.school_info.start_second_term || '',
    end_second_term: props.school_info.end_second_term || '',
    _method: 'PUT'
});
const updateSettings = () => {
    form.post(route('settings.update', props.school_info.id, {
        preserveState: true,
        preserveScroll: true
    }));
};

const handleLogoUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.logo_image = file;
        // عرض الصورة المختارة
        const reader = new FileReader();
        reader.onload = (e) => {
            document.getElementById('logo-preview').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};
const getCurrentLocation = () => {
    if (!navigator.geolocation) {
        ElMessage.error('المتصفح لا يدعم تحديد الموقع');
        return;
    }

    navigator.geolocation.getCurrentPosition(
        (position) => {
            form.latitude = position.coords.latitude;
            form.longitude = position.coords.longitude;

            ElMessage.success('تم الحصول على الموقع الحالي بنجاح');
        },
        (error) => {
            console.log(error);

            switch (error.code) {
                case error.PERMISSION_DENIED:
                    ElMessage.error('تم رفض إذن الوصول للموقع');
                    break;

                case error.POSITION_UNAVAILABLE:
                    ElMessage.error('الموقع غير متاح');
                    break;

                case error.TIMEOUT:
                    ElMessage.error('انتهت مهلة الحصول على الموقع');
                    break;

                default:
                    ElMessage.error('حدث خطأ أثناء الحصول على الموقع');
            }
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0,
        }
    );
};
</script>

<template>

    <Head title="صفحة الاعدادات" />
    <DashboardLayouts>
        <Banner />

        <!-- Main Content -->
        <el-scrollbar height="700px">
            <div dir="rtl" class="py-6 px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">إعدادات المدرسة</h1>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">إدارة المعلومات الأساسية والفصول الدراسية للمدرسة
                    </p>
                </div>

                <!-- Settings Form -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left Column - School  school_infoo -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- School Basic  school_infoormation Card -->
                        <div
                            class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-lg">
                                    <el-icon class="text-blue-600 dark:text-blue-300 text-xl">
                                        <School />
                                    </el-icon>
                                </div>
                                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">المعلومات الأساسية</h2>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- School Name -->
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        اسم المدرسة
                                    </label>
                                    <div class="relative">
                                        <el-icon
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                                            <User />
                                        </el-icon>
                                        <input v-model="form.name" type="text"
                                            class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pr-10 p-3"
                                            placeholder="أدخل اسم المدرسة">
                                    </div>
                                    <p v-if="form.errors.name" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                        {{ form.errors.name }}
                                    </p>
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        البريد الإلكتروني
                                    </label>
                                    <div class="relative">
                                        <el-icon
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                                            <Message />
                                        </el-icon>
                                        <input v-model="form.email" type="email"
                                            class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pr-10 p-3"
                                            placeholder="school@example.com">
                                    </div>
                                    <p v-if="form.errors.email" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                        {{ form.errors.email }}
                                    </p>
                                </div>

                                <!-- Phone -->
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        رقم الهاتف
                                    </label>
                                    <div class="relative">
                                        <el-icon
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                                            <Phone />
                                        </el-icon>
                                        <input v-model="form.phone" type="tel"
                                            class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pr-10 p-3"
                                            placeholder="+966 5X XXX XXXX">
                                    </div>
                                    <p v-if="form.errors.phone" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                        {{ form.errors.phone }}
                                    </p>
                                </div>

                                <!-- Password -->
                                <!-- <div>
                                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    كلمة المرور الجديدة
                                </label>
                                <div class="relative">
                                    <el-icon class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                                        <Lock />
                                    </el-icon>
                                    <input 
                                        v-model="form.password"
                                        type="password" 
                                        class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pr-10 p-3"
                                        placeholder="اتركها فارغة إذا لم ترد التغيير"
                                    >
                                </div>
                            </div> -->

                                <!-- addres -->
                                <div class="md:col-span-2">
                                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        العنوان
                                    </label>
                                    <div class="relative">
                                        <el-icon class="absolute right-3 top-3 text-gray-400">
                                            <Location />
                                        </el-icon>
                                        <textarea v-model="form.addres" rows="2"
                                            class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pr-10 p-3"
                                            placeholder="أدخل العنوان الكامل للمدرسة"></textarea>
                                    </div>
                                    <p v-if="form.errors.addres" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                        {{ form.errors.addres }}
                                    </p>
                                </div>

                                <!-- Coordinates -->
                                <div class=" flex md:col-span-3 gap-5">
                                    <div class="h-20 w-40 bg-blue-500 text-white items-center">
                                        <button type="button" @click="getCurrentLocation"
                                            class="block font-medium dark:text-white text-center m-auto p-4 w-full h-full">
                                            اضغط للحصول على الموقع الحالي
                                        </button>
                                    </div>
                                    <div>
                                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            خط الطول (Longitude)
                                        </label>
                                        <input v-model="form.longitude" 
                                            class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3"
                                            placeholder="مثال: 46.6753">
                                    </div>

                                    <div>
                                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                            خط العرض (Latitude)
                                        </label>
                                        <input v-model="form.latitude" 
                                            class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3"
                                            placeholder="مثال: 24.7136">
                                    </div>

                                </div>


                            </div>
                        </div>

                        <!-- Academic Terms Card -->
                        <div
                            class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="p-3 bg-green-100 dark:bg-green-900 rounded-lg">
                                    <el-icon class="text-green-600 dark:text-green-300 text-xl">
                                        <Calendar />
                                    </el-icon>
                                </div>
                                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">الفصول الدراسية</h2>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Current Session -->
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        العام الدراسي

                                    </label>
                                    <input v-model="form.current_session" type="text"
                                        class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3"
                                        placeholder="مثال: 2023-2024">
                                </div>
                                <div>
                                    <label class="font-medium text-indigo-600 block mb-1">
                                        الاعوام الدراسية <span class="text-red-600">*</span>
                                    </label>

                                    <el-select v-model="form.academic_year" filterable
                                        class="w-full border-2 text-indigo-600 rounded-lg">
                                        <el-option v-for="year in props.school_info.settings" :key="year.id"
                                            :label="year.accadimic_year" :value="year.accadimic_year" />
                                    </el-select>

                                    <div class="text-red-500 text-sm mt-1">
                                        {{ form.errors.academic_year }}
                                    </div>
                                </div>
                                <!-- <div>
                                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                                السنة الدراسية الحالية 
                                </label>
                                <input 
                                    v-model="form.current_session"
                                    type="text" 
                                    class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3"
                                >
                            </div> -->



                                <!-- First Term -->
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        بداية الفصل الأول
                                    </label>
                                    <input v-model="form.start_first_term" type="date"
                                        class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3">
                                </div>

                                <div>
                                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        نهاية الفصل الأول
                                    </label>
                                    <input v-model="form.end_first_term" type="date"
                                        class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3">
                                </div>

                                <!-- Second Term -->
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        بداية الفصل الثاني
                                    </label>
                                    <input v-model="form.start_second_term" type="date"
                                        class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3">
                                </div>

                                <div>
                                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                        نهاية الفصل الثاني
                                    </label>
                                    <input v-model="form.end_second_term" type="date"
                                        class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Logo & Actions -->
                    <div class="space-y-6">
                        <!-- Logo Upload Card -->
                        <div
                            class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="p-3 bg-purple-100 dark:bg-purple-900 rounded-lg">
                                    <el-icon class="text-purple-600 dark:text-purple-300 text-xl">
                                        <Picture />
                                    </el-icon>
                                </div>
                                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">شعار المدرسة</h2>
                            </div>

                            <!-- Logo Preview -->
                            <div class="mb-6">
                                <div
                                    class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-2xl p-8 text-center bg-gray-50 dark:bg-gray-900/50">
                                    <img :src="school_info.logo_image
                                        ? '/storage/' +
                                        school_info.logo_image
                                        : '/images/default-avatar.png'
                                        " id="logo-preview" alt="شعار المدرسة"
                                        class="mx-auto h-40 w-40 object-contain rounded-lg">
                                    <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                                        الشعار الحالي للمدرسة
                                    </p>
                                </div>
                            </div>

                            <!-- Upload Button -->
                            <div>
                                <label
                                    class="flex flex-col items-center justify-center w-full p-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-2xl cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <el-icon class="text-3xl text-gray-400 mb-3">
                                            <Upload />
                                        </el-icon>
                                        <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                            <span class="font-semibold">انقر للرفع</span> أو اسحب وأفلت
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            PNG, JPG, SVG (الحد الأقصى: 2MB)
                                        </p>
                                    </div>
                                    <input type="file" class="hidden" accept="image/*" @change="handleLogoUpload">
                                </label>
                            </div>

                            <p v-if="form.errors.logo_image" class="mt-2 text-sm text-red-600 dark:text-red-400">
                                {{ form.errors.logo_image }}
                            </p>
                        </div>

                        <!-- Actions Card -->
                        <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl shadow-lg p-6 text-white">
                            <div class="mb-6">
                                <h3 class="text-xl font-semibold mb-2">تحديث الإعدادات</h3>
                                <p class="text-blue-100 text-sm">
                                    احفظ التغييرات لتطبيقها على النظام
                                </p>
                            </div>

                            <!-- Progress Indicator -->
                            <div class="mb-6">
                                <div class="flex justify-between text-sm mb-1">
                                    <span>اكتمال البيانات</span>
                                    <span>{{Math.min(100, (Object.keys(form.data()).filter(k => form[k] &&
                                        form[k].toString().trim()).length / Object.keys(form.data()).length) *
                                        100).toFixed(0)}}%</span>
                                </div>
                                <div class="w-full bg-white/20 rounded-full h-2">
                                    <div class="bg-white h-2 rounded-full transition-all duration-500"
                                        :style="{ width: `${Math.min(100, (Object.keys(form.data()).filter(k => form[k] && form[k].toString().trim()).length / Object.keys(form.data()).length) * 100)}%` }">
                                    </div>
                                </div>
                            </div>

                            <!-- Save Button -->
                            <button @click="updateSettings" :disabled="form.processing"
                                class="w-full flex items-center justify-center gap-2 bg-white text-blue-600 hover:bg-gray-100 font-semibold py-3 px-4 rounded-xl transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed">
                                <el-icon v-if="!form.processing">
                                    <Save />
                                </el-icon>
                                <span v-if="form.processing">جاري الحفظ...</span>
                                <span v-else>حفظ التغييرات</span>
                            </button>

                            <!-- Tips -->
                            <div class="mt-6 pt-6 border-t border-white/20">
                                <h4 class="font-medium mb-2">نصائح:</h4>
                                <ul class="text-sm text-blue-100 space-y-1">
                                    <li>• تأكد من صحة التواريخ الدراسية</li>
                                    <li>• استخدم صورة شعار عالية الجودة</li>
                                    <li>• تحديث كلمة المرور بشكل دوري</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Errors Summary -->
                <div v-if="Object.keys(form.errors).length > 0" class="mt-6">
                    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800 dark:text-red-300">يرجى تصحيح الأخطاء
                                    التالية:</h3>
                                <div class="mt-2 text-sm text-red-700 dark:text-red-400">
                                    <ul class="list-disc list-inside space-y-1">
                                        <li v-for="(error, field) in form.errors" :key="field">
                                            {{ error }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </el-scrollbar>

    </DashboardLayouts>
</template>

<style scoped>
/* Custom styles for better visual appeal */
input,
textarea {
    transition: all 0.3s ease;
}

input:focus,
textarea:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Smooth transitions for interactive elements */
button {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Card hover effects */
.bg-white,
.bg-gray-800 {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.bg-white:hover,
.bg-gray-800:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* File upload area styling */
input[type="file"]+label:hover {
    border-color: #6366f1;
    background-color: rgba(99, 102, 241, 0.05);
}
</style>