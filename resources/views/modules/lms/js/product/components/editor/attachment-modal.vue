<script setup>
import { ref } from 'vue';
import LmsProductItemUploader from '../../../../../../components/vue/uploader/LmsProductItemUploader.vue';
import { onMounted } from 'vue';
import { onUnmounted } from 'vue';

const props = defineProps({
  field: Object,
  uploadTypes: Object,
});
const emit = defineEmits(['update:show', 'uploaded']);
const fieldId = ref(props.field.id);

const handleCloseModal = () => {
  emit('update:show', false);
};
const handleKeyDown = (event) => {
  if (event.key === 'Escape') {    
    handleCloseModal();
  }
};

onMounted(() => {
  window.addEventListener('keydown', handleKeyDown);
});

onUnmounted(() => {
  window.removeEventListener('keydown', handleKeyDown);
});

const uploaded = (element, media) => {
  emit('uploaded', element, media)
}
</script>

<template>
  <div class="modal lg stable show" id="attachment-modal">
    <div class="card" id="item_attachments_frm">
      <div class="header text-primary">
        <i class="icon si-paperclip-r"></i>
        <span class="truncate">
          پیوست ها:
          <span class="text-secondary">{{ props.field.title }}</span>
        </span>
        <i class="close icon si-cross-r" @click="handleCloseModal"></i>
      </div>
      <div>
        <div class="row">
          <LmsProductItemUploader
            :uploadTypes="uploadTypes"
            :field="props.field"
            clearMedia="0"
            :hasUploadBtn="true"
            entityType="lms_product_items"
            :entityId="fieldId.toString()"
            :upload-stream="true"
            @uploaded="uploaded"
          />
        </div>
      </div>
    </div>
  </div>
</template>
