<template>
  <div class="subtitle">
    <template v-for="(subtitle, index) in subtitles">
      <span class="fa-number d-inline-block">
        {{ subtitle }}
      </span>
      <span>{{ subtitles.length - 1 !== index ? ', ' : '' }}</span>
    </template>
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
