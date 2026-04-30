<script setup>
import { useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
// import { Inertia } from '@inertiajs/inertia'

const props = defineProps({
    schools: Array
})

const statusOptions = [
    { value: 'active', label: 'Active' },
    { value: 'inactive', label: 'Inactive' },
    { value: 'suspended', label: 'Suspended' }
]

const updateStatus = (schoolId, newStatus) => {
     useForm({ status: newStatus }).patch(route("schools.update", schoolId), {
        preserveScroll: true,
        onSuccess: () => {
            // Success handler
        },
        onError: (errors) => {
            // Error handler
        }
    });
}

const deleteSchool = (schoolId) => {
    if (confirm('Are you sure you want to delete this school?')) {
        useForm({}).delete(route("schools.destroy",schoolId), {
            onSuccess: () => {
                // Optionally show success message
            },
            onError: () => {
                // Handle error
            }
        })
    }
}

const editSchool = (schoolId) => {
    useForm({}).get(route("schools.edit",schoolId), {
        preserveScroll: true,
        onSuccess: () => {
            // Optionally show success message
        },
        onError: () => {
            // Handle error
        }
    })
}
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 p-4" dir="rtl">
        <div class="container mx-auto">
            <div class="flex content-around p-4">
            <h1 class="text-3xl font-bold mb-6 text-center text-blue-800">إدارة المدارس</h1>
                        <el-button type="primary" size="larg" class="bg-blue-500 hover:bg-blue-600 p-3"> <a :href="route('schools.create')"> <h1 class="text-3xl font-bold mb-6 text-center text-blue-800"> اضافة مدرسة</h1>    </a> </el-button>
  

            </div>
            <div class="bg-white shadow-lg rounded-lg overflow-hidden border border-blue-200">
                <div class="flex bg-gradient-to-r from-blue-500 to-indigo-600 p-4 font-semibold text-white border-b border-blue-300">
                    <div class="flex-1 text-right">الاسم</div>
                    <div class="flex-1 text-right">العنوان</div>
                    <div class="flex-1 text-right">الهاتف</div>
                    <div class="flex-1 text-right">الحالة</div>
                    <div class="w-32 text-right">الإجراءات</div>
                </div>
                <div v-for="school in schools" :key="school.id" class="flex items-center p-4 border-b border-gray-200 hover:bg-blue-50 transition-colors">
                    <div class="flex-1 text-right text-gray-800">{{ school.name }}</div>
                    <div class="flex-1 text-right text-gray-600">{{ school.address }}</div>
                    <div class="flex-1 text-right text-gray-600">{{ school.phone }}</div>
                    <div class="flex-1 text-right">
                        <el-select
                            v-model="school.status"
                            @change="updateStatus(school.id, $event)"
                            placeholder="اختر الحالة"
                            class="w-full"
                            :class="{
                                'text-green-600': school.status === 'active',
                                'text-yellow-600': school.status === 'inactive',
                                'text-red-600': school.status === 'suspended'
                            }"
                        >
                            <el-option
                                v-for="option in statusOptions"
                                :key="option.value"
                                :label="option.label"
                                :value="option.value"
                            />
                        </el-select>
                    </div>
                    <div class="w-32 flex space-x-2 justify-end">
                        <el-button type="primary" size="small" @click="editSchool(school.id)" class="bg-blue-500 hover:bg-blue-600">تعديل</el-button>
                        <el-button type="danger" size="small" @click="deleteSchool(school.id)" class="bg-red-500 hover:bg-red-600">حذف</el-button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Additional styles if needed */
</style>