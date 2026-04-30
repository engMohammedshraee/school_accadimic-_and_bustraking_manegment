<!-- resources/js/Components/GradeInput.vue -->
<template>
  <div class="relative">
    <input
      :value="modelValue"
      @input="$emit('update:modelValue', $event.target.value)"
      @change="$emit('change', $event)"
      :placeholder="placeholder"
      :max="max"
      :class="[
        'w-full border rounded-lg px-4 py-2.5 text-center font-medium transition duration-200 focus:ring-2 focus:outline-none',
        getInputClasses()
      ]"
      type="number"
      min="0"
      :step="max <= 10 ? '0.5' : '1'"
    />
    <div 
      v-if="modelValue"
      :class="[
        'absolute -top-2 -right-2 w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold',
        getStatusColor()
      ]"
    >
      ✓
    </div>
  </div>
  <div class="text-red-500" v-if="props.error">
{{ props.error }}
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  modelValue: [String, Number],
  max: {
    type: Number,
    default: 100
  },
  color: {
    type: String,
    default: 'gray'
  },
  placeholder: {
    type: String,
    default: '0'
  },
  error:String
});

const emit = defineEmits(['update:modelValue', 'change']);

const getInputClasses = () => {
  const baseClasses = {
    'gray': 'border-gray-300 focus:ring-gray-500',
    'blue': 'border-blue-300 focus:ring-blue-500 text-blue-700',
    'green': 'border-green-300 focus:ring-green-500 text-green-700',
    'orange': 'border-orange-300 focus:ring-orange-500 text-orange-700',
    'purple': 'border-purple-300 focus:ring-purple-500 text-purple-700',
  };
  
  return baseClasses[props.color] || baseClasses.gray;
};

const getStatusColor = () => {
  const value = parseFloat(props.modelValue) || 0;
  const percentage = (value / props.max) * 100;
  
  if (percentage >= 85) return 'bg-green-500 text-white';
  if (percentage >= 70) return 'bg-blue-500 text-white';
  if (percentage >= 50) return 'bg-yellow-500 text-white';
  return 'bg-red-500 text-white';
};
</script>