<script setup>
const props=defineProps({
    uploadPercent:Number
})
</script>

<template>
    <div v-if="uploadPercent > 0" class="upload-progress media">
        <div id="progress_bar_percent" class="progress-percent"> % {{ uploadPercent }}
        </div>
        <div id="progress_bar" class="progress">
            <div class="progress-bar" style="--bg: var(--primary)" :style="{ width: uploadPercent + '%' }"
                v-if="uploadPercent > 0"></div>
        </div>
    </div>
</template>