<script setup>
import { defineComponent } from 'vue';
import Loading from 'vue-loading-overlay';
defineComponent({
  componenets: {
    Loading,
  },
});
const props = defineProps({
  width: Number,
  height: Number,
});
</script>
<template>
  <Loading
    :active="true"
    :can-cancel="false"
    class="d-flex justify-content-center p-2"
    :is-full-page="false"
    :backgroundColor="'var(--primary-50)'"
    :color="'#1a77f3'"
    :width="width"
    :height="height"
  />
</template>
