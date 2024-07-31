<script setup>
import Loading from "vue-loading-overlay";
import { defineComponent } from "vue";
import AttachmentListThumb from "./AttachmentListThumb.vue";

defineComponent({
    componenets: {
        Loading,
    }
})

const props = defineProps({
    thumbClass: String,
    showSkeleton: Boolean,
    uploadedFile: Object,
    entityId: String,
    entityType: String,
    uniqueId: String,
    collectionName: String,
})

</script>

<template>
    <div class="uploaded-item " :class="thumbClass">
        <AttachmentListThumb :attachment="uploadedFile" className="uploaded-image" />
    </div>
</template>
