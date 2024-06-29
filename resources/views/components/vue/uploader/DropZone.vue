<script setup>
import { ref } from 'vue';
import { defineProps, defineEmits } from 'vue';
import thumbnailUrl from '@assets/img/thumbnail.png';

const props = defineProps({
    file: Object,
    previewUrl: String,
    uploadPercent: Number,
    validation: Array
});

const emit = defineEmits(['fileDropped']);

const file = ref(props.file);
const fileInput = ref(null);
const previewUrl = ref(props.previewUrl);

const handleDrop = (event) => {
    event.preventDefault();
    const droppedFile = event.dataTransfer.files[0];
    setFile(droppedFile);
};

const handleFileInput = (event) => {
    const newFile = event.target.files[0];
    setFile(newFile);
};

const setFile = (newFile) => {
    file.value = newFile;
    emit('fileDropped', newFile);
    previewUrl.value = URL.createObjectURL(newFile);
};
</script>

<template>
    <div class="drop-zone-container">
        <div class="pre-view">
            <img :src="file ? previewUrl : thumbnailUrl" alt="File Preview" class="pre-thumb" />
            <div class="info">
                <div class="progress-percent">{{ uploadPercent }}%</div>
            </div>
        </div>
        <div class="drop-zone" @dragover.prevent @drop="handleDrop" @click="fileInput.click()">
            <p>فایل خود را اینجا قرار دهید یا دکمه انتخاب فایل را بزنید.</p>
            <input type="file" ref="fileInput" id="vInputFile" style="display: none" @change="handleFileInput" />
        </div>
    </div>
</template>

<style scoped lang="scss">
.drop-zone-container {
    display: flex;
    margin-top: 20px;

    .pre-view {
        display: flex;
        align-items: center;
        background-color: #f9f9f9;
        padding: 10px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        position: relative;

        .pre-thumb {
            width: 150px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }

        .info {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: absolute;
            inset: 0;
            justify-content: center;

            .progress-percent {
                font-size: 16px;
                font-weight: 500;
                color: var(--success);
            }
        }
    }

    .drop-zone {
        border: 2px dashed var(--primary);
        background-color: #f0f8ff;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        border-radius: 8px;
        transition: background-color 0.3s, border-color 0.3s;
        cursor: pointer;
        width: 100%;
        &:hover {
            background-color: #e0f0ff;
            border-color: var(--primary);
        }

        p {
            margin: 0;
            font-size: 16px;
            text-align: center;
        }
    }
}
</style>
