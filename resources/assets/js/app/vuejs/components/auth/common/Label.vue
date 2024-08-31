<script setup>
import { defineProps } from "vue";


const props = defineProps({
    text: String,
    className: String,
    iconClass: String
});



</script>

<template>
    <div class="card-label fs-14 d-flex align-items-center">
        <i class="icon" :class="iconClass"></i>
        <span class="text">
            {{ text }}
        </span>
    </div>
</template>
