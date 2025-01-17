<script setup>
import { onMounted, ref } from 'vue';
import AutoComplete from 'primevue/autocomplete';
import { get } from '@assets/js/app/utilities/httpClient/httpClient';

const props = defineProps({
  class: {
    default: 'px-0',
    type: String,
  },
  placeholder: {
    default: 'انتخاب ...',
    type: String,
  },
  url: {
    default: '',
    type: String,
  },
});

const emit = defineEmits(['change']);

const selectedItem = ref(null);
const filteredItems = ref([]);
const allItems = ref([]); // To store fetched items

// Fetch initial items from the server
const fetchItems = async (query = '') => {
  if (!props.url) return;

  try {
    const response = await get(`${props.url}`, {
      params: { s: query },
    });
    console.log(response);
    
    allItems.value = response.result; // Assuming the response is an array of items
    filteredItems.value = allItems.value;
  } catch (error) {
    console.error('Error fetching items:', error);
  }
};

// Search items based on query
const searchItems = (event) => {
  const query = event.query;

  // Fetch items dynamically from the server
  fetchItems(query);
};

// Emit the selected item to the parent
const handleChange = (e) => {
  emit('change', e);
};

// Fetch initial items on mount
onMounted(() => {
  fetchItems();
});
</script>

<template>
  <div class="input-group">
    <AutoComplete
      :class="class"
      v-model="selectedItem"
      :suggestions="filteredItems"
      @complete="searchItems"
      :virtualScrollerOptions="{ itemSize: 38 }"
      optionLabel="label"
      dropdown
      @select="handleChange"
      :placeholder="placeholder"
    >
      <template #option="slotProps">
        <div class="d-flex align-items-center p-1">
          <i class="icon si-hashtag-circle-r p-1"></i>
          <div>{{ slotProps.option.title }}</div>
        </div>
      </template>
    </AutoComplete>
  </div>
</template>
