<script setup>
import { defineComponent, onMounted, ref, defineProps, defineEmits } from 'vue';
import { useToast } from 'vue-toastification';
import useAttachmentManagement from './useAttachmentManagement';
import FooterInfo from './FooterInfo.vue';
import { post } from '@assets/js/app/utilities/httpClient/httpClient';
import { types } from '../static-data/data';
import { uploadApi } from '@assets/js/app/utilities/apiPath';
import useGeneralUploader from './useGeneralUploader';
import UploadButton from './UploadButton.vue';
import { messages } from '@assets/js/app/utilities/static-messages';
import VLoading from '../common/VLoading.vue';

defineComponent({
  components: {
    FooterInfo,
  },
});

const props = defineProps({
  entityId: String,
  entityType: String,
  uniqueId: String,
  clearMedia: String,
  uploaderText: String,
  hasUploadBtn: {
    type: Boolean,
    default: true,
  },
  uploadTypes: Object,
  field: Object,
  uploadStream: {
    type: Boolean,
    default: false,
  },
});

const fileChoosed = ref(false);
const vtoast = useToast();
const uploadUrl = ref('');
const file = ref(null);
const fileInput = ref(null);
const uploadPercent = ref(0);
const attachment = ref({
  title: '',
  type: 'main_video',
  collectionName: '',
});
const maxFileSize = ref(null);
const {
  attachments,
  fetchAttachmentsList,
  deleteSingleAttachment,
  isLoading,
  currentIdLoading,
} = useAttachmentManagement(
  props.entityType,
  props.entityId,
  attachment.value.collectionName,
);
const {
  getUploaderConfig,
  validation,
  setValidation,
  fileSizes,
  checkFileSize,
} = useGeneralUploader();
const UPLOAD_ERROR_MESSAGE = 'خطایی رخ داده است';
const FILE_SELECTION_ERROR_MESSAGE = 'فایل را انتخاب کنید.';
const UPLOAD_SUCCESS_MESSAGE = 'آپلود شد';

const setFile = (newFile) => {
  file.value = newFile;
  fileChoosed.value = true;
};

const handleFileChange = (event) => {
  const selectedFile = event.target.files[0];
  const fileSize = selectedFile.size / 1024000;
  maxFileSize.value =
    fileSizes.value[attachment.value.collectionName] / 1024000;
  if (selectedFile && checkFileSize(maxFileSize.value, fileSize)) {
    setFile(selectedFile);
    if (!props.hasUploadBtn) {
      handleUploadFile();
    }
  }
};
const handleChooseFile = () => {
  if (!attachment.value.title) {
    vtoast.warning(messages.FILL_TITLE_FIRST);
    return;
  }
  fileInput.value.click();
};
const onUploadProgress = (progressEvent) => {
  const { loaded, total } = progressEvent;
  const percent = Math.floor((loaded * 100) / total);
  if (percent <= 100) {
    uploadPercent.value = percent;
  }
};

const handleUpdateAttachmentsList = async () => {
  uploadPercent.value = 0;
  vtoast.success(UPLOAD_SUCCESS_MESSAGE);
  fetchAttachmentsList();
};

const handleUploadFile = async () => {
  if (file.value === null) {
    vtoast.error(FILE_SELECTION_ERROR_MESSAGE, 'danger');
    return;
  }
  const formData = new FormData();
  formData.append('file', file.value);
  formData.append('title', attachment.value.title);
  formData.append(
    'collection_name',
    types[attachment.value.type].collectionName,
  );
  if (attachment.value.type === 'main_video') {
    formData.append('upload_stream', props.uploadStream);
  }
  uploadUrl.value = uploadApi('core.media.api.admin.v3.media.store', {
    entityType: props.entityType,
    entityId: props.entityId,
  });

  formData.append('clear_media', props.clearMedia ? props.clearMedia : '1');
  await uploadMedia(formData, uploadUrl.value);
};

const uploadMedia = async (formData, uploadUrl) => {
  try {
    isLoading.value = true;
    const res = await post(uploadUrl, formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
      onUploadProgress,
    });

    if (res.status) {
      isLoading.value = false;
      fileChoosed.value = false;
      await handleUpdateAttachmentsList(res.result);
    } else {
      isLoading.value = false;
      fileChoosed.value = false;
      uploadPercent.value = 0;

      res.errors &&
        res.errors.map((error) => {
          vtoast.error(error.message);
        });

      vtoast.error(
        res.message.text ? res.message.text : messages.SOMETHING_WENT_WRONG,
      );
    }
  } catch (error) {
    isLoading.value = false;
    fileChoosed.value = false;
    uploadPercent.value = 0;
    vtoast.error(error.message ? error.message : UPLOAD_ERROR_MESSAGE);
  }
};

const changeAttachmentType = (type) => {
  attachment.value.title = types[type].placeholder + props.field.title;
  attachment.value.collectionName = types[type].collectionName;
  setValidation(attachment.value.collectionName);
};

onMounted(async () => {
  await getUploaderConfig();
  fetchAttachmentsList();
  changeAttachmentType('main_video');
});
</script>

<template>
  <div class="col-12">
    <template v-for="(uploadType, key) in uploadTypes">
      <label class="ms-3" @click="$refs.fileInput.value = ''">
        <input
          @input="changeAttachmentType(uploadType)"
          type="radio"
          name="file_type"
          :value="uploadType"
          v-model="attachment.type"
        />
        {{ key }}
      </label>
    </template>
  </div>
  <div class="upload-component">
    <div class="input-group mt-2">
      <input
        v-model="attachment.title"
        type="text"
        name="title"
        :placeholder="
          attachment.title ? ' عنوان پیوست: ' + attachment.title : 'عنوان'
        "
      />
      <div
        @click="handleChooseFile"
        class="choose-file-btn btn position-relative"
      >
        <i v-if="fileChoosed" class="icon si-check-circle text-success"></i>
        <i v-else class="icon si-folder-upload-r"></i>
        {{ uploaderText ? uploaderText : 'انتخاب فایل' }}
        <input
          ref="fileInput"
          :accept="validation ? validation.join(',') : ''"
          upload="false"
          @change="handleFileChange"
          type="file"
          class="d-none"
        />
        <div v-if="uploadPercent > 0" class="upload-progress media">
          <div id="progress_bar_percent" class="progress-percent">
            % {{ uploadPercent }}
          </div>
          <div id="progress_bar" class="progress">
            <div
              class="progress-bar"
              :style="{ width: uploadPercent + '%' }"
              v-if="uploadPercent > 0"
            ></div>
          </div>
        </div>
      </div>
      <UploadButton
        :hasUploadBtn="hasUploadBtn"
        @uploadFile="handleUploadFile"
      />
    </div>
  </div>
  <VLoading v-if="isLoading" />
  <FooterInfo
    @deleteSingleAttachment="deleteSingleAttachment"
    :currentIdLoading="currentIdLoading"
    :collectionName="attachment.collectionName"
    :attachments="attachments"
  >
  </FooterInfo>
</template>

<style scoped lang="scss">
.choose-file-btn {
  max-width: 30% !important;
  width: 30%;
}
</style>
