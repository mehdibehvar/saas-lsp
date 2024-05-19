<script setup>
// import thumbPdfUrl from '../../../assets/img/media-sample/images.jpg'
import thumbDocUrl from '../../../assets/img/thumbnail-file.png'
import thumbnailUrl from '../../../assets/img/thumbnail.png'
import padcastImg from '../../../assets/img/media-sample/media1.png'

const props = defineProps({
    attachment: Object,
    className: String
})
const attachmentTypes = {
    videos: 'video',
    documents: 'a',
    document: 'a',
    media: 'img',
    default: 'img',
    images: 'img',
    banner: 'img',
    logo: 'img',
    gallery: 'img'
}

const attachmentSrc = {
    videos: props.attachment.url,
    documents: thumbDocUrl,
    document: thumbDocUrl,
    media: padcastImg,
    default: thumbnailUrl,
    images: props.attachment.url,
    banner: props.attachment.url,
    logo: props.attachment.url,
    gallery: padcastImg
}
</script>
<template>
    <component :is="attachmentTypes[attachment.collectionName]"
               v-if="attachmentTypes[attachment.collectionName]==='a'"
               :href="attachment.url"
                class="lg"
               :class="className"
               >
               <img   v-if="attachmentTypes[attachment.collectionName]==='a'"   :src="attachmentSrc[attachment.collectionName]" :alt="attachment.title" :class="className">
    </component>
    <component v-else  :is="attachmentTypes[attachment.collectionName]"
               :src="attachmentSrc[attachment.collectionName]"
                class="lg"
               :class="className"
               :alt="attachment.title">
    </component>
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
