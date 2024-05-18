<script setup>
import { useToast } from 'vue-toastification';
import { put } from '../../../assets/js/app/utilities/httpClient/httpClient';
import AttachmentListThumb from './AttachmentListThumb.vue';

const props = defineProps({
    attachments: Array
})

const vtoast = useToast();
const emit = defineEmits(["deleteSingleAttachment", "updateSingleAttachment"]);
const handleDeleteMedia = (mediaId) => {
    emit("deleteSingleAttachment", mediaId);
};

const handleChangeMediaStatus = async (attachment) => {
    console.log(attachment.status);
    const data = {
        status: attachment.status === 'active' ? 'inactive' : 'active' // Toggle status
    };
    const mediaId = attachment.id
    try {
        const response = await put(`/admin/v3/core/media/update/${mediaId}`, data);
        if (response.status) {
            emit("updateSingleAttachment", response.result);
            vtoast.success(response.result.status === "active" ? "وضعیت فعال شد." : "وضعیت غیر فعال شد.");
        } else {
            vtoast.error(res.message.text);
        }

    } catch (error) {
        console.log(error);
    }
}

</script>
<template>
    <div class="mt-4 overflow-x-scroll">
        <div class="list-row head">
            <div class="content align-items-center">
                <div class="list-col flex-grow-1">
                    <span class="title">مدیا</span>
                </div>
                <div class="list-col align-items-center sm">
                    <span class="title">حجم</span>
                </div>
                <div class="list-col align-items-end">
                    <span class="title">نمایش در گالری</span>
                </div>
            </div>
        </div>
        <div v-if="attachments" class="list-row type-text hover-action">
            <div class="content" v-for="(attachment, index) in attachments">
                <AttachmentListThumb :attachment="attachment" />
                <div class="list-col flex-grow-1">
                    <span :title="attachment.title">{{ attachment.title }}</span>
                    <div class="options ha-show">
                        <a href="#" class="copy-text" :data-value="attachment.url">
                            <i class="si-copy-r"></i>
                            کپی
                        </a>
                        <!-- <a :href="attachment.id">ویرایش</a> -->
                        <span class="text-danger-dark open-dialog" @click="() => handleDeleteMedia(attachment.id)">حذف
                            کردن</span>
                        <a :href="attachment.url" target="_blank">نمایش</a>
                    </div>
                </div>
                <div class="list-col sm align-items-center">
                    <span class="subtitle ltr">
                        {{ attachment.size }} {{ attachment.metaData?.duration ? ` ,
                        ${attachment.metaData.duration}s` : '' }} </span>
                </div>
                <div class="list-col align-items-end">
                    <label class="title cursor-pointer">
                        <input :checked="attachment.status === 'active' ? true : false"
                            @change="(e) => handleChangeMediaStatus(attachment)" type="checkbox" class="switch me-2"
                            name="is_gallery_item">
                    </label>
                </div>
            </div>
        </div>
    </div>
</template>
<style scoped lang="scss">
.open-dialog {
    cursor: pointer;
}
</style>