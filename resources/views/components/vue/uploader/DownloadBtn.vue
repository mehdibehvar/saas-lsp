<script setup>
const props = defineProps({
    attachments: Array,
})

</script>
<template>
    <div class="col-12 mt-3">
        <a v-if="attachments.length==1" v-for="item in attachments" class="btn-success w-100 sm" target="_blank"
            :href="item.url">دانلود</a>
        <button v-else type="button" class="btn btn-secondary w-100 sm" disabled>دانلود
        </button>
    </div>
</template>
