<script setup>
import FilterBox from './components/filters/FilterBox.vue';
import SelectBox from './components/filters/SelectBox.vue';
import Loading from 'vue-loading-overlay';
import { get } from '@assets/js/app/utilities/httpClient/httpClient';
import {
  defineAsyncComponent,
  computed,
  defineComponent,
  onMounted,
  ref,
} from 'vue';

const isLoading = ref(true);
const isTabLoading = ref(false);
const result = ref(null);
const options = ref([]);
const queryParams = ref({});
const props = defineProps({
  url: String,
});
defineComponent({
  components: {
    Loading,
  },
});
///will be loaded asynchronously only when needed, optimizing your application’s performance and reducing initial load times.
const asyncComponents = {
  chart: defineAsyncComponent(() => import('./components/Chart.vue')),
  filter: defineAsyncComponent(() => import('./components/Filter.vue')),
  text: defineAsyncComponent(() => import('./components/Text.vue')),
  list: defineAsyncComponent(() => import('./components/List.vue')),
  table: defineAsyncComponent(() => import('./components/Table.vue')),
  card: defineAsyncComponent(() => import('./components/Card.vue')),
  banner: defineAsyncComponent(() => import('./components/Banner.vue')),
  timeline: defineAsyncComponent(() => import('./components/Timeline.vue')),
  filterBox: defineAsyncComponent(
    () => import('./components/filters/FilterBox.vue'),
  ),
};

const currentComponent = computed(() => (type) => asyncComponents[type]);

const fetchData = async (url) => {
  const searchParams = new URLSearchParams(window.location.search).toString();
  if (url.includes('?')) {
    url = url + '&' + searchParams;
  } else {
    url = url + '?' + searchParams;
  }
  try {
    const response = await get(url);

    if (response.success === true) {
      result.value = response.data;

      isLoading.value = false;
    } else {
      isLoading.value = false;
    }
  } catch (error) {
    isLoading.value = false;
    console.error(error);
  }
};
const setOptions = (data, index) => {
  if (data.has_tab) {
    if (index === undefined) {
      options.value = data.tabs;
    } else {
      options.value.splice(index, 1, ...data.tabs);
    }
  } else {
    options.value = data;
  }
};
const getTabData = async (index, tab) => {
  if (tab.load) {
    return;
  }
  await updateData(props.url + '/' + tab.method, index);
};
const filters = async (filters) => {
  queryParams.value = removeNullValues({...queryParams.value, ...filters});

  let methodsLoaded = options.value
    .filter((d) => d.load === true)
    .map(function (el, idx) {
      return 'methods_loaded[' + idx + ']=' + el.method;
    })
    .join('&');

  let queryParam = Object.keys(queryParams.value)
    .map((key) => key + '=' + queryParams.value[key])
    .join('&');
  let newFilterUrl = props.url + '?' + queryParam + '&' + methodsLoaded;

  await fetchData(newFilterUrl);
  setOptions(result.value);
};
const removeNullValues = (params) => {
  return Object.entries({...params, ...filters})
      .filter(([_, v]) => v != null)
      .reduce((acc, [k, v]) => ({...acc, [k]: v}), {});
}
const updateData = async (url, index) => {
  isTabLoading.value = true;
  await fetchData(url);
  setOptions(result.value, index);
  isTabLoading.value = false;
};
onMounted(async () => {
  await fetchData(props.url);
  if (result.value) setOptions(result.value);
});
</script>
<template>
  <div>
    <div v-if="isLoading" class="d-flex justify-content-center py-4">
      <Loading
        :active="true"
        :can-cancel="false"
        :is-full-page="false"
        :backgroundColor="'var(--primary)'"
        :color="'var(--primary)'"
      />
    </div>
    <div v-else>
      <section data-jsc="tabs" v-if="result?.has_tab">
        <div
          class="header p-0 card-info sticky-header overflow-inherit justify-content-between"
        >
          <div>
            <div
              class="tab item"
              v-for="(tab, index) in options"
              :class="[index === 0 ? 'active' : '']"
              @click="getTabData(index, tab)"
            >
              <span class="title">{{ tab.title }}</span>
            </div>
          </div>
          <div class="mx-2 d-flex align-items-baseline">
            <div v-if="result.title">
              <span class="title text-secondary-50 fw-400 fa-number">{{
                result.title
              }}</span>
            </div>
            <div v-for="button in result.buttons">
              <a
                v-if="button.type === 'href'"
                :href="button.url"
                :class="'btn-' + button.color"
                class="sm px-4 mx-1 fa-number"
              >
                {{ button.title }}
              </a>
              <a
                v-else
                data-jsc="ajax-request"
                data-method="GET"
                :class="'btn-' + button.color"
                class="sm px-4 mx-1 fa-number"
                :data-ajax="
                  `{&quot;route&quot;: &quot;` + button.url + `&quot;}`
                "
              >
                {{ button.title }}
              </a>
            </div>
            <FilterBox v-if="result.has_filter" @filters="filters"></FilterBox>
            <SelectBox v-if="result.has_select" :options="result.select_option" @filters="filters"></SelectBox>
          </div>
        </div>
        <div
          v-if="options.length > 0"
          class="tab-content"
          v-for="(tab, index) in options"
          :class="[index === 0 ? 'active' : '']"
        >
        <div v-if="isTabLoading" class="d-flex justify-content-center py-4">
          <Loading
            :active="true"
            :can-cancel="false"
            :is-full-page="false"
            :backgroundColor="'var(--primary)'"
            :color="'var(--primary)'"
          />
        </div>
          <component
            v-else
            :is="currentComponent(tab.type)"
            :data="tab.data"
            :index="index"
            @update-data="updateData"
          ></component>
        </div>
      </section>
      <component
        v-else
        :is="currentComponent(options.type)"
        :data="options.data"
      ></component>
    </div>
  </div>
</template>
