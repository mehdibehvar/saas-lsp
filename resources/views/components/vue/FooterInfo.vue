<script setup>
import { computed, defineComponent, ref } from 'vue';
import Loading from "vue-loading-overlay";
import { types } from './static-data/data';
import { secondsToTimeFormat } from '../../../assets/js/app/utilities/common';

defineComponent({
    componenets: {
        Loading,
    }
})
const props = defineProps({
    attachments: Array,
    currentIdLoading: Array,
    collectionName: 'video'
})

const emit = defineEmits(["deleteSingleAttachment"]);
const handleDeleteItem = (id) => {
    emit("deleteSingleAttachment", id);
};

const getIconClass = (attachment) => {
    for (const key in types) {
        if (types[key].collectionName == attachment.collection_name) {
            return types[key].icon;
        }
    }
    return 'si-paperclip-2-r';
};
// const currentAttachments = computed(() => {
//     return props.attachments.filter(attach => attach.collection_name === props.collectionName);
// });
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
                                <Loading v-if="currentIdLoading.includes(attach.id)" :active="true" :can-cancel="false"
                                    class="d-flex justify-content-center p-2" :is-full-page="false"
                                    :backgroundColor="'var(--primary-50)'" :color="'#1a77f3'" />

                                <i class="icon" :class="getIconClass(attach)"></i>
                                <span style="margin-right:10px;font-weight:bold;">{{ attach.title }}</span>
                                <span v-if="attach.meta_data.duration > 0" class="me-3">زمان : {{
                                    secondsToTimeFormat(attach.meta_data.duration)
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
.header {
    font-size: 17px;
    font-weight: 700;
}
</style>