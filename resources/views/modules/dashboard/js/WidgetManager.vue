<template>
  <div>
    <v-loading
      v-if="isLoading"
      v-model:active="isLoading"
      :class="'text-center'"
      :can-cancel="false"
      :is-full-page="true"
      :background-color="'#fff'"
      :color="'#1a77f3'"
    />

    <template v-if="result">
      <section data-jsc="tabs" v-if="result.has_tab">
        <div
          class="header p-0 card-info sticky-header overflow-inherit justify-content-between"
        >
          <div>
            <div
              class="tab item"
              v-for="(tab, index) in options"
              :class="[index === 0 ? 'active' : '']"
              @click="loadMethodData(index, tab)"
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
              <a v-if="button.type === 'href'" :href="button.url" :class="'btn-'+button.color"
                 class="sm px-4 mx-1 fa-number">
                {{ button.title }}
              </a>
              <a v-else data-jsc="ajax-request" data-method="GET" :class="'btn-'+button.color"
                 class="sm px-4 mx-1 fa-number"
                 :data-ajax='`{"route": "`+button.url+`"}`'>
                {{ button.title }}
              </a>
            </div>
            <FilterBox v-if="result.has_filter" @filters="filters"></FilterBox>
          </div>
        </div>
        <div
          class="tab-content"
          v-for="(tab, index) in options"
          :class="[index === 0 ? 'active' : '']"
        >
          <component
            :is="tab.type"
            :data="tab.data"
            :index="index"
            @update-data="updateData"
          ></component>
        </div>
      </section>
      <component v-else :is="options.type" :data="options.data"></component>
    </template>
  </div>
</template>

<script>
import Filter from "./components/Filter.vue";
import Text from "./components/Text.vue";
import Course from "./components/Course.vue";
import List from "./components/List.vue";
import Table from "./components/Table.vue";
import Chart from "./components/Chart.vue";
import Card from "./components/Card.vue";
import Banner from "./components/Banner.vue";
import Timeline from "./components/Timeline.vue";
import FilterBox from "./components/filters/FilterBox.vue";
import Loading from "vue-loading-overlay";

export default {
  name: 'WidgetManager',
  components: {
    'v-loading': Loading,
    Filter,
    Text,
    Course,
    Chart,
    Table,
    Card,
    Banner,
    Timeline,
    List,
    FilterBox,
  },
  props: {
    url: String,
  },
  data: function () {
    return {
      result: null,
      options: null,
      isLoading: true,
    };
  },
  async mounted() {
    let result = await this.callAjax(this.url);
    if (result) {
      this.render(result);
    }
  },
  updated() {
    $('.fa-number').each(function (index, elm) {
      $(elm).text(toFaNumber($(elm).text()));
    });
  },
  methods: {
    async callAjax(url) {
      const searchParams = new URLSearchParams(
        window.location.search,
      ).toString();
      if (url.includes('?')) {
        url = url + '&' + searchParams;
      } else {
        url = url + '?' + searchParams;
      }
      return await axios
        .get(url)
        .then((response) => {
          this.isLoading = false;
          if (response.status === 200) {
            return response.data.data;
          }
        })
        .catch((error) => {
          this.isLoading = false;
        });
    },
    render(result, index) {
      this.result = result;
      if (result.has_tab) {
        if (index === undefined) {
          this.options = result.tabs;
        } else {
          this.options.splice(index, 1, ...result.tabs);
        }
      } else {
        this.options = result;
      }
    },
    async loadMethodData(index, tab) {
      if (tab.load) {
        return;
      }
      await this.updateData(this.url + '/' + tab.method, index);
    },
    async filters(filters) {
      let methodsLoaded = this.options
        .filter((d) => d.load === true)
        .map(function (el, idx) {
          return 'methods_loaded[' + idx + ']=' + el.method;
        })
        .join('&');

      let queryParam = Object.keys(filters)
        .map((key) => key + '=' + filters[key])
        .join('&');
      let url = this.url + '?' + queryParam + '&' + methodsLoaded;

      let result = await this.callAjax(url);
      this.render(result);
    },
    async updateData(url, index) {
      let result = await this.callAjax(url);
      this.render(result, index);
    },
  },
};
</script>

<style scoped></style>
