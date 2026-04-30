<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    school: Object
})

const statusOptions = [
    { value: 'active', label: 'نشط' },
    { value: 'inactive', label: 'غير نشط' },
    { value: 'suspended', label: 'معلق' }
]

const form = useForm({
    name: props.school.name,
    email: props.school.email,
    phone: props.school.phone,
    addres: props.school.addres,
    status: props.school.status
})

const submit = () => {
    form.put(route("schools.update", props.school.id), {
        onSuccess: () => {
            // Success
        },
        onError: (errors) => {
            // Handle errors
        }
    })
}
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 p-4" dir="rtl">
        <div class="container mx-auto max-w-2xl">
            <h1 class="text-3xl font-bold mb-6 text-center text-blue-800">تعديل المدرسة</h1>
            <div class="bg-white shadow-lg rounded-lg p-6 border border-blue-200">
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">اسم المدرسة</label>
                        <el-input v-model="form.name" placeholder="أدخل اسم المدرسة" class="w-full" />
                        <div v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">البريد الإلكتروني</label>
                        <el-input v-model="form.email" type="email" placeholder="أدخل البريد الإلكتروني" class="w-full" />
                        <div v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">الهاتف</label>
                        <el-input v-model="form.phone" placeholder="أدخل رقم الهاتف" class="w-full" />
                        <div v-if="form.errors.phone" class="text-red-500 text-sm mt-1">{{ form.errors.phone }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">العنوان</label>
                        <el-input v-model="form.addres" placeholder="أدخل العنوان" class="w-full" />
                        <div v-if="form.errors.addres" class="text-red-500 text-sm mt-1">{{ form.errors.addres }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">الحالة</label>
                        <el-select v-model="form.status" placeholder="اختر الحالة" class="w-full">
                            <el-option
                                v-for="option in statusOptions"
                                :key="option.value"
                                :label="option.label"
                                :value="option.value"
                            />
                        </el-select>
                        <div v-if="form.errors.status" class="text-red-500 text-sm mt-1">{{ form.errors.status }}</div>
                    </div>
                    <div class="flex justify-end space-x-2">
                        <el-button type="default" @click="$inertia.visit(route('schools.index'))">إلغاء</el-button>
                        <el-button type="primary" :loading="form.processing" @click="submit" class="bg-blue-500 hover:bg-blue-600">حفظ التغييرات</el-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Additional styles if needed */
</style>
