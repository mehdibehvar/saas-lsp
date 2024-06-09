<script setup>
import { defineComponent, onMounted, ref, watch } from 'vue';
import { useToast } from "vue-toastification";
import Loading from "vue-loading-overlay";
import useAttachmentManagement from './useAttachmentManagement';
import FooterInfo from './FooterInfo.vue';
import {
    post,
} from "../../../assets/js/app/utilities/httpClient/httpClient";
import { types } from './static-data/data';
import { uploadApi } from '../../../assets/js/app/utilities/apiPath';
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
    uploaderText: String,
    hasUploadBtn: true,
    uploadTypes: Object,
    field: Object,

})



const vtoast = useToast();
const uploadUrl = ref('');
const file = ref(null);
const fileInput = ref(null);
const uploadPercent = ref(0);
const attachment = ref({
    title: '',
    type: 'main_video',
    collectionName:'video'
})
const emit = defineEmits(["updateAttachments"]);
const { attachments, fetchAttachmentsList, deleteSingleAttachment, isLoading } = useAttachmentManagement(props.entityType, props.entityId, attachment.collectionName);

const setFile = (newFile) => {
    file.value = newFile;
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
    vtoast.success("آپلود شد");
    attachments.value = attachList;
}
const handleUploadFile = async (e) => {
    if (file.value === null) {
        toast('فایل را انتخاب کنید.', 'danger')
        return
    }
    const formData = new FormData();
    formData.append("file", file.value);
    formData.append('title', attachment.value.title);
    formData.append('collection_name', types[attachment.value.type].collectionName);
    uploadUrl.value = uploadApi('core.media.api.admin.v3.media.store',{ entityType:props.entityType, entityId:props.entityId });

    formData.append('clear_media', props.clearMedia ? props.clearMedia : '1');
    uploadMedia(formData, uploadUrl.value)
};
const uploadMedia = async ( formData, uploadUrl) => {
    try {
        isLoading.value = true;
        const res = await post(uploadUrl, formData, {
            headers: {
                "Content-Type": "multipart/form-data",
            },
            onUploadProgress,
        });

        if (res.status) {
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
const changeAttachmentType = (type) => {
    attachment.value.title = types[type].placeholder + props.field.title;
    attachment.value.collectionName = types[type].collectionName;
};
onMounted(() => {
    fetchAttachmentsList();
    changeAttachmentType('main_video');
});

</script>
<template>
    <div class="col-12">
        <template v-for="(upload_type, key) in uploadTypes">
            <label class="ms-3" onclick="$('#ati').val('')">
                <input
                 @input="changeAttachmentType(upload_type)" 
                 type="radio"
                  name="file_type" 
                 :value="upload_type"
                 v-model="attachment.type">
                {{ key }}
            </label>
        </template>

    </div>
    <div class="upload-component">
        <div class="input-group mt-2">
            <button v-if="hasUploadBtn" @click="handleUploadFile" type="button" class="text-primary">آپلود</button>
            <input
             v-model="attachment.title"
             type="text" name="title"
            :placeholder="attachment.title ? ' عنوان پیوست: ' + attachment.title : 'عنوان'">

            <label class="choose-file-btn btn  position-relative">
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
    </div>
    <Loading v-if="isLoading" :active="true" :can-cancel="false" class="d-flex justify-content-center p-2"
    :is-full-page="false" :backgroundColor="'var(--primary-50)'" :color="'#1a77f3'" />
    <FooterInfo @deleteSingleAttachment="deleteSingleAttachment" :collectionName="attachment.collectionName" :attachments="attachments"></FooterInfo>
</template>

<style scoped lang="scss">

.choose-file-btn{
    max-width: 30%!important;
    width: 30%;
}
</style>
