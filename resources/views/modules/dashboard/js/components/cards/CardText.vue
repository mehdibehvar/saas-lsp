<template>
  <div class="subtitle">
    <span class="fa-number" v-for="(subtitle, index) in subtitles">
      {{ subtitle }} {{ subtitles.length - 1 !== index ? ', ' : '' }}
    </span>
  </div>
</template>

<script>
export default {
  name: 'CardText',
  props: {
    subtitles: Array,
  },
};
</script>

<style scoped></style>
