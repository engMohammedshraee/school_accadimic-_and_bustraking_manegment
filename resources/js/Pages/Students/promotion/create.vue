<script setup>
import { ref, computed } from "vue";
import { Head, useForm } from "@inertiajs/vue3";
import axios from "axios";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import Banner from "@/Components/Banner.vue";

const props = defineProps({
  Stages: Array,
  accadimic_years:Object,
  status: String
});

// فورم الترقية
const form = useForm({
  // من
  stage_id: "",
  promtion:"",
  Grade_id: "",
  section_id: "",
  academic_year: "",

  // إلى
  stage_id_new: "",
  Grade_id_new: "",
  section_id_new: "",
  academic_year_new: "",
});

// ديناميكية "من"
const fromGrades = ref([]);
const fromSections = ref([]);

// ديناميكية "إلى"
const toGrades = ref([]);
const toSections = ref([]);

// جلب الصفوف/الشعب (من)
const loadFromGrades = async (stageId) => {
  form.Grade_id = "";
  form.section_id = "";
  fromGrades.value = [];
  fromSections.value = [];

  if (!stageId) return;

  try {
    const { data } = await axios.get(route("students.getgrades", stageId));
    fromGrades.value = data;
  } catch (e) {
    console.error("Failed to load grades (from)", e);
  }
};

const loadFromSections = async (gradeId) => {
  form.section_id = "";
  fromSections.value = [];

  if (!gradeId) return;

  try {
    const { data } = await axios.get(route("students.getsections", gradeId));
    fromSections.value = data;
  } catch (e) {
    console.error("Failed to load sections (from)", e);
  }
};

// جلب الصفوف/الشعب (إلى)
const loadToGrades = async (stageId) => {
  form.Grade_id_new = "";
  form.section_id_new = "";
  toGrades.value = [];
  toSections.value = [];

  if (!stageId) return;

  try {
    const { data } = await axios.get(route("students.getgrades", stageId));
    toGrades.value = data;
  } catch (e) {
    console.error("Failed to load grades (to)", e);
  }
};

const loadToSections = async (gradeId) => {
  form.section_id_new = "";
  toSections.value = [];

  if (!gradeId) return;

  try {
    const { data } = await axios.get(route("students.getsections", gradeId));
    toSections.value = data;
  } catch (e) {
    console.error("Failed to load sections (to)", e);
  }
};

const errors = computed(() => form.errors);
const showError = (field) => errors.value[field] || "";

// إرسال النموذج
const submit = () => {
  form.post(route("promotions.store"), {
    preserveScroll: true,
  });
};
</script>

<template>
  <Head title="ترقية الطلاب" />

  <DashboardLayouts>
    <Banner></Banner>
    <div
      class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-blue-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900"
    >
      <!-- Header -->
      <div class="bg-gradient-to-r from-blue-600 to-indigo-700 shadow-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="flex justify-between items-center py-6">
            <div>
              <h2
                class="font-bold text-2xl text-white leading-tight flex items-center"
              >
                <span class="mr-3 text-4xl">🎓</span>
                ترقية الطلاب
              </h2>
              <p class="text-blue-100 mt-1">
                إدارة ترقية الطلاب من سنة دراسية إلى أخرى
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Content -->
      <div class="py-6">
        <div dir="rtl" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
          <!-- رسائل الحالة -->
          <div
            v-if="props.status"
            class="mb-4 flex items-center p-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50"
            role="alert"
          >
            <span class="font-medium">فشل!</span>
            <span class="mr-2">{{ props.status }}</span>
          </div>


          <!-- Card -->
          <div
            class="bg-white/90 backdrop-blur-sm dark:bg-gray-800/90 rounded-2xl shadow-2xl overflow-hidden border border-gray-200/50 dark:border-gray-700/50"
          >
            <!-- Card header -->
            <div
              class="px-8 py-6 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-900 border-b border-blue-100 dark:border-gray-700"
            >
              <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                نموذج ترقية الطلاب
              </h3>
              <p class="text-gray-600 dark:text-gray-300 text-sm mt-1">
                اختر بيانات المرحلة الحالية والجديدة وسيتم ترقية جميع الطلاب
                المطابقين
              </p>
            </div>

            <!-- Form -->
            <div class="p-6">
              <form @submit.prevent="submit" class="space-y-8">
                <!-- من -->
                <div
                  class="border border-indigo-100 dark:border-gray-700 rounded-xl p-4 mb-4"
                >
                  <h4
                    class="text-lg font-semibold mb-3 text-indigo-700 dark:text-indigo-300"
                  >
                    من (المرحلة الحالية)
                  </h4>

                  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- المرحلة من -->
                    <div>
                      <label
                        class="block mb-1 text-sm font-medium text-gray-700"
                      >
                        المرحلة
                      </label>
                      <el-select
                        v-model="form.stage_id"
                        filterable
                        placeholder="اختر المرحلة"
                        class="w-full"
                        :class="showError('stage_id') ? 'border-red-500' : ''"
                        @change="loadFromGrades(form.stage_id)"
                      >
                        <el-option
                          v-for="stage in props.Stages"
                          :key="stage.id"
                          :label="stage.name"
                          :value="stage.id"
                        />
                      </el-select>
                      <p
                        v-if="showError('stage_id')"
                        class="mt-1 text-xs text-red-600"
                      >
                        {{ showError("stage_id") }}
                      </p>
                    </div>

                    <!-- الصف من -->
                    <div>
                      <label
                        class="block mb-1 text-sm font-medium text-gray-700"
                      >
                        الصف
                      </label>
                      <el-select
                        v-model="form.Grade_id"
                        filterable
                        placeholder="اختر الصف"
                        class="w-full"
                        :class="showError('Grade_id') ? 'border-red-500' : ''"
                        @change="loadFromSections(form.Grade_id)"
                      >
                        <el-option
                          v-for="grade in fromGrades"
                          :key="grade.id"
                          :label="grade.name"
                          :value="grade.id"
                        />
                      </el-select>
                      <p
                        v-if="showError('Grade_id')"
                        class="mt-1 text-xs text-red-600"
                      >
                        {{ showError("Grade_id") }}
                      </p>
                    </div>

                    <!-- الشعبة من -->
                    <div>
                      <label
                        class="block mb-1 text-sm font-medium text-gray-700"
                      >
                        الشعبة
                      </label>
                      <el-select
                        v-model="form.section_id"
                        filterable
                        placeholder="اختر الشعبة"
                        class="w-full"
                        :class="showError('section_id') ? 'border-red-500' : ''"
                      >
                        <el-option
                          v-for="section in fromSections"
                          :key="section.id"
                          :label="section.name"
                          :value="section.id"
                        />
                      </el-select>
                      <p
                        v-if="showError('section_id')"
                        class="mt-1 text-xs text-red-600"
                      >
                        {{ showError("section_id") }}
                      </p>
                    </div>
                  </div>

                  <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- السنة الحالية -->
                    <div>
                      <label
                        class="block mb-1 text-sm font-medium text-gray-700"
                      >
                        السنة الدراسية الحالية
                      </label>
                        <el-select
                          v-model="form.academic_year"
                          filterable
                          placeholder="  اختر العام الدراسي.."
                          class="w-full border-2 text-indigo-600 rounded-lg"
                          :class="
                            showError('parent_id')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                        
                        >
                          <el-option
                            v-for="year in props.accadimic_years"
                            :key="year.id"
                            :label="year.accadimic_year"
                            :value="year.accadimic_year"
                          />
                        </el-select>
                   
                      <p
                        v-if="showError('academic_year')"
                        class="mt-1 text-xs text-red-600"
                      >
                        {{ showError("academic_year") }}
                      </p>
                    </div>
                      <!--  تحديد الطلاب -->
                    <div>
                      <label
                        class="block mb-1 text-sm font-medium text-gray-700"
                      >
                          تحديد الطلاب
                      </label>
                        <el-select
                          v-model="form.promtion"
                          filterable
                          placeholder="  تحديد الطلاب.."
                          class="w-full border-2 text-indigo-600 rounded-lg"
                          :class="
                            showError('parent_id')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                        
                        >
                         <el-option
                          selected
                            value="all"
                            label="الكل"
                          />
                          <el-option
                            v-for="year in props.accadimic_years"
                            :key="year.id"
                            :label="year.accadimic_year"
                            :value="year.accadimic_year"
                          />
                        </el-select>
                   
                      <p
                        v-if="showError('academic_year')"
                        class="mt-1 text-xs text-red-600"
                      >
                        {{ showError("academic_year") }}
                      </p>
                    </div>
                  </div>
                </div>

                <!-- إلى -->
                <div
                  class="border border-emerald-100 dark:border-gray-700 rounded-xl p-4"
                >
                  <h4
                    class="text-lg font-semibold mb-3 text-emerald-700 dark:text-emerald-300"
                  >
                    إلى (المرحلة الجديدة)
                  </h4>

                  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- المرحلة إلى -->
                    <div>
                      <label
                        class="block mb-1 text-sm font-medium text-gray-700"
                      >
                        المرحلة
                      </label>
                      <el-select
                        v-model="form.stage_id_new"
                        filterable
                        placeholder="اختر المرحلة الجديدة"
                        class="w-full"
                        :class="
                          showError('stage_id_new') ? 'border-red-500' : ''
                        "
                        @change="loadToGrades(form.stage_id_new)"
                      >
                        <el-option
                          v-for="stage in props.Stages"
                          :key="stage.id"
                          :label="stage.name"
                          :value="stage.id"
                        />
                      </el-select>
                      <p
                        v-if="showError('stage_id_new')"
                        class="mt-1 text-xs text-red-600"
                      >
                        {{ showError("stage_id_new") }}
                      </p>
                    </div>

                    <!-- الصف إلى -->
                    <div>
                      <label
                        class="block mb-1 text-sm font-medium text-gray-700"
                      >
                        الصف
                      </label>
                      <el-select
                        v-model="form.Grade_id_new"
                        filterable
                        placeholder="اختر الصف الجديد"
                        class="w-full"
                        :class="
                          showError('Grade_id_new') ? 'border-red-500' : ''
                        "
                        @change="loadToSections(form.Grade_id_new)"
                      >
                        <el-option
                          v-for="grade in toGrades"
                          :key="grade.id"
                          :label="grade.name"
                          :value="grade.id"
                        />
                      </el-select>
                      <p
                        v-if="showError('Grade_id_new')"
                        class="mt-1 text-xs text-red-600"
                      >
                        {{ showError("Grade_id_new") }}
                      </p>
                    </div>

                    <!-- الشعبة إلى -->
                    <div>
                      <label
                        class="block mb-1 text-sm font-medium text-gray-700"
                      >
                        الشعبة
                      </label>
                      <el-select
                        v-model="form.section_id_new"
                        filterable
                        placeholder="اختر الشعبة الجديدة"
                        class="w-full"
                        :class="
                          showError('section_id_new') ? 'border-red-500' : ''
                        "
                      >
                        <el-option
                          v-for="section in toSections"
                          :key="section.id"
                          :label="section.name"
                          :value="section.id"
                        />
                      </el-select>
                      <p
                        v-if="showError('section_id_new')"
                        class="mt-1 text-xs text-red-600"
                      >
                        {{ showError("section_id_new") }}
                      </p>
                    </div>
                  </div>

                  <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- السنة الجديدة -->
                    <div>
                      <label
                        class="block mb-1 text-sm font-medium text-gray-700"
                      >
                        السنة الدراسية الجديدة
                      </label>
                       <el-select
                          v-model="form.academic_year_new"
                          placeholder="   اختر العام الدراسي.."
                          class="w-full border-2 text-indigo-600 rounded-lg"
                          :class="
                            showError('parent_id')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                        
                        >
                          <el-option
                            v-for="year in props.accadimic_years"
                            :key="year.id"
                            :label="year.accadimic_year"
                            :value="year.accadimic_year"
                          />
                        </el-select>
                    
                      <p
                        v-if="showError('academic_year_new')"
                        class="mt-1 text-xs text-red-600"
                      >
                        {{ showError("academic_year_new") }}
                      </p>
                    </div>
                  </div>
                </div>

                <!-- أزرار -->
                <div
                  class="flex justify-end gap-3 pt-4 border-t border-gray-100"
                >
                  <button
                    type="button"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                    @click="form.reset()"
                  >
                    إعادة تعيين
                  </button>

                  <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-200 disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <svg
                      v-if="form.processing"
                      class="animate-spin -ml-1 mr-2 h-4 w-4 text-white"
                      xmlns="http://www.w3.org/2000/svg"
                      fill="none"
                      viewBox="0 0 24 24"
                    >
                      <circle
                        class="opacity-25"
                        cx="12"
                        cy="12"
                        r="10"
                        stroke="currentColor"
                        stroke-width="4"
                      ></circle>
                      <path
                        class="opacity-75"
                        fill="currentColor"
                        d="M4 12a8 8 0 018-8v4l3.5-3.5L12 0v4a8 8 0 100 16v-4l-3.5 3.5L12 24v-4a8 8 0 01-8-8z"
                      ></path>
                    </svg>
                    تنفيذ الترقية
                  </button>
                </div>
              </form>
            </div>
          </div>

          <div
            class="mt-6 p-4 text-sm text-gray-700 bg-blue-50 border border-blue-100 rounded-xl"
          >
            يتم ترقية جميع الطلاب الذين تنطبق عليهم شروط المرحلة والصف والشعبة
            والسنة الدراسية المحددة في الجزء الأول إلى البيانات الجديدة في الجزء
            الثاني.
          </div>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>
