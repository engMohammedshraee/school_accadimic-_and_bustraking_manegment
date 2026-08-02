<!-- resources/js/Components/Shared/EmptyState.vue -->
<template>
  <div class="flex flex-col items-center justify-center text-center py-12">
    <!-- Animated Icon -->
    <div class="mb-6 animate-float">
      <div class="w-32 h-32 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
        <svg class="w-16 h-16 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          <path d="M16 2v4h4" />
        </svg>
      </div>
    </div>

    <!-- Text -->
    <h3 class="text-xl font-semibold text-gray-700 mb-2">{{ title }}</h3>
    <p class="text-gray-500 mb-6 max-w-md">{{ description }}</p>

    <!-- Action Button -->
    <el-button v-if="actionText" type="primary" @click="handleAction" size="large">
      <el-icon class="ml-2"><Plus /></el-icon>
      {{ actionText }}
    </el-button>
  </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { Plus } from '@element-plus/icons-vue';

const props = defineProps({
  title: { type: String, default: 'لا توجد بيانات' },
  description: { type: String, default: 'لم يتم إضافة أي بيانات بعد' },
  actionText: { type: String, default: '' },
  actionLink: { type: String, default: '' },
  actionIcon: { type: String, default: 'Plus' }
});

const emit = defineEmits(['action']);

const handleAction = () => {
  if (props.actionLink) {
    router.visit(props.actionLink);
  } else {
    emit('action');
  }
};
</script>

<style scoped>
@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}
.animate-float {
  animation: float 3s ease-in-out infinite;
}
</style>