<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue';
import Banner from '@/Components/Banner.vue';

const props = defineProps({
    countries: Object,
    bloods: Object,
})

const form = useForm({
    name: '',
    email: '',
    username: '',
    password: '',
    phone: '',
    blood_id: '',
    country: '',
    state: '',
    city: '',
    user_type:'parent',
    address: '',
    latitude: '',
    longitude: '',
    photo: null,
})

const submit = () => {
    form.post(route("parents.store"), {
        onSuccess: () => {
            ElMessage.success('تم إضافة ولي الأمر بنجاح')
        },
        onError: () => {
            ElMessage.error('حدث خطأ أثناء الإضافة')
        }
    })
}
</script>

<template>

    <Head title="انشاء ولي امر" />
    <DashboardLayouts>
        <Banner></Banner>

        <!-- Modern Gradient Background -->
        <div dir="rtl"
            class="min-h-screen bg-blue-500 from-indigo-50 via-purple-50 to-pink-50 py-8 px-4 sm:px-6 lg:px-8">

            <!-- Glassmorphism Card Container -->
            <div class="max-w-6xl mx-auto">
                <!-- Page Header with Animation -->
                <div class=" flex justify-between mb-8 p-8 animate-fade-in text-white bg-gradient-to-r from-indigo-600 to-purple-600">
                    <div>
                        <h1 class="text-4xl  font-bold  bg-clip-text ">
                            إضافة ولي أمر جديد
                        </h1>
                        <p class=" mt-2">قم بإدخال بيانات ولي الأمر بشكل كامل ودقيق</p>


                    </div>
                    <div class="flex items-center gap-2 pb-2 border-b-2 border-indigo-200">
                        <el-icon :size="40" >
                            <User />
                        </el-icon>
                    </div>
                </div>

                <!-- Main Form Card with Glassmorphism Effect -->
                <div
                    class="backdrop-blur-lg bg-white/90 rounded-2xl shadow-2xl border border-white/20 overflow-hidden transition-all duration-300 hover:shadow-3xl">

                    <form @submit.prevent="submit" class="p-6 md:p-8 space-y-8">

                        <!-- Account Data Section -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-2 pb-2 border-b-2 border-indigo-200">
                                <el-icon :size="24" color="#4F46E5">
                                    <User />
                                </el-icon>
                                <h2 class="text-xl font-bold text-gray-800">بيانات الحساب</h2>
                                <span class="text-x2 text-black  mr-auto">* الحقول المطلوبة</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <!-- Name Field -->
                                <div>
                                    <label class="block text-sm font-semibold text-black mb-2">
                                        <span class="text-red-500">*</span> اسم ولي الأمر
                                    </label>
                                    <el-input v-model="form.name" placeholder="أدخل الاسم الكامل" :prefix-icon="User"
                                        size="large" :class="{ 'is-error': form.errors.name }" />
                                    <div v-if="form.errors.name" class="text-red-500 text-xs mt-1 animate-shake">
                                        {{ form.errors.name }}
                                    </div>
                                </div>

                                <!-- Email Field -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <span class="text-red-500">*</span> البريد الإلكتروني
                                    </label>
                                    <el-input v-model="form.email" placeholder="example@domain.com" :prefix-icon="Email"
                                        size="large" :class="{ 'is-error': form.errors.email }" />
                                    <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">
                                        {{ form.errors.email }}
                                    </div>
                                </div>

                                <!-- Username Field -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <span class="text-red-500">*</span> اسم المستخدم
                                    </label>
                                    <el-input v-model="form.username" placeholder="أدخل اسم المستخدم"
                                        :prefix-icon="EditPen" size="large"
                                        :class="{ 'is-error': form.errors.username }" />
                                    <div v-if="form.errors.username" class="text-red-500 text-xs mt-1">
                                        {{ form.errors.username }}
                                    </div>
                                </div>

                                <!-- Password Field -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <span class="text-red-500">*</span> كلمة المرور
                                    </label>
                                    <el-input v-model="form.password" type="password" placeholder="••••••••"
                                        show-password :prefix-icon="Lock" size="large"
                                        :class="{ 'is-error': form.errors.password }" />
                                    <div v-if="form.errors.password" class="text-red-500 text-xs mt-1">
                                        {{ form.errors.password }}
                                    </div>
                                </div>

                                <!-- Phone Field -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <span class="text-red-500">*</span> رقم الهاتف
                                    </label>
                                    <el-input v-model="form.phone" placeholder="+966 5XXXXXXXX" :prefix-icon="Phone"
                                        size="large" :class="{ 'is-error': form.errors.phone }" />
                                    <div v-if="form.errors.phone" class="text-red-500 text-xs mt-1">
                                        {{ form.errors.phone }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Personal Data Section -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-2 pb-2 border-b-2 border-purple-200">
                                <el-icon :size="24" color="#8B5CF6">
                                    <Document />
                                </el-icon>
                                <h2 class="text-xl font-bold text-gray-800">بيانات شخصية</h2>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <!-- Blood Type Field -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">فصيلة الدم</label>
                                    <el-select v-model="form.blood_id" placeholder="اختر فصيلة الدم" size="large"
                                        class="w-full" :class="{ 'is-error': form.errors.blood_id }">
                                        <el-option v-for="blood in bloods" :key="blood.id" :label="blood.name"
                                            :value="blood.id" />
                                    </el-select>
                                    <div v-if="form.errors.blood_id" class="text-red-500 text-xs mt-1">
                                        {{ form.errors.blood_id }}
                                    </div>
                                </div>

                                <!-- Photo Upload Field -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">الصورة الشخصية</label>
                                    <el-upload class="upload-demo" :auto-upload="false" :show-file-list="true"
                                        :limit="1" :on-change="(file) => form.photo = file.raw" drag>
                                        <el-icon class="el-icon--upload">
                                            <Plus />
                                        </el-icon>
                                        <div class="el-upload__text">
                                            اسحب الملف هنا أو <em>انقر للرفع</em>
                                        </div>
                                    </el-upload>
                                    <div v-if="form.errors.photo" class="text-red-500 text-xs mt-1">
                                        {{ form.errors.photo }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Address Section -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-2 pb-2 border-b-2 border-green-200">
                                <el-icon :size="24" color="#10B981">
                                    <Location />
                                </el-icon>
                                <h2 class="text-xl font-bold text-gray-800">العنوان</h2>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                <!-- Country Field -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">الجنسية</label>
                                    <el-select v-model="form.country" filterable placeholder="اختر الدولة" size="large"
                                        class="w-full" :class="{ 'is-error': form.errors.country }">
                                        <el-option v-for="(name, code) in countries" :key="code" :label="name"
                                            :value="code" />
                                    </el-select>
                                    <div v-if="form.errors.country" class="text-red-500 text-xs mt-1">
                                        {{ form.errors.country }}
                                    </div>
                                </div>

                                <!-- State Field -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">المحافظة</label>
                                    <el-input v-model="form.state" placeholder="أدخل المحافظة" size="large"
                                        :class="{ 'is-error': form.errors.state }" />
                                    <div v-if="form.errors.state" class="text-red-500 text-xs mt-1">
                                        {{ form.errors.state }}
                                    </div>
                                </div>

                                <!-- City Field -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">المدينة</label>
                                    <el-input v-model="form.city" placeholder="أدخل المدينة" size="large"
                                        :class="{ 'is-error': form.errors.city }" />
                                    <div v-if="form.errors.city" class="text-red-500 text-xs mt-1">
                                        {{ form.errors.city }}
                                    </div>
                                </div>
                            </div>

                            <!-- Detailed Address -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">العنوان التفصيلي</label>
                                <el-input v-model="form.address" type="textarea" :rows="3"
                                    placeholder="أدخل العنوان بالتفصيل (الشارع، المبنى، رقم الشقة...)"
                                    :class="{ 'is-error': form.errors.address }" />
                                <div v-if="form.errors.address" class="text-red-500 text-xs mt-1">
                                    {{ form.errors.address }}
                                </div>
                            </div>
                        </div>

                        <!-- Geographic Location Section -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-2 pb-2 border-b-2 border-blue-200">
                                <el-icon :size="24" color="#3B82F6">
                                    <MapLocation />
                                </el-icon>
                                <h2 class="text-xl font-bold text-gray-800">الموقع الجغرافي</h2>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <!-- Latitude Field -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        خط العرض (Latitude)
                                    </label>
                                    <el-input v-model="form.latitude" type="number" step="any" placeholder="-90 إلى 90"
                                        :prefix-icon="Position" size="large"
                                        :class="{ 'is-error': form.errors.latitude }">
                                        <template #append>
                                            <span class="text-gray-500">°</span>
                                        </template>
                                    </el-input>
                                    <div v-if="form.errors.latitude" class="text-red-500 text-xs mt-1">
                                        {{ form.errors.latitude }}
                                    </div>
                                    <div class="text-gray-400 text-xs mt-1">القيمة بين -90 و 90</div>
                                </div>

                                <!-- Longitude Field -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        خط الطول (Longitude)
                                    </label>
                                    <el-input v-model="form.longitude" type="number" step="any"
                                        placeholder="-180 إلى 180" :prefix-icon="Position" size="large"
                                        :class="{ 'is-error': form.errors.longitude }">
                                        <template #append>
                                            <span class="text-gray-500">°</span>
                                        </template>
                                    </el-input>
                                    <div v-if="form.errors.longitude" class="text-red-500 text-xs mt-1">
                                        {{ form.errors.longitude }}
                                    </div>
                                    <div class="text-gray-400 text-xs mt-1">القيمة بين -180 و 180</div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex gap-3 justify-end pt-6 border-t border-gray-200">
                            <!-- Reset Button -->
                            <el-button size="large" @click="form.reset()" :disabled="form.processing" class="!px-8">
                                <el-icon>
                                    <Delete />
                                </el-icon>
                                إعادة تعيين
                            </el-button>

                            <!-- Submit Button with Loading State -->
                            <el-button type="primary" size="large" native-type="submit" :loading="form.processing"
                                class="!bg-gradient-to-r !from-indigo-600 !to-purple-600 !border-0 !px-8 !shadow-lg hover:!shadow-xl transition-all duration-300">
                                <el-icon v-if="!form.processing">
                                    <Plus />
                                </el-icon>
                                {{ form.processing ? 'جاري الحفظ...' : 'حفظ البيانات' }}
                            </el-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </DashboardLayouts>
</template>

<style scoped>
@import 'element-plus/dist/index.css';

/* Custom Animations */
@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes shake {

    0%,
    100% {
        transform: translateX(0);
    }

    25% {
        transform: translateX(-5px);
    }

    75% {
        transform: translateX(5px);
    }
}

.animate-fade-in {
    animation: fade-in 0.6s ease-out;
}

.animate-shake {
    animation: shake 0.3s ease-in-out;
}

/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(to bottom, #4F46E5, #8B5CF6);
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(to bottom, #4338CA, #7C3AED);
}

/* Element Plus Customization */
:deep(.el-input__inner::placeholder),
:deep(.el-textarea__inner::placeholder) {
    color: #1a1a1a !important;
    font-weight: 500 !important;
    opacity: 1 !important;
}
:deep(.el-input__wrapper) {
    transition: all 0.3s ease;
    box-shadow: 0 0 0 1px #E5E7EB inset;
}

:deep(.el-input__wrapper:hover) {
    box-shadow: 0 0 0 1px #4F46E5 inset;
}

:deep(.el-input__wrapper.is-focus) {
    box-shadow: 0 0 0 2px #4F46E5 inset !important;
}

:deep(.el-select .el-input__wrapper) {
    transition: all 0.3s ease;
}

:deep(.el-textarea__inner) {
    transition: all 0.3s ease;
}

:deep(.el-textarea__inner:focus) {
    border-color: #4F46E5;
    box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.2);
}

:deep(.el-upload-dragger) {
    transition: all 0.3s ease;
}

:deep(.el-upload-dragger:hover) {
    border-color: #4F46E5;
    background: rgba(79, 70, 229, 0.05);
}

/* Form Error Styling */
:deep(.is-error .el-input__wrapper) {
    box-shadow: 0 0 0 1px #EF4444 inset !important;
}

:deep(.is-error .el-input__wrapper:hover) {
    box-shadow: 0 0 0 1px #EF4444 inset !important;
}

/* Loading Button Gradient Animation */
:deep(.el-button.is-loading) {
    background: linear-gradient(135deg, #4F46E5, #8B5CF6);
    background-size: 200% 200%;
    animation: gradient-shift 1.5s ease infinite;
}

@keyframes gradient-shift {
    0% {
        background-position: 0% 50%;
    }

    50% {
        background-position: 100% 50%;
    }

    100% {
        background-position: 0% 50%;
    }
}

/* Card Hover Shadow */
.shadow-3xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* RTL Support for Element Plus */
:deep(.el-select-dropdown__item) {
    text-align: right;
}

:deep(.el-select .el-input .el-select__caret) {
    left: 5px;
    right: auto;
}

:deep(.el-input__prefix) {
    margin-left: 8px;
    margin-right: 0;
}

:deep(.el-input__suffix) {
    margin-right: 8px;
    margin-left: 0;
}
</style>