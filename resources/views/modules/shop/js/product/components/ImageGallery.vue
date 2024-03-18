<script setup>
import { defineEmits, defineProps,ref, onMounted } from "vue";
const props = defineProps({
    galleryImage: Array,
    uploadPercent: Number,
});
const emit = defineEmits(["uploadImage","selectPrimaryImage","deleteImage"]);
let storage_action_url = ref("");
onMounted(()=>{
    storage_action_url.value = $("link#storage_url").attr("href");
});
const uploadImage = () => {
    emit("uploadImage");
};

const selectPrimaryImage=(index)=>{
    emit("selectPrimaryImage",index);
}
const deleteImage=(index)=>{
    emit("deleteImage",index)
}

</script>


<template>
    <div class="col-12 mt-5">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <span><b>گالری تصاویر محصول</b></span>
            </div>
            <div class="d-flex gap-2">
                <input
                    type="file"
                    accept="image/*"
                    class="d-none"
                    name="file"
                    id="file-input"
                />
                <label
                    class="btn-outline-primary w-100"
                    for="file-input"
                    id="file-label"
                >
                    <i class="si-plus-r"></i> انتخاب فایل
                </label>
                <button @click="uploadImage()" class="btn-primary w-100">
                    آپلود تصویر جدید
                </button>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-12">
                <div class="progress">
                    <div
                        class="progress-bar"
                        style="--bg: var(--primary)"
                        :style="{
                            width: uploadPercent + '%',
                        }"
                        v-if="uploadPercent > 0"
                    >
                        % {{ uploadPercent }}
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-1 gy-4">
            <div
                v-for="(image, index) in galleryImage"
                class="col-lg-3"
            >
                <img
                    :src="storage_action_url + '/s/' + image.attachment.url"
                    alt=""
                    class="w-100 h-100"
                />
                <div
                    class="d-flex justify-content-center align-items-center gap-2 mt-2"
                >
                    <button @click="deleteImage(index)" class="btn">
                        <i class="si si-trash"></i>
                    </button>
                    <button
                        @click="selectPrimaryImage(index)"
                        class="btn"
                        :class="{
                            'btn-primary': image.is_main,
                        }"
                    >
                        <i class="si si-target"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

