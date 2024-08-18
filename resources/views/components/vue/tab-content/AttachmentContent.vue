<script setup>
import { onMounted } from 'vue';
import { defineComponent } from 'vue';
import Loading from 'vue-loading-overlay';
import useAttachmentManagement from '../uploader/useAttachmentManagement';
import GeneralUploader from '../uploader/GeneralUploader.vue';
import AttachmentList from '../uploader/AttachmentList.vue';

defineComponent({
  componenets: {
    Loading,
  },
});
const props = defineProps({
  apiKey: String,
  contentEntityId: String,
  contentEntityType: String,
});
const {
  attachments,
  isLoading,
  fetchAttachmentsList,
  deleteSingleAttachment,
  updateSingleAttachment,
} = useAttachmentManagement(props.contentEntityType, props.contentEntityId);

const updateAttachments = (attachmentList) => {
  attachments.value = attachmentList;
};

onMounted(() => {
  fetchAttachmentsList();
});
</script>
<template>
  <div v-if="isLoading" class="text-center p-4">
    <Loading
      v-model:active="isLoading"
      :can-cancel="false"
      :is-full-page="false"
      :backgroundColor="'primary-50'"
      :color="'#1a77f3'"
    />
  </div>
  <template v-else>
    <GeneralUploader
      clearMedia="0"
      :hasPreview="false"
      :hasDropZone="true"
      @updateAttachments="updateAttachments"
      :entityId="contentEntityId"
      :entityType="contentEntityType"
    />
    <div id="attachment-list-section">
      <AttachmentList
        :attachments="attachments"
        @deleteSingleAttachment="deleteSingleAttachment"
        @updateSingleAttachment="updateSingleAttachment"
      />
    </div>
  </template>
</template>
