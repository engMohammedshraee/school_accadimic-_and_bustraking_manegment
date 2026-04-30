<script setup>
import { ref, onUnmounted } from 'vue';
import { Head, Link, router ,useForm } from "@inertiajs/vue3";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import { ElSelect, ElOption, ElRadioGroup, ElRadioButton, ElIcon, ElInput, ElButton, ElMessage } from "element-plus";
import { User, UploadFilled, ArrowLeft, Check, Delete } from "@element-plus/icons-vue";
import Banner from '@/Components/Banner.vue';

const props = defineProps({
  degrees: { type: Array, required: true },
  teacher: { type: Object, required: true },
});

const activeTab = ref('account');

// ⭐ متغيرات تتبع التغييرات
const newFiles = ref({
  photo: null,
  university_certificate: null,
  contract_image: null,
  Cv_image: null
});

const deletedFiles = ref({
  photo: false,
  university_certificate: false,
  contract_image: false,
  Cv_image: false
});

// الفورم للبيانات النصية
const form = useForm({
  name: props.teacher.user.name || "",
  email: props.teacher.user.email || "",
  password: "",
  specilaiz: props.teacher.specilaiz || "",
  expirt_years: props.teacher.expirt_years || "",
  degree: props.teacher.degree || "Dib",
  salary: props.teacher.salary || '',
  phone: props.teacher.user.phone || '',
  user_type: 'teacher',
  _method: 'PUT'
});

// الحصول على المستندات الموجودة
const getExistingDoc = (type) => {
  const doc = props.teacher.user.documents?.find(d => d.document_type === type);
  return doc ? `/storage/${doc.file_path}` : null;
};

// معاينة الصور
const previewUrls = ref({
  photo: props.teacher.user.photo ? `/storage/${props.teacher.user.photo}` : null,
  university_certificate: getExistingDoc('university_certificate'),
  contract_image: getExistingDoc('contract_image'),
  Cv_image: getExistingDoc('Cv_image')
});

const handleFileUpload = (event, type) => {
  const file = event.target.files[0];
  if (file) {
    newFiles.value[type] = file;
    deletedFiles.value[type] = false;
    
    if (previewUrls.value[type] && !previewUrls.value[type].includes('/storage/')) {
      URL.revokeObjectURL(previewUrls.value[type]);
    }
    
    previewUrls.value[type] = file.type.startsWith('image/') ? URL.createObjectURL(file) : null;
  }
};

const removeFile = (type) => {
  if (newFiles.value[type]) {
    if (previewUrls.value[type] && !previewUrls.value[type].includes('/storage/')) {
      URL.revokeObjectURL(previewUrls.value[type]);
    }
    newFiles.value[type] = null;
  }
  
  const existingFile = getExistingDoc(type);
  if (existingFile || (type === 'photo' && props.teacher.user.photo)) {
    deletedFiles.value[type] = true;
  }
  
  previewUrls.value[type] = null;
};

// ⭐⭐⭐ الدالة الرئيسية - ترسل جميع الحقول بنفس شكل الـ Create
const submit = () => {
  const formData = new FormData();
  
  // 1. إضافة جميع الحقول النصية (حتى الفارغة) - نفس شكل الـ Create
  const textFields = {
    name: form.name,
    email: form.email,
    password: form.password,
    specilaiz: form.specilaiz,
    expirt_years: form.expirt_years,
    degree: form.degree,
    salary: form.salary,
    user_type: form.user_type,
    phone: form.phone
  };
  
  // إضافة الحقول النصية (حتى لو كانت قيمها فارغة أو null)
  Object.keys(textFields).forEach(key => {
    const value = textFields[key];
    // نرسل القيمة كما هي، إذا كانت null أو '' نرسلها كـ null
    if (value === null || value === undefined || value === '') {
      formData.append(key, ''); // نرسل string فارغ بدل null
    } else {
      formData.append(key, value);
    }
  });
  
  // 2. معالجة الملفات بنفس طريقة الـ Create
  // photo
  if (newFiles.value.photo instanceof File) {
    // ✅ حالة رفع ملف جديد
    formData.append('photo', newFiles.value.photo);
  } else if (deletedFiles.value.photo) {
    // ✅ حالة حذف الملف
    formData.append('photo', '');
    formData.append('photo_deleted', 'true');
  } else {
    // ✅ حالة عدم تغيير الملف (نرسل null مثل الـ Create)
    formData.append('photo', '');
  }
  
  // university_certificate
  if (newFiles.value.university_certificate instanceof File) {
    formData.append('university_certificate', newFiles.value.university_certificate);
  } else if (deletedFiles.value.university_certificate) {
    formData.append('university_certificate', '');
    formData.append('university_certificate_deleted', 'true');
  } else {
    formData.append('university_certificate', '');
  }
  
  // contract_image
  if (newFiles.value.contract_image instanceof File) {
    formData.append('contract_image', newFiles.value.contract_image);
  } else if (deletedFiles.value.contract_image) {
    formData.append('contract_image', '');
    formData.append('contract_image_deleted', 'true');
  } else {
    formData.append('contract_image', '');
  }
  
  // Cv_image
  if (newFiles.value.Cv_image instanceof File) {
    formData.append('Cv_image', newFiles.value.Cv_image);
  } else if (deletedFiles.value.Cv_image) {
    formData.append('Cv_image', '');
    formData.append('Cv_image_deleted', 'true');
  } else {
    formData.append('Cv_image', '');
  }
  
  // 3. إضافة _method PUT
  formData.append('_method', 'PUT');
  
  // ✅ طباعة الـ FormData للتأكد (للتجربة)
  console.log('======= FormData being sent =======');
  for (let pair of formData.entries()) {
    if (pair[1] instanceof File) {
      console.log(pair[0] + ': [FILE] ' + pair[1].name);
    } else {
      console.log(pair[0] + ': ' + (pair[1] === '' ? '[EMPTY STRING]' : pair[1]));
    }
  }
  console.log('===================================');
  
  // إرسال باستخدام Inertia
  router.post(route('teachers.update', props.teacher.id), formData, {
    forceFormData: true,
    preserveScroll: true,
    onStart: () => {
      form.processing = true;
    },
    onSuccess: (page) => {
      ElMessage({
        message: 'تم تحديث بيانات المعلم بنجاح',
        type: 'success',
        duration: 3000
      });
      
      setTimeout(() => {
        router.get(route('teachers.index'));
      }, 1500);
    },
    onError: (errors) => {
      console.error('Errors:', errors);
      const errorMessages = Object.values(errors).join('\n');
      ElMessage({
        message: errorMessages || 'حدث خطأ أثناء حفظ البيانات',
        type: 'error',
        duration: 5000
      });
      form.processing = false;
    },
    onFinish: () => {
      form.processing = false;
    }
  });
};

const cancel = () => {
  router.get(route('teachers.index'));
};

onUnmounted(() => {
  Object.values(previewUrls.value).forEach(url => {
    if (url && !url.includes('/storage/')) {
      URL.revokeObjectURL(url);
    }
  });
});
</script>

<template>
  <Head :title="`تعديل بيانات: ${teacher.user.name}`" />

  <DashboardLayouts>
    <Banner />
    <div dir="rtl" class="h-[calc(100vh-64px)] w-full overflow-hidden relative flex items-center justify-center text-white p-4 sm:p-6">
      
      <div class="relative z-10 w-full max-w-5xl h-full max-h-[800px] bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 backdrop-blur-md border border-white/20 shadow-2xl rounded-[2.5rem] flex flex-col overflow-hidden">
        
        <div class="px-10 py-8 border-b border-white/20 flex flex-col md:flex-row justify-between items-center gap-6 bg-white/5 backdrop-blur-sm">
          <div class="text-right">
            <h2 class="text-4xl font-black text-white tracking-tight">
              تعديل بيانات <span class="text-emerald-400">المدرس</span>
            </h2>
            <p class="text-white/70 text-base mt-1">تحديث معلومات الملف الشخصي والمهني</p>
          </div>

          <ElRadioGroup v-model="activeTab" size="large" class="custom-tabs-new">
            <ElRadioButton label="account">بيانات الحساب</ElRadioButton>
            <ElRadioButton label="academic">المعلومات المهنية</ElRadioButton>
            <ElRadioButton label="attachments">المرفقات</ElRadioButton>
          </ElRadioGroup>
        </div>

        <div class="flex-1 overflow-y-auto p-10 custom-scrollbar text-white">
          <form @submit.prevent="submit" id="teacherForm">
            <transition name="fade-slide" mode="out-in">
              
              <div v-if="activeTab === 'account' || activeTab === 'academic'" :key="activeTab">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                  <template v-if="activeTab === 'account'">
                    <div class="space-y-3">
                      <label class="text-base font-bold text-white">الاسم الكامل</label>
                      <el-input v-model="form.name" size="large" class="modern-input" />
                    </div>
                    
                    <div class="space-y-3">
                      <label class="text-base font-bold text-white">البريد الإلكتروني</label>
                      <el-input v-model="form.email" size="large" class="modern-input" />
                    </div>
                    
                    <div class="space-y-3">
                      <label class="text-base font-bold text-white">تغيير كلمة المرور</label>
                      <el-input v-model="form.password" type="password" size="large" placeholder="اتركها فارغة للحفاظ على الحالية" show-password class="modern-input" />
                    </div>
                    
                    <div class="space-y-3">
                      <label class="text-base font-bold text-white">رقم الجوال</label>
                      <el-input v-model="form.phone" size="large" class="modern-input" />
                    </div>
                  </template>

                  <template v-else>
                    <div class="space-y-3">
                      <label class="text-base font-bold text-white">التخصص</label>
                      <el-input v-model="form.specilaiz" size="large" class="modern-input" />
                    </div>
                    
                    <div class="space-y-3">
                      <label class="text-base font-bold text-white">سنوات الخبرة</label>
                      <el-input v-model="form.expirt_years" type="number" size="large" class="modern-input" />
                    </div>
                    
                    <div class="space-y-3">
                      <label class="text-base font-bold text-white">الدرجة العلمية</label>
                      <ElSelect v-model="form.degree" size="large" class="w-full modern-select">
                        <ElOption v-for="deg in degrees" :key="deg.value" :label="deg.label" :value="deg.value" />
                      </ElSelect>
                    </div>
                    
                    <div class="space-y-3">
                      <label class="text-base font-bold text-white">الراتب</label>
                      <el-input v-model="form.salary" type="number" size="large" class="modern-input" />
                    </div>
                  </template>
                </div>
              </div>

              <div v-else key="attachments" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 text-center">
                <!-- photo -->
                <div class="group relative flex flex-col items-center">
                  <div class="w-full aspect-square max-w-[200px] bg-white/10 border-2 border-dashed border-white/20 rounded-[2rem] hover:border-emerald-400 transition-all overflow-hidden flex flex-col items-center justify-center cursor-pointer relative">
                    <label class="w-full h-full flex flex-col items-center justify-center cursor-pointer">
                      <div v-if="!previewUrls.photo" class="p-4 text-center">
                        <el-icon size="32" class="text-white/30"><UploadFilled /></el-icon>
                        <p class="text-xs mt-2 text-white/50">رفع صورة شخصية</p>
                      </div>
                      <img v-else :src="previewUrls.photo" class="w-full h-full object-cover" />
                      <input type="file" class="hidden" accept="image/*" @change="handleFileUpload($event, 'photo')" />
                    </label>
                    <button v-if="previewUrls.photo || newFiles.photo" @click="removeFile('photo')" type="button" class="absolute top-2 left-2 w-8 h-8 bg-red-500 hover:bg-red-600 rounded-full flex items-center justify-center text-white transition-all opacity-0 group-hover:opacity-100">
                      <el-icon><Delete /></el-icon>
                    </button>
                  </div>
                  <span class="mt-3 text-sm font-bold text-white/80">الصورة الشخصية</span>
                </div>

                <!-- university_certificate -->
                <div class="group relative flex flex-col items-center">
                  <div class="w-full aspect-square max-w-[200px] bg-white/10 border-2 border-dashed border-white/20 rounded-[2rem] hover:border-emerald-400 transition-all overflow-hidden flex flex-col items-center justify-center cursor-pointer relative">
                    <label class="w-full h-full flex flex-col items-center justify-center cursor-pointer">
                      <div v-if="!previewUrls.university_certificate" class="p-4 text-center">
                        <el-icon size="32" class="text-white/30"><UploadFilled /></el-icon>
                        <p class="text-xs mt-2 text-white/50">رفع الشهادة</p>
                      </div>
                      <img v-else :src="previewUrls.university_certificate" class="w-full h-full object-cover" />
                      <input type="file" class="hidden" accept="image/*,application/pdf" @change="handleFileUpload($event, 'university_certificate')" />
                    </label>
                    <button v-if="previewUrls.university_certificate || newFiles.university_certificate" @click="removeFile('university_certificate')" type="button" class="absolute top-2 left-2 w-8 h-8 bg-red-500 hover:bg-red-600 rounded-full flex items-center justify-center text-white transition-all opacity-0 group-hover:opacity-100">
                      <el-icon><Delete /></el-icon>
                    </button>
                  </div>
                  <span class="mt-3 text-sm font-bold text-white/80">الشهادة الجامعية</span>
                </div>

                <!-- contract_image -->
                <div class="group relative flex flex-col items-center">
                  <div class="w-full aspect-square max-w-[200px] bg-white/10 border-2 border-dashed border-white/20 rounded-[2rem] hover:border-emerald-400 transition-all overflow-hidden flex flex-col items-center justify-center cursor-pointer relative">
                    <label class="w-full h-full flex flex-col items-center justify-center cursor-pointer">
                      <div v-if="!previewUrls.contract_image" class="p-4 text-center">
                        <el-icon size="32" class="text-white/30"><UploadFilled /></el-icon>
                        <p class="text-xs mt-2 text-white/50">رفع العقد</p>
                      </div>
                      <img v-else :src="previewUrls.contract_image" class="w-full h-full object-cover" />
                      <input type="file" class="hidden" accept="image/*,application/pdf" @change="handleFileUpload($event, 'contract_image')" />
                    </label>
                    <button v-if="previewUrls.contract_image || newFiles.contract_image" @click="removeFile('contract_image')" type="button" class="absolute top-2 left-2 w-8 h-8 bg-red-500 hover:bg-red-600 rounded-full flex items-center justify-center text-white transition-all opacity-0 group-hover:opacity-100">
                      <el-icon><Delete /></el-icon>
                    </button>
                  </div>
                  <span class="mt-3 text-sm font-bold text-white/80">العقد</span>
                </div>

                <!-- Cv_image -->
                <div class="group relative flex flex-col items-center">
                  <div class="w-full aspect-square max-w-[200px] bg-white/10 border-2 border-dashed border-white/20 rounded-[2rem] hover:border-emerald-400 transition-all overflow-hidden flex flex-col items-center justify-center cursor-pointer relative">
                    <label class="w-full h-full flex flex-col items-center justify-center cursor-pointer">
                      <div v-if="!previewUrls.Cv_image" class="p-4 text-center">
                        <el-icon size="32" class="text-white/30"><UploadFilled /></el-icon>
                        <p class="text-xs mt-2 text-white/50">رفع السيرة الذاتية</p>
                      </div>
                      <img v-else :src="previewUrls.Cv_image" class="w-full h-full object-cover" />
                      <input type="file" class="hidden" accept="image/*,application/pdf" @change="handleFileUpload($event, 'Cv_image')" />
                    </label>
                    <button v-if="previewUrls.Cv_image || newFiles.Cv_image" @click="removeFile('Cv_image')" type="button" class="absolute top-2 left-2 w-8 h-8 bg-red-500 hover:bg-red-600 rounded-full flex items-center justify-center text-white transition-all opacity-0 group-hover:opacity-100">
                      <el-icon><Delete /></el-icon>
                    </button>
                  </div>
                  <span class="mt-3 text-sm font-bold text-white/80">السيرة الذاتية</span>
                </div>
              </div>
            </transition>
          </form>
        </div>

        <div class="px-10 py-6 bg-white/5 border-t border-white/20 flex justify-between items-center backdrop-blur-sm">
          <button @click="cancel" type="button" class="text-white/60 hover:text-white transition-colors flex items-center gap-2">
            <el-icon><ArrowLeft /></el-icon>
            إلغاء
          </button>
          
          <div class="flex gap-4">
            <el-button v-if="activeTab !== 'account'" @click="activeTab = activeTab === 'attachments' ? 'academic' : 'account'" class="modern-btn-sec">
              السابق
            </el-button>
            
            <el-button v-if="activeTab !== 'attachments'" type="primary" @click="activeTab = activeTab === 'account' ? 'academic' : 'attachments'" class="modern-btn-pri">
              التالي
            </el-button>

            <el-button v-else type="success" @click="submit" :loading="form.processing" class="modern-btn-success">
              تحديث البيانات 
              <el-icon class="mr-2"><Check /></el-icon>
            </el-button>
          </div>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>

<style scoped>
.custom-tabs-new { @apply bg-white/10 p-1.5 rounded-[20px] backdrop-blur-md; }
:deep(.el-radio-button__inner) { @apply !border-none !bg-transparent !text-white/60 !font-bold !rounded-[16px] !px-6 !py-2.5; }
:deep(.is-active .el-radio-button__inner) { @apply !bg-white/20 !text-white !shadow-lg; }
.modern-input :deep(.el-input__wrapper) { @apply !bg-white/10 !shadow-none !border-white/20 !border-2 !rounded-[16px] !text-white; }
.modern-input :deep(.el-input__inner) { @apply !text-white placeholder:!text-white/50; }
.modern-select :deep(.el-input__wrapper) { @apply !bg-white/10 !shadow-none !border-white/20 !border-2 !rounded-[16px]; }
.modern-select :deep(.el-input__inner) { @apply !text-white; }
.modern-btn-success { @apply !rounded-2xl !bg-emerald-600 !border-none !px-10 !h-12 !font-black hover:!scale-105 transition-all; }
.modern-btn-pri { @apply !rounded-2xl !bg-indigo-600 !border-none !px-10 !h-12 !font-black; }
.modern-btn-sec { @apply !rounded-2xl !bg-white/5 !border-white/20 !text-white !h-12; }
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.2); border-radius: 10px; }
.fade-slide-enter-active, .fade-slide-leave-active { transition: all 0.3s ease; }
.fade-slide-enter-from { opacity: 0; transform: translateX(20px); }
.fade-slide-leave-to { opacity: 0; transform: translateX(-20px); }
</style>