<template>
  <i
    v-if="item.type === 'icon'"
    class="icon fs-24"
    :class="item.icon"
    :style="'color: ' + item.color"
  ></i>
</template>

<script>
export default {
  name: 'ListImage',
  props: {
    item: Object,
    length: Number,
  },
};
</script>

<style scoped></style>
