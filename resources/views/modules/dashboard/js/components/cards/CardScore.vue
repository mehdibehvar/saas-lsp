<template>
  <div class="d-flex justify-content-between">
    <div class="text" v-for="(subtitle, index) in subtitles" :key="index">
      <span class="title text-center">{{ subtitle.title || subtitle }}</span>
      <div class="subtitle text-center">
        <span>{{ subtitle.value || '' }}</span>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CardScore',
  props: {
    subtitles: {
      type: Array,
      default: () => [],
    },
  },
};
</script>