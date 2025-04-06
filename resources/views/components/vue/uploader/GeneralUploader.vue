<script setup>
import { defineComponent, onMounted, ref } from 'vue';
import thumbnailUrl from '@assets/img/thumbnail.png';
import { useToast } from 'vue-toastification';
import useAttachmentManagement from './useAttachmentManagement';
import useGeneralUploader, {
  setTargetElementImg,
  handleTargetElmLoading,
  handleRemoveTargetElmLoading,
  emitStartUploadingFile,
  emitUploadedFile,
  emitEndUploadingFile,
} from './useGeneralUploader';
import ListRow from './ListRow.vue';
import DropZone from './DropZone.vue';
import { post } from '@assets/js/app/utilities/httpClient/httpClient';
import UploadedFile from './UploadedFile.vue';
import { uploadApi } from '@assets/js/app/utilities/apiPath';
import DownloadBtn from './DownloadBtn.vue';
import { messages } from '../../../../assets/js/app/utilities/static-messages';
import UploadButton from './UploadButton.vue';
import GalleryUploader from './GalleryUploader.vue';
import ProgressBar from './ProgressBar.vue';
import VLoading from '../common/VLoading.vue';
import UploaderIcon from './UploaderIcon.vue';
defineComponent({
  componenets: {
    UploadButton,
    DownloadBtn,
    UploadedFile,
    ListRow,
    ProgressBar,
  },
});
const emit = defineEmits(['uploaded']);
const props = defineProps({
  entityId: String,
  entityType: String,
  uniqueId: String,
  collectionName: String,
  clearMedia: String,
  simpleUploader: Boolean,
  hasDropZone: Boolean,
  attachmentName: String,
  thumbClass: String,
  defaultTitle: String,
  hasPreview: false,
  userInterface: {
    default: 'default',
    String,
  },
  hasGallerylistrow: Boolean,
  uploaderText: String,
  rowStatusText: String,
  refreshAfterUpload: Boolean,
  columnUploader: Boolean,
  keyName: String,
  hasUploadBtn: false,
  displayCheck: true,
  showDownloadBtn: false,
  downloadBtnText: String,
  iconPath: String,
  mediaCustomRule: String,
  successMessage: {
    type: String,
    default: 'آپلود شد',
  },
  imageTargetElement: String,
  listenerTargetElement: String,
});
const fileNum = import.meta.env.VITE_Gallery_UPLOAD_MAX_FILE_NUM;
const vtoast = useToast();
const uploadUrl = ref('');
const file = ref(null);
const showSkeleton = ref(false);
const title = ref('');
const fileChoosed = ref(false);
const isDisplayed = ref(true);
const fileInput = ref(null);
const uploadPercent = ref(0);
const maxFileSize = ref(null);
const imageTargetElement = ref(
  document.querySelector(props.imageTargetElement) ?? null,
);
const listenerTargetElement = ref(
  document.querySelector(props.listenerTargetElement) ?? null,
);
console.log(listenerTargetElement.value);
const {
  uploadedFile,
  fetchUploadedFile,
  preViewLoading,
  previewUrl,
  validation,
  fileSizes,
  setPreviewUrl,
  checkFileSize,
} = useGeneralUploader(props.entityType, props.entityId, props.collectionName);
const {
  attachments,
  fetchAttachmentsList,
  deleteSingleAttachment,
  isLoading,
  isLoadingListRow,
  currentIdLoading,
  handleChangeMediaStatus,
  updateListTitle,
  handleSetIsMain,
} = useAttachmentManagement(
  props.entityType,
  props.entityId,
  props.collectionName,
);

const setFile = (newFile) => {
  file.value = newFile;
  fileChoosed.value = true;
  setPreviewUrl(file.value);
};
const handleDrop = (newFile) => {
  setFile(newFile);
  if (!props.hasUploadBtn) {
    handleUploadFile();
  }
};
const handleFileChange = (event) => {
  const selectedFile = event.target.files[0];
  const fileSize = selectedFile.size / 1024000;

  maxFileSize.value = fileSizes.value[props.collectionName] / 1024000;
  if (selectedFile && checkFileSize(maxFileSize.value, fileSize)) {
    setFile(selectedFile);
    if (!props.hasUploadBtn) {
      handleUploadFile();
    }
  }
};
const handleChooseFile = () => {
  if (!title.value && !props.simpleUploader) {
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
const handleUpdateAttachmentsList = async (response) => {
  uploadPercent.value = 0;
  previewUrl.value = thumbnailUrl;
  attachments.value = [...attachments.value, response];
  uploadedFile.value = response;
};
const handleUploadFile = async () => {
  if (file.value === null) {
    vtoast.error(messages.CHOOSE_FILE);
    return;
  }
  const formData = new FormData();
  formData.append('file', file.value);
  formData.append('status', isDisplayed.value ? 'active' : 'inactive');
  if (title.value) {
    formData.append('title', title.value);
  }
  if (props.collectionName) {
    formData.append('collection_name', props.collectionName);
  }
  if (props.keyName) {
    formData.append('key_name', props.keyName);
  }
  if (props.mediaCustomRule) {
    formData.append('media_custom_rule', props.mediaCustomRule);
  }
  if (props.uniqueId) {
    uploadUrl.value = uploadApi('core.media.api.admin.v3.media.fake_store');
    formData.append('unique_id', props.uniqueId);
    showSkeleton.value = false;
    uploadMedia(props.refreshAfterUpload, formData, uploadUrl.value);
    return;
  }
  uploadUrl.value = uploadApi('core.media.api.admin.v3.media.store', {
    entityType: props.entityType,
    entityId: props.entityId,
  });

  formData.append('clear_media', props.clearMedia ? props.clearMedia : '1');
  uploadMedia(props.refreshAfterUpload, formData, uploadUrl.value);
};

const uploadMedia = async (refreshAfterUpload, formData, uploadUrl) => {
  try {
    listenerTargetElement.value &&
      emitStartUploadingFile(listenerTargetElement.value);
    isLoading.value = true;
    preViewLoading.value = true;
    handleTargetElmLoading(imageTargetElement.value);
    const res = await post(
      uploadUrl,
      formData,
      {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
        onUploadProgress,
      },
      { showMessage: true, successMessage: props.successMessage },
    );
    if (res.status === true || res.success === true || res.status === 200) {
      if (refreshAfterUpload) {
        window.location.reload();
        return;
      }
      isLoading.value = false;
      preViewLoading.value = false;
      listenerTargetElement.value &&
        emitUploadedFile(listenerTargetElement.value, formData, res.result);
      imageTargetElement.value &&
        setTargetElementImg(imageTargetElement.value, res.result);
      handleUpdateAttachmentsList(res.result);
      fileChoosed.value = false;
    } else {
      isLoading.value = false;
      preViewLoading.value = false;
      uploadPercent.value = 0;
      file.value = null;
      fileInput.value.value = '';
      fileChoosed.value = false;
    }
  } catch (error) {
    throw new Error(error);
  } finally {
    listenerTargetElement.value &&
      emitEndUploadingFile(listenerTargetElement.value);
    handleRemoveTargetElmLoading(imageTargetElement.value);
  }
};

const handlePreViewLoading = (status) => {
  preViewLoading.value = status;
};

onMounted(() => {
  if (!props.uniqueId) {
    if (props.hasPreview || props.showDownloadBtn) {
      fetchUploadedFile();
    } else if (props.hasGallerylistrow) {
      fetchAttachmentsList();
    }
  } else {
    showSkeleton.value = true;
  }
});
</script>
<template>
  <div v-if="userInterface == 'default'" class="upload-component">
    <!-- ///preview -->
    <div v-if="hasPreview" class="uploaded-file-frame">
      <VLoading v-if="preViewLoading && !showSkeleton" />
      <UploadedFile
        v-else
        :uploadedFile="uploadedFile"
        @handlePreViewLoading="handlePreViewLoading"
        :thumbClass="thumbClass"
      />
    </div>
    <!-- ////uploader input -->
    <div
      v-if="!columnUploader"
      class="input-group mt-2"
      :class="[simpleUploader ? 'justify-content-between' : '']"
    >
      <input
        v-if="!simpleUploader"
        v-model="title"
        type="text"
        name="title"
        :placeholder="'عنوان'"
      />
      <label
        v-if="!simpleUploader && displayCheck"
        class="bg-white cursor-pointer"
      >
        نمایش در گالری
        <input
          type="checkbox"
          class="switch me-2"
          name="is_gallery_item"
          v-model="isDisplayed"
          value="true"
        />
      </label>
      <div
        @click="handleChooseFile"
        class="btn position-relative choose-file"
        :class="[simpleUploader ? 'full-input' : '']"
      >
        <UploaderIcon :fileChoosed="fileChoosed" :iconPath="iconPath" />
        <span>{{ uploaderText ? uploaderText : 'انتخاب فایل' }}</span>
        <!-- ///attribute upload = false is because we do not want this input be selected by ajax-form logic in jss -->
        <input
          ref="fileInput"
          :accept="validation.join(',')"
          upload="false"
          @change="handleFileChange"
          type="file"
          class="d-none"
        />
        <ProgressBar :uploadPercent="uploadPercent"></ProgressBar>
      </div>
      <UploadButton
        :hasUploadBtn="hasUploadBtn"
        :simpleUploader="simpleUploader"
        @uploadFile="handleUploadFile"
      />
    </div>

    <div
      v-else
      class="input-group column-uploader mt-2"
      :class="[simpleUploader ? 'justify-content-between' : '']"
    >
      <input
        v-if="!simpleUploader"
        class="title-input"
        v-model="title"
        type="text"
        name="title"
        placeholder="عنوان"
      />
      <div
        @click="handleChooseFile"
        class="btn max-w-100 position-relative choose-file"
        :class="[simpleUploader ? 'full-input' : '']"
      >
        <i v-if="fileChoosed" class="icon si-check-circle text-success"></i>
        <i v-else class="icon si-folder-upload-r"></i>
        <UploaderIcon :fileChoosed="fileChoosed" :iconPath="iconPath" />
        <span>{{ uploaderText ? uploaderText : 'انتخاب فایل' }}</span>
        <!-- ///attribute upload = false is because we do not want this input be selected by ajax-form logic in jss -->
        <input
          ref="fileInput"
          :accept="validation.join(',')"
          upload="false"
          @change="handleFileChange"
          type="file"
          class="d-none"
        />
        <ProgressBar :uploadPercent="uploadPercent"></ProgressBar>
      </div>
      <UploadButton
        :hasUploadBtn="hasUploadBtn"
        :simpleUploader="simpleUploader"
        @uploadFile="handleUploadFile"
      />
    </div>
    <!-- ///download btn  -->
    <DownloadBtn
      v-if="showDownloadBtn"
      :uploadedFile="uploadedFile"
      :downloadBtnText="downloadBtnText"
    />
    <!-- Drop Zone -->
    <DropZone
      v-if="hasDropZone"
      :file="file"
      :previewUrl="previewUrl"
      :uploadPercent="uploadPercent"
      :validation="validation"
      @fileDropped="handleDrop"
    />
    <!-- ////list row section -->
    <ListRow
      v-if="hasGallerylistrow"
      :entityId
      :entityType
      :uniqueId
      :collectionName
      :isLoading="isLoadingListRow"
      :attachments="attachments"
      :currentIdLoading="currentIdLoading"
      :userInterface
      :rowStatusText
      @deleteSingleAttachment="deleteSingleAttachment"
      @updateSingleAttachment="handleChangeMediaStatus"
      @updateListTitle="updateListTitle"
    />
  </div>
  <GalleryUploader
    v-if="userInterface === 'gallery'"
    :fileNum
    @handleFileChange="handleFileChange"
    :uploadPercent="uploadPercent"
    :fileChoosed="fileChoosed"
    :validation="validation"
    :uploaderText="uploaderText"
    :entityId
    :entityType
    :uniqueId
    :collectionName
    :isLoading="isLoadingListRow"
    :attachments="attachments"
    :currentIdLoading="currentIdLoading"
    :userInterface
    @deleteSingleAttachment="deleteSingleAttachment"
    @handleSetIsMain="handleSetIsMain"
  >
  </GalleryUploader>
</template>

<style scoped lang="scss">
.upload-component {
  .uploaded-file-frame {
    min-height: 140px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--primary-5);
  }
}

.input-group {
  &.column-uploader {
    .title-input {
      width: 100% !important;
      border-bottom: 1px solid var(--input-border) !important;
    }

    label {
      max-width: 100% !important;
      flex-grow: 1;
    }
  }
}

.full-input {
  flex-grow: 1;
  max-width: 100%;
}

.fit-button {
  flex-grow: 0;
  width: fit-content;
}

.uploader-footer {
  display: flex;
  margin-top: 2px;
}
</style>
