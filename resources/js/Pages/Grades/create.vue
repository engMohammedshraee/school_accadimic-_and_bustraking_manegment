<!-- resources/js/Pages/Buses/Create.vue -->
<script setup>
import { ref, computed } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";

const props = defineProps({
    stages: {
        type: Array,
        required: true,
        default: () => [],
    },
    status: String,
});

// فورم يحتوي على مصفوفة فصول
const form = useForm({
    classrooms: [
        {
            name: "",
            stage_id: "",
        },
    ],
});

// إضافة صف جديد
const addRow = () => {
    form.classrooms.push({
        name: "",
        stage_id: "",
    });
};

// حذف صف
const removeRow = (index) => {
    if (form.classrooms.length === 1) return; // لا تحذف آخر واحد
    form.classrooms.splice(index, 1);
};

// الإرسال
const submit = () => {
    form.post(route("grades.store"), {
        preserveScroll: true,
    });
};
</script>

<template>

    <Head title="إنشاء فصل جديد" />

    <DashboardLayouts>
        <h2>{{ props.status }}</h2>
        <div
            class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-blue-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
            <!-- Header مع تدرج لوني -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 shadow-xl">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center py-6">
                        <div>
                            <h2 class="font-bold text-2xl text-white leading-tight flex items-center">
                                <span class="mr-3">🚌</span>
                                إنشاء فصل جديد
                            </h2>
                            <p class="text-blue-100 mt-1">أضف فصل جديد للنظام</p>
                        </div>
                        <Link :href="route('grades.index')"
                            class="inline-flex items-center px-5 py-2.5 bg-white/20 backdrop-blur-sm text-white border border-white/30 rounded-xl font-medium text-sm hover:bg-white/30 hover:shadow-lg transition-all duration-300 hover:scale-105">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            العودة للقائمة
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Form Container -->
            <div class="py-2" >
                <div dir="rtl" class="mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Card مع تأثيرات -->
                    <div
                        class="bg-white/90 backdrop-blur-sm dark:bg-gray-800/90 rounded-2xl shadow-2xl overflow-hidden border border-gray-200/50 dark:border-gray-700/50">
                        <!-- Card Header -->
                        <div
                            class="px-8 py-6 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-900 border-b border-blue-100 dark:border-gray-700">
                            <div class="flex items-center">
                                <div class="p-3 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-lg">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                    </svg>
                                </div>
                                <div class="mr-4">
                                    <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                                        معلومات الحافلة
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-300 text-sm">
                                        املأ البيانات التالية لإضافة حافلة جديدة
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Form -->
                        <!-- Form -->
                        <div class="p-2">
                            <form dir="rtl" @submit.prevent="submit" class="space-y-8">
                                <div class="mb-6 pb-4 border-b border-gray-200 dark:border-gray-700">
                                    <h4 class="text-lg font-semibold text-gray-800 dark:text-white flex items-center">
                                        <span
                                            class="w-3 h-3 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full ml-2"></span>
                                        بيانات الفصول
                                    </h4>
                                    <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
                                        أدخل أسماء الفصول واختر المرحلة التعليمية لكل فصل.
                                    </p>
                                </div>



                                <!-- Repeater rows -->
                                <div v-for="(classroom, index) in form.classrooms" :key="index"
                                    class="mb-6 p-4 border border-gray-200 dark:border-gray-700 rounded-2xl bg-gray-50/70 dark:bg-gray-900/40">
                                    <!-- عنوان الصف + زر حذف -->
                                    <div class="flex items-center justify-between mb-4">
                                        <h5 class="font-semibold text-gray-800 dark:text-gray-100">
                                            الفصل رقم {{ index + 1 }}
                                        </h5>
                                        <button v-if="form.classrooms.length > 1" type="button"
                                            @click="removeRow(index)" class="text-sm text-red-500 hover:text-red-600">
                                            حذف هذا الصف
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                         <!-- المرحلة التعليمية -->
                                        <div class="group">
                                            <InputLabel :for="`stage_id-${index}`" value="المرحلة التعليمية"
                                                class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <select :id="`stage_id-${index}`" v-model="classroom.stage_id"
                                                class="mt-1 block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-amber-500 dark:focus:border-amber-400 focus:ring-2 focus:ring-amber-200 dark:focus:ring-amber-900 rounded-xl bg-white dark:bg-gray-800 transition-all duration-300"
                                                    required>
                                                <option value="">اختر المرحلة</option>
                                                <option v-for="stage in props.stages" :key="stage.id" :value="stage.id">
                                                    {{ stage.name }}
                                                </option>
                                            </select>
                                            <InputError class="mt-2 text-red-500 font-medium"
                                                :message="form.errors[`classrooms.${index}.stage_id`]" />
                                        </div>
                                        <!-- اسم الفصل -->
                                        <div class="group">
                                            <InputLabel :for="`name-${index}`" value="اسم الفصل"
                                                class="mb-2 text-gray-700 dark:text-gray-300 font-medium" />
                                            <input :id="`name-${index}`" type="text" v-model="classroom.name"
                                                class="mt-1 block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 focus:border-blue-500 dark:focus:border-blue-400 focus:ring-2 focus:ring-blue-200 dark:focus:ring-blue-900 rounded-xl transition-all duration-300"
                                                required />
                                            <InputError class="mt-2 text-red-500 font-medium"
                                                :message="form.errors[`classrooms.${index}.name`]" />
                                        </div>

                                       
                                    </div>
                                </div>
                                <!-- زر إضافة صف جديد -->
                                <div class="flex justify-end mb-4">
                                    <button type="button" @click="addRow"
                                        class="inline-flex items-center px-4 py-2 bg-green-500 text-white text-sm font-medium rounded-xl hover:bg-green-600 hover:shadow transition-all duration-200">
                                        <span class="ml-1 text-lg">+</span>
                                        إضافة صف جديد
                                    </button>
                                </div>
                                <!-- أزرار الإرسال -->
                                <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center justify-end space-x-4 rtl:space-x-reverse">
                                        <Link :href="route('grades.index')"
                                            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl font-semibold text-gray-700 dark:text-gray-300 hover:shadow-lg hover:scale-105 transition-all duration-300">
                                            إلغاء
                                        </Link>

                                        <PrimaryButton :class="[
                                            { 'opacity-25': form.processing },
                                            'px-8 py-3 text-lg rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 border-none',
                                        ]" :disabled="form.processing">
                                            <span v-if="form.processing" class="flex items-center">
                                                جاري الحفظ...
                                            </span>
                                            <span v-else class="flex items-center"> حفظ الفصول </span>
                                        </PrimaryButton>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>

                    <!-- معلومات توجيهية -->
                    <div
                        class="mt-6 p-6 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-900 rounded-2xl border border-blue-100 dark:border-gray-700 shadow-lg">
                        <div class="flex items-start">
                            <div class="p-2 bg-blue-100 dark:bg-blue-900 rounded-lg ml-4">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800 dark:text-white">
                                    نصائح مهمة
                                </h4>
                                <ul class="mt-2 text-gray-600 dark:text-gray-300 text-sm space-y-1">
                                    <li class="flex items-center">
                                        <span class="w-2 h-2 bg-blue-500 rounded-full ml-2"></span>
                                        تأكد من صحة رقم اللوحة حيث أنه فريد ولا يمكن تكراره
                                    </li>
                                    <li class="flex items-center">
                                        <span class="w-2 h-2 bg-green-500 rounded-full ml-2"></span>
                                        يمكنك اختيار سائق موجود أو إنشاء حساب جديد للسائق
                                    </li>
                                    <li class="flex items-center">
                                        <span class="w-2 h-2 bg-purple-500 rounded-full ml-2"></span>
                                        السعة القصوى للحافلة تتراوح بين 1 و 100 راكب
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
/* تأثيرات إضافية */
.group:hover .group-hover\:border-blue-400 {
    border-color: #60a5fa;
}

/* تأثير للـ placeholder */
input::placeholder {
    color: #9ca3af;
    transition: color 0.3s ease;
}

input:focus::placeholder {
    color: #d1d5db;
}

/* تأثير لـ select */
select option {
    padding: 12px;
    background: white;
    color: #1f2937;
}

select option:hover {
    background: #f3f4f6;
}

/* تأثيرات الظل للبطاقات */
.shadow-2xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* تأثيرات التدرج اللوني */
.bg-gradient-to-br {
    background-size: 200% 200%;
    animation: gradient 15s ease infinite;
}

@keyframes gradient {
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
</style>
