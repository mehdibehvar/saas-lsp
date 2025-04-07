<template>
  <div class="list-col" :style="'width:calc( (1/' + length + ')*100% )'">
    <a :href="item.url" class="badge w-md-100 w-fit" :style="buttonStyle">
      <i class="py-2 py-md-0" v-if="item.icon" :class="item.icon"></i>
      <span class="d-none d-md-inline" v-if="item.title">{{ item.title }}</span>
    </a>
  </div>
</template>

<script>
export default {
  name: 'ListButton',
  props: {
    item: Object,
    length: Number,
  },
  computed: {
    buttonStyle() {
      return {
        color: `var(--${this.item.color})`,
        background: `var(--${this.item.color}-10)`,
      };
    },
  },
};
</script>

<style scoped></style>
