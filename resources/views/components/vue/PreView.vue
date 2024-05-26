<script setup>
import AttachmentListThumb from './AttachmentListThumb.vue';


const props = defineProps({
    uploadedList: Array,
    thumbClass: String,
    hasPreview:Boolean
})

</script>
<template>
     <div v-if="uploadedList && hasPreview" class="uploaded-list">
            <div v-if="uploadedList" v-for="item in uploadedList" :key="item.uri" class="uploaded-item"
                :class="thumbClass">
                <!-- <img :src="item.url" :alt="item.name" class="uploaded-image"> -->
                <AttachmentListThumb :attachment="item" className="uploaded-image" />
                <div v-if="checkIsInCurrent(item.id)" class="buttons">
                    <Loading :active="true" :width="25" :height="25" :can-cancel="false" :is-full-page="false"
                        :backgroundColor="'var(--primary-50)'" :color="'#1a77f3'" />
                </div>
                <div v-else class="buttons">
                    <button type="button" @click="deleteItem(item)" class="btn p-1">
                        <i class="icon si-trash delete-icon"></i>
                    </button>
                    <button type="button" @click="changeStatus(item)" class="btn p-1">
                        <i class="icon" :class="[item.status === 'active' ? 'si-eye active-icon' :
                            'si-eye-slash']"></i>
                    </button>

                </div>
            </div>
        </div>
</template>
<style scoped lang="scss">
.uploaded-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
    margin-bottom: 10px;

    .uploaded-item {
        position: relative;
        max-width: 120px;
        margin-bottom: 20px;

        &.full-width {
            max-width: 100%;
            width: 100%;
        }

        .uploaded-image {
            max-width: 120px;
            height: auto;
            border-radius: 5px 5px 0 0;
        }

        .buttons {
            background: var(--primary-30);
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            border-radius: 0 0 5px 5px;
            height: 32px;

            .icon {
                cursor: pointer;

                &.delete-icon {
                    color: var(--danger-90);
                }

                &.active-icon {
                    color: var(--success-90);
                }

                &:hover {
                    color: var(--primary);
                }
            }
        }
    }
}

</style>
