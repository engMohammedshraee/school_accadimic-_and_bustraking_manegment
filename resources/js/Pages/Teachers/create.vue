<script setup>
import { ref, reactive, onUnmounted } from 'vue';
import { Head, Link, useForm } from "@inertiajs/vue3";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import { ElSelect, ElOption, ElRadioGroup, ElRadioButton, ElIcon } from "element-plus";
import { Lock, User, Message, Box, Postcard, UploadFilled, ArrowRight, ArrowLeft, Check } from "@element-plus/icons-vue";
import Banner from '@/Components/Banner.vue';
const props = defineProps({
  degrees: { type: Array, required: true },
});

// متغير للتحكم في الأقسام (التبديل الداخلي)
const activeTab = ref('account');

const form = useForm({
  name: "",
  email: "",
  password: "",
  specilaiz: "",
  expirt_years: "",
  degree: "Dib",
  salary:'',
  user_type:'teacher',
  phone:'',
  photo: null,
  university_certificate: null,
  contract_image: null,
  Cv_image:null
});

// معاينة الصور
const previewUrls = ref({
    photo: null,
    university_certificate: null,
    contract_image: null,
    Cv_image:null
});

const handleFileUpload = (event, type) => {
    const file = event.target.files[0];
    if (file) {
        form[type] = file;
        if (previewUrls.value[type]) URL.revokeObjectURL(previewUrls.value[type]);
        previewUrls.value[type] = file.type.startsWith('image/') ? URL.createObjectURL(file) : null;
    }
};

const removeFile = (type) => {
    form[type] = null;
    if (previewUrls.value[type]) {
        URL.revokeObjectURL(previewUrls.value[type]);
        previewUrls.value[type] = null;
    }
};

const submit = () => {
    form.post(route('teachers.store'), {
        forceFormData: true,
        onSuccess: () => { /* تنبيه بالنجاح */ }
    });
};

onUnmounted(() => {
    Object.values(previewUrls.value).forEach(url => { if (url) URL.revokeObjectURL(url); });
});
</script>

<template>
  <Head title="إضافة مدرس - مسار" />

  <DashboardLayouts>
    <Banner></Banner>
    <div dir="rtl" class="h-[calc(100vh-64px)] w-full overflow-hidden relative flex items-center justify-center text-white p-4 sm:p-6">
      
      <!-- <div class="absolute top-[-10%] left-[-5%] w-[600px] h-[600px] bg-emerald-100/50 rounded-full blur-[120px]"></div>
      <div class="absolute bottom-[-10%] right-[-5%] w-[500px] h-[500px] bg-blue-100/50 rounded-full blur-[100px]"></div> -->

      <div class="relative z-10 w-full max-w-5xl h-full max-h-[800px] bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 backdrop-blur-md border border-white/20 shadow-[0_20px_60px_rgba(0,0,0,0.3)] rounded-[2.5rem] flex flex-col overflow-hidden">
        
        <div class="px-10 py-8 border-b border-white/20 flex flex-col md:flex-row justify-between items-center gap-6 bg-gradient-to-r from-white/10 to-purple-500/10 backdrop-blur-sm">
          <div class="text-right">
            <h2 class="text-4xl font-black text-white tracking-tight">
              إضافة <span class="text-emerald-400">مدرس</span> جديد
            </h2>
            <p class="text-white text-base mt-1 font-medium">نظام مسار الإداري المتكامل</p>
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
                        <label class="text-base font-bold text-white mr-1 flex items-center">اسم المدرس الرباعي</label>
                        <el-input v-model="form.name" size="large" placeholder="أدخل الاسم الكامل" class="modern-input  bg-white" />
                      </div>
                      <div class="space-y-3">
                        <label class="text-base font-bold text-white mr-1 flex items-center">البريد الإلكتروني</label>
                        <el-input v-model="form.email" size="large" placeholder="email@example.com" class="modern-input text-black font-2x  bg-white" />
                      </div>
                      <div class="space-y-3">
                        <label class="text-base font-bold text-white mr-1 flex items-center">كلمة المرور</label>
                        <el-input v-model="form.password" type="password" size="large" show-password class="modern-input  bg-white" />
                      </div>
                        <div class="space-y-3">
                        <label class="text-base font-bold text-white mr-1 flex items-center"> رقم الجوال</label>
                        <el-input v-model="form.phone" type="text" size="large" show-phone class="modern-input  bg-white" />
                      </div>
                   </template>

                   <template v-else>
                      <div class="space-y-3">
                        <label class="text-base font-bold text-white">التخصص الأساسي</label>
                        <el-input v-model="form.specilaiz" size="large" class="modern-input  bg-white" />
                      </div>
                      <div class="space-y-3">
                        <label class="text-base font-bold text-white">سنوات الخبرة</label>
                        <el-input v-model="form.expirt_years" type="number" size="large" class="modern-input bg-white" />
                      </div>
                      <div class="space-y-3">
                        <label class="text-base font-bold text-white">أعلى درجة علمية</label>
                        <ElSelect v-model="form.degree" size="large" class="w-full modern-select">
                          <ElOption v-for="deg in degrees" :key="deg.value" :label="deg.label" :value="deg.value" />
                        </ElSelect>
                      </div>
                        <div class="space-y-3">
                        <label class="text-base font-bold text-white"> الراتب</label>
                        <el-input v-model="form.salary" size="large" class="modern-input bg-white" />
                      </div>
                   </template>
                </div>
              </div>

              <div v-else key="attachments" class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div v-for="type in ['photo', 'contract_image', 'university_certificate','Cv_image']" :key="type" 
                     class="group relative flex flex-col items-center">
                  
                  <div class="w-full aspect-square max-w-[220px] bg-gradient-to-br from-slate-700/50 to-slate-800/50 border-2 border-dashed border-white/30 rounded-[2rem] hover:border-emerald-400/70 hover:bg-emerald-900/20 transition-all duration-500 overflow-hidden flex flex-col items-center justify-center cursor-pointer backdrop-blur-sm">
                    
                    <label class="w-full h-full flex flex-col items-center justify-center cursor-pointer p-4">
                      <div v-if="!form[type]" class="flex flex-col items-center">
                        <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center shadow-sm mb-4 text-emerald-400 backdrop-blur-sm">
                          <el-icon v-if="type === 'photo'" size="28"><User /></el-icon>
                          <el-icon v-else size="28"><UploadFilled /></el-icon>
                        </div>
                        <span class="text-base font-bold text-white">
                          {{ type === 'photo' ? 'الصورة الشخصية' : type === 'contract_image' ? 'صورة العقد' :type === 'Cv_image'?'صورة السيفي': 'الشهادة الجامعية' }}
                        </span>
                        <p class="text-xs text-white mt-1">اضغط للرفع</p>
                      </div>

                      <img v-else :src="previewUrls[type] || '/default-file-icon.png'" 
                           class="w-full h-full object-cover rounded-[1.5rem]" />
                      
                      <input type="file" class="hidden" @change="handleFileUpload($event, type)" />
                    </label>

                    <button v-if="form[type]" @click="removeFile(type)" type="button" 
                            class="absolute top-2 left-2 w-8 h-8 bg-red-500 text-white rounded-full shadow-lg flex items-center justify-center hover:bg-red-600 transition-colors z-20">
                      ✖
                    </button>
                  </div>
                  
                  <span v-if="form[type]" class="mt-3 text-sm font-semibold text-white bg-emerald-600/20 px-4 py-1 rounded-full border border-emerald-400/30 backdrop-blur-sm">
                    تم الرفع بنجاح ✅
                  </span>
                </div>

              </div>

            </transition>
          </form>
        </div>

        <div class="px-10 py-6 bg-gradient-to-r from-slate-800/80 to-purple-800/80 border-t border-white/20 flex justify-between items-center backdrop-blur-sm">
          <Link :href="route('teachers.index')" class="text-white hover:text-red-500 font-bold transition-colors">إلغاء</Link>
          
          <div class="flex gap-4">
            <el-button v-if="activeTab !== 'account'" @click="activeTab = activeTab === 'attachments' ? 'academic' : 'account'" class="modern-btn-sec">السابق</el-button>
            
            <el-button v-if="activeTab !== 'attachments'" type="primary" @click="activeTab = activeTab === 'account' ? 'academic' : 'attachments'" class="modern-btn-pri">
              التالي <el-icon class="mr-2"><ArrowLeft /></el-icon>
            </el-button>

            <el-button v-else type="success" @click="submit" :loading="form.processing" class="modern-btn-success">
              حفظ المدرس <el-icon class="mr-2"><Check /></el-icon>
            </el-button>
          </div>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>

<style scoped>
/* انيميشن الانتقال */
.fade-slide-enter-active, .fade-slide-leave-active { transition: all 0.4s ease-in-out; }
.fade-slide-enter-from { opacity: 0; transform: translateY(10px); }

/* تابات الكبسولة الجديدة */
.custom-tabs-new {
  background: rgba(255, 255, 255, 0.1);
  padding: 5px;
  border-radius: 20px;
  backdrop-filter: blur(10px);
}
:deep(.custom-tabs-new .el-radio-button__inner) {
  border: none !important;
  background: transparent !important;
  color: rgba(255, 255, 255, 0.7);
  font-weight: 800;
  border-radius: 16px !important;
  padding: 10px 25px;
}
:deep(.custom-tabs-new .el-radio-button__original-radio:checked + .el-radio-button__inner) {
  background: rgba(255, 255, 255, 0.2) !important;
  color: #ffffff !important;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* المدخلات المودرن */
:deep(.modern-input .el-input__wrapper), :deep(.modern-select .el-input__wrapper) {
  background-color: rgba(255, 255, 255, 0.1) !important;
  box-shadow: none !important;
  border: 1.5px solid rgba(255, 255, 255, 0.2) !important;
  border-radius: 16px !important;
  padding: 8px 15px;
  backdrop-filter: blur(10px);
}
:deep(.modern-input .el-input__wrapper.is-focus) {
  border-color: #10b981 !important;
  background-color: rgba(255, 255, 255, 0.15) !important;
}

/* توحيد مقاسات الصور (Aspect Square) */
.aspect-square {
  aspect-ratio: 1 / 1;
}

/* الأزرار */
.modern-btn-pri { @apply !rounded-2xl !bg-emerald-600 !border-none !px-10 !h-12 !font-black !shadow-lg !shadow-emerald-100; }
.modern-btn-success { @apply !rounded-2xl !bg-slate-800 !border-none !px-10 !h-12 !font-black !shadow-lg !shadow-slate-200 hover:!scale-105 transition-all; }
.modern-btn-sec { @apply !rounded-2xl !border-slate-200 !text-slate-500 !font-bold !h-12 hover:!bg-slate-100; }

.custom-scrollbar::-webkit-scrollbar { width: 5px; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.3); border-radius: 10px; }
</style>