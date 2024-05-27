<script setup>
import thumbPdfUrl from '../../../assets/img/thumbnail-file.png'
import thumbnailUrl from '../../../assets/img/thumbnail.png'
import padcastImg from '../../../assets/img/media-sample/media1.png'
import { computed, onMounted } from 'vue';

const props = defineProps({
  attachment: Object,
  className: String
});

const mimeType = computed(() => props.attachment.mime_type);

const checkMimeType = computed(() => {
  if (mimeType.value.startsWith('image/')) {
    return 'img';
  } else if (mimeType.value.startsWith('video/')) {
    return 'video';
  } else if (mimeType.value.startsWith('audio/')) {
    return 'audio';
  } else if (mimeType.value.startsWith('application/')) {
    return 'doc';
  } else {
    return 'none'
  }
});

const mimeType = computed(() => props.attachment.mime_type);

const checkMimeType = computed(() => {
  if (mimeType.value.startsWith('image/')) {
    return 'img';
  } else if (mimeType.value.startsWith('video/')) {
    return 'video';
  } else if (mimeType.value.startsWith('application/')) {
    return 'doc';
  } else {
    throw new Error('There is no such mime type');
  }
});

onMounted(() => {
  console.log(checkMimeType.value);
});
</script>

<template>
  <video v-if="checkMimeType === 'video'" controls class="video-thumbnail" :class="className" :src="attachment.url"></video>
  <a v-if="checkMimeType === 'doc'" :href="attachment.url"  data-tooltip="دانلود فایل">
    <img :src="thumbPdfUrl" :alt="attachment.title" :class="className" />
  </a>
  <a v-if="checkMimeType === 'img'" :href="attachment.url?attachment.url:thumbnailUrl" data-tooltip="دانلود فایل">
    <img  class="lg" :class="className" :src="attachment.url?attachment.url:thumbnailUrl" :alt="attachment.title" />
  </a>
  <img v-if="checkMimeType === 'audio'" class="lg" :class="className" :src="padcastImg" :alt="attachment.title" />
</template>

<style scoped lang="scss">
.content {
  .video-thumbnail {
    margin-left: 10px;
    border-radius: 4px;
    min-height: 40px;
    width: 60px;

    &.full-width {
      max-width: 100%;
      width: 100%;
    }
  }
}

.uploaded-item {
  position: relative;
  max-width: 120px;
  margin-bottom: 20px;

  .uploaded-image {
    max-width: 120px;
    height: auto;
    min-height: 75px;
    border-radius: 5px 5px 0 0;
  }

  &.full-width {
    max-width: 100%;
    width: 100%;

    .uploaded-image {
      max-width: 100% !important;
      height: auto;
      border-radius: 5px 5px 0 0;
    }
    .video-thumbnail{
      max-width: none!important;;
      width: 100%;
    } 
  }
}

.list-row-image {
  min-height: 37px;
}
</style>
