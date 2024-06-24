<script setup>
import { defineProps, defineEmits } from "vue";

const props = defineProps({
    text: String,
    className: String,
    iconClass: String,
    notBtn: Boolean, // Ensure this is a Boolean type
    type: {
        type: String,
        default: 'button'
    }
});

const emit = defineEmits(["handleClick"]);
const handleClick = () => {
    emit("handleClick");
}
</script>

<template>
    <template v-if="notBtn">
        <a class="btn" :class="className" @click="handleClick">
            <i class="icon" :class="iconClass"></i>
            {{ text }}
        </a>
    </template>
    <template v-else>
        <button :type="type" class="btn" :class="className" @click="handleClick">
            <i class="icon" :class="iconClass"></i>
            {{ text }}
        </button>
    </template>
</template>

<style lang="scss">
.btn {
    transition: all 0.5s ease-in-out;
    .icon {
        transition: all 0.5s ease-in-out;
    }
    &.disabeled {
        border: 0;
        border-top: 1px solid var(--btn-border);
        border-radius: 0;
        &:hover {
            background: var(--btn-bg);
        }
    }
}
.boarder-right {
    border: 0;
    border-right: 1px solid var(--primary);
    border-radius: 0;
}

.hover-anim {
    &:hover {
        .icon {
            transform: translateX(50%) !important;
        }
    }
}
</style>
