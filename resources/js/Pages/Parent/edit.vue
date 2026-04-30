<template>

  <Head title="تعديل ولي الأمر" />

  <DashboardLayouts>
    <Banner />

    <div dir="rtl"
      class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-indigo-900 py-8 px-4 sm:px-6 lg:px-8">
      <div class="max-w-5xl mx-auto">

        <!-- Animated Background Blobs -->
        <div class="relative">
          <div
            class="absolute top-20 -right-20 w-72 h-72 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
          </div>
          <div
            class="absolute -bottom-20 -left-20 w-72 h-72 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
          </div>
          <div
            class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000">
          </div>

          <!-- Main Glassmorphism Card -->
          <div
            class="relative backdrop-blur-xl bg-white/10 rounded-3xl shadow-2xl border border-white/20 overflow-hidden">

            <!-- Card Header -->
            <div class="relative overflow-hidden">
              <div class="absolute inset-0 bg-gradient-to-r from-purple-600/30 to-pink-600/30"></div>
              <div class="relative px-8 py-6">
                <div class="flex items-center justify-between flex-wrap gap-4">
                  <div class="flex items-center gap-4">
                    <div class="p-3 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl shadow-lg">
                      <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                    </div>
                    <div>
                      <h1 class="text-3xl font-bold text-white mb-1">تعديل بيانات ولي الأمر</h1>
                      <p class="text-purple-200 text-sm">قم بتحديث معلومات ولي الأمر بشكل كامل ودقيق</p>
                    </div>
                  </div>

                  <Link :href="route('parents.index')"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-white/10 backdrop-blur-sm rounded-xl border border-white/20 hover:bg-white/20 transition-all duration-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    رجوع للقائمة
                  </Link>
                </div>
              </div>
            </div>

            <!-- Form Content -->
            <form @submit.prevent="submitForm" class="px-8 pb-8">
              <div class="space-y-8">

                <!-- Profile Image Section -->
                <div class="flex flex-col items-center justify-center mb-6">
                  <div class="relative">
                    <img :src="imagePreview"
                      class="w-32 h-32 rounded-full object-cover border-4 border-purple-500 shadow-xl" />
                    <label for="photo-upload"
                      class="absolute bottom-0 right-0 p-2 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full cursor-pointer shadow-lg hover:scale-110 transition-transform duration-300">
                      <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                      </svg>
                    </label>
                    <input id="photo-upload" type="file" @change="onPhotoChange" accept="image/*" class="hidden" />
                  </div>
                  <p class="text-purple-300 text-xs mt-2">انقر على الأيقونة لتغيير الصورة</p>
                  <div v-if="form.errors.photo" class="text-red-400 text-xs mt-1">{{ form.errors.photo }}</div>
                </div>

                <!-- Account Information Section -->
                <div class="bg-white/5 rounded-2xl p-6 border border-white/10">
                  <div class="flex items-center gap-3 mb-4 pb-2 border-b border-white/10">
                    <div class="p-2 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl">
                      <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                      </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white">بيانات الحساب</h3>
                    <span class="text-xs text-purple-300 mr-auto">* الحقول المطلوبة</span>
                  </div>

                  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Name Field -->
                    <div>
                      <label class="block text-sm font-medium text-purple-200 mb-2">
                        <span class="flex items-center gap-2">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                          </svg>
                          الاسم الكامل
                        </span>
                      </label>
                      <el-input v-model="form.name" placeholder="أدخل الاسم الكامل" :prefix-icon="User" size="large"
                        :class="{ 'is-error': form.errors.name }" clearable />
                      <div v-if="form.errors.name" class="text-red-400 text-xs mt-1">{{ form.errors.name }}</div>
                    </div>

                    <!-- Email Field -->
                    <div>
                      <label class="block text-sm font-medium text-purple-200 mb-2">
                        <span class="flex items-center gap-2">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                          </svg>
                          البريد الإلكتروني
                        </span>
                      </label>
                      <el-input v-model="form.email" type="email" placeholder="example@domain.com"
                        :prefix-icon="Message" size="large" :class="{ 'is-error': form.errors.email }" clearable />
                      <div v-if="form.errors.email" class="text-red-400 text-xs mt-1">{{ form.errors.email }}</div>
                    </div>

                    <!-- Username Field -->
                    <div>
                      <label class="block text-sm font-medium text-purple-200 mb-2">
                        <span class="flex items-center gap-2">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                          </svg>
                          اسم المستخدم
                        </span>
                      </label>
                      <el-input v-model="form.username" placeholder="أدخل اسم المستخدم" :prefix-icon="User" size="large"
                        :class="{ 'is-error': form.errors.username }" clearable />
                      <div v-if="form.errors.username" class="text-red-400 text-xs mt-1">{{ form.errors.username }}
                      </div>
                    </div>

                    <!-- Password Field -->
                    <div>
                      <label class="block text-sm font-medium text-purple-200 mb-2">
                        <span class="flex items-center gap-2">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                          </svg>
                          كلمة المرور
                        </span>
                      </label>
                      <el-input v-model="form.password" type="password" placeholder="اتركها فارغة إذا لم تتغير"
                        :prefix-icon="Lock" show-password size="large" :class="{ 'is-error': form.errors.password }" />
                      <div v-if="form.errors.password" class="text-red-400 text-xs mt-1">{{ form.errors.password }}
                      </div>
                    </div>

                    <!-- Phone Field -->
                    <div class="md:col-span-2">
                      <label class="block text-sm font-medium text-purple-200 mb-2">
                        <span class="flex items-center gap-2">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                          </svg>
                          رقم الهاتف
                        </span>
                      </label>
                      <el-input v-model="form.phone" placeholder="+966 5XXXXXXXX" :prefix-icon="Phone" size="large"
                        :class="{ 'is-error': form.errors.phone }" clearable />
                      <div v-if="form.errors.phone" class="text-red-400 text-xs mt-1">{{ form.errors.phone }}</div>
                    </div>
                  </div>
                </div>

                <!-- Personal Information Section -->
                <div class="bg-white/5 rounded-2xl p-6 border border-white/10">
                  <div class="flex items-center gap-3 mb-4 pb-2 border-b border-white/10">
                    <div class="p-2 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl">
                      <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                      </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white">بيانات شخصية</h3>
                  </div>

                  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Blood Type Field -->
                    <div>
                      <label class="block text-sm font-medium text-purple-200 mb-2">فصيلة الدم</label>
                      <el-select v-model="form.blood_id" placeholder="اختر فصيلة الدم" size="large" class="w-full"
                        :class="{ 'is-error': form.errors.blood_id }" clearable>
                        <el-option v-for="blood in bloods" :key="blood.id" :label="blood.name" :value="blood.id" />
                      </el-select>
                      <div v-if="form.errors.blood_id" class="text-red-400 text-xs mt-1">{{ form.errors.blood_id }}
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Address Section -->
                <div class="bg-white/5 rounded-2xl p-6 border border-white/10">
                  <div class="flex items-center gap-3 mb-4 pb-2 border-b border-white/10">
                    <div class="p-2 bg-gradient-to-r from-orange-500 to-red-500 rounded-xl">
                      <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                      </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white">العنوان والموقع</h3>
                  </div>

                  <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <!-- Country -->
                    <div>
                      <label class="block text-sm font-medium text-purple-200 mb-2">الدولة</label>
                      <el-select v-model="form.country" filterable placeholder="اختر الدولة" size="large" class="w-full"
                        :class="{ 'is-error': form.errors.country }">
                        <el-option v-for="(name, code) in countries" :key="code" :label="name" :value="code" />
                      </el-select>
                      <div v-if="form.errors.country" class="text-red-400 text-xs mt-1">{{ form.errors.country }}</div>
                    </div>

                    <!-- State -->
                    <div>
                      <label class="block text-sm font-medium text-purple-200 mb-2">الولاية / المحافظة</label>
                      <el-input v-model="form.state" placeholder="أدخل المحافظة" size="large"
                        :class="{ 'is-error': form.errors.state }" clearable />
                      <div v-if="form.errors.state" class="text-red-400 text-xs mt-1">{{ form.errors.state }}</div>
                    </div>

                    <!-- City -->
                    <div>
                      <label class="block text-sm font-medium text-purple-200 mb-2">المدينة</label>
                      <el-input v-model="form.city" placeholder="أدخل المدينة" size="large"
                        :class="{ 'is-error': form.errors.city }" clearable />
                      <div v-if="form.errors.city" class="text-red-400 text-xs mt-1">{{ form.errors.city }}</div>
                    </div>

                    <!-- Address -->
                    <div class="md:col-span-3">
                      <label class="block text-sm font-medium text-purple-200 mb-2">العنوان التفصيلي</label>
                      <el-input v-model="form.address" type="textarea" :rows="3"
                        placeholder="أدخل العنوان بالتفصيل (الشارع، المبنى، رقم الشقة...)"
                        :class="{ 'is-error': form.errors.address }" />
                      <div v-if="form.errors.address" class="text-red-400 text-xs mt-1">{{ form.errors.address }}</div>
                    </div>

                    <!-- Latitude -->
                    <div>
                      <label class="block text-sm font-medium text-purple-200 mb-2">
                        خط العرض (Latitude)
                      </label>
                      <el-input v-model="form.latitude" :min="-90" :max="90" :precision="6" :step="0.1"
                        size="large" class="w-full" :class="{ 'is-error': form.errors.latitude }"
                        controls-position="right" placeholder="-90 إلى 90" />
                      <div class="flex items-center justify-between mt-1">
                        <div v-if="form.errors.latitude" class="text-red-400 text-xs">{{ form.errors.latitude }}</div>
                        <span class="text-purple-300 text-xs">القيمة بين -90 و 90</span>
                      </div>
                    </div>

                    <!-- Longitude -->
                    <div>
                      <label class="block text-sm font-medium text-purple-200 mb-2">
                        خط الطول (Longitude)
                      </label>
                      <el-input v-model="form.longitude" :min="-180" :max="180" :precision="6" :step="0.1"
                        size="large" class="w-full" :class="{ 'is-error': form.errors.longitude }"
                        controls-position="right" placeholder="-180 إلى 180" />
                      <div class="flex items-center justify-between mt-1">
                        <div v-if="form.errors.longitude" class="text-red-400 text-xs">{{ form.errors.longitude }}</div>
                        <span class="text-purple-300 text-xs">القيمة بين -180 و 180</span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col md:flex-row items-center justify-between gap-4 pt-6 border-t border-white/20">
                  <div class="flex items-center gap-3">
                    <div v-if="processing" class="flex items-center gap-2">
                      <div class="w-5 h-5 border-2 border-purple-400 border-t-transparent rounded-full animate-spin">
                      </div>
                      <span class="text-sm text-purple-300">جاري حفظ التعديلات...</span>
                    </div>
                    <div v-if="form.recentlySuccessful" class="flex items-center gap-2 text-emerald-400">
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                          d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                          clip-rule="evenodd" />
                      </svg>
                      <span>تم حفظ التعديلات بنجاح!</span>
                    </div>
                  </div>

                  <div class="flex items-center gap-3 w-full md:w-auto">
                    <el-button @click="resetForm" :disabled="processing || !form.isDirty" size="large"
                      class="flex-1 md:flex-none">
                      <el-icon>
                        <Delete />
                      </el-icon>
                      إعادة تعيين
                    </el-button>

                    <el-button type="primary" size="large" native-type="submit" :loading="processing"
                      :disabled="processing"
                      class="flex-1 md:flex-none !bg-gradient-to-r !from-purple-500 !to-pink-500 !border-0 hover:!from-purple-600 hover:!to-pink-600 hover:!shadow-xl transition-all duration-300">
                      <el-icon v-if="!processing">
                        <Edit />
                      </el-icon>
                      {{ processing ? 'جاري الحفظ...' : 'حفظ التعديلات' }}
                    </el-button>
                  </div>
                </div>

              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>

<script setup>
import { ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ElMessage } from 'element-plus'
import { User, Message, Lock, Phone, Delete, Edit } from '@element-plus/icons-vue'
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue'
import Banner from '@/Components/Banner.vue'

const props = defineProps({
  parent: {
    type: Object,
    required: true
  },
  bloods: {
    type: Array,
    default: () => []
  },
  countries: Object
})

// Processing state
const processing = ref(false)

// Form with default values from parent
const form = useForm({
  name: props.parent.user?.name || '',
  email: props.parent.user?.email || '',
  username: props.parent.user?.username || '',
  password: '',
  user_type:'parent',
  phone: props.parent.user?.phone || '',
  blood_id: props.parent.user?.blood_id || null,
  country: props.parent.user?.country || '',
  state: props.parent.user?.state || '',
  city: props.parent.user?.city || '',
  address: props.parent.user?.address || '',
  latitude: props.parent.home_location?.latitude || '',
  longitude: props.parent.home_location?.longitude || '',
  photo: null,
  _method: "PUT"
})

// Preview image
const imagePreview = ref(props.parent.user?.photo ? `/storage/${props.parent.user.photo}` : '/images/avatar-placeholder.png')

// Methods
const onPhotoChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    // Validate file size (max 2MB)
    // if (file.size > 2 * 1024 * 1024) {
    //   ElMessage.error('حجم الصورة يجب أن لا يتجاوز 2 ميجابايت')
    //   return
    // }

    // Validate file type
    if (!file.type.startsWith('image/')) {
      ElMessage.error('الرجاء اختيار ملف صورة صالح')
      return
    }

    form.photo = file
    imagePreview.value = URL.createObjectURL(file)
  }
}

const resetForm = () => {
  form.name = props.parent.user?.name || ''
  form.email = props.parent.user?.email || ''
  form.username = props.parent.user?.username || ''
  form.password = ''
  form.phone = props.parent.user?.phone || ''
  form.blood_id = props.parent.user?.blood_id || null
  form.country = props.parent.user?.country || ''
  form.state = props.parent.user?.state || ''
  form.city = props.parent.user?.city || ''
  form.address = props.parent.user?.address || ''
  form.latitude = props.parent.homelocation?.latitude || ''
  form.longitude = props.parent.homelocation?.longitude || ''
  form.photo = null
  form.clearErrors()
  imagePreview.value = props.parent.user?.photo ? `/storage/${props.parent.user.photo}` : '/images/avatar-placeholder.png'
  ElMessage.info('تم إعادة تعيين النموذج')
}

// Submit handler
const submitForm = () => {
  processing.value = true

  // Client-side validation
  if (!form.name) {
    form.errors.name = 'الاسم مطلوب'
    processing.value = false
    ElMessage.error('يرجى إدخال الاسم')
    return
  }

  if (!form.email) {
    form.errors.email = 'البريد الإلكتروني مطلوب'
    processing.value = false
    ElMessage.error('يرجى إدخال البريد الإلكتروني')
    return
  }

  if (!form.phone) {
    form.errors.phone = 'رقم الهاتف مطلوب'
    processing.value = false
    ElMessage.error('يرجى إدخال رقم الهاتف')
    return
  }

  form.post(route('parents.update', props.parent.id), {
    onSuccess: () => {
      ElMessage.success('تم تعديل بيانات ولي الأمر بنجاح')
      processing.value = false
    },
    onError: (errors) => {
      ElMessage.error('حدث خطأ أثناء تعديل البيانات')
      processing.value = false
    },
    onFinish: () => {
      processing.value = false
    }
  })
}
</script>

<style scoped>
@import 'element-plus/dist/index.css';

/* Custom Animations */
@keyframes blob {

  0%,
  100% {
    transform: translate(0, 0) scale(1);
  }

  33% {
    transform: translate(30px, -50px) scale(1.1);
  }

  66% {
    transform: translate(-20px, 20px) scale(0.9);
  }
}

.animate-blob {
  animation: blob 7s infinite;
}

.animation-delay-2000 {
  animation-delay: 2s;
}

.animation-delay-4000 {
  animation-delay: 4s;
}

/* Element Plus Customization */
:deep(.el-input__wrapper) {
  background-color: rgba(255, 255, 255, 0.1) !important;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  box-shadow: none !important;
  transition: all 0.3s ease;
}

:deep(.el-input__wrapper:hover) {
  background-color: rgba(255, 255, 255, 0.15) !important;
  border-color: rgba(255, 255, 255, 0.3);
}

:deep(.el-input__wrapper.is-focus) {
  background-color: rgba(255, 255, 255, 0.2) !important;
  border-color: rgba(139, 92, 246, 0.5) !important;
  box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.2) !important;
}

:deep(.el-input__inner) {
  color: white !important;
}

:deep(.el-input__inner::placeholder) {
  color: rgba(255, 255, 255, 0.5) !important;
}

:deep(.el-textarea__inner) {
  background-color: rgba(255, 255, 255, 0.1) !important;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  color: white !important;
}

:deep(.el-textarea__inner:focus) {
  background-color: rgba(255, 255, 255, 0.15) !important;
  border-color: rgba(139, 92, 246, 0.5) !important;
  box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.2) !important;
}

:deep(.el-textarea__inner::placeholder) {
  color: rgba(255, 255, 255, 0.5) !important;
}

:deep(.el-select .el-input__wrapper) {
  background-color: rgba(255, 255, 255, 0.1) !important;
}

:deep(.el-select-dropdown) {
  background-color: rgba(30, 41, 59, 0.95) !important;
  backdrop-filter: blur(20px);
  border: 1px solid rgba(255, 255, 255, 0.1);
}

:deep(.el-select-dropdown__item) {
  color: white !important;
}

:deep(.el-select-dropdown__item:hover) {
  background-color: rgba(139, 92, 246, 0.3) !important;
}

:deep(.el-select-dropdown__item.selected) {
  background-color: rgba(139, 92, 246, 0.5) !important;
  color: white !important;
}

:deep(.el-input-number) {
  width: 100%;
}

:deep(.el-input-number .el-input__wrapper) {
  background-color: rgba(255, 255, 255, 0.1) !important;
}

:deep(.el-input-number .el-input-number__decrease),
:deep(.el-input-number .el-input-number__increase) {
  background-color: rgba(255, 255, 255, 0.1) !important;
  color: white !important;
  border-color: rgba(255, 255, 255, 0.2) !important;
}

:deep(.el-input-number .el-input-number__decrease:hover),
:deep(.el-input-number .el-input-number__increase:hover) {
  background-color: rgba(139, 92, 246, 0.5) !important;
}

:deep(.el-button:not(.el-button--primary)) {
  background-color: rgba(255, 255, 255, 0.1) !important;
  border-color: rgba(255, 255, 255, 0.2) !important;
  color: white !important;
}

:deep(.el-button:not(.el-button--primary):hover) {
  background-color: rgba(255, 255, 255, 0.2) !important;
  transform: translateY(-1px);
}

:deep(.el-button--primary) {
  background: linear-gradient(135deg, #8B5CF6, #EC4899) !important;
}

:deep(.el-button--primary:hover) {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px -5px rgba(139, 92, 246, 0.4);
}

:deep(.el-button--primary.is-loading) {
  background: linear-gradient(135deg, #7C3AED, #DB2777) !important;
}

/* Error states */
:deep(.is-error .el-input__wrapper) {
  border-color: #ef4444 !important;
  background-color: rgba(239, 68, 68, 0.1) !important;
}

:deep(.is-error .el-input-number__decrease),
:deep(.is-error .el-input-number__increase) {
  border-color: #ef4444 !important;
}

/* RTL Support */
:deep(.el-input__prefix) {
  margin-left: 8px;
  margin-right: 0;
}

:deep(.el-input__suffix) {
  margin-right: 8px;
  margin-left: 0;
}

:deep(.el-input-number .el-input-number__decrease) {
  left: 5px;
  right: auto;
}

:deep(.el-input-number .el-input-number__increase) {
  left: 45px;
  right: auto;
}

/* Scrollbar */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: rgba(255, 255, 255, 0.1);
  border-radius: 10px;
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(to bottom, #8B5CF6, #EC4899);
  border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(to bottom, #7C3AED, #DB2777);
}

.elegant-bg {
  /* Soft pastel gradient - easy on the eyes */
  background: linear-gradient(135deg,
      rgba(245, 247, 250, 0.97) 0%,
      rgba(240, 243, 248, 0.95) 100%);

  /* Subtle noise texture for depth */
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='1' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
}

/* Optional: Dark mode variant */
.elegant-bg-dark {
  background: linear-gradient(135deg,
      rgba(17, 25, 40, 0.98) 0%,
      rgba(30, 41, 59, 0.96) 100%);
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='1' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.05'/%3E%3C/svg%3E");
}

/* Subtle animated gradient variant */
.elegant-bg-animated {
  background: linear-gradient(-45deg,
      rgba(245, 247, 250, 0.97),
      rgba(238, 242, 255, 0.95),
      rgba(240, 248, 255, 0.96),
      rgba(245, 247, 250, 0.97));
  background-size: 400% 400%;
  animation: softGradientMove 15s ease infinite;
}

@keyframes softGradientMove {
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