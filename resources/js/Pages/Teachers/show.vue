<template>
  <Head :title="`تفاصيل المعلم - ${teacherName}`" />

  <DashboardLayouts>
    <div dir="rtl" class="min-h-screen bg-gradient-to-br from-slate-50 via-sky-50 to-indigo-50 py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Header -->
        <div class="overflow-hidden rounded-[2rem] bg-white shadow-lg border border-slate-200">
          <div class="relative overflow-hidden bg-gradient-to-r from-sky-600 via-cyan-600 to-indigo-700 px-6 py-8 sm:px-10 sm:py-10">
            <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.35),_transparent_40%)]"></div>
            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
              <div class="flex items-center gap-5">
                <div class="relative">
                  <div class="absolute inset-0 rounded-full bg-white/20 blur-xl"></div>
                  <img
                    :src="teacherPhoto"
                    :alt="teacherName"
                    class="relative h-28 w-28 rounded-full border-4 border-white object-cover shadow-xl"
                  />
                </div>
                <div class="text-white">
                  <p class="text-xs uppercase tracking-[0.24em] text-cyan-100/90">عرض بيانات المعلم</p>
                  <h1 class="mt-3 text-3xl font-semibold sm:text-4xl">{{ teacherName }}</h1>
                  <p class="mt-2 text-sm text-cyan-100/90">{{ teacher.specilaiz || 'تخصص غير محدد' }}</p>
                </div>
              </div>

              <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <button @click="comback"
            
                  class="inline-flex items-center justify-center rounded-2xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-white/20"
                >
                  العودة للقائمة
                </button>
                <Link
                  :href="route('teachers.edit', teacher.id)"
                  class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-slate-800 shadow-sm transition hover:bg-slate-100"
                >
                  تعديل الملف
                </Link>
              </div>
            </div>
          </div>

          <div class="grid gap-4 border-t border-slate-100 bg-slate-50 p-5 sm:grid-cols-2 lg:grid-cols-4 lg:p-6">
            <div class="rounded-3xl bg-white p-4 shadow-sm border border-slate-200">
              <p class="text-xs text-slate-400">رقم المعلم</p>
              <p class="mt-3 text-lg font-semibold text-slate-900">{{ teacher.id }}</p>
            </div>
            <div class="rounded-3xl bg-white p-4 shadow-sm border border-slate-200">
              <p class="text-xs text-slate-400">سنة الخبرة</p>
              <p class="mt-3 text-lg font-semibold text-slate-900">{{ teacher.expirt_years ?? 'غير محدد' }} سنة</p>
            </div>
            <div class="rounded-3xl bg-white p-4 shadow-sm border border-slate-200">
              <p class="text-xs text-slate-400">الدرجة العلمية</p>
              <p class="mt-3 text-lg font-semibold text-slate-900">{{ degreeLabel(teacher.degree) }}</p>
            </div>
            <div class="rounded-3xl bg-white p-4 shadow-sm border border-slate-200">
              <p class="text-xs text-slate-400">عدد المستندات</p>
              <p class="mt-3 text-lg font-semibold text-slate-900">{{ documents.length }}</p>
            </div>
          </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[2fr_1fr]">
          <div class="space-y-6">
            <section class="rounded-[2rem] bg-white p-6 shadow-lg border border-slate-200">
              <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                  <h2 class="text-xl font-semibold text-slate-900">المعلومات الأساسية</h2>
                  <p class="mt-1 text-sm text-slate-500">تفاصيل المعلم الواجب عرضها بوضوح.</p>
                </div>
              </div>

              <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-3xl bg-slate-50 p-5 border border-slate-200">
                  <p class="text-xs uppercase tracking-[0.18em] text-slate-400">الجوال</p>
                  <p class="mt-3 text-base font-semibold text-slate-900">{{ teacher.phone || 'غير محدد' }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-5 border border-slate-200">
                  <p class="text-xs uppercase tracking-[0.18em] text-slate-400">التخصص</p>
                  <p class="mt-3 text-base font-semibold text-slate-900">{{ teacher.specilaiz || 'غير محدد' }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-5 border border-slate-200">
                  <p class="text-xs uppercase tracking-[0.18em] text-slate-400">الدرجة</p>
                  <p class="mt-3 text-base font-semibold text-slate-900">{{ degreeLabel(teacher.degree) }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-5 border border-slate-200">
                  <p class="text-xs uppercase tracking-[0.18em] text-slate-400">عدد المستندات</p>
                  <p class="mt-3 text-base font-semibold text-slate-900">{{ documents.length }}</p>
                </div>
              </div>
            </section>

            <section class="rounded-[2rem] bg-white p-6 shadow-lg border border-slate-200">
              <div class="flex items-center justify-between gap-4">
                <div>
                  <h2 class="text-xl font-semibold text-slate-900">المستندات</h2>
                  <p class="mt-1 text-sm text-slate-500">يمكنك تنزيل أي مستند متاح.</p>
                </div>
              </div>

              <div class="mt-6 space-y-4">
                <div v-if="displayDocuments.length" class="grid gap-4 sm:grid-cols-2">
                  <div
                    v-for="docCard in displayDocuments"
                    :key="docCard.type"
                    class="rounded-[2rem] border border-slate-200 bg-slate-50 p-5 shadow-sm"
                  >
                    <div class="flex items-center justify-between gap-3">
                      <div>
                        <p class="text-sm font-semibold text-slate-900">{{ docCard.label }}</p>
                        <p class="mt-2 text-xs text-slate-400">نوع الملف: {{ docCard.type }}</p>
                      </div>
                      <span
                        class="inline-flex rounded-full px-3 py-1 text-xs font-semibold"
                        :class="docCard.exists ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'"
                      >
                        {{ docCard.exists ? 'متوفر' : 'غير موجود' }}
                      </span>
                    </div>

                    <div v-if="docCard.exists" class="mt-4 space-y-4">
                      <div class="relative h-[100px] w-[100px] overflow-hidden rounded-3xl border border-slate-200 bg-white">
                        <img
                          :src="getDocumentUrl(docCard.doc)"
                          :alt="docCard.label"
                          class="h-full w-full object-cover"
                        />
                      </div>
                      <div class="flex flex-wrap items-center gap-2">
                        <a
                          :href="getDocumentUrl(docCard.doc)"
                          target="_blank"
                          class="inline-flex items-center rounded-2xl bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700"
                        >
                          عرض / تنزيل
                        </a>
                        <span class="text-sm text-slate-500 break-all">{{ docCard.doc.file_name }}</span>
                      </div>
                    </div>

                    <div v-else class="mt-4 rounded-3xl border border-dashed border-slate-300 bg-white/80 p-5 text-center text-slate-500">
                      لا يوجد مستند من هذا النوع.
                    </div>
                  </div>
                </div>

                <div v-else class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-slate-500">
                  لا توجد مستندات مرتبطة بهذا المعلم.
                </div>
              </div>
            </section>
          </div>

          <aside class="space-y-6">
            <section class="rounded-[2rem] bg-white p-6 shadow-lg border border-slate-200">
              <h2 class="text-xl font-semibold text-slate-900">نظرة سريعة</h2>
              <div class="mt-5 space-y-4">
                <div class="flex items-center justify-between rounded-3xl bg-slate-50 p-4 border border-slate-200">
                  <span class="text-sm text-slate-500">اسم المعلم</span>
                  <span class="text-sm font-semibold text-slate-900">{{ teacherName }}</span>
                </div>
                <div class="flex items-center justify-between rounded-3xl bg-slate-50 p-4 border border-slate-200">
                  <span class="text-sm text-slate-500">هاتف</span>
                  <span class="text-sm font-semibold text-slate-900">{{ teacher.phone || 'غير محدد' }}</span>
                </div>
                <div class="flex items-center justify-between rounded-3xl bg-slate-50 p-4 border border-slate-200">
                  <span class="text-sm text-slate-500">درجة</span>
                  <span class="text-sm font-semibold text-slate-900">{{ degreeLabel(teacher.degree) }}</span>
                </div>
                <div class="flex items-center justify-between rounded-3xl bg-slate-50 p-4 border border-slate-200">
                  <span class="text-sm text-slate-500">خبرة</span>
                  <span class="text-sm font-semibold text-slate-900">{{ teacher.expirt_years ?? 'غير محدد' }} سنة</span>
                </div>
              </div>
            </section>

            <section class="rounded-[2rem] bg-slate-950 p-6 shadow-lg text-white">
              <h2 class="text-xl font-semibold">سريع</h2>
              <p class="mt-3 text-sm leading-relaxed text-slate-300">هذه الصفحة تعرض بيانات المعلم الأساسية والمستندات المرتبطة به بتصميم عصري وبسيط.</p>
            </section>
          </aside>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>

<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue';

const props = defineProps({
  teacher: Object,
});
 const comback=()=>{
  window.history.back();
 }
const teacherName = computed(() => props.teacher?.name || 'المعلم');

const teacherPhoto = computed(() => {
  const path = props.teacher?.photo;
  if (!path) {
    return '/images/default-avatar.png';
  }
  return path.startsWith('http') ? path : `/storage/${path}`;
});

const documents = computed(() => props.teacher?.documents || []);

const degreeLabel = (degree) => {
  const map = {
    Dib: 'دبلوم',
    Bic: 'بكالوريوس',
    master: 'ماجستير',
    dr: 'دكتوراه',
  };
  return map[degree] || degree || 'غير محدد';
};

const documentDefinitions = [
  { type: 'university_certificate', label: 'شهادة الجامعة' },
  { type: 'contract_image', label: 'عقد العمل' },
  { type: 'Cv_image', label: 'السيرة الذاتية' },
];

const displayDocuments = computed(() => {
  return documentDefinitions.map((item) => {
    const doc = documents.value.find((docItem) => docItem.document_type === item.type || docItem.type === item.type);
    return {
      ...item,
      doc,
      exists: Boolean(doc),
    };
  });
});

const documentTypeLabel = (type) => {
  const map = {
    university_certificate: 'شهادة الجامعة',
    contract_image: 'عقد العمل',
    Cv_image: 'السيرة الذاتية',
  };
  return map[type] || type.replace(/_/g, ' ');
};

const getDocumentUrl = (pathOrDoc) => {
  if (!pathOrDoc) return '#';
  const path = typeof pathOrDoc === 'string' ? pathOrDoc : pathOrDoc.path || pathOrDoc.file_path;
  if (!path) return '#';
  return path.startsWith('http') ? path : `/storage/${path}`;
};
</script>

<style scoped>
</style>
