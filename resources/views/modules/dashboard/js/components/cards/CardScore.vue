<template>
  <div class="d-flex justify-content-between">
    <div class="text" v-for="subtitle in subtitles">
      <span class="title text-center">{{ subtitle.title }}</span>
      <div class="subtitle text-center">
        <span>{{ subtitle.value }}</span>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CardScore',
  props: {
    subtitles: Array,
  },
};
</script>

<style scoped></style>
