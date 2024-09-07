<script setup>
import { defineComponent, ref, } from 'vue';
import Loading from "vue-loading-overlay";

import ListRow from './ListRow.vue';

import UploadedFile from './UploadedFile.vue';
import DownloadBtn from './DownloadBtn.vue';
import UploadButton from './UploadButton.vue';
import ProgressBar from './ProgressBar.vue';
import FileNum from './FileNum.vue';
import { useToast } from 'vue-toastification';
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
    attachments: Array,
    userInterface: String,
    isLoading: Boolean,
    rowStatusText: String,
    currentIdLoading: Array,
    uploaderText: String,
    fileChoosed:Boolean,
    validation:Array,
    uploadPercent:Number,
    fileNum:Number,
})

const fileInput = ref(null);
const vtoast = useToast();

const emit = defineEmits(["handleFileChange","deleteSingleAttachment", "handleSetIsMain"]);
const handleChooseFile = () => {

    if (props.attachments.length && props.attachments.length >= props.fileNum) {
        vtoast.warning(`شما حداکثر ${props.fileNum} میتوانید آپلود کنید.`);
        return
    }
        fileInput.value.click();
}
const handleFileChange = (e) => {    
    emit("handleFileChange", e);
};

const deleteSingleAttachment = (id) => {    
    emit("deleteSingleAttachment", id);
};
const handleSetIsMain = (item) => {
    emit("handleSetIsMain", item);
};

</script>
<template>
    <div class="gallery-uploader bg-primary-3 p-3 pb-5">
        <div class="header d-flex justify-content-between align-items-center">
            <FileNum :fileNum="fileNum"></FileNum>
        
            <div @click="handleChooseFile" class="btn btn-primary w-fit position-relative">
                <i v-if="fileChoosed" class="icon si-check-circle text-success"></i>
                <i v-else class="icon si-folder-upload-r"></i>
                {{ uploaderText ? uploaderText : 'انتخاب فایل' }}
                <!-- ///attribute upload = false is because we do not want this input be selected by ajax-form logic in jss -->
                <input ref="fileInput" :accept="validation.join(',')" upload="false" @change="handleFileChange"
                    type="file"   class="d-none">
                    <ProgressBar :uploadPercent="uploadPercent"></ProgressBar>
            </div>
        </div>
   
        <!-- ////list row section -->
        <ListRow 
         :entityId
         :entityType
         :uniqueId
         :collectionName
         :isLoading="isLoading"
         :attachments="attachments"
         :currentIdLoading="currentIdLoading"
         :userInterface
         :rowStatusText
         @deleteSingleAttachment="deleteSingleAttachment"
         @handleSetIsMain="handleSetIsMain"
         />    
    </div>
</template>

<style scoped lang="scss">
.gallery-uploader{
    border-radius: var(--base-radius) var(--base-radius) 0 0;
    .header{
        padding-bottom: 8px;
        border-bottom: solid 1px var(--primary-30);
    }
}

</style>
