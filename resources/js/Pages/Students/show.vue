<template>
  <Head :title="`عرض بيانات الطالب - ${studentName}`" />

  <DashboardLayouts>
    <div dir="rtl" class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50/30 to-indigo-50/20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8 space-y-6 lg:space-y-8">
        
        <!-- Hero Section with Student Identity -->
        <div class="relative overflow-hidden rounded-2xl lg:rounded-3xl bg-white shadow-xl border border-slate-100">
          <!-- Decorative Background -->
          <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 via-blue-600 to-sky-600 opacity-95"></div>
          <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
          <div class="absolute bottom-0 left-0 w-96 h-96 bg-sky-400/20 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
          
          <div class="relative px-6 py-8 lg:px-10 lg:py-10">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
              <!-- Student Identity -->
              <div class="flex items-center gap-5 lg:gap-6">
                <div class="relative">
                  <div class="absolute inset-0 rounded-full bg-white/20 blur-md"></div>
                  <img 
                    :src="studentPhoto" 
                    :alt="studentName"
                    class="relative w-24 h-24 lg:w-28 lg:h-28 rounded-full object-cover border-4 border-white shadow-xl"
                  />
                  <div class="absolute bottom-1 right-1 w-4 h-4 bg-emerald-500 rounded-full border-2 border-white"></div>
                </div>
                <div>
                  <div class="flex items-center gap-2 mb-2">
                    <span class="px-2.5 py-0.5 bg-white/20 backdrop-blur-sm rounded-full text-xs font-medium text-white">ملف الطالب</span>
                    <span class="px-2.5 py-0.5 bg-amber-400/30 backdrop-blur-sm rounded-full text-xs font-medium text-white">عام {{ student.year_admitted || 'الحالي' }}</span>
                  </div>
                  <h1 class="text-2xl lg:text-3xl font-bold text-white">{{ studentName }}</h1>
                  <p class="text-sky-100/80 text-sm mt-1">رقم الطالب: {{ student.id }}</p>
                </div>
              </div>
              
              <!-- Action Buttons -->
              <div class="flex items-center gap-3">
                <Link
                   :href="route('student.grade', student.grade_id)"
                  class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 backdrop-blur-sm text-white font-medium hover:bg-white/20 transition-all duration-200"
                >
                  <ElIcon><ArrowLeft /></ElIcon>
                  <span>العودة للطلاب</span>
                </Link>
                <Link
                  :href="route('students.edit', props.student.id)"
                  class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white text-indigo-700 font-medium shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all duration-200"
                >
                  <ElIcon><Edit /></ElIcon>
                  <span>تعديل الملف</span>
                </Link>
              </div>
            </div>
          </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
          
          <!-- Left Column - Academic Info & Stats -->
          <div class="lg:col-span-2 space-y-6 lg:space-y-8">
            <!-- Academic Status Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div class="group relative overflow-hidden rounded-xl bg-white p-5 shadow-md hover:shadow-lg transition-all duration-300 border border-slate-100">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="relative">
                  <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                  </div>
                  <p class="text-xs text-slate-500 uppercase tracking-wide">المرحلة الدراسية</p>
                  <p class="text-lg font-bold text-slate-800 mt-1">{{ student.stage?.name || 'غير محدد' }}</p>
                </div>
              </div>
              
              <div class="group relative overflow-hidden rounded-xl bg-white p-5 shadow-md hover:shadow-lg transition-all duration-300 border border-slate-100">
                <div class="relative">
                  <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                  </div>
                  <p class="text-xs text-slate-500 uppercase tracking-wide">الصف الدراسي</p>
                  <p class="text-lg font-bold text-slate-800 mt-1">{{ student.grade?.name || 'غير محدد' }}</p>
                </div>
              </div>
              
              <div class="group relative overflow-hidden rounded-xl bg-white p-5 shadow-md hover:shadow-lg transition-all duration-300 border border-slate-100">
                <div class="relative">
                  <div class="w-10 h-10 rounded-lg bg-sky-100 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                  </div>
                  <p class="text-xs text-slate-500 uppercase tracking-wide">الشعبة</p>
                  <p class="text-lg font-bold text-slate-800 mt-1">{{ student.section?.name || 'غير محدد' }}</p>
                </div>
              </div>
            </div>

            <!-- Personal Information Section -->
            <div class="bg-white rounded-xl shadow-md border border-slate-100 overflow-hidden">
              <div class="px-6 py-4 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100">
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                  </div>
                  <h2 class="text-lg font-semibold text-slate-800">المعلومات الشخصية</h2>
                </div>
              </div>
              <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                  <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">البريد الإلكتروني</p>
                    <p class="text-sm font-medium text-slate-700 mt-1 break-all">{{ student.user?.email || 'غير محدد' }}</p>
                  </div>
                  <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">رقم الجوال</p>
                    <p class="text-sm font-medium text-slate-700 mt-1 dir-ltr">{{ student.user?.phone || 'غير محدد' }}</p>
                  </div>
                  <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">تاريخ الميلاد</p>
                    <p class="text-sm font-medium text-slate-700 mt-1">{{ student.user?.birthdate || 'غير محدد' }}</p>
                  </div>
                  <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">الجنس</p>
                    <div class="mt-1">
                      <span :class="genderClass" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-medium">
                        <span>{{ genderLabel }}</span>
                      </span>
                    </div>
                  </div>
                  <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">فصيلة الدم</p>
                    <p class="text-sm font-medium text-slate-700 mt-1">{{ student.user?.bloodGroup?.name || 'غير محدد' }}</p>
                  </div>
                  <div>
                    <p class="text-xs text-slate-400 uppercase tracking-wide">حالة التسجيل</p>
                    <div class="mt-1">
                      <span :class="student.grade ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'" class="inline-flex px-2.5 py-1 rounded-lg text-xs font-medium">
                        {{ student.grade ? 'مسجل' : 'غير مسجل' }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Address & Location -->
            <div class="bg-white rounded-xl shadow-md border border-slate-100 overflow-hidden">
              <div class="px-6 py-4 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100">
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-lg bg-cyan-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                  </div>
                  <h2 class="text-lg font-semibold text-slate-800">العنوان والسكن</h2>
                </div>
              </div>
              <div class="p-6">
                <div class="flex items-start gap-3 p-4 bg-slate-50 rounded-xl">
                  <svg class="w-5 h-5 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                  <div>
                    <p class="text-sm text-slate-500">العنوان بالكامل</p>
                    <p class="text-base font-medium text-slate-800 mt-1">{{ student.user?.address || 'غير محدد' }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Column - Bus & Guardians -->
          <div class="space-y-6 lg:space-y-8">
            <!-- Bus Information Card -->
            <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-xl shadow-lg overflow-hidden">
              <div class="px-6 py-5 border-b border-slate-700">
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-lg bg-amber-500/20 flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                  </div>
                  <h2 class="text-lg font-semibold text-white">معلومات الحافلة</h2>
                </div>
              </div>
              <div class="p-6 space-y-4">
                <div class="flex justify-between items-center py-2 border-b border-slate-700/50">
                  <span class="text-sm text-slate-300">رقم الحافلة</span>
                  <span class="text-base font-bold text-white">{{ student.bus?.plate_number || student.bus?.plat_number || 'غير مخصص' }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-700/50">
                  <span class="text-sm text-slate-300">رقم التعريف</span>
                  <span class="text-base font-medium text-white">{{ student.bus?.id || '---' }}</span>
                </div>
                <div class="mt-4 pt-2">
                  <div class="flex items-center gap-2 text-slate-300 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>حالة الحافلة: {{ student.bus ? 'نشطة' : 'غير مرتبط' }}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Guardians Card -->
            <div class="bg-white rounded-xl shadow-md border border-slate-100 overflow-hidden">
              <div class="px-6 py-4 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100">
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                  </div>
                  <h2 class="text-lg font-semibold text-slate-800">أولياء الأمور</h2>
                  <span class="mr-auto text-xs text-slate-400">{{ guardianList.length }} ولي أمر</span>
                </div>
              </div>
              <div class="p-6">
                <div v-if="guardianList.length" class="space-y-3">
                  <div
                    v-for="guardian in guardianList"
                    :key="guardian.id"
                    class="group relative rounded-xl bg-slate-50 p-4 hover:bg-white hover:shadow-md transition-all duration-200 border border-slate-100"
                  >
                    <div class="flex items-center justify-between">
                      <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-100 to-indigo-100 flex items-center justify-center">
                          <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <div>
                          <h3 class="font-semibold text-slate-800">{{ guardian.user?.name || 'ولي أمر' }}</h3>
                          <p class="text-xs text-slate-400 mt-0.5">{{ guardian.pivot?.relation || 'صلة القرابة غير محددة' }}</p>
                        </div>
                      </div>
                      <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-500 dir-ltr">{{ guardian.user?.phone || '---' }}</span>
                        <div class="w-2 h-2 rounded-full bg-emerald-400"></div>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else class="text-center py-8">
                  <div class="w-16 h-16 mx-auto bg-slate-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                  </div>
                  <p class="text-sm text-slate-500">لا توجد بيانات لأولياء الأمور</p>
                </div>
              </div>
            </div>

            <!-- Quick Stats Card -->
            <div class="bg-white rounded-xl shadow-md border border-slate-100 overflow-hidden">
              <div class="px-6 py-4 bg-gradient-to-r from-slate-50 to-white border-b border-slate-100">
                <h3 class="text-sm font-semibold text-slate-600">إحصائيات سريعة</h3>
              </div>
              <div class="p-5 space-y-3">
                <div class="flex justify-between items-center">
                  <span class="text-sm text-slate-500">سنة الالتحاق</span>
                  <span class="font-semibold text-slate-800">{{ student.year_admitted || 'غير محدد' }}</span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-sm text-slate-500">تاريخ الإنشاء</span>
                  <span class="font-semibold text-slate-800">{{ formatDate(student.created_at) }}</span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-sm text-slate-500">آخر تحديث</span>
                  <span class="font-semibold text-slate-800">{{ formatDate(student.updated_at) }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>

<script setup>
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import { Head, Link } from "@inertiajs/vue3";
import { ElIcon } from "element-plus";
import { ArrowLeft, Edit } from "@element-plus/icons-vue";
import { computed } from "vue";

const props = defineProps({
  student: Object,
});

const studentName = computed(() => props.student?.user?.name || "الطالب");
const studentPhoto = computed(() =>
  props.student?.user?.photo
    ? `/storage/${props.student.user.photo}`
    : "/images/default-avatar.png"
);
const genderLabel = computed(() => {
  if (props.student?.user?.gender === "male") return "ذكر";
  if (props.student?.user?.gender === "female") return "أنثى";
  return "غير محدد";
});
const genderClass = computed(() => {
  if (props.student?.user?.gender === "male") return "bg-blue-100 text-blue-700";
  if (props.student?.user?.gender === "female") return "bg-pink-100 text-pink-700";
  return "bg-slate-100 text-slate-600";
});
const guardianList = computed(() => props.student?.guardians || []);

const formatDate = (date) => {
  if (!date) return "غير محدد";
  return new Date(date).toLocaleDateString("ar-EG");
};
</script>

<style scoped>
.dir-ltr {
  direction: ltr;
  display: inline-block;
}
</style>