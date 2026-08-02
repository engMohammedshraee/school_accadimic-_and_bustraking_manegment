<template>
  <Head :title="`مواد ${teacherName}`" />

  <DashboardLayouts>
    <div dir="rtl" class="min-h-screen bg-gradient-to-br from-slate-50 via-sky-50 to-indigo-50 py-8">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <el-card class="rounded-[2rem] border border-slate-200/80 bg-white/90 shadow-xl shadow-slate-200/50">
          <div class="flex flex-col gap-5 rounded-[1.75rem] bg-gradient-to-r from-sky-600 via-cyan-500 to-indigo-700 p-6 text-white shadow-lg sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-3">
              <p class="text-sm uppercase tracking-[0.25em] text-cyan-100/80">عرض مواد المعلم</p>
              <h1 class="text-3xl font-semibold tracking-tight">{{ teacherName }}</h1>
              <p class="max-w-2xl text-sm text-cyan-100/85">
                عرض المواد المرتبطة بالمعلم مع معلومات الصف والشعبة بشكل أنيق وسريع.
              </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
              <Link
                :href="route('dashboard')"
                class="inline-flex items-center justify-center rounded-3xl bg-white px-5 py-3 text-sm font-semibold text-slate-900 shadow-md transition hover:bg-slate-100"
              >
                العودة إلى لوحة التحكم
              </Link>
              <div class="inline-flex items-center gap-3 rounded-3xl bg-white/10 px-5 py-3 text-sm font-medium text-cyan-100">
                <span class="text-lg font-semibold">{{ subjectCount }}</span>
                <span>عدد المواد</span>
              </div>
            </div>
          </div>

          <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl bg-slate-50 p-5 shadow-sm border border-slate-200">
              <p class="text-xs uppercase tracking-[0.24em] text-slate-400">عدد المواد</p>
              <p class="mt-3 text-2xl font-semibold text-slate-900">{{ subjectCount }}</p>
            </div>
            <div class="rounded-3xl bg-slate-50 p-5 shadow-sm border border-slate-200">
              <p class="text-xs uppercase tracking-[0.24em] text-slate-400">عدد الصفوف</p>
              <p class="mt-3 text-2xl font-semibold text-slate-900">{{ gradesCount }}</p>
            </div>
            <div class="rounded-3xl bg-slate-50 p-5 shadow-sm border border-slate-200">
              <p class="text-xs uppercase tracking-[0.24em] text-slate-400">عدد الشعب</p>
              <p class="mt-3 text-2xl font-semibold text-slate-900">{{ sectionsCount }}</p>
            </div>
            <div class="rounded-3xl bg-slate-50 p-5 shadow-sm border border-slate-200">
              <p class="text-xs uppercase tracking-[0.24em] text-slate-400">آخر تحديث</p>
              <p class="mt-3 text-2xl font-semibold text-slate-900">{{ lastUpdated }}</p>
            </div>
          </div>
        </el-card>

        <div class="mt-8">
          <el-card
            class="rounded-[2rem] border border-slate-200 bg-white/95 shadow-xl"
            shadow="hover"
            v-loading="loading"
          >
            <template #header>
              <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                  <h2 class="text-xl font-semibold text-slate-900">قائمة المواد</h2>
                  <p class="mt-1 text-sm text-slate-500">جميع المواد المرتبطة بهذا المعلم مع الصف والشعبة.</p>
                </div>
                <div class="inline-flex items-center gap-3 rounded-3xl bg-slate-100 px-4 py-2 text-sm text-slate-600">
                  <span class="font-semibold text-slate-900">{{ subjectCount }}</span>
                  مادة
                </div>
              </div>
            </template>

            <div v-if="loading" class="space-y-4">
              <el-skeleton animated :rows="4" />
              <el-skeleton animated :rows="4" />
            </div>

            <div v-else>
              <div v-if="subjects.length" class="grid gap-5 xl:grid-cols-3">
                <el-card
                  v-for="item in subjects"
                  :key="item.id || `${item.subject?.id}-${item.section?.id}`"
                  class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-xl"
                >
                  <div class="flex flex-col gap-4">
                    <div class="flex items-start justify-between gap-3">
                      <div>
                        <p class="text-xs uppercase tracking-[0.24em] text-slate-400">المادة</p>
                        <h3 class="mt-2 text-xl font-semibold text-slate-900">{{ item.subject?.name || 'غير معروف' }}</h3>
                      </div>
                      <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">
                        مادة
                      </span>
                    </div>

                    <div class="grid gap-3">
                      <div class="rounded-3xl bg-slate-50 p-4 border border-slate-200">
                        <p class="text-sm text-slate-500">الصف</p>
                        <p class="mt-1 text-base font-semibold text-slate-900">{{ item.grade?.name || 'غير محدد' }}</p>
                      </div>
                      <div class="rounded-3xl bg-slate-50 p-4 border border-slate-200">
                        <p class="text-sm text-slate-500">الشعبة</p>
                        <p class="mt-1 text-base font-semibold text-slate-900">{{ item.section?.name || 'غير محدد' }}</p>
                      </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 pt-3">
                      <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">نشط</span>
                      <span class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">#{{ item.id || '---' }}</span>
                    </div>
                  </div>
                </el-card>
              </div>

              <div v-else class="rounded-[2rem] border border-dashed border-slate-300 bg-slate-50 p-10 text-center text-slate-600">
                لا توجد مواد مرتبطة بهذا المعلم حالياً.
              </div>
            </div>
          </el-card>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import DashboardLayouts from '@/Layouts/DashboardLayouts.vue';

const props = defineProps({
  teachersubjects: Object,
});

const loading = ref(true);

const teacherName = computed(() => props.teachersubjects?.user?.name || props.teachersubjects?.name || 'المعلم');
const subjects = computed(() => props.teachersubjects?.teacherSubjects || props.teachersubjects?.teacher_subjects || []);
const subjectCount = computed(() => subjects.value.length);

const gradesCount = computed(() => {
  const grades = subjects.value.map((item) => item.grade?.id).filter(Boolean);
  return new Set(grades).size;
});

const sectionsCount = computed(() => {
  const sections = subjects.value.map((item) => item.section?.id).filter(Boolean);
  return new Set(sections).size;
});

const lastUpdated = computed(() => {
  if (!props.teachersubjects?.updated_at) {
    return 'الآن';
  }
  return new Date(props.teachersubjects.updated_at).toLocaleDateString('ar-EG', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  });
});

onMounted(() => {
  window.requestAnimationFrame(() => {
    loading.value = false;
  });
});
</script>

<style scoped>
.el-card__header {
  padding: 0;
}
</style>
