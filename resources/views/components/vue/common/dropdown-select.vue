<script  setup>
import Dropdown from 'primevue/dropdown';
import { computed, ref} from 'vue';
const searchInputId = computed(() => {
    // generate a useful id
    return 'search-input';
});

const onShow = () => {
    document.getElementById('search-input').focus();
}
const emit=defineEmits(['search']);
const searchQuery = ref('');
const onSearchInput = (e) => {
    console.log(e.currentTargt);
    emit('search', e.currentTargt.value);
    searchQuery.value = e.currentTarget.value;
}
</script>

<template>
    <Dropdown @show="onShow">
        <template #header>
            <input type="text" :id="searchInputId" :value="searchQuery" @input="onSearchInput" />
        </template>
    </Dropdown>
</template>
