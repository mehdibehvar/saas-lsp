<template>
        <v-loading v-if="isLoadingComputed" v-model:active="isLoadingComputed"
                   :class="'text-center'"
                   :can-cancel="false"
                   :is-full-page="true"
                   :background-color="'#fff'"
                   :color="'#1a77f3'"/>
</template>

<script>
import Loading from 'vue-loading-overlay';

export default {
    name: 'Loading',
    props: {
        'isLoading': Boolean
    },
    components: {
        'v-loading': Loading,
    },
    computed: {
        isLoadingComputed: {
            get() {
                return this.isLoading;
            },
            set(value) {
                this.$emit('update:isLoading', value);
            }
        }
    }
}
</script>
