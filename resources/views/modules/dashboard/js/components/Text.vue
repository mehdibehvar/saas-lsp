<template>
  <div class="list-row sm">
    <div class="content">
      <div class="scrollable">
        <i
          class="icon lg ms-1"
          :class="data.icon"
          :style="'color:' + data.color"
        ></i>
        <span class="title md">{{ data.title }}</span>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Text',
  props: {
    data: Object,
  },
};
</script>

<style scoped></style>
