<template>
  <div class="list-col" :style="'width:calc( (1/' + length + ')*100% )'">
    <span class="subtitle d-none d-lg-flex">
      <span class="fa-number">{{ item.score }}</span>
      <i class="si-cross-r"></i>
      <i
        class="si-dollar-circle fs-24 py-2 py-md-0 sm"
        style="color: var(--warning)"
      ></i>
    </span>
  </div>
</template>

<script>
export default {
  name: 'ListScore',
  props: {
    item: Object,
    length: Number,
  },
};
</script>

<style scoped></style>
