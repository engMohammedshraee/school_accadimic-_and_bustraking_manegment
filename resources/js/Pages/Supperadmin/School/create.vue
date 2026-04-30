<script setup>
import { computed } from 'vue'
import { useForm, usePage, Head } from '@inertiajs/vue3'
import { ElMessage } from 'element-plus'

// الوصول لبيانات الصفحة (Flash Messages)
const page = usePage()
const flashError = computed(() => page.props.flash.error)

// تعريف النموذج باستخدام Inertia useForm
const form = useForm({
  school_name: '',
  address: '',
  school_phone: '',
  admin_name: '',
  user_name: '',
  admin_email: '',
  admin_password: '',
  admin_password_confirmation: '', // مهم لأنك تستخدم 'confirmed' في Laravel
  admin_phone: '',
})

const onSubmit = () => {
  form.post(route('schools.store'), {
    onSuccess: () => {
      ElMessage.success('تم تسجيل المدرسة وحساب المدير بنجاح')
      form.reset()
    },
    onError: (errors) => {
      ElMessage.error('حدث خطأ، يرجى مراجعة الحقول الحمراء')
    },
    preserveScroll: true,
  })
}
</script>

<template>
  <Head title="تسجيل مدرسة جديدة" />

  <div class="min-h-screen bg-gray-100 p-4 md:p-8 flex justify-center items-center font-sans" dir="rtl">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
      
      <div class="bg-gradient-to-r from-blue-700 to-blue-600 p-8 text-white text-center">
        <h2 class="text-3xl font-extrabold tracking-tight">إنشاء كيان مدرسي جديد</h2>
        <p class="text-blue-100 mt-2 text-sm opacity-90">قم بتعبئة البيانات لإنشاء المدرسة وحساب المدير الإداري الأول</p>
      </div>

      <transition name="el-zoom-in-top">
        <div v-if="flashError" class="p-4 bg-red-50">
          <el-alert
            :title="flashError"
            type="error"
            show-icon
            :closable="true"
            class="shadow-sm"
          />
        </div>
      </transition>

      <el-form :model="form" label-position="top" class="p-6 md:p-10" @submit.prevent="onSubmit">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-6">
          
          <div class="space-y-5">
            <div class="flex items-center gap-3 border-b border-blue-100 pb-3 mb-2 text-blue-700">
              <span class="text-2xl">🏢</span>
              <h3 class="text-xl font-bold">هوية المدرسة</h3>
            </div>

            <el-form-item label="اسم المدرسة الرسمي" :error="form.errors.school_name">
              <el-input v-model="form.school_name" placeholder="مثال: مدارس تكنولوجيا المستقبل" size="large" />
            </el-form-item>

            <el-form-item label="عنوان المقر" :error="form.errors.address">
              <el-input v-model="form.address" placeholder="المدينة، الحي، الشارع" size="large" />
            </el-form-item>

            <el-form-item label="هاتف المكتب الرئيسي" :error="form.errors.school_phone">
              <el-input v-model="form.school_phone" placeholder="01XXXXXXX" size="large" />
            </el-form-item>
          </div>

          <div class="space-y-5">
            <div class="flex items-center gap-3 border-b border-green-100 pb-3 mb-2 text-green-700">
              <span class="text-2xl">🛡️</span>
              <h3 class="text-xl font-bold">حساب المدير الإداري</h3>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <el-form-item label="اسم المدير" :error="form.errors.admin_name">
                <el-input v-model="form.admin_name" placeholder="الاسم الرباعي" size="large" />
              </el-form-item>
              <el-form-item label="اسم المستخدم" :error="form.errors.user_name">
                <el-input v-model="form.user_name" placeholder="admin_1" size="large" />
              </el-form-item>
            </div>

            <el-form-item label="البريد الإلكتروني المهني" :error="form.errors.admin_email">
              <el-input v-model="form.admin_email" type="email" placeholder="manager@school.com" size="large" />
            </el-form-item>

            <div class="grid grid-cols-2 gap-4">
              <el-form-item label="كلمة المرور" :error="form.errors.admin_password">
                <el-input v-model="form.admin_password" type="password" show-password size="large" />
              </el-form-item>
              <el-form-item label="تأكيد كلمة المرور" :error="form.errors.admin_password_confirmation">
                <el-input v-model="form.admin_password_confirmation" type="password" show-password size="large" />
              </el-form-item>
            </div>

            <el-form-item label="رقم الجوال الشخصي" :error="form.errors.admin_phone">
              <el-input v-model="form.admin_phone" placeholder="7XXXXXXXX" size="large" />
            </el-form-item>
          </div>

        </div>

        <div class="mt-12 flex flex-col md:flex-row justify-end items-center gap-4 border-t border-gray-100 pt-8">
          <button 
            type="button" 
            @click="form.reset()" 
            class="w-full md:w-auto px-6 py-2 text-gray-500 hover:text-red-600 transition-colors font-semibold"
          >
            إعادة تعيين الحقول
          </button>

          <button 
            type="submit" 
            :disabled="form.processing"
            class="w-full md:w-64 bg-blue-700 hover:bg-blue-800 disabled:bg-blue-300 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1 flex justify-center items-center gap-3"
          >
            <span v-if="form.processing" class="animate-spin text-xl">⏳</span>
            <span v-else class="text-lg">إتمام عملية التسجيل</span>
          </button>
        </div>

      </el-form>
    </div>
  </div>
</template>

<style scoped>
:deep(.el-form-item__label) {
  font-weight: 700;
  color: #374151;
  font-size: 0.95rem;
  margin-bottom: 6px !important;
}

:deep(.el-input__wrapper) {
  box-shadow: 0 0 0 1px #e5e7eb inset;
  border-radius: 10px;
  padding: 4px 12px;
}

:deep(.el-input__wrapper.is-focus) {
  box-shadow: 0 0 0 2px #3b82f6 inset !important;
}

:deep(.el-form-item.is-error .el-input__wrapper) {
  box-shadow: 0 0 0 1px #ef4444 inset !important;
  background-color: #fef2f2;
}
</style>