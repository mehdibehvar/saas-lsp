<template>
  <div class="subtitle" v-if="subtitles.length">
    <span
        v-for="(subtitle, index) in subtitles"
        :key="index"
        class="d-inline-block"
    >
      {{ subtitle.value }}
      <span v-if="index < subtitles.length - 1">, </span>
    </span>
  </div>
  <div v-else class="subtitle text-muted"></div>
</template>

<script>
export default {
  name: 'CardText',
  props: {
    subtitles: {
      type: Array,
      default: () => [],
    },
  },
};
</script>