<script setup>
import { computed, ref } from "vue";
import { Head, router } from "@inertiajs/vue3";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
const props = defineProps({
  promotions: Array,
  status: String,
});

// بحث بسيط بالاسم
const search = ref("");
const yearFilter = ref("");

// قائمة السنوات المتاحة من البيانات
const years = computed(() => {
  const set = new Set();
  (props.promotions || []).forEach((p) => {
    if (p.academic_year) set.add(p.academic_year);
    if (p.academic_year_new) set.add(p.academic_year_new);
  });
  return Array.from(set);
});

const filteredPromotions = computed(() => {
  let data = props.promotions || [];

  if (search.value.trim()) {
    const q = search.value.toLowerCase();
    data = data.filter((p) =>
      (p.student?.name || "").toLowerCase().includes(q)
    );
  }

  if (yearFilter.value) {
    data = data.filter(
      (p) =>
        p.academic_year === yearFilter.value ||
        p.academic_year_new === yearFilter.value
    );
  }

  return data;
});

// حذف ترقية واحدة
const deletePromotion = (id) => {
  if (!confirm("هل أنت متأكد من حذف هذه الترقية؟")) return;

  router.delete(route("promotions.destroy", id), {
    preserveScroll: true,
  });
};

// تراجع عن جميع الترقيات
const rollbackAll = () => {
  if (!confirm("هل تريد التراجع عن جميع الترقيات؟")) return;

  router.delete(route("promotions.rollbackAll"), {}, { preserveScroll: true });
};

const hasPromotions = computed(
  () => filteredPromotions.value && filteredPromotions.value.length > 0
);
</script>

<template>
  <Head title="سجل الترقيات" />

  <DashboardLayouts>
    <div
      class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-indigo-50 dark:from-slate-900 dark:via-slate-950 dark:to-indigo-950"
    >
      <!-- Header -->
      <div class="bg-gradient-to-r from-indigo-600 via-indigo-700 to-sky-600 shadow-xl mb-4">
        <div
          class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between"
        >
          <div class="space-y-1">
            <h1 class="text-2xl md:text-3xl font-extrabold text-white flex items-center">
              <span
                class="mr-3 inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-white/10 border border-white/20"
              >
                <el-icon size="22" class="text-yellow-300">
                  <School />
                </el-icon>
              </span>
              سجل ترقية الطلاب
            </h1>
            <p class="text-indigo-100 text-sm md:text-base">
              متابعة حركات ترقية الطلاب مع إمكانية التراجع أو الحذف بسلاسة.
            </p>
          </div>

          <!-- زر التراجع عن الجميع -->
          <div class="flex flex-wrap gap-3 justify-end">
            <el-button
              type="danger"
              plain
              size="large"
              :icon="RefreshLeft"
              :disabled="!hasPromotions"
              @click="rollbackAll"
            >
              تراجع عن جميع الترقيات
            </el-button>
          </div>
        </div>
      </div>

      <div dir="rtl" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <!-- Status -->
        <transition name="fade">
          <div
            v-if="props.status"
            class="flex items-center p-4 text-sm text-emerald-800 border border-emerald-200 rounded-2xl bg-emerald-50 shadow-sm"
          >
            <span
              class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 ml-2"
            >
              ✓
            </span>
            <span class="font-semibold mr-1">تم :</span>
            <span>{{ props.status }}</span>
          </div>
        </transition>

        <!-- Stats bar -->
        <div
          class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm text-gray-700 dark:text-gray-200"
        >
          <div
            class="flex items-center justify-between rounded-2xl bg-white/80 dark:bg-slate-900/80 border border-indigo-100 dark:border-slate-700 px-4 py-3 shadow-sm"
          >
            <div>
              <p class="text-xs text-gray-500 dark:text-gray-400">
                إجمالي الترقيات
              </p>
              <p class="text-lg font-bold">
                {{ props.promotions?.length || 0 }}
              </p>
            </div>
            <el-tag type="primary" effect="dark">سجلات</el-tag>
          </div>

          <div
            class="flex items-center justify-between rounded-2xl bg-white/80 dark:bg-slate-900/80 border border-sky-100 dark:border-slate-700 px-4 py-3 shadow-sm"
          >
            <div>
              <p class="text-xs text-gray-500 dark:text-gray-400">
                عدد السنوات المختلفة
              </p>
              <p class="text-lg font-bold">
                {{ years.length }}
              </p>
            </div>
            <el-tag type="info" effect="plain">سنوات</el-tag>
          </div>

          <div
            class="flex items-center justify-between rounded-2xl bg-white/80 dark:bg-slate-900/80 border border-emerald-100 dark:border-slate-700 px-4 py-3 shadow-sm"
          >
            <div>
              <p class="text-xs text-gray-500 dark:text-gray-400">
                الترقيات الحالية في العرض
              </p>
              <p class="text-lg font-bold">
                {{ filteredPromotions.length }}
              </p>
            </div>
            <el-tag
              :type="filteredPromotions.length ? 'success' : 'warning'"
              effect="plain"
            >
              عرض
            </el-tag>
          </div>
        </div>

        <!-- Filters -->
        <div
          class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 p-3 rounded-2xl bg-white/80 dark:bg-slate-900/80 border border-gray-100 dark:border-slate-700 shadow-sm"
        >
          <div class="flex flex-1 gap-2">
            <div class="relative flex-1">
              <span
                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400"
              >
                <el-icon><Search /></el-icon>
              </span>
              <input
                v-model="search"
                type="search"
                class="block w-full rounded-xl border border-gray-200 bg-white/80 dark:bg-slate-800 pl-9 pr-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                placeholder="بحث باسم الطالب..."
              />
            </div>

            <div class="w-44">
              <el-select
                v-model="yearFilter"
                clearable
                filterable
                placeholder="فلتر السنة"
                class="w-full"
              >
                <el-option
                  v-for="y in years"
                  :key="y"
                  :label="y"
                  :value="y"
                />
              </el-select>
            </div>
          </div>

          <div class="flex gap-2 justify-end">
            <el-button size="small" @click="() => { search = ''; yearFilter = ''; }">
              إعادة تعيين الفلاتر
            </el-button>
          </div>
        </div>

        <!-- Table بنفس الأعمدة القديمة -->
        <div
          class="relative overflow-x-auto shadow-md sm:rounded-lg bg-white/90 dark:bg-gray-800/90 border border-gray-200/50 dark:border-gray-700/50"
        >
          <table class="w-full text-sm text-right text-gray-700 dark:text-gray-200">
            <thead
              class="text-xs uppercase bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300"
            >
              <tr>
                <th scope="col" class="px-4 py-3">#</th>
                <th scope="col" class="px-4 py-3">اسم الطالب</th>
                <th scope="col" class="px-4 py-3">من المرحلة</th>
                <th scope="col" class="px-4 py-3">من الصف</th>
                <th scope="col" class="px-4 py-3">من الشعبة</th>
                <th scope="col" class="px-4 py-3">السنة الحالية</th>
                <th scope="col" class="px-4 py-3">إلى المرحلة</th>
                <th scope="col" class="px-4 py-3">إلى الصف</th>
                <th scope="col" class="px-4 py-3">إلى الشعبة</th>
                <th scope="col" class="px-4 py-3">السنة الجديدة</th>
                <th scope="col" class="px-4 py-3 text-center">إجراءات</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-if="!hasPromotions"
                class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700"
              >
                <td colspan="11" class="px-4 py-6 text-center text-gray-500">
                  لا توجد ترقيات مطابقة للبحث أو الفلاتر الحالية.
                </td>
              </tr>

              <tr
                v-for="(promotion, index) in filteredPromotions"
                :key="promotion.id"
                class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"
              >
                <td class="px-4 py-3">
                  {{ index + 1 }}
                </td>
                <td class="px-4 py-3 font-semibold text-gray-900 dark:text-white">
                  {{ promotion.student.user?.name ?? "-" }}
                </td>
                <td class="px-4 py-3">
                  {{ promotion.from_stage?.name ?? promotion.fromStage?.name ?? "-" }}
                </td>
                <td class="px-4 py-3">
                  {{ promotion.from_grade?.name ?? promotion.fromGrade?.name ?? "-" }}
                </td>
                <td class="px-4 py-3">
                  {{
                    promotion.from_section?.name ??
                    promotion.fromSection?.name ??
                    "-"
                  }}
                </td>
                <td class="px-4 py-3">
                  {{ promotion.academic_year }}
                </td>
                <td class="px-4 py-3">
                  {{ promotion.to_stage?.name ?? promotion.toStage?.name ?? "-" }}
                </td>
                <td class="px-4 py-3">
                  {{ promotion.to_grade?.name ?? promotion.toGrade?.name ?? "-" }}
                </td>
                <td class="px-4 py-3">
                  {{
                    promotion.to_section?.name ??
                    promotion.toSection?.name ??
                    "-"
                  }}
                </td>
                <td class="px-4 py-3">
                  {{ promotion.academic_year_new }}
                </td>
                <td class="px-4 py-3 text-center">
                  <el-button
                    type="danger"
                    size="small"
                    :icon="DeleteIcon"
                    plain
                    @click="deletePromotion(promotion.id)"
                  >
                    حذف الترقية
                  </el-button>
                
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- ملاحظة -->
        <div
          class="mt-4 text-xs text-gray-600 dark:text-gray-300 bg-indigo-50/80 dark:bg-slate-800/80 border border-indigo-100 dark:border-slate-700 rounded-2xl p-3"
        >
          حذف ترقية واحدة أو التراجع عن جميع الترقيات سيقوم بإرجاع بيانات الطلاب
          كما كانت قبل الترقية اعتمادًا على منطق دوال
          <span class="font-semibold">destroy</span>
          و
          <span class="font-semibold">rollbackAll</span>
          في الكنترولر.
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
