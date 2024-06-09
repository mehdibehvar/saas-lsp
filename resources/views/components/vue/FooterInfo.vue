<script setup>
import { defineComponent, ref } from 'vue';
import Loading from "vue-loading-overlay";
import AttachmentListThumb from './AttachmentListThumb.vue';

defineComponent({
    componenets: {
        Loading,
    }
})
const props = defineProps({
    attachments: Array,
})
const types = ref({
  'video/mp4': {
    'icon': 'si-play-circle',
    'placeholder': 'ویدیو اصلی برای ',
    'accept': 'video/mp4,video/x-m4v,video/*',
  },
  'audio/mpeg': {
    'icon': 'si-mic-r',
    'placeholder': 'فایل صوتی برای ',
    'accept': 'audio/*',
  },
  'application/pdf': {
    'icon': 'si-file-text',
    'placeholder': 'مدرک PDF برای ',
    'accept': 'application/pdf',
  },
  'image/png': {
    'icon': 'si-image-2-r',
    'placeholder': 'تصویر PNG برای ',
    'accept': 'image/png',
  },
  'image/jpeg': {
    'icon': 'si-image-2-r',
    'placeholder': 'تصویر JPEG برای ',
    'accept': 'image/jpeg',
  },
  'application/zip': {
    'icon': 'si-archive',
    'placeholder': 'فایل ZIP برای ',
    'accept': 'application/zip,application/x-zip-compressed,multipart/x-zip',
  },
  'text/plain': {
    'icon': 'si-file-text',
    'placeholder': 'فایل متنی برای ',
    'accept': 'text/plain',
  },
  'application/msword': {
    'icon': 'si-file-text',
    'placeholder': 'فایل Word برای ',
    'accept': 'application/msword',
  },
  'application/vnd.ms-excel': {
    'icon': 'si-file-text',
    'placeholder': 'فایل Excel برای ',
    'accept': 'application/vnd.ms-excel',
  },
  'application/vnd.openxmlformats-officedocument.wordprocessingml.document': {
    'icon': 'si-file-text',
    'placeholder': 'فایل Word (docx) برای ',
    'accept': 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
  },
  'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet': {
    'icon': 'si-file-text',
    'placeholder': 'فایل Excel (xlsx) برای ',
    'accept': 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
  },
  'application/vnd.openxmlformats-officedocument.presentationml.presentation': {
    'icon': 'si-file-text',
    'placeholder': 'فایل PowerPoint (pptx) برای ',
    'accept': 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
  },
  'audio/wav': {
    'icon': 'si-mic-r',
    'placeholder': 'فایل صوتی WAV برای ',
    'accept': 'audio/wav',
  },
  'video/avi': {
    'icon': 'si-play-circle',
    'placeholder': 'ویدیو AVI برای ',
    'accept': 'video/avi',
  },
  'image/gif': {
    'icon': 'si-image-2-r',
    'placeholder': 'تصویر GIF برای ',
    'accept': 'image/gif',
  },
  'application/x-rar-compressed': {
    'icon': 'si-archive',
    'placeholder': 'فایل RAR برای ',
    'accept': 'application/x-rar-compressed',
  },
});

const emit = defineEmits(["deleteSingleAttachment"]);
const handleDeleteItem = (id) => {
    emit("deleteSingleAttachment", id);
};



</script>
<template>
    <div class="footer flex-column align-items-start px-0 pt-2 pt-sm-4">
        <span class="header px-4">فایل های الصاق شده:</span>
        <table class="flex-align-item-center sm">
            <tbody>
                <template v-for="(attach, index) in attachments">
                    <tr class="text-secondary-70">
                        <td class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <!-- <i :class="types[attach.mime_type].icon"></i> -->
                                <span style="margin-right:10px;font-weight:bold;">{{ attach.title }}</span>
                                <span v-if="attach.meta_data.duration !== null" class="me-3">زمان : {{
                                   attach.meta_data.duration
                                }}
                                </span>
                                <span v-if="attach.size !== null" class="me-4 rtl">حجم :
                                    <span class="ltr d-inline-flex">{{ attach.size }}</span>
                                </span>
                            </div>
                            <div>
                                <a :href="attach.url" target="_blank"><i class="btn-circle sm si-eye"></i></a>
                                <i @click="handleDeleteItem(attach.id)" class="btn-circle sm si-trash-2"></i>
                            </div>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
</template>
<style scoped>
.header{
    font-size: 17px;
    font-weight: 700;
}
</style>