<script setup>
const props=defineProps({
    fileNum:Number,
})
</script>
<template>
    <div class="files-num">
        <span class="title">حداکثر تعداد فایل : </span>
        <span class="subtitle">{{ fileNum }} فایل</span>
    </div>
</template>
<style scoped lang="scss">
.files-num{
.title{
    font-size: 16px;
    font-weight: 600;
    line-height: 35px;
}
.subtitle{
    
}
}
</style>