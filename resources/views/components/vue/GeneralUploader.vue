<script setup>
import { defineComponent, onMounted, ref } from 'vue';
import thumbnailUrl from '../../../assets/img/thumbnail.png'
import { useToast } from "vue-toastification";
import Loading from "vue-loading-overlay";
import AttachmentListThumb from './AttachmentListThumb.vue';
import useAttachmentManagement from './useAttachmentManagement';
import useGeneralUploader from './useGeneralUploader';
import ListRow from './ListRow.vue';
import {
    post,
} from "../../../assets/js/app/utilities/httpClient/httpClient";
import UploadedFile from './UploadedFile.vue';
defineComponent({
    componenets: {
        Loading,
    }
})
const props = defineProps({
    entityId: String,
    entityType: String,
    uniqueId: String,
    clearMedia: String,
    simpleUploader: Boolean,
    hasDropZone: Boolean,
    attachmentName: String,
    thumbClass: String,
    defaultTitle: String,
    collectionName: String,
    hasPreview: false,
    hasGallerylistrow: false,
    uploaderText: String,
    rowStatusText: String,
    refreshAfterUpload: Boolean,
    columnUploader: Boolean,
    keyName: String,
    hasUploadBtn: false

})
const vtoast = useToast();
const uploadUrl = ref('');
const file = ref(null);
const showSkeleton = ref(false);
const title = ref('');
const isDisplayed = ref(true);
const fileInput = ref(null);
const uploadPercent = ref(0);
const emit = defineEmits(["updateAttachments"]);
const { uploadedList, previewUrl, checkIsInCurrent, setPreviewUrl, deleteItem, changeStatus } = useGeneralUploader(file);
const { attachments, fetchAttachmentsList, deleteSingleAttachment, isLoading, isLoadingListRow, currentIdLoading, handleChangeMediaStatus, updateListTitle } = useAttachmentManagement(props.entityType, props.entityId, props.collectionName);

const setFile = (newFile) => {
    file.value = newFile;
    setPreviewUrl(file.value)
};
const handleDrop = (event) => {
    event.preventDefault();
    const droppedFile = event.dataTransfer.files[0];
    setFile(droppedFile);
    if (!props.hasUploadBtn) {
        handleUploadFile();
    }
};
const handleFileChange = (event) => {
    setFile(event.target.files[0]);
    if (!props.hasUploadBtn) {
        handleUploadFile();
    }
};
const onUploadProgress = (progressEvent) => {
    const { loaded, total } = progressEvent;
    let percent = Math.floor((loaded * 100) / total);
    if (percent <= 100) {
        uploadPercent.value = percent;
    }
};
const handleUpdateAttachmentsList = async (attachList) => {
    uploadPercent.value = 0;
    previewUrl.value = thumbnailUrl;
    vtoast.success("آپلود شد");
    uploadedList.value = attachList;
    attachments.value = attachList;
    emit("updateAttachments", uploadedList.value);
}
const handleUploadFile = async (e) => {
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
        uploadUrl.value = '/admin/v3/core/media/store-fake';
        formData.append("unique_id", props.uniqueId);
        uploadMedia(props.refreshAfterUpload, formData, uploadUrl.value)
        return;
    } else {
        uploadUrl.value = `/admin/v3/core/media/store/${props.entityType}/${props.entityId}`;
    }
    formData.append('clear_media', props.clearMedia ? props.clearMedia : '1');
    uploadMedia(props.refreshAfterUpload, formData, uploadUrl.value)
};
const uploadMedia = async (refreshAfterUpload, formData, uploadUrl) => {
    try {
        isLoading.value = true;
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
            handleUpdateAttachmentsList(res.result);
        } else {
            isLoading.value = false;
            uploadPercent.value = 0;
            vtoast.error(res.message.text);
        }
    } catch (error) {
        isLoading.value = false;
        uploadPercent.value = 0;
        const message = error.message;
        vtoast.error(message ? message : "خطایی رخ داده است");
    }
};
onMounted(() => {
    if (!props.uniqueId) {
        fetchAttachmentsList();
    } else {
        showSkeleton.value = true
    }
})
</script>
<template>
    <div class="upload-component">
        <div v-if="hasPreview" class="uploaded-file-frame">
            <Loading v-if="isLoading && !showSkeleton" :active="true" :can-cancel="false"
                class="d-flex justify-content-center p-2" :is-full-page="false" :backgroundColor="'var(--primary-50)'"
                :color="'#1a77f3'" />
            <UploadedFile v-else :isLoading="isLoading" :attachments="attachments" :thumbClass="thumbClass" />
        </div>
        <div v-if="!columnUploader" class="input-group mt-2" :class="[simpleUploader ? 'justify-content-between' : '']">
            <!-- <div v-if="!hasUploadBtn" class="buttons">
                <button type="button" @click="deleteItem(attachments[0].id)" class="p-1">
                    <i class="icon si-trash delete-icon text-danger"></i>
                </button>
            </div> -->
            <button v-if="hasUploadBtn" @click="handleUploadFile" type="button" class="text-primary"
                :class="[simpleUploader ? 'fit-button' : '']">آپلود</button>
            <input v-if="!simpleUploader" v-model="title" type="text" name="title" placeholder="عنوان">
            <label v-if="!simpleUploader" class="bg-white cursor-pointer">
                نمایش در گالری
                <input type="checkbox" class="switch me-2" name="is_gallery_item" v-model="isDisplayed" value="true">
            </label>
            <label class="btn  position-relative" :class="[simpleUploader ? 'full-input' : '']">
                <i class="icon si-cloud-upload-r"></i>
                {{ uploaderText ? uploaderText : 'انتخاب فایل' }}
                <!-- ///attribute upload = false is because we do not want this input be selected by ajax-form logic in jss -->
                <input ref="fileInput" upload="false" @change="handleFileChange" type="file" class="d-none">
                <div v-if="uploadPercent > 0" class="upload-progress media">
                    <div id="progress_bar_percent" class="progress-percent"> % {{ uploadPercent }}
                    </div>
                    <div id="progress_bar" class="progress">
                        <div class="progress-bar" style="--bg: var(--primary)" :style="{ width: uploadPercent + '%' }"
                            v-if="uploadPercent > 0"></div>
                    </div>
                </div>
            </label>
        </div>
        <div v-else class="input-group column-uploader mt-2" :class="[simpleUploader ? 'justify-content-between' : '']">
            <input v-if="!simpleUploader" class="title-input" v-model="title" type="text" name="title"
                placeholder="عنوان">
            <button v-if="hasUploadBtn" @click="handleUploadFile" type="button" class="text-primary"
                :class="[simpleUploader ? 'fit-button' : '']">آپلود</button>
            <label class="btn  position-relative" :class="[simpleUploader ? 'full-input' : '']">
                <i class="icon si-cloud-upload-r"></i>
                {{ uploaderText ? uploaderText : 'انتخاب فایل' }}
                <!-- ///attribute upload = false is because we do not want this input be selected by ajax-form logic in jss -->
                <input ref="fileInput" upload="false" @change="handleFileChange" type="file" class="d-none">
                <div v-if="uploadPercent > 0" class="upload-progress media">
                    <div id="progress_bar_percent" class="progress-percent"> % {{ uploadPercent }}
                    </div>
                    <div id="progress_bar" class="progress">
                        <div class="progress-bar" style="--bg: var(--primary)" :style="{ width: uploadPercent + '%' }"
                            v-if="uploadPercent > 0"></div>
                    </div>
                </div>
            </label>
        </div>

        <div v-if="hasDropZone" class="uploader-footer">
            <div class="pre-view">
                <img :src="file ? previewUrl : thumbnailUrl" alt="File Preview" class="pre-thumb" />
                <div class="info">
                    <div class="progress-percent">{{ uploadPercent }}%</div>
                </div>
            </div>
            <div class="drop-zone" @dragover.prevent @drop="handleDrop">
                <p>فایل خود را اینجا قرار دهید یا دکمه انتخاب فایل را بزنید.</p>
                <input type="file" ref="fileInput" id="vInputFile" style="display: none" @change="handleFileInput" />
            </div>
        </div>
        <!-- ////list row section -->
        <ListRow :isLoading="isLoadingListRow" :currentIdLoading="currentIdLoading" :attachments="attachments"
            :hasGallerylistrow :rowStatusText @deleteSingleAttachment="deleteSingleAttachment"
            @updateSingleAttachment="handleChangeMediaStatus" @updateListTitle="updateListTitle" />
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

    .pre-view {
        position: relative;
        min-width: 200px;
        min-height: 150px;

        .info {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            gap: 5px;
            align-items: center;
            justify-content: center;

            .title {
                font-size: 12px;
            }

            .progress-percent {
                text-align: center;
                font-weight: 600;
                color: var(--primary);
            }
        }

        .pre-thumb {
            width: 200px;
            height: 150px;
        }
    }
}

.drop-zone {
    border: 2px dashed #ccc;
    display: flex;
    align-items: center;
    width: 100%;
    justify-content: center;

    p {
        margin: 0;
    }

    img {
        max-width: 200px;
        max-height: 200px;
    }
}
</style>
