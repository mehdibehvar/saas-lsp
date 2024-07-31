

<script setup>
defineProps({
    hasUploadBtn: Boolean,
    simpleUploader: Boolean,
});
const emit = defineEmits(["uploadFile"]);

const handleUploadFile = () => {
    emit("uploadFile");
};
</script>

<template>
    <button v-if="hasUploadBtn" @click="handleUploadFile" type="button" class="upload-btn btn bg-primary text-white"
            :class="[simpleUploader ? 'fit-button' : '']">
        <i class="icon si-cloud-upload-r"> آپلود</i>
    </button>
</template>

<style lang="scss" scoped>
.upload-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    &:hover{
        background: var(--btn-bg-hover)!important;
        border-color: var(--btn-border-hover)!important;
        color: var(--btn-color-hover)!important;
    }
}
</style>
