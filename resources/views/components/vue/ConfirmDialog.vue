<script setup>
import ConfirmDialog from "primevue/confirmdialog";
import { defineComponent } from "vue";

defineComponent({
    componenets: {
        ConfirmDialog
    }
})

</script>
<template>
    <ConfirmDialog />
</template>
<style  lang="scss">
.p-dialog {
    .p-dialog-footer {
        display: flex;
        justify-content: space-between;
    }

    .p-dialog-content {
        display: flex;
        align-items: center;
        justify-content: center;
    }
}
</style>