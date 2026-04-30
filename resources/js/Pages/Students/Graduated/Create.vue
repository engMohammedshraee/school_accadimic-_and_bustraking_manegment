<script setup>
import { Head, useForm } from "@inertiajs/vue3";
import { ref, computed } from "vue";
import axios from "axios";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import { ElDialog, ElButton, ElIcon } from "element-plus";
import { WarningFilled, School, List, Finished } from "@element-plus/icons-vue";

const props = defineProps({
  stages: Array,
  status: String,
});

const form = useForm({
  stage_id: "",
  grade_id: "",
  section_id: "",
});

const grades = ref([]);
const sections = ref([]);

const showConfirmDialog = ref(false);

// حالات الخطوات
const hasStage = computed(() => !!form.stage_id);
const hasGrade = computed(() => !!form.grade_id);
const hasSection = computed(() => !!form.section_id);

// تحميل الصفوف حسب المرحلة
const loadGrades = async () => {
  form.grade_id = "";
  form.section_id = "";
  grades.value = [];
  sections.value = [];

  if (!form.stage_id) return;

  try {
    const { data } = await axios.get(
      route("students.getgrades", form.stage_id)
    );
    grades.value = data;
  } catch (e) {
    console.error("Failed to load grades", e);
  }
};

// تحميل الشعب حسب الصف
const loadSections = async () => {
  form.section_id = "";
  sections.value = [];

  if (!form.grade_id) return;

  try {
    const { data } = await axios.get(
      route("students.getsections", form.grade_id)
    );
    sections.value = data;
  } catch (e) {
    console.error("Failed to load sections", e);
  }
};

// فتح مربع التأكيد
const openConfirm = () => {
  if (!form.stage_id || !form.grade_id || !form.section_id) return;
  showConfirmDialog.value = true;
};

const submit = () => {
  form.post(route("graduated.store"), {
    preserveScroll: true,
    onFinish: () => {
      showConfirmDialog.value = false;
    },
  });
};
</script>

<template>
  <Head title="تخريج الطلاب" />

  <DashboardLayouts>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-rose-50 flex flex-col">
      <!-- Header -->
      <header
        class="bg-gradient-to-r from-rose-600 via-orange-500 to-yellow-500 text-white shadow-lg"
      >
        <div
          class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between"
        >
          <div class="flex items-center gap-3">
            <span
              class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-white/10 border border-white/20"
            >
              <ElIcon size="22" class="text-yellow-300">
                <Finished />
              </ElIcon>
            </span>
            <div>
              <h1 class="text-xl font-bold">تخريج الطلاب</h1>
              <p class="text-xs text-orange-100">
                عملية حساسة لنقل الطلاب إلى قائمة الخريجين (حذف ناعم) بناءً على المرحلة والصف والشعبة.
              </p>
            </div>
          </div>
        </div>
      </header>

      <!-- Content -->
      <main class="flex-1 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Flash status -->
        <div v-if="props.status" class="mb-4">
          <div
            class="flex items-center gap-3 p-3 rounded-xl border border-amber-200 bg-amber-50 text-amber-800 text-sm"
          >
            <span
              class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-amber-100 text-amber-700"
            >
              ✓
            </span>
            <span>{{ props.status }}</span>
          </div>
        </div>

        <!-- Card -->
        <div
          class="bg-white rounded-2xl shadow-md border border-slate-200/70 overflow-hidden"
        >
          <!-- خطوات موجهة -->
          <div class="px-6 pt-5 pb-3 border-b border-slate-100">
            <h2 class="text-sm font-semibold text-slate-800 mb-3">
              خطوات تخريج الطلاب
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
              <!-- خطوة 1 -->
              <div
                class="flex items-center gap-3 rounded-xl px-3 py-2 border"
                :class="hasStage
                  ? 'border-emerald-300 bg-emerald-50'
                  : 'border-slate-200 bg-slate-50'"
              >
                <span
                  class="inline-flex items-center justify-center w-7 h-7 rounded-full"
                  :class="hasStage ? 'bg-emerald-500 text-white' : 'bg-slate-300 text-white'"
                >
                  1
                </span>
                <div>
                  <p class="font-semibold text-slate-800">اختيار المرحلة</p>
                  <p class="text-[11px] text-slate-500">
                    اختر المرحلة الدراسية أولاً لعرض الصفوف المرتبطة بها.
                  </p>
                </div>
              </div>

              <!-- خطوة 2 -->
              <div
                class="flex items-center gap-3 rounded-xl px-3 py-2 border"
                :class="hasGrade
                  ? 'border-emerald-300 bg-emerald-50'
                  : 'border-slate-200 bg-slate-50'"
              >
                <span
                  class="inline-flex items-center justify-center w-7 h-7 rounded-full"
                  :class="hasGrade ? 'bg-emerald-500 text-white' : 'bg-slate-300 text-white'"
                >
                  2
                </span>
                <div>
                  <p class="font-semibold text-slate-800">اختيار الصف</p>
                  <p class="text-[11px] text-slate-500">
                    بعد اختيار المرحلة، اختر الصف المناسب من القائمة المتاحة.
                  </p>
                </div>
              </div>

              <!-- خطوة 3 -->
              <div
                class="flex items-center gap-3 rounded-xl px-3 py-2 border"
                :class="hasSection
                  ? 'border-emerald-300 bg-emerald-50'
                  : 'border-slate-200 bg-slate-50'"
              >
                <span
                  class="inline-flex items-center justify-center w-7 h-7 rounded-full"
                  :class="hasSection ? 'bg-emerald-500 text-white' : 'bg-slate-300 text-white'"
                >
                  3
                </span>
                <div>
                  <p class="font-semibold text-slate-800">اختيار الشعبة</p>
                  <p class="text-[11px] text-slate-500">
                    أخيرًا اختر الشعبة التي تريد تخريج طلابها.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- تحذير العملية -->
          <div class="px-6 pt-3 pb-1">
            <div
              class="flex items-start gap-2 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-[11px] text-rose-700"
            >
              <ElIcon class="mt-0.5 text-rose-500" size="16">
                <WarningFilled />
              </ElIcon>
              <div>
                <p class="font-semibold mb-0.5">تنبيه مهم:</p>
                <p>
                  سيتم نقل جميع الطلاب المطابقين للمرحلة والصف والشعبة المحددة إلى قائمة الخريجين،
                  ويمكن استرجاعهم لاحقًا من شاشة الخريجين.
                </p>
              </div>
            </div>
          </div>

          <!-- Form -->
          <form @submit.prevent="openConfirm" class="px-6 py-5 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <!-- المرحلة -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                  المرحلة الدراسية
                </label>
                <div class="relative">
                  <select
                    v-model="form.stage_id"
                    @change="loadGrades"
                    class="w-full bg-white border border-slate-300 text-sm rounded-lg px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500
                           text-slate-700"
                  >
                    <option value="" disabled>اختر المرحلة</option>
                    <option
                      v-for="stage in props.stages"
                      :key="stage.id"
                      :value="stage.id"
                    >
                      {{ stage.name }}
                    </option>
                  </select>
                </div>
                <p v-if="form.errors.stage_id" class="mt-1 text-xs text-red-600">
                  {{ form.errors.stage_id }}
                </p>
              </div>

              <!-- الصف -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                  الصف
                </label>
                <div class="relative">
                  <select
                    v-model="form.grade_id"
                    @change="loadSections"
                    :disabled="!hasStage"
                    class="w-full bg-white border text-sm rounded-lg px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500
                           text-slate-700
                           disabled:bg-slate-100 disabled:text-slate-400 disabled:cursor-not-allowed
                           disabled:border-slate-200"
                  >
                    <option value="" disabled>
                      {{ hasStage ? "اختر الصف" : "اختر المرحلة أولاً" }}
                    </option>
                    <option
                      v-for="grade in grades"
                      :key="grade.id"
                      :value="grade.id"
                    >
                      {{ grade.name || grade.Name }}
                    </option>
                  </select>
                </div>
                <p v-if="form.errors.grade_id" class="mt-1 text-xs text-red-600">
                  {{ form.errors.grade_id }}
                </p>
              </div>

              <!-- الشعبة -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                  الشعبة
                </label>
                <div class="relative">
                  <select
                    v-model="form.section_id"
                    :disabled="!hasGrade"
                    class="w-full bg-white border text-sm rounded-lg px-3 py-2
                           focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500
                           text-slate-700
                           disabled:bg-slate-100 disabled:text-slate-400 disabled:cursor-not-allowed
                           disabled:border-slate-200"
                  >
                    <option value="" disabled>
                      {{ hasGrade ? "اختر الشعبة" : "اختر الصف أولاً" }}
                    </option>
                    <option
                      v-for="section in sections"
                      :key="section.id"
                      :value="section.id"
                    >
                      {{ section.name || section.Name_Section }}
                    </option>
                  </select>
                </div>
                <p v-if="form.errors.section_id" class="mt-1 text-xs text-red-600">
                  {{ form.errors.section_id }}
                </p>
              </div>
            </div>

            <!-- أزرار -->
            <div class="flex flex-col sm:flex-row sm:justify-between gap-3 pt-4 border-t border-slate-100">
              <!-- ملخص الاختيار -->
              <div class="text-[11px] text-slate-500 space-y-0.5">
                <p>
                  المرحلة المختارة:
                  <span class="font-semibold text-slate-700">
                    {{
                      props.stages.find((s) => s.id === form.stage_id)?.name ||
                      "لم يتم الاختيار"
                    }}
                  </span>
                </p>
                <p>
                  الصف المختار:
                  <span class="font-semibold text-slate-700">
                    {{
                      grades.find((g) => g.id === form.grade_id)?.name ||
                      "لم يتم الاختيار"
                    }}
                  </span>
                </p>
                <p>
                  الشعبة المختارة:
                  <span class="font-semibold text-slate-700">
                    {{
                      sections.find((sec) => sec.id === form.section_id)?.name ||
                      "لم يتم الاختيار"
                    }}
                  </span>
                </p>
              </div>

              <div class="flex gap-3 justify-end">
                <button
                  type="button"
                  class="px-4 py-2 text-sm rounded-lg border border-slate-300 text-slate-700 bg-white hover:bg-slate-50"
                  @click="
                    form.reset();
                    grades = [];
                    sections = [];
                  "
                >
                  إعادة تعيين
                </button>

                <button
                  type="submit"
                  :disabled="form.processing || !hasStage || !hasGrade || !hasSection"
                  class="inline-flex items-center gap-2 px-5 py-2.5 text-sm rounded-lg
                         bg-rose-600 text-white hover:bg-rose-700 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <i class="fa-solid fa-triangle-exclamation text-yellow-300"></i>
                  تنفيذ عملية التخريج
                </button>
              </div>
            </div>
          </form>
        </div>
      </main>

      <!-- Dialog تأكيد العملية -->
      <ElDialog
        v-model="showConfirmDialog"
        width="420px"
        :title="'تأكيد عملية التخريج'"
      >
        <div class="space-y-3 text-sm text-slate-700">
          <p class="flex items-center gap-2">
            <ElIcon class="text-rose-500">
              <WarningFilled />
            </ElIcon>
            <span>
              هل أنت متأكد من تنفيذ عملية تخريج الطلاب للبيانات التالية؟
            </span>
          </p>

          <div
            class="mt-2 border border-slate-200 bg-slate-50 rounded-xl px-3 py-2 text-xs space-y-1"
          >
            <p>
              المرحلة:
              <span class="font-semibold">
                {{
                  props.stages.find((s) => s.id === form.stage_id)?.name ||
                  "-"
                }}
              </span>
            </p>
            <p>
              الصف:
              <span class="font-semibold">
                {{
                  grades.find((g) => g.id === form.grade_id)?.name ||
                  "-"
                }}
              </span>
            </p>
            <p>
              الشعبة:
              <span class="font-semibold">
                {{
                  sections.find((sec) => sec.id === form.section_id)?.name ||
                  "-"
                }}
              </span>
            </p>
          </div>

          <p class="text-[11px] text-rose-600">
            سيتم نقل جميع الطلاب المطابقين لهذه البيانات إلى قائمة الخريجين،
            ويمكن مراجعتهم أو استرجاعهم من شاشة الخريجين لاحقًا.
          </p>
        </div>

        <template #footer>
          <div class="flex justify-end gap-2">
            <ElButton @click="showConfirmDialog = false">
              إلغاء
            </ElButton>
            <ElButton type="danger" @click="submit" :loading="form.processing">
              تأكيد التخريج
            </ElButton>
          </div>
        </template>
      </ElDialog>
    </div>
  </DashboardLayouts>
</template>
