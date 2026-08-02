<template>
  <div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
            #
          </th>
          <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
            اسم الطالب
          </th>
          <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
            الصف
          </th>
          <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
            القسم
          </th>
          <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
            إجمالي الدرجات الشهرية
          </th>
          <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
            القيمة الأساسية <br> (المجموع / 15)
          </th>
          <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
            درجة أعمال الفصل <br> (من 20)
          </th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        <tr v-for="(student, index) in students" :key="student.id" :class="{'bg-yellow-50': student.existing_coursework_score !== null}">
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
            {{ index + 1 }}
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
            {{ student.user?.name || 'غير محدد' }}
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
            {{ student.grade?.name || '-' }}
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
            {{ student.section?.name || '-' }}
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 font-semibold">
            {{ student.monthly_total?.toFixed(2) || '0.00' }}
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
            {{ student.base_coursework_score?.toFixed(2) || '0.00' }}
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm">
            <input 
              type="number"
              step="0.5"
              min="0"
              max="20"
              :value="student.coursework_score"
              @input="$emit('update-score', { index, score: parseFloat($event.target.value) || 0 })"
              class="w-24 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-center"
              :class="{
                'border-green-500 bg-green-50': student.existing_coursework_score !== null,
                'border-gray-300': student.existing_coursework_score === null
              }"
            />
            <div v-if="student.existing_coursework_score !== null" class="text-xs text-green-600 mt-1">
              محفوظ سابقاً: {{ student.existing_coursework_score }}
            </div>
            <div v-else class="text-xs text-gray-400 mt-1">
              مقترح: {{ student.base_coursework_score?.toFixed(2) }}
            </div>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Loading Overlay -->
    <div v-if="loading" class="flex justify-center items-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
      <span class="mr-2 text-gray-600">جاري تحميل البيانات...</span>
    </div>
  </div>
</template>

<script setup>
defineProps({
  students: {
    type: Array,
    required: true
  },
  loading: {
    type: Boolean,
    default: false
  }
})

defineEmits(['update-score'])
</script>