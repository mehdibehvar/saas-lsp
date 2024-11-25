<script setup>
const props = defineProps({
  uploadedFile: Object,
  downloadBtnText: {
    type: String,
    default: "دانلود",
  },
});

</script>
<template>
  <div class="col-12 mt-3">
    <a
      v-if="uploadedFile"
      class="btn-success w-100 sm"
      target="_blank"
      :href="uploadedFile.url"
      >{{ downloadBtnText }}</a
    >
    <button v-else type="button" class="btn btn-secondary w-100 sm" disabled>
        {{ downloadBtnText }}
    </button>
  </div>
</template>
