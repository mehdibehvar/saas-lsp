<script setup>
const props = defineProps({
  iconPath: String,
  fileChoosed: Boolean,
});
</script>
<template>
  <img v-if="iconPath" :src="iconPath" alt="upload-icon" />
  <template v-else>
    <i v-if="fileChoosed" class="icon si-check-circle text-success"></i>
    <i v-else class="icon si-folder-upload-r"></i>
  </template>
</template>
<style></style>
