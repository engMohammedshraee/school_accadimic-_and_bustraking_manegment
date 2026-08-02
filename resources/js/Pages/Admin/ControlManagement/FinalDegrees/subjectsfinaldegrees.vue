<template>
  <Head title="تقرير درجات المواد" />
  <DashboardLayouts>
    <Banner>
      <template #title>
        <div class="flex items-center gap-3">
          <i class="fas fa-chart-line text-white text-xl"></i>
          تقرير درجات المواد
        </div>
      </template>
    </Banner>

    <div dir="rtl" class="p-6 bg-gradient-to-br from-blue-50 via-slate-50 to-indigo-50 min-h-screen">
      
      <!-- بطاقات التحليلات والإحصائيات -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-2xl shadow-lg p-6 border-r-4 border-emerald-500 hover:shadow-xl transition-all duration-300">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-500 text-sm mb-1">عدد الطلاب</p>
              <p class="text-3xl font-bold text-gray-800">{{ studentsData.length }}</p>
            </div>
            <div class="bg-emerald-100 p-3 rounded-full">
              <i class="fas fa-users text-emerald-600 text-2xl"></i>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-r-4 border-blue-500 hover:shadow-xl transition-all duration-300">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-500 text-sm mb-1">عدد المواد</p>
              <p class="text-3xl font-bold text-gray-800">{{ subjectsList.length }}</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
              <i class="fas fa-book text-blue-600 text-2xl"></i>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-r-4 border-purple-500 hover:shadow-xl transition-all duration-300">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-500 text-sm mb-1">المتوسط العام</p>
              <p class="text-3xl font-bold text-gray-800">{{ getOverallAverage() }}</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
              <i class="fas fa-chart-line text-purple-600 text-2xl"></i>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-r-4 border-amber-500 hover:shadow-xl transition-all duration-300">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-gray-500 text-sm mb-1">نسبة النجاح</p>
              <p class="text-3xl font-bold text-gray-800">{{ getSuccessRate() }}%</p>
            </div>
            <div class="bg-amber-100 p-3 rounded-full">
              <i class="fas fa-trophy text-amber-600 text-2xl"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- تفاصيل إضافية عن الرسوب والنجاح -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="bg-gradient-to-r from-emerald-500 to-teal-600 rounded-2xl shadow-lg p-6 text-white">
          <div class="flex items-center gap-3 mb-3">
            <i class="fas fa-crown text-3xl"></i>
            <h3 class="text-lg font-bold">أفضل طالب</h3>
          </div>
          <p class="text-2xl font-bold">{{ getTopStudent()?.student_name || '-' }}</p>
          <p class="text-sm opacity-90 mt-2">المعدل: {{ getTopStudent()?.average || '-' }}%</p>
        </div>

        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl shadow-lg p-6 text-white">
          <div class="flex items-center gap-3 mb-3">
            <i class="fas fa-star text-3xl"></i>
            <h3 class="text-lg font-bold">أفضل مادة</h3>
          </div>
          <p class="text-2xl font-bold">{{ getBestSubject()?.name || '-' }}</p>
          <p class="text-sm opacity-90 mt-2">المعدل: {{ getBestSubject()?.average || '-' }}%</p>
        </div>

        <div class="bg-gradient-to-r from-red-500 to-rose-600 rounded-2xl shadow-lg p-6 text-white">
          <div class="flex items-center gap-3 mb-3">
            <i class="fas fa-exclamation-triangle text-3xl"></i>
            <h3 class="text-lg font-bold">الطلاب الراسبين (المجموع < 25)</h3>
          </div>
          <p class="text-2xl font-bold">{{ getFailedStudents().length }} طالب</p>
          <div class="text-sm opacity-90 mt-2 max-h-20 overflow-y-auto">
            <div v-for="student in getFailedStudents().slice(0, 3)" :key="student.student_id">
              • {{ student.student_name }}
            </div>
            <div v-if="getFailedStudents().length > 3" class="mt-1 text-xs">
              +{{ getFailedStudents().length - 3 }} آخرين
            </div>
          </div>
        </div>
      </div>

      <!-- فلاتر البحث -->
      <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label class="block text-sm font-bold mb-2 text-gray-700">
              <i class="fas fa-graduation-cap ml-1"></i> الصف
            </label>
            <el-select v-model="filters.grade_id" placeholder="اختر الصف" class="w-full" filterable>
              <el-option v-for="g in clases" :key="g.id" :label="g.name" :value="g.id" />
            </el-select>
          </div>

          <div>
            <label class="block text-sm font-bold mb-2 text-gray-700">
              <i class="fas fa-calendar ml-1"></i> السنة الدراسية
            </label>
            <input v-model="filters.academic_year" class="w-full rounded-xl border border-gray-300 p-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition" placeholder="2025-2026" />
          </div>

          <div>
            <label class="block text-sm font-bold mb-2 text-gray-700">
              <i class="fas fa-chalkboard ml-1"></i> الترم
            </label>
            <select v-model="filters.term_id" class="w-full rounded-xl border border-gray-300 p-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
              <option value="">اختر الترم</option>
              <option value="1">الترم الأول</option>
              <option value="2">الترم الثاني</option>
            </select>
          </div>

          <div class="flex items-end gap-2">
            <button @click="fetch" class="flex-1 px-4 py-2 bg-green-500 text-white rounded-xl hover:shadow-lg transition-all duration-300">
              <i class="fas fa-search ml-1"></i> عرض
            </button>
            <button @click="exportCsv" :disabled="studentsData.length === 0" class="px-4 py-2 bg-blue-600  text-white rounded-xl hover:shadow-lg transition-all duration-300 disabled:opacity-50">
              <i class="fas fa-download ml-1">تصديرvcs</i>
            </button>
            <button @click="print" :disabled="studentsData.length === 0" class="px-4 py-2 bg-red-500  text-white rounded-xl   ">
              <i class="fas fa-print ml-1">طباعة</i>
            </button>
          </div>
        </div>
      </div>

      <!-- الجدول -->
      <div v-if="studentsData.length === 0" class="bg-white rounded-2xl shadow-lg p-20 text-center">
        <i class="fas fa-chart-simple text-6xl text-gray-300 mb-4"></i>
        <p class="text-gray-500 text-lg">لا توجد بيانات لعرضها</p>
        <p class="text-gray-400 text-sm mt-2">يرجى اختيار الصف والسنة الدراسية والترم</p>
      </div>

      <div v-else class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full min-w-[800px] border-collapse">
            <thead>
              <tr class="bg-green-500 text-white">
                <th rowspan="2" class="border border-slate-600 px-4 py-3 text-center">#</th>
                <th rowspan="2" class="border border-slate-600 px-4 py-3 text-center min-w-[150px]">اسم الطالب</th>
                <th rowspan="2" class="border border-slate-600 px-4 py-3 text-center min-w-[80px]">الحالة</th>
                <th v-for="(subject, index) in subjectsList" :key="index" :colspan="3" class="border border-slate-600 px-4 py-3 text-center">
                  {{ subject }}
                </th>
              </tr>
              <tr class="bg-green-500 text-white">
                <template v-for="(subject, index) in subjectsList" :key="`sub-${index}`">
                  <th class="border border-slate-500 px-2 py-2 text-center text-xs">أعمال الفصل</th>
                  <th class="border border-slate-500 px-2 py-2 text-center text-xs">النهائي</th>
                  <th class="border border-slate-500 px-2 py-2 text-center text-xs">المجموع</th>
                </template>
              </tr>
            </thead>
            
            <tbody>
              <tr v-for="(student, idx) in studentsData" :key="student.student_id" 
                  :class="{'bg-red-50': getStudentStatus(student) === 'راسب'}"
                  class="border-b hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 transition-all duration-200">
                <td class="border border-slate-200 px-4 py-3 text-center font-bold">{{ idx + 1 }}</td>
                <td class="border border-slate-200 px-4 py-3 font-bold text-gray-800">{{ student.student_name }}</td>
                <td class="border border-slate-200 px-4 py-3 text-center">
                  <span :class="getStatusBadgeClass(student)">
                    {{ getStudentStatus(student) }}
                  </span>
                </td>
                
                <template v-for="subject in subjectsList" :key="`${student.student_id}-${subject}`">
                  <td class="border border-slate-200 px-3 py-3 text-center">
                    <span :class="getScoreClass(student.scores[subject]?.coursework)">
                      {{ student.scores[subject]?.coursework || '-' }}
                    </span>
                  </td>
                  <td class="border border-slate-200 px-3 py-3 text-center">
                    <span :class="getScoreClass(student.scores[subject]?.final)">
                      {{ student.scores[subject]?.final || '-' }}
                    </span>
                  </td>
                  <td class="border border-slate-200 px-3 py-3 text-center">
                    <span :class="getTotalClass(student.scores[subject]?.total)">
                      {{ student.scores[subject]?.total || '-' }}
                    </span>
                  </td>
                </template>
              </tr>
            </tbody>
           </table>
        </div>
      </div>
    </div>
  </DashboardLayouts>
</template>

<script setup>
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import Banner from "@/Components/Banner.vue";
import { Head } from "@inertiajs/vue3";
import { ref } from "vue";
import axios from "axios";

const props = defineProps({ clases: Array });

const filters = ref({ grade_id: null, academic_year: '', term_id: '' });
const subjectsList = ref([]);
const studentsData = ref([]);

// تحديد حالة الطالب (نجاح/رسوب) بناءً على المجموع الكلي لأي مادة أقل من 25
const getStudentStatus = (student) => {
  let hasFailed = false;
  
  subjectsList.value.forEach(subject => {
    const total = student.scores[subject]?.total;
    if (total !== null && total !== undefined && total < 25) {
      hasFailed = true;
    }
  });
  
  return hasFailed ? 'راسب' : 'ناجح';
};

// لون شارة الحالة
const getStatusBadgeClass = (student) => {
  const status = getStudentStatus(student);
  if (status === 'راسب') {
    return 'px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700';
  }
  return 'px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700';
};

// لون الدرجة حسب المجموع
const getTotalClass = (total) => {
  if (!total && total !== 0) return 'bg-gray-100 text-gray-400 px-2 py-1 rounded';
  if (total < 25) return 'bg-red-100 text-red-700 font-bold px-2 py-1 rounded';
  if (total >= 50) return 'bg-emerald-100 text-emerald-700 font-bold px-2 py-1 rounded';
  return 'bg-amber-100 text-amber-700 px-2 py-1 rounded';
};

// الحصول على الطلاب الراسبين (أي مادة مجموعها أقل من 25)
const getFailedStudents = () => {
  return studentsData.value.filter(student => {
    let hasFailed = false;
    subjectsList.value.forEach(subject => {
      const total = student.scores[subject]?.total;
      if (total !== null && total !== undefined && total < 25) {
        hasFailed = true;
      }
    });
    return hasFailed;
  });
};

// المتوسط العام
const getOverallAverage = () => {
  let totalScores = 0;
  let count = 0;
  
  studentsData.value.forEach(student => {
    subjectsList.value.forEach(subject => {
      const total = student.scores[subject]?.total;
      if (total !== null && total !== undefined) {
        totalScores += total;
        count++;
      }
    });
  });
  
  return count > 0 ? (totalScores / count).toFixed(1) : '0';
};

// نسبة النجاح (حسب شرط total >= 25)
const getSuccessRate = () => {
  let passed = 0;
  let total = 0;
  
  studentsData.value.forEach(student => {
    subjectsList.value.forEach(subject => {
      const totalScore = student.scores[subject]?.total;
      if (totalScore !== null && totalScore !== undefined) {
        total++;
        if (totalScore >= 25) passed++;
      }
    });
  });
  
  return total > 0 ? ((passed / total) * 100).toFixed(1) : '0';
};

// أفضل طالب (حسب متوسط المجاميع)
const getTopStudent = () => {
  if (studentsData.value.length === 0) return null;
  
  const studentsWithAvg = studentsData.value.map(student => {
    let total = 0;
    let count = 0;
    subjectsList.value.forEach(subject => {
      const totalScore = student.scores[subject]?.total;
      if (totalScore !== null && totalScore !== undefined) {
        total += totalScore;
        count++;
      }
    });
    const average = count > 0 ? total / count : 0;
    return { ...student, average: average.toFixed(1) };
  });
  
  return studentsWithAvg.reduce((best, current) => 
    (parseFloat(current.average) > parseFloat(best.average)) ? current : best, studentsWithAvg[0]);
};

// أفضل مادة (حسب متوسط المجاميع)
const getBestSubject = () => {
  if (subjectsList.value.length === 0) return null;
  
  const subjectAverages = subjectsList.value.map(subject => {
    let total = 0;
    let count = 0;
    studentsData.value.forEach(student => {
      const totalScore = student.scores[subject]?.total;
      if (totalScore !== null && totalScore !== undefined) {
        total += totalScore;
        count++;
      }
    });
    const average = count > 0 ? total / count : 0;
    return { name: subject, average: average.toFixed(1) };
  });
  
  return subjectAverages.reduce((best, current) => 
    (parseFloat(current.average) > parseFloat(best.average)) ? current : best, subjectAverages[0]);
};

const getScoreClass = (score) => {
  if (!score && score !== 0) return 'bg-gray-100 text-gray-400 px-2 py-1 rounded';
  if (score >= 50) return 'bg-emerald-100 text-emerald-700 font-bold px-2 py-1 rounded';
  if (score >= 25) return 'bg-amber-100 text-amber-700 px-2 py-1 rounded';
  return 'bg-red-100 text-red-700 px-2 py-1 rounded';
};

const fetch = async () => {
  if (!filters.value.grade_id || !filters.value.academic_year) {
    alert('الرجاء اختيار الصف والسنة الدراسية');
    return;
  }
  
  try {
    const res = await axios.get(route('finaldegrees.showsubjects.fetch'), { 
      params: filters.value 
    });
    
    console.log('البيانات القادمة من API:', res.data);
    
    const subjectsSet = new Set();
    const studentsMap = new Map();
    
    res.data.forEach(item => {
      // جمع أسماء المواد
      if (item.subject) {
        subjectsSet.add(item.subject);
      }
      
      // تجميع بيانات الطلاب
      if (!studentsMap.has(item.student_id)) {
        studentsMap.set(item.student_id, {
          student_id: item.student_id,
          student_name: item.student_name,
          scores: {}
        });
      }
      
      // إضافة الدرجة للطالب
      const student = studentsMap.get(item.student_id);
      if (item.subject) {
        student.scores[item.subject] = {
          coursework: item.coursework_score,
          final: item.final_exam_score,
          total: item.total
        };
      }
    });
    
    subjectsList.value = Array.from(subjectsSet);
    studentsData.value = Array.from(studentsMap.values());
    
    console.log('المواد:', subjectsList.value);
    console.log('الطلاب:', studentsData.value);
    console.log('الطلاب الراسبين (total < 25):', getFailedStudents().length);
    
  } catch (e) {
    console.error(e);
    alert('حدث خطأ أثناء جلب البيانات');
  }
};

const exportCsv = () => {
  let headers = ['#', 'اسم الطالب', 'الحالة'];
  subjectsList.value.forEach(sub => {
    headers.push(`${sub} - أعمال فصل`, `${sub} - نهائي`, `${sub} - المجموع`);
  });
  
  const csvRows = [headers.join(',')];
  
  studentsData.value.forEach((student, idx) => {
    let row = [idx + 1, student.student_name, getStudentStatus(student)];
    subjectsList.value.forEach(sub => {
      const coursework = student.scores[sub]?.coursework || '';
      const final = student.scores[sub]?.final || '';
      const total = student.scores[sub]?.total || '';
      row.push(coursework, final, total);
    });
    csvRows.push(row.join(','));
  });
  
  const blob = new Blob(["\uFEFF" + csvRows.join('\n')], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = `تقرير_الدرجات_${filters.value.grade_id}_${filters.value.academic_year}.csv`;
  a.click();
  URL.revokeObjectURL(url);
};

const print = () => {
  window.print();
};
</script>

<style scoped>
@media print {
  body * { visibility: hidden; }
  .modern-sidebar, .header, button, .bg-gradient-to-br > div:first-child, .bg-gradient-to-br > div:nth-child(2) {
    display: none !important;
  }
  .bg-white, .bg-white * {
    visibility: visible;
  }
  .bg-white {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    margin: 0;
    padding: 0;
  }
}

.bg-white {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.bg-white:hover {
  transform: translateY(-2px);
}

.overflow-x-auto::-webkit-scrollbar {
  height: 8px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 10px;
}
</style>