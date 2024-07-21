<script setup>
import { defineComponent, onMounted, ref } from 'vue';
import thumbnailUrl from '@assets/img/thumbnail.png'
import { useToast } from "vue-toastification";
import Loading from "vue-loading-overlay";
import useAttachmentManagement from './useAttachmentManagement';
import useGeneralUploader from './useGeneralUploader';
import ListRow from './ListRow.vue';
import DropZone from './DropZone.vue';
import {
    post,
} from "@assets/js/app/utilities/httpClient/httpClient";
import UploadedFile from './UploadedFile.vue';
import { uploadApi } from '@assets/js/app/utilities/apiPath';
import DownloadBtn from './DownloadBtn.vue';
import { messages } from '../../../../assets/js/app/utilities/static-messages';
import UploadButton from './UploadButton.vue';
defineComponent({
    componenets: {
        Loading, UploadButton, DownloadBtn, UploadedFile, ListRow
    }
})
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
    hasGallerylistrow: false,
    uploaderText: String,
    rowStatusText: String,
    refreshAfterUpload: Boolean,
    columnUploader: Boolean,
    keyName: String,
    hasUploadBtn: false,
    displayCheck: true,
    showDownloadBtn: false,
    maxFileSize:Number
})
const vtoast = useToast();
const uploadUrl = ref('');
const file = ref(null);
const showSkeleton = ref(false);
const title = ref('');
const fileChoosed = ref(false);
const isDisplayed = ref(true);
const fileInput = ref(null);
const uploadPercent = ref(0);
const emit = defineEmits(["updateAttachments"]);
const { uploadedFile,fetchUploadedFile,preViewLoading, previewUrl, getUploaderConfig, validation, setPreviewUrl } = useGeneralUploader(props.entityType,props.entityId,props.collectionName);
const { attachments, fetchAttachmentsList, deleteSingleAttachment, isLoading, isLoadingListRow, currentIdLoading, handleChangeMediaStatus, updateListTitle } = useAttachmentManagement(props.entityType, props.entityId, props.collectionName);

const setFile = (newFile) => {
    file.value = newFile;
    fileChoosed.value = true;
    setPreviewUrl(file.value)
};
const handleDrop = (newFile) => {
    setFile(newFile);
    if (!props.hasUploadBtn) {
        handleUploadFile();
    }
};
const handleFileChange = (event) => {
  const selectedFile = event.target.files[0];
  if (selectedFile) {
    // Check if file size exceeds the limit
    if (props.maxFileSize && selectedFile.size > props.maxFileSize * 1024 * 1024) {
        console.log(selectedFile.size );
      vtoast.error(`فایل باید حداکثر ${props.maxFileSize }MB باشد`);
      return;
    }
    setFile(selectedFile);
    if (!props.hasUploadBtn) {
      handleUploadFile();
    }
  }
};
const handleChooseFile = (e) => {
    if (!title.value && !props.simpleUploader) {
        vtoast.warning(messages.FILL_TITLE_FIRST);
        return
    } else {
        fileInput.value.click();
    }
}
const onUploadProgress = (progressEvent) => {
    const { loaded, total } = progressEvent;
    let percent = Math.floor((loaded * 100) / total);
    if (percent <= 100) {
        uploadPercent.value = percent;
    }
};
const handleUpdateAttachmentsList = async (response) => {
    uploadPercent.value = 0;
    previewUrl.value = thumbnailUrl;
    vtoast.success("آپلود شد");
    attachments.value = [...attachments.value,response];
    uploadedFile.value = response;
    // emit("updateAttachments", uploadedFile.value);
}
const handleUploadFile = async (e) => {
    if (file.value === null) {
        vtoast.error(messages.CHOOSE_FILE)
        return
    }
    const formData = new FormData();
    formData.append("file", file.value);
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
    if (props.uniqueId) {
        uploadUrl.value = uploadApi('core.media.api.admin.v3.media.fake_store');
        formData.append("unique_id", props.uniqueId);
        showSkeleton.value = false
        uploadMedia(props.refreshAfterUpload, formData, uploadUrl.value)
        return;
    } else {
        uploadUrl.value = uploadApi('core.media.api.admin.v3.media.store', { entityType: props.entityType, entityId: props.entityId });
    }
    formData.append('clear_media', props.clearMedia ? props.clearMedia : '1');
    uploadMedia(props.refreshAfterUpload, formData, uploadUrl.value)
};
const uploadMedia = async (refreshAfterUpload, formData, uploadUrl) => {
    try {
        isLoading.value = true;
        preViewLoading.value=true;
        const res = await post(uploadUrl, formData, {
            headers: {
                "Content-Type": "multipart/form-data",
            },
            onUploadProgress,
        });

        if (res.status) {
            if (refreshAfterUpload) {
                window.location.reload();
                return;
            }
            isLoading.value = false;
            preViewLoading.value=false;
            handleUpdateAttachmentsList(res.result);
            fileChoosed.value = false;
        } else {
            isLoading.value = false;
            preViewLoading.value=false;
            uploadPercent.value = 0;
            vtoast.error(res.message.text ? res.message.text : messages.SOMETHING_WENT_WRONG);
            fileChoosed.value = false;
        }
    } catch (error) {
        console.log(error);
    }
};
const handlePreViewLoading=(status)=>{
preViewLoading.value=status;
}
onMounted(() => {
    getUploaderConfig();
    if (!props.uniqueId) {
        if (props.hasPreview) {
            fetchUploadedFile()
        }else if(props.hasGallerylistrow){
           fetchAttachmentsList();
        }
    } else {
        showSkeleton.value = true
    }
});

</script>
<template>
    <div class="upload-component">
        <!-- ///preview -->
        <div v-if="hasPreview" class="uploaded-file-frame">
            <Loading v-if="preViewLoading && !showSkeleton" :active="true" :can-cancel="false"
                class="d-flex justify-content-center p-2" :is-full-page="false" :backgroundColor="'var(--primary-50)'"
                :color="'#1a77f3'" />
            <UploadedFile v-else
            :uploadedFile="uploadedFile"
            @handlePreViewLoading="handlePreViewLoading"
            :thumbClass="thumbClass" />
        </div>
        <!-- ////uploader input -->
        <div v-if="!columnUploader" class="input-group mt-2" :class="[simpleUploader ? 'justify-content-between' : '']">
            <input v-if="!simpleUploader" v-model="title" type="text" name="title" :placeholder="'عنوان'">
            <label v-if="!simpleUploader && displayCheck" class="bg-white cursor-pointer">
                نمایش در گالری
                <input type="checkbox" class="switch me-2" name="is_gallery_item" v-model="isDisplayed" value="true">
            </label>
            <div @click="handleChooseFile" class="btn  position-relative choose-file"
                :class="[simpleUploader ? 'full-input' : '']">
                <i v-if="fileChoosed" class="icon si-check-circle text-success"></i>
                <i v-else class="icon si-folder-upload-r"></i>
                {{ uploaderText ? uploaderText : 'انتخاب فایل' }}
                <!-- ///attribute upload = false is because we do not want this input be selected by ajax-form logic in jss -->
                <input ref="fileInput" :accept="validation.join(',')" upload="false" @change="handleFileChange"
                    type="file"   class="d-none">
                <div v-if="uploadPercent > 0" class="upload-progress media">
                    <div id="progress_bar_percent" class="progress-percent"> % {{ uploadPercent }}
                    </div>
                    <div id="progress_bar" class="progress">
                        <div class="progress-bar" style="--bg: var(--primary)" :style="{ width: uploadPercent + '%' }"
                            v-if="uploadPercent > 0"></div>
                    </div>
                </div>
            </div>
            <UploadButton :hasUploadBtn="hasUploadBtn" :simpleUploader="simpleUploader"
                @uploadFile="handleUploadFile" />
        </div>

        <div v-else class="input-group column-uploader mt-2" :class="[simpleUploader ? 'justify-content-between' : '']">
            <input v-if="!simpleUploader" class="title-input" v-model="title" type="text" name="title"
                placeholder="عنوان">
            <div @click="handleChooseFile" class="btn max-w-100  position-relative choose-file"
                :class="[simpleUploader ? 'full-input' : '']">
                <i v-if="fileChoosed" class="icon si-check-circle text-success"></i>
                <i v-else class="icon si-folder-upload-r"></i>
                {{ uploaderText ? uploaderText : 'انتخاب فایل' }}
                <!-- ///attribute upload = false is because we do not want this input be selected by ajax-form logic in jss -->
                <input ref="fileInput" :accept="validation.join(',')" upload="false" @change="handleFileChange"
                    type="file" class="d-none">
                <div v-if="uploadPercent > 0" class="upload-progress media">
                    <div id="progress_bar_percent" class="progress-percent"> % {{ uploadPercent }}
                    </div>
                    <div id="progress_bar" class="progress">
                        <div class="progress-bar" style="--bg: var(--primary)" :style="{ width: uploadPercent + '%' }"
                            v-if="uploadPercent > 0"></div>
                    </div>
                </div>
            </div>
            <UploadButton :hasUploadBtn="hasUploadBtn" :simpleUploader="simpleUploader"
                @uploadFile="handleUploadFile" />
        </div>
        <!-- ///download btn  -->
        <DownloadBtn v-if="showDownloadBtn" :uploadedFile="uploadedFile" />
        <!-- Drop Zone -->
        <DropZone v-if="hasDropZone" :file="file" :previewUrl="previewUrl" :uploadPercent="uploadPercent"
            :validation="validation" @fileDropped="handleDrop" />
        <!-- ////list row section -->
        <ListRow v-if="hasGallerylistrow"
         :entityId
         :entityType
         :uniqueId
         :collectionName
         :isLoading="isLoadingListRow"
         :attachments="attachments"
         :currentIdLoading="currentIdLoading"
         :hasGallerylistrow
         :rowStatusText
         @deleteSingleAttachment="deleteSingleAttachment"
         @updateSingleAttachment="handleChangeMediaStatus"
         @updateListTitle="updateListTitle" />
    </div>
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
