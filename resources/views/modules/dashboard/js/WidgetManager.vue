<template>
  <v-loading v-if="isLoading" v-model:active="isLoading"
             :class="'text-center'"
             :can-cancel="false"
             :is-full-page="true"
             :background-color="'#fff'"
             :color="'#1a77f3'"/>

  <template v-if="result">
    <section data-jsc="tabs" v-if="hasTab">
      <div class="header p-0 card-info sticky-header overflow-inherit">
        <div class="tab item" v-for="(tab, index) in result" :class="[index === 0 ? 'active' : '']"
             @click="loadMethodData(index, tab)">
          <span class="title">{{ tab.title }}</span>
        </div>
        <div class="tab ps-2 d-none d-md-flex" v-if="tabTitle">
          <span class="title text-secondary-50 fw-400 fa-number">{{ tabTitle }}</span>
        </div>
        <FilterBox v-if="hasFilter" @filters="filters"></FilterBox>
      </div>
      <div class="tab-content" v-for="(tab, index) in result" :class="[index === 0 ? 'active' : '']">
        <component :is="tab.type" :data="tab.data"></component>
      </div>
    </section>
    <component v-else :is="result.type" :data="result.data"></component>
  </template>

</template>

<script>
import Course from "./components/Course.vue";
import List from "./components/List.vue";
import Table from "./components/Table.vue";
import Chart from "./components/Chart.vue";
import Card from "./components/Card.vue";
import Banner from "./components/Banner.vue";
import FilterBox from "./components/FilterBox.vue";
import Loading from "vue-loading-overlay";

export default {
  name: 'WidgetManager',
  components: {
    'v-loading': Loading,
    Course,
    Chart,
    Table,
    Card,
    Banner,
    List,
    FilterBox,
  },
  props: {
    url: String
  },
  data: function () {
    return {
      hasTab: false,
      hasFilter: false,
      tabTitle: null,
      result: null,
      isLoading: true
    };
  },
  async mounted() {
    let result = await this.getData(this.url)
    this.render(result)
  },
  updated() {
    $('.fa-number').each(function (index, elm) {
      $(elm).text(toFaNumber($(elm).text()))
    });
  },
  methods: {
    async getData(url) {
      const response = await axios.get(url)
      if (response.status === 200) {
        return response.data.data;
      }
    },
    render(result) {
      this.hasTab = result.has_tab;
      this.hasFilter = result.has_filter;
      this.tabTitle = result.title;
      if (this.hasTab) {
        this.result = result.tabs;
      } else {
        this.result = result;
      }
      this.isLoading = false;
    },
    async loadMethodData(index, tab) {
      if (tab.load) {
        return;
      }
      let result = await this.getData(this.url + '/' + tab.method)
      this.result.splice(index, 1, ...result.tabs)
    },
    async filters(filters) {
      let methodsLoaded = this.result.filter(d => d.load === true).map(function (el, idx) {
        return 'methods_loaded[' + idx + ']=' + el.method;
      }).join('&')

      let queryParam = Object.keys(filters).map(key => key + '=' + filters[key]).join('&')
      let url = this.url + '?' + queryParam + '&' + methodsLoaded

      let result = await this.getData(url)
      this.render(result)
    }
  },
}
</script>

<style scoped>

</style>