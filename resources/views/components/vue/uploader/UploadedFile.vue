<script setup>
import Loading from "vue-loading-overlay";
import { defineComponent} from "vue";
import AttachmentListThumb from "./AttachmentListThumb.vue";
defineComponent({
    componenets: {
        Loading,
    }
})
const props = defineProps({
    attachments: Array,
    thumbClass: String,
    isLoading: Boolean,
})

</script>
<template>
    <div  v-for="item in attachments" :key="item.uri" class="uploaded-item " :class="thumbClass">
        <AttachmentListThumb :attachment="item" className="uploaded-image" />
    </div>
</template>
<style scoped lang="scss"></style>
