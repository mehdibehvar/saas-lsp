<script setup>
import Loading from "vue-loading-overlay";
import AttachmentListThumb from './AttachmentListThumb.vue';
import { defineComponent, onMounted } from "vue";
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
onMounted(()=>{
    console.log(props.isLoading);
})
</script>
<template>
    <div  v-for="item in attachments" :key="item.uri" class="uploaded-item" :class="thumbClass">
        <AttachmentListThumb :attachment="item" className="uploaded-image" />
    </div>
</template>
<style scoped lang="scss"></style>
