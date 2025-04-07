<template>
  <div class="subtitle">
    <star-rate :rate="parsedRate"></star-rate>
  </div>
</template>

<script>
import StarRate from '../partials/StarRate.vue';

export default {
  name: 'CardRate',
  components: {StarRate},
  props: {
    subtitles: {
      type: Array,
      default: () => [0],
    },
  },
  computed: {
    parsedRate() {
      return Number(this.subtitles[0].value) || 0;
    },
  },
};
</script>