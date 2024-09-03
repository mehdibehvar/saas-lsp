<template>
  <div class="list-col" :style="'width:calc( (1/' + length + ')*100% )'">
    <span class="title fa-number">{{ item.title }}</span>
    <small class="subtitle fa-number">{{ item.subtitle }}</small>
  </div>
</template>

<script>
export default {
  name: 'ListTitleSubtitle',
  props: {
    item: Object,
    length: Number,
  },
};
</script>

<style scoped></style>
