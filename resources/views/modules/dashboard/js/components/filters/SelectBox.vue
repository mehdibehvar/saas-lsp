<template>
  <div class="dropdown-container" ref="dropdown">
    <div class="input-group sm search-box start">
      <input
          v-model="searchQuery"
          @input="handleInput"
          @click="toggleDropdown"
          :placeholder="placeholderText"
          class="search-input"
      />
      <button
          class="search-btn sm"
          :class="searchQuery ? 'si-cross-r' : 'si-search-r'"
          @click="clearSelection"
      ></button>
    </div>
    <div v-if="isOpen" class="dropdown-list" @scroll="loadMoreOnScroll">
      <div
          v-for="option in filteredOptions"
          :key="option.value"
          class="dropdown-item"
          @click="selectOption(option)"
      >
        {{ option.text }}
      </div>
      <div v-if="isLoading" class="loading">در حال بارگذاری...</div>
    </div>
  </div>
</template>

<script>
import { get } from '@assets/js/app/utilities/httpClient/httpClient';
import { filterBuilderService } from '../../../../../../assets/js/app/filterBuilderService';

export default {
  name: 'MyDropdown',
  props: {
    options: {
      type: [Array, Object],
      default: () => ({ options: [], url: '', name: '', placeholder: 'جستجو...' })
    }
  },
  data() {
    return {
      filteredOptions: [],
      searchQuery: '',
      currentPage: 1,
      isLoading: false,
      hasMoreOptions: true,
      totalOptionsCount: 0,
      isOpen: false,
      selectedText: '',
      debouncedFetch: null,
      config: {
        valueKey: 'id',
        textKey: 'text',
        pathKey: 'data',
        totalKey: 'meta.total'
      }
    };
  },
  computed: {
    placeholderText() {
      return this.selectedText || this.options.placeholder;
    },
    selectedValue: {
      get() {
        return '';
      },
      set(newValue) {
        this.$emit('filters', { [this.options.name]: newValue });
      }
    }
  },
  mounted() {
    this.mergeConfig();
    this.setupDropdown();
    document.addEventListener('click', this.closeOnOutsideClick);
    this.debouncedFetch = this.debounce(this.fetchRemoteOptions.bind(this, false), 500);
  },
  beforeDestroy() {
    document.removeEventListener('click', this.closeOnOutsideClick);
  },
  methods: {
    mergeConfig() {
      this.config = {
        ...this.config,
        ...Object.fromEntries(
            Object.entries(this.options)
                .filter(([key]) => ['valueKey', 'textKey', 'pathKey', 'totalKey'].includes(key))
        )
      };
    },
    setupDropdown() {
      this.resetPagination();
      if (this.isStaticOptions()) {
        this.loadStaticOptions();
      } else if (this.isDynamicOptions()) {
        this.fetchRemoteOptions();
      }
    },
    resetPagination() {
      this.filteredOptions = [];
      this.currentPage = 1;
      this.hasMoreOptions = true;
    },
    loadStaticOptions() {
      this.filteredOptions = this.options.options.map(option => ({
        value: option[this.config.valueKey],
        text: option[this.config.textKey]
      }));
    },
    async fetchRemoteOptions(append = true) {
      if (this.isLoading || !this.hasMoreOptions || !this.isDynamicOptions()) return;

      this.isLoading = true;
      try {
        const url = this.buildApiUrl();
        const response = await get(url);
        const options = this.parseResponseData(response);
        this.updateOptions(options, append);
      } catch (error) {
        console.error('خطا در دریافت گزینه‌ها:', error);
        this.hasMoreOptions = false;
      } finally {
        this.isLoading = false;
      }
    },
    buildApiUrl() {
      return new filterBuilderService(this.options.url)
          .addSearchFilter(this.config.textKey, this.searchQuery)
          .setPage(this.currentPage)
          .buildURL();
    },
    parseResponseData(response) {
      const optionArray = this.config.pathKey
          ? this.config.pathKey.split('.').reduce((acc, part) => acc && acc[part], response) || []
          : response;
      this.totalOptionsCount = this.config.totalKey
          ? this.config.totalKey.split('.').reduce((acc, part) => acc && acc[part], response.meta) || 0
          : Infinity;
      return optionArray;
    },
    updateOptions(optionArray, append) {
      if (!Array.isArray(optionArray)) {
        this.hasMoreOptions = false;
        return;
      }
      const newOptions = optionArray.map(item => ({
        value: item[this.config.valueKey] || '',
        text: item[this.config.textKey] || ''
      }));
      this.filteredOptions = append ? [...this.filteredOptions, ...newOptions] : newOptions;
      this.hasMoreOptions = this.filteredOptions.length < this.totalOptionsCount;
      if (this.hasMoreOptions) this.currentPage++;
    },
    loadMoreOnScroll(event) {
      const element = event.target;
      if (this.isLoading || !this.hasMoreOptions) return;
      if (element.scrollTop + element.clientHeight >= element.scrollHeight - 10) {
        this.fetchRemoteOptions();
      }
    },
    handleInput() {
      if (this.isDynamicOptions()) {
        this.resetPagination();
        this.debouncedFetch();
      } else if (this.isStaticOptions()) {
        this.filterStaticOptions();
      }
    },
    filterStaticOptions() {
      const query = this.searchQuery.toLowerCase().trim();
      this.filteredOptions = this.options.options
          .filter(option => option[this.config.textKey].toLowerCase().includes(query))
          .map(option => ({
            value: option[this.config.valueKey],
            text: option[this.config.textKey]
          }));
    },
    toggleDropdown() {
      this.isOpen = !this.isOpen;
    },
    selectOption(option) {
      this.selectedValue = option.value;
      this.selectedText = option.text;
      this.isOpen = false;
      this.searchQuery = '';
    },
    clearSelection() {
      if (this.searchQuery === '') {
        return;
      }
      this.selectedValue = '';
      this.selectedText = '';
      this.searchQuery = '';
      this.isOpen = true;
      this.handleInput();
    },
    closeOnOutsideClick(event) {
      if (this.isOpen && this.$refs.dropdown && !this.$refs.dropdown.contains(event.target)) {
        this.isOpen = false;
      }
    },
    debounce(fn, delay) {
      let timeoutId;
      return (...args) => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => fn(...args), delay);
      };
    },
    isStaticOptions() {
      return this.options.options?.length > 0;
    },
    isDynamicOptions() {
      return !!this.options.url;
    }
  }
};
</script>

<style scoped>
.dropdown-container {
  position: relative;
  width: 250px;
}

.search-input {
  width: 100%;
  border: 1px solid #ccc;
  border-radius: 4px;
  outline: none;
  cursor: pointer;
}

.dropdown-list {
  position: absolute;
  top: 100%;
  left: 0;
  width: 100%;
  max-height: 150px;
  overflow-y: auto;
  border: 1px solid #ccc;
  border-radius: 4px;
  background: white;
  z-index: 1000;
}

.dropdown-item {
  padding: 5px;
  cursor: pointer;
}

.dropdown-item:hover {
  background-color: #f0f0f0;
}

.loading {
  padding: 5px;
  text-align: center;
  color: #888;
}
</style>