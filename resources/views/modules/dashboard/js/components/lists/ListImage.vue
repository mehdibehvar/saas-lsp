<template>
  <img class="avatar lg" :src="item.src" :title="item.alt" :alt="item.alt" />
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
