<template>
  <div class="list-col" :style="'width:calc( (1/' + length + ')*100% )'">
    <span class="title fa-number">{{ item.text }}</span>
  </div>
</template>

<script>
export default {
  name: 'ListText',
  props: {
    item: Object,
    length: Number,
  },
};
</script>

<style scoped></style>
