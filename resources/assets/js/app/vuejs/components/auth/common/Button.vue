<script setup>
import { defineProps, defineEmits, ref, defineExpose } from 'vue';

const props = defineProps({
  text: String,
  className: String,
  iconClass: String,
  notBtn: Boolean,
  type: {
    type: String,
    default: 'button',
  },
});

const emit = defineEmits(['handleClick']);
const handleClick = () => {
  emit('handleClick');
};

// Define a ref to hold the button or link element
const buttonRef = ref(null);

// Expose the ref to the parent
defineExpose({
  buttonRef,
});
</script>

<template>
  <template v-if="notBtn">
    <a ref="buttonRef" class="btn" :class="className" @click="handleClick">
      <i class="icon" :class="iconClass"></i>
      {{ text }}
    </a>
  </template>
  <template v-else>
    <button
      ref="buttonRef"
      :type="type"
      class="btn"
      :class="className"
      @click="handleClick"
    >
      <i class="icon" :class="iconClass"></i>
      {{ text }}
    </button>
  </template>
</template>
