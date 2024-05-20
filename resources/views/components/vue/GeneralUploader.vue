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
defineComponent({
    componenets: {
        Loading,
    }
})
const props = defineProps({
    entityId: String,
    entityType: String,
    clearMedia: String,
    simpleUploader: Boolean,
    hasDropZone: Boolean,
    attachmentName: String,
    thumbClass: String,
    defaultTitle: String,
    collectionName: String,
    uniqueId: String,
    hasPreview: false,
    hasGallerylistrow: false,
    uploaderText: String,
    rowStatusText: String,
    refreshAfterUpload: Boolean,
    columnUploader: Boolean,
    keyName:String

})
const vtoast = useToast();
const uploadUrl = ref('');
const file = ref(null);
const title = ref('');
const isDisplayed = ref(true);
const fileInput = ref(null);
const uploadPercent = ref(0);
const emit = defineEmits(["updateAttachments"]);
const { uploadedList, previewUrl, checkIsInCurrent, setPreviewUrl, deleteItem, changeStatus } = useGeneralUploader(file);
const { attachments, fetchAttachmentsList, deleteSingleAttachment, isLoading, currentIdLoading, handleChangeMediaStatus, updateListTitle } = useAttachmentManagement(props.entityType, props.entityId, props.collectionName);


const setFile = (newFile) => {
    file.value = newFile;
    setPreviewUrl(file.value)
};
const handleDrop = (event) => {
    event.preventDefault();
    const droppedFile = event.dataTransfer.files[0];
    setFile(droppedFile);
};
const handleFileChange = (event) => {
    setFile(event.target.files[0]);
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
            handleUpdateAttachmentsList(res.result);
        } else {
            uploadPercent.value = 0;
            vtoast.error(res.message.text);
        }
    } catch (error) {
        uploadPercent.value = 0;
        const message = error.message;
        vtoast.error(message ? message : "خطایی رخ داده است");
    }
};
onMounted(() => {
    if (props.hasGallerylistrow) {
        fetchAttachmentsList();
    }
})
</script>
<template>
    <div class="upload-component">
        <div v-if="!columnUploader" class="input-group mt-2" :class="[simpleUploader ? 'justify-content-between' : '']">
            <button @click="handleUploadFile" type="button" class="text-primary"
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
            <button @click="handleUploadFile" type="button" class="text-primary"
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
        <!-- Uploaded List -->
        <div v-if="uploadedList && hasPreview" class="uploaded-list">
            <div v-if="uploadedList" v-for="item in uploadedList" :key="item.uri" class="uploaded-item"
                :class="thumbClass">
                <!-- <img :src="item.url" :alt="item.name" class="uploaded-image"> -->
                <AttachmentListThumb :attachment="item" className="uploaded-image" />
                <div v-if="checkIsInCurrent(item.id)" class="buttons">
                    <Loading :active="true" :width="25" :height="25" :can-cancel="false" :is-full-page="false"
                        :backgroundColor="'var(--primary-50)'" :color="'#1a77f3'" />
                </div>
                <div v-else class="buttons">
                    <button type="button" @click="deleteItem(item)" class="btn p-1">
                        <i class="icon si-trash delete-icon"></i>
                    </button>
                    <button type="button" @click="changeStatus(item)" class="btn p-1">
                        <i class="icon" :class="[item.status === 'active' ? 'si-eye active-icon' :
                            'si-eye-slash']"></i>
                    </button>

                </div>
            </div>
        </div>
        <!-- ////list row section -->
        <ListRow :isLoading="isLoading" :currentIdLoading="currentIdLoading" :attachments="attachments"
            :hasGallerylistrow :rowStatusText @deleteSingleAttachment="deleteSingleAttachment"
            @updateSingleAttachment="handleChangeMediaStatus" @updateListTitle="updateListTitle" />
    </div>
</template>

<style scoped lang="scss">
.input-group {
    &.column-uploader {
        .title-input {
            width: 100% !important;
            border-bottom:1px solid  var(--input-border)!important;
        }
        label{
            max-width: 100%!important;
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

.uploaded-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
    margin-bottom: 10px;

    .uploaded-item {
        position: relative;
        max-width: 120px;
        margin-bottom: 20px;

        &.full-width {
            max-width: 100%;
            width: 100%;
        }

        .uploaded-image {
            max-width: 120px;
            height: auto;
            border-radius: 5px 5px 0 0;
        }

        .buttons {
            background: var(--primary-30);
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            border-radius: 0 0 5px 5px;
            height: 32px;

            .icon {
                cursor: pointer;

                &.delete-icon {
                    color: var(--danger-90);
                }

                &.active-icon {
                    color: var(--success-90);
                }

                &:hover {
                    color: var(--primary);
                }
            }
        }
    }
}
</style>
