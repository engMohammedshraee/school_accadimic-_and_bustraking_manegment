<script setup>
import { ref, computed } from "vue";
import { Head, useForm } from "@inertiajs/vue3";
import axios from "axios";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";

const props = defineProps({
  stages: Object,
  countries: Object,
  bloods: Object,
  status: String,
  parents:Object
});

// Wizard Step Tracking
const step = ref(1);

// Form State
const form = useForm({
  name: "",
  address: "",
  email: "",
  password: "",
  phone: "",
  gender: "",
  stage_id: "",
  grade_id: "",
  section_id: "",
  blood_id: "",
  photo: null,
  // year_admitted: "",
  birthdate: "",
  country: "",

  parents_ids:""
});

// قوائم ديناميكية
const dynamicGrades = ref([]);    // الصفوف التابعة للمرحلة
const dynamicSections = ref([]);  // الشعب التابعة للصف

// عند تغيير المرحلة -> جلب الصفوف الخاصة بها وتصفيه الشُعب
const onStageChange = async (stage_id) => {
  form.grade_id = "";
  form.section_id = "";
  dynamicGrades.value = [];
  dynamicSections.value = [];

  if (!stage_id) return;

  try {
    const { data } = await axios.get(route("students.getgrades", stage_id));
    dynamicGrades.value = data; // [{id, name}, ...]
  } catch (error) {
    console.error("Failed to load grades", error);
  }
};

// عند تغيير الصف -> جلب الشعب الخاصة به
const onGradeChange = async (grade_id) => {
  form.section_id = "";
  dynamicSections.value = [];

  if (!grade_id) return;

  try {
    const { data } = await axios.get(route("students.getsections", grade_id));
    dynamicSections.value = data; // [{id, name}, ...]
  } catch (error) {
    console.error("Failed to load sections", error);
  }
};

// Filter errors for current step
const step1Errors = computed(() => {
  const step1Fields = [
    "name",
    "address",
    "email",
    "password",
    "phone",
    "gender",
    "blood_id",
    "birthdate",
    "photo",
    "parents_ids"
  ];
  return Object.keys(form.errors)
    .filter((key) => step1Fields.includes(key))
    .reduce((obj, key) => {
      obj[key] = form.errors[key];
      return obj;
    }, {});
});

const step2Errors = computed(() => {
  const step2Fields = [
    "stage_id",
    "grade_id",
    "section_id",
    // "year_admitted",
    "country",
    // "city",
    // "state",
    // "relation_type",
   
  ];
  return Object.keys(form.errors)
    .filter((key) => step2Fields.includes(key))
    .reduce((obj, key) => {
      obj[key] = form.errors[key];
      return obj;
    }, {});
});

// Helper function to show error message
const showError = (fieldName) => {
  const errors = step.value === 1 ? step1Errors.value : step2Errors.value;
  return errors[fieldName] || "";
};

// Move Next
const nextStep = () => {
  const step1Required = ["name", "gender", "password"];
  const hasStep1Errors = step1Required.some(
    (field) => !form[field] || form.errors[field]
  );

  if (!hasStep1Errors && step.value < 2) {
    step.value++;
  }
};

// Move Back
const previousStep = () => {
  if (step.value > 1) step.value--;
};

// Submit
function submit() {
  form.post(route('students.store'), {
    preserveScroll: true,
  });
}
</script>

<template>
  <Head title="إضافة طالب جديد" />

  <DashboardLayouts>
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
                <span class="mr-3 text-4xl">👨‍🏫</span>
                إنشاء طالب جديد
              </h2>
              <p class="text-blue-100 mt-1">أضف طالبًا جديدًا للنظام</p>
            </div>
          </div>
        </div>
      </div>

      <!-- المحتوى -->
      <div class="py-6">
        <div dir="rtl" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
          <!-- Status Message -->
          <div
            v-if="props.status"
            class="font-medium text-indigo-600 bg-indigo-50 p-4 rounded-lg mb-4 border border-indigo-200"
          >
            {{ props.status }}
          </div>

          <!-- Card -->
          <div
            class="bg-white/90 backdrop-blur-sm dark:bg-gray-800/90 rounded-2xl shadow-2xl overflow-hidden border border-gray-200/50 dark:border-gray-700/50"
          >
            <!-- Card Header -->
            <div
              class="px-8 py-6 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-900 border-b border-blue-100 dark:border-gray-700"
            >
              <div class="flex items-center">
                <div
                  class="p-3 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-lg"
                >
                  <svg
                    class="w-8 h-8 text-white"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 14c3.866 0 7-1.343 7-3V7c0-1.657-3.134-3-7-3S5 5.343 5 7v4c0 1.657 3.134 3 7 3z"
                    />
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M5 11v4c0 1.657 3.134 3 7 3s7-1.343 7-3v-4"
                    />
                  </svg>
                </div>
                <div class="mr-4">
                  <h3 class="text-xl font-bold text-gray-800 dark:text-white">
                    بيانات الطالب
                  </h3>
                  <p class="text-gray-600 dark:text-gray-300 text-sm">
                    املأ البيانات التالية لإضافة طالب جديد على مرحلتين
                  </p>
                </div>
              </div>
            </div>

            <!-- Form -->
            <div class="p-6">
              <form @submit.prevent="submit" class="space-y-6">
                <div dir="rtl" class="w-full text-right">
                  <!-- Wizard Header -->
                  <div class="flex justify-between mb-6">
                    <button
                      type="button"
                      class="flex-1 py-2 font-semibold text-center border-b-4 transition"
                      :class="
                        step === 1
                          ? 'border-indigo-500 text-indigo-600'
                          : 'border-gray-200 text-gray-400'
                      "
                    >
                      المعلومات الشخصية
                    </button>

                    <button
                      type="button"
                      class="flex-1 py-2 font-semibold text-center border-b-4 transition"
                      :class="
                        step === 2
                          ? 'border-indigo-500 text-indigo-600'
                          : 'border-gray-200 text-gray-400'
                      "
                    >
                      بيانات الطالب
                    </button>
                  </div>

                  <!-- STEP 1 -->
                  <div v-if="step === 1" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- المرحلة -->
                      <div>
                        <label class="font-medium text-indigo-600 block mb-1">
                          ولي الامر <span class="text-red-600">*</span>
                        </label>

                        <el-select
                          v-model="form.parents_ids"
                          multiple
                          filterable
                          placeholder="اختر ولي الامر.."
                          class="w-full border-2 text-indigo-600 rounded-lg"
                          :class="
                            showError('parent_id')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                        
                        >
                          <el-option
                            v-for="parent in props.parents"
                            :key="parent.id"
                            :label="parent.user.name"
                            :value="parent.id"
                          />
                        </el-select>

                        <div
                          v-if="showError('parent_id')"
                          class="text-red-500 text-sm mt-1"
                        >
                          {{ showError("parents_ids") }}
                        </div>
                      </div>
                      <!-- الاسم الكامل -->
                      <div>
                        <label class="font-medium text-indigo-600 block mb-1">
                          الاسم الكامل <span class="text-red-600">*</span>
                        </label>
                        <input
                          v-model="form.name"
                          type="text"
                          placeholder="الاسم الكامل"
                          :class="
                            showError('name')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                          class="w-full border-2 text-indigo-600 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-600 transition"
                        />
                        <div
                          v-if="showError('name')"
                          class="text-red-500 text-sm mt-1"
                        >
                          {{ showError("name") }}
                        </div>
                      </div>

                      <!-- العنوان -->
                      <div>
                        <label class="font-medium text-indigo-600 block mb-1">
                          العنوان
                        </label>
                        <input
                          v-model="form.address"
                          type="text"
                          placeholder="العنوان"
                          :class="
                            showError('address')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                          class="w-full border-2 text-indigo-600 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-600 transition"
                        />
                        <div
                          v-if="showError('address')"
                          class="text-red-500 text-sm mt-1"
                        >
                          {{ showError("address") }}
                        </div>
                      </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <!-- البريد الإلكتروني -->
                      <div>
                        <label class="font-medium text-indigo-600 block mb-1">
                          البريد الإلكتروني
                        </label>
                        <input
                          v-model="form.email"
                          type="email"
                          placeholder="البريد الإلكتروني"
                          :class="
                            showError('email')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                          class="w-full border-2 text-indigo-600 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-600 transition"
                        />
                        <div
                          v-if="showError('email')"
                          class="text-red-500 text-sm mt-1"
                        >
                          {{ showError("email") }}
                        </div>
                      </div>

                      <!-- الجنس -->
                      <div>
                        <label class="font-medium text-indigo-600 block mb-1">
                          الجنس <span class="text-red-600">*</span>
                        </label>
                        <select
                          v-model="form.gender"
                          :class="
                            showError('gender')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                          class="w-full border-2 text-indigo-600 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-600 transition"
                        >
                          <option value="" class="text-indigo-600">
                            اختر الجنس..
                          </option>
                          <option value="male" class="text-indigo-600">
                            ذكر
                          </option>
                          <option value="female" class="text-indigo-600">
                            أنثى
                          </option>
                        </select>
                        <div
                          v-if="showError('gender')"
                          class="text-red-500 text-sm mt-1"
                        >
                          {{ showError("gender") }}
                        </div>
                      </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <!-- الهاتف -->
                      <div>
                        <label class="font-medium text-indigo-600 block mb-1">
                          الهاتف
                        </label>
                        <input
                          v-model="form.phone"
                          type="text"
                          placeholder="الهاتف"
                          :class="
                            showError('phone')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                          class="w-full border-2 text-indigo-600 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-600 transition"
                        />
                        <div
                          v-if="showError('phone')"
                          class="text-red-500 text-sm mt-1"
                        >
                          {{ showError("phone") }}
                        </div>
                      </div>

                      <!-- كلمة المرور -->
                      <div>
                        <label class="font-medium text-indigo-600 block mb-1">
                          كلمة المرور <span class="text-red-600">*</span>
                        </label>
                        <input
                          v-model="form.password"
                          type="password"
                          placeholder="كلمة المرور"
                          :class="
                            showError('password')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                          class="w-full border-2 text-indigo-600 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-600 transition"
                        />
                        <div
                          v-if="showError('password')"
                          class="text-red-500 text-sm mt-1"
                        >
                          {{ showError("password") }}
                        </div>
                      </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <!-- تاريخ الميلاد -->
                      <div>
                        <label class="font-medium text-indigo-600 block mb-1">
                          تاريخ الميلاد
                        </label>
                        <input
                          v-model="form.birthdate"
                          type="date"
                          :class="
                            showError('birthdate')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                          class="w-full border-2 text-indigo-600 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-600 transition"
                        />
                        <div
                          v-if="showError('birthdate')"
                          class="text-red-500 text-sm mt-1"
                        >
                          {{ showError("birthdate") }}
                        </div>
                      </div>

                      <!-- فصيلة الدم -->
                      <div>
                        <label class="font-medium text-indigo-600 block mb-1">
                          فصيلة الدم
                        </label>
                        <select
                          v-model="form.blood_id"
                          :class="
                            showError('blood_id')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                          class="w-full border-2 text-indigo-600 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-600 transition"
                        >
                          <option value="" class="text-indigo-600">
                            اختر فصيلة الدم..
                          </option>
                          <option
                            v-for="bg in props.bloods"
                            :key="bg.id"
                            :value="bg.id"
                            class="text-indigo-600"
                          >
                            {{ bg.name }}
                          </option>
                        </select>
                        <div
                          v-if="showError('blood_id')"
                          class="text-red-500 text-sm mt-1"
                        >
                          {{ showError("blood_id") }}
                        </div>
                      </div>
                    </div>

                    <!-- صورة الطالب -->
                    <div>
                      <label class="font-medium text-indigo-600 block mb-1">
                        صورة الطالب
                      </label>
                      <input
                        type="file"
                        @change="form.photo = $event.target.files[0]"
                        :class="
                          showError('photo')
                            ? 'border-red-500'
                            : 'border-indigo-500'
                        "
                        class="w-full border-2 text-indigo-600 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-600 transition"
                        accept="image/*"
                      />
                      <div
                        v-if="showError('photo')"
                        class="text-red-500 text-sm mt-1"
                      >
                        {{ showError("photo") }}
                      </div>
                    </div>

                    <!-- Navigation -->
                    <div class="flex justify-end pt-4">
                      <button
                        @click="nextStep"
                        type="button"
                        class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"
                      >
                        التالي →
                      </button>
                    </div>
                  </div>

                  <!-- STEP 2 -->
                  <div v-if="step === 2" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <!-- المرحلة -->
                      <div>
                        <label class="font-medium text-indigo-600 block mb-1">
                          المرحلة <span class="text-red-600">*</span>
                        </label>

                        <el-select
                          v-model="form.stage_id"
                          filterable
                          placeholder="اختر المرحلة.."
                          class="w-full border-2 text-indigo-600 rounded-lg"
                          :class="
                            showError('stage_id')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                          @change="onStageChange(form.stage_id)"
                        >
                          <el-option
                            v-for="stage in props.stages"
                            :key="stage.id"
                            :label="stage.name"
                            :value="stage.id"
                          />
                        </el-select>

                        <div
                          v-if="showError('stage_id')"
                          class="text-red-500 text-sm mt-1"
                        >
                          {{ showError("stage_id") }}
                        </div>
                      </div>

                      <!-- الصف -->
                      <div>
                        <label class="font-medium text-indigo-600 block mb-1">
                          الصف <span class="text-red-600">*</span>
                        </label>

                        <el-select
                          v-model="form.grade_id"
                          filterable
                          placeholder="اختر الصف.."
                          class="w-full border-2 text-indigo-600 rounded-lg"
                          :class="
                            showError('grade_id')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                          @change="onGradeChange(form.grade_id)"
                        >
                          <el-option
                            v-for="grade in dynamicGrades"
                            :key="grade.id"
                            :label="grade.name"
                            :value="grade.id"
                          />
                        </el-select>

                        <div
                          v-if="showError('grade_id')"
                          class="text-red-500 text-sm mt-1"
                        >
                          {{ showError("grade_id") }}
                        </div>
                      </div>

                      <!-- الشعبة -->
                      <div>
                        <label class="font-medium text-indigo-600 block mb-1">
                          الشعبة
                        </label>

                        <el-select
                          v-model="form.section_id"
                          filterable
                          placeholder="اختر الشعبة.."
                          class="w-full border-2 text-indigo-600 rounded-lg"
                          :class="
                            showError('section_id')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                        >
                          <el-option
                            v-for="section in dynamicSections"
                            :key="section.id"
                            :label="section.name"
                            :value="section.id"
                          />
                        </el-select>

                        <div
                          v-if="showError('section_id')"
                          class="text-red-500 text-sm mt-1"
                        >
                          {{ showError("section_id") }}
                        </div>
                      </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  

                      <!-- الجنسية -->
                      <div>
                        <label class="font-medium text-indigo-600 block mb-1">
                          الجنسية
                        </label>

                        <el-select
                          v-model="form.country"
                          filterable
                          placeholder="اختر اسم الدولة"
                          :class="
                            showError('country')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                          class="w-full border-2 h-10 text-indigo-600 rounded-lg"
                          popper-class="!text-right"
                        >
                          <el-option
                            v-for="(name, code) in props.countries"
                            :key="code"
                            :label="name"
                            :value="code"
                          />
                        </el-select>

                        <div
                          v-if="showError('country')"
                          class="text-red-500 text-sm mt-1"
                        >
                          {{ showError("country") }}
                        </div>
                      </div>
                    </div>

                    <!-- صلة القرابة -->
                    <!-- <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <div>
                        <label class="font-medium text-indigo-600 block mb-1">
                          صلة القرابة <span class="text-red-600">*</span>
                        </label>
                        <select
                          v-model="form.relation_type"
                          :class="
                            showError('relation_type')
                              ? 'border-red-500'
                              : 'border-indigo-500'
                          "
                          class="w-full border-2 text-indigo-600 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-600 transition"
                        >
                          <option value="" class="text-indigo-600">
                            اختر صلة القرابة..
                          </option>
                          <option value="father" class="text-indigo-600">
                            أب
                          </option>
                          <option value="mother" class="text-indigo-600">
                            أم
                          </option>
                        </select>
                        <div
                          v-if="showError('relation_type')"
                          class="text-red-500 text-sm mt-1"
                        >
                          {{ showError("relation_type") }}
                        </div>
                      </div>
                    </div> -->

                    


                    <!-- Wizard navigation -->
                    <div
                      class="flex justify-between pt-6 border-t border-indigo-200"
                    >
                      <button
                        @click="previousStep"
                        type="button"
                        class="px-6 py-3 bg-indigo-100 text-indigo-600 border border-indigo-300 rounded-lg hover:bg-indigo-200 transition font-medium"
                      >
                        ← رجوع
                      </button>

                      <button
                        type="submit"
                        :disabled="form.processing"
                        :class="
                          form.processing
                            ? 'opacity-50 cursor-not-allowed'
                            : ''
                        "
                        class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"
                      >
                        <span v-if="form.processing">جاري الحفظ...</span>
                        <span v-else>حفظ الطالب</span>
                      </button>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- معلومات توجيهية -->
          <div
            class="mt-6 p-6 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-900 rounded-2xl border border-blue-100 dark:border-gray-700 shadow-lg"
          >
            <div class="flex items-start">
              <div
                class="p-2 bg-blue-100 dark:bg-blue-900 rounded-lg ml-4"
              >
                <svg
                  class="w-6 h-6 text-blue-600 dark:text-blue-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                  />
                </svg>
              </div>
              <div>
                <h4 class="font-semibold text-gray-800 dark:text-white">
                  نصائح مهمة
                </h4>
                <ul
                  class="mt-2 text-gray-600 dark:text-gray-300 text-sm space-y-1"
                >
                  <li class="flex items-center">
                    <span
                      class="w-2 h-2 bg-blue-500 rounded-full ml-2"
                    ></span>
                    تأكد من تعبئة الحقول الإلزامية في كل خطوة قبل المتابعة.
                  </li>
                  <li class="flex items-center">
                    <span
                      class="w-2 h-2 bg-green-500 rounded-full ml-2"
                    ></span>
                    استخدم بيانات اتصال صحيحة لتفعيل حساب الطالب وولي الأمر.
                  </li>
                  <li class="flex items-center">
                    <span
                      class="w-2 h-2 bg-purple-500 rounded-full ml-2"
                    ></span>
                    يمكنك تعديل بيانات الطالب وولي الأمر لاحقًا من لوحة التحكم.
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>
