<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";

const form = useForm({
  subjects: [
    {
      name: "",
      description: "",
    },
  ],
});

const addSubject = () => {
  if (form.subjects.length >= 10) return;
  form.subjects.push({ name: "", description: "" });
};

const removeSubject = (index) => {
  if (form.subjects.length === 1) return;
  form.subjects.splice(index, 1);
};

const fieldError = (index, field) => {
  return form.errors[`subjects.${index}.${field}`] || "";
};

const submit = () => {
  form.post(route("subjects.store"), {
    preserveScroll: true,
  });
};
</script>

<template>
  <Head title="إضافة مواد جديدة" />

  <DashboardLayouts>
    <div dir="rtl" class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-sky-50">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col gap-6">
          <section class="rounded-3xl bg-white/90 border border-slate-200 shadow-xl p-6 sm:p-8 backdrop-blur-sm">
            <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
              <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-600">
                  المواد الدراسية
                </p>
                <h1 class="mt-3 text-3xl font-semibold text-slate-900">
                  إنشاء مادة أو أكثر دفعة واحدة
                </h1>
                <p class="mt-2 max-w-2xl text-slate-600">
                  أضف اسم ووصف كل مادة لتسجيلها ضمن نظام المدرسة. يمكنك إضافة أسطر جديدة أو تعديل الحقول قبل الحفظ.
                </p>
              </div>
              <Link
                :href="route('subjects.index')"
                class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-blue-500 shadow-lg shadow-slate-300/50 hover:bg-slate-800 transition"
              >
                العودة إلى قائمة المواد
              </Link>
            </div>
          </section>

          <section class="rounded-3xl bg-white/95 border border-slate-200 shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-cyan-600 to-sky-500 px-6 py-5">
              <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                  <h2 class="text-xl font-semibold text-white">نموذج إضافة المواد</h2>
                  <p class="mt-1 text-sm text-cyan-100">
                    أدخل بيانات المادة ثم اضغط حفظ. يمكنك إنشاء حتى 10 مواد في نفس الوقت.
                  </p>
                </div>
                <button
                  type="button"
                  @click="addSubject"
                  class="inline-flex items-center gap-2 rounded-2xl border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-green-500 transition hover:bg-white/20"
                >
                  <span class="text-lg">+</span>
                  إضافة مادة جديدة
                </button>
              </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6 p-6 sm:p-8">
              <div class="grid gap-6">
                <template v-for="(subject, index) in form.subjects" :key="index">
                  <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5 shadow-sm">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                      <div>
                        <h3 class="text-lg font-semibold text-slate-900">المادة {{ index + 1 }}</h3>
                        <p class="text-sm text-slate-500">
                          املأ اسم المادة والوصف الخاص بها.
                        </p>
                      </div>
                      <button
                        v-if="form.subjects.length > 1"
                        type="button"
                        @click="removeSubject(index)"
                        class="inline-flex items-center gap-2 rounded-2xl bg-rose-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-rose-600"
                      >
                        حذف
                      </button>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                      <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">اسم المادة</label>
                        <input
                          v-model="subject.name"
                          type="text"
                          placeholder="مثلاً: الرياضيات"
                          class="block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200"
                        />
                        <p v-if="fieldError(index, 'name')" class="mt-2 text-xs text-rose-600">
                          {{ fieldError(index, 'name') }}
                        </p>
                      </div>

                      <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">الوصف</label>
                        <textarea
                          v-model="subject.description"
                          rows="3"
                          placeholder="شرح قصير للمادة (اختياري)"
                          class="block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200"
                        ></textarea>
                        <p v-if="fieldError(index, 'description')" class="mt-2 text-xs text-rose-600">
                          {{ fieldError(index, 'description') }}
                        </p>
                      </div>
                    </div>
                  </div>
                </template>
              </div>

              <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="rounded-3xl bg-cyan-50 p-4 text-sm text-slate-700">
                  املأ كل الحقول المطلوبة واضغط حفظ لحفظ المواد الجديدة في النظام.
                </div>
                <button
                  type="submit"
                  class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-6 py-3 text-sm font-semibold text-blue-500 shadow-lg shadow-slate-300/50 transition hover:bg-slate-800"
                >
                  حفظ المواد الجديدة
                </button>
              </div>
            </form>
          </section>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>
