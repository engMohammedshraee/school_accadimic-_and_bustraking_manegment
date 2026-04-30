<script setup>
import { Head, useForm } from "@inertiajs/vue3";
import { ref } from "vue";
import axios from "axios";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";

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

// تحميل الصفوف حسب المرحلة (باستخدام راوت الترقية)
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

const submit = () => {
  form.post(route("graduated.store"), {
    preserveScroll: true,
  });
};
</script>

<template>
  <Head title="تخريج الطلاب" />

  <DashboardLayouts>
    <div class="min-h-screen bg-slate-50 flex flex-col">
      <!-- Header -->
      <header
        class="bg-gradient-to-r from-sky-700 via-indigo-700 to-violet-700 text-white shadow-lg"
      >
        <div
          class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between"
        >
          <div class="flex items-center gap-3">
            <span
              class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-white/10 border border-white/20"
            >
              <i class="fa-solid fa-user-graduate text-2xl"></i>
            </span>
            <div>
              <h1 class="text-xl font-bold">تخريج الطلاب</h1>
              <p class="text-xs text-sky-100">
                سيتم نقل جميع الطلاب المطابقين للمرحلة والصف والشعبة إلى قائمة الخريجين (حذف
                ناعم)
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
              <i class="fa-solid fa-circle-info"></i>
            </span>
            <span>{{ props.status }}</span>
          </div>
        </div>

        <div
          class="bg-white rounded-2xl shadow-sm border border-slate-200/70 overflow-hidden"
        >
          <!-- Card header -->
          <div
            class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center gap-2"
          >
            <span
              class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-700"
            >
              <i class="fa-solid fa-filter"></i>
            </span>
            <div>
              <h2 class="text-sm font-semibold text-slate-800">
                اختيار بيانات المرحلة لتخريج الطلاب
              </h2>
              <p class="text-xs text-slate-500">
                اختر المرحلة والصف والشعبة ليتم تخريج جميع الطلاب المطابقين
              </p>
            </div>
          </div>

          <!-- Form -->
          <form @submit.prevent="submit" class="px-6 py-5 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <!-- المرحلة -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                  المرحلة الدراسية
                </label>
                <select
                  v-model="form.stage_id"
                  @change="loadGrades"
                  class="w-full bg-white border border-slate-300 text-sm rounded-lg px-3 py-2
                         focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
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
                <p v-if="form.errors.stage_id" class="mt-1 text-xs text-red-600">
                  {{ form.errors.stage_id }}
                </p>
              </div>

              <!-- الصف -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                  الصف
                </label>
                <select
                  v-model="form.grade_id"
                  @change="loadSections"
                  class="w-full bg-white border border-slate-300 text-sm rounded-lg px-3 py-2
                         focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                         text-slate-700"
                >
                  <option value="" disabled>اختر الصف</option>
                  <option
                    v-for="grade in grades"
                    :key="grade.id"
                    :value="grade.id"
                  >
                    {{ grade.name || grade.Name }}
                  </option>
                </select>
                <p v-if="form.errors.grade_id" class="mt-1 text-xs text-red-600">
                  {{ form.errors.grade_id }}
                </p>
              </div>

              <!-- الشعبة -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                  الشعبة
                </label>
                <select
                  v-model="form.section_id"
                  class="w-full bg-white border border-slate-300 text-sm rounded-lg px-3 py-2
                         focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                         text-slate-700"
                >
                  <option value="" disabled>اختر الشعبة</option>
                  <option
                    v-for="section in sections"
                    :key="section.id"
                    :value="section.id"
                  >
                    {{ section.name || section.Name_Section }}
                  </option>
                </select>
                <p v-if="form.errors.section_id" class="mt-1 text-xs text-red-600">
                  {{ form.errors.section_id }}
                </p>
              </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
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
                :disabled="form.processing"
                class="inline-flex items-center gap-2 px-5 py-2.5 text-sm rounded-lg bg-indigo-600 text-white
                       hover:bg-indigo-700 disabled:opacity-50"
              >
                <i class="fa-solid fa-check-double"></i>
                تنفيذ عملية التخرج
              </button>
            </div>
          </form>
        </div>
      </main>
    </div>
  </DashboardLayouts>
</template>
