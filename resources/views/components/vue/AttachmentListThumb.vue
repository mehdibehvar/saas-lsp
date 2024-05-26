<script setup>
import thumbnailUrl from '../../../assets/img/thumbnail.png'
import padcastImg from '../../../assets/img/media-sample/media1.png'
import { computed } from 'vue';

const props = defineProps({
    attachment: Object,
    className: String
})
const checkIsImage=computed(()=>()=>['banner','images','logo'].includes(props.attachment.collectionName))

</script>
<template>
    <video class="video-thumbnail" v-if="attachment.collectionName ==='videos'" :class="className"
        :src="attachment.url"></video>
    <a v-if="['documents','document'].includes(attachment.collectionName)" :href="attachment.url">
        <img :src="thumbPdfUrl" :alt="attachment.title" :class="className">
    </a>
    <img v-if="['media','gallery'].includes(attachment.collectionName)" class="lg" :class="className" :src="padcastImg"
        :alt="attachment.title">
    <img v-if="attachment.collectionName === 'default'" class="lg" :class="className" :src="thumbnailUrl"
        :alt="attachment.title">
    <img v-if="checkIsImage" class="lg" :class="className" :src="attachment.url"
        :alt="attachment.title">

</template>
<style scoped lang="scss">
.content {
    .video-thumbnail {
        margin-left: 10px;
        border-radius: 4px;
        min-height: 40px;
        width: 60px;

        &.full-width {
            max-width: 100%;
            width: 100%
        }
    }
}

.uploaded-item {
    position: relative;
    max-width: 120px;
    margin-bottom: 20px;
    .uploaded-image {
        max-width: 120px;
        height: auto;
        min-height: 75px;
        border-radius: 5px 5px 0 0;
    }
    &.full-width {
        max-width: 100%;
        width: 100%;
        .uploaded-image {
            max-width: 100%!important;
            height: auto;
            border-radius: 5px 5px 0 0;
        }
    }




}

.list-row-image {
    min-height: 37px;
}
</style>
