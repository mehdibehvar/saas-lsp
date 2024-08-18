<template>
  <div class="subtitle">
    <star-rate :rate="subtitles[0]"></star-rate>
  </div>
</template>

<script>
import StarRate from '../partials/StarRate.vue';
export default {
  name: 'CardRate',
  components: { StarRate },
  props: {
    subtitles: Array,
  },
};
</script>

<style scoped></style>
