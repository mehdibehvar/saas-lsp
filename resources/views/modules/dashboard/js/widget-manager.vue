<template>
  <v-loading v-model:active="isLoading"
             :class="'text-center'"
             :can-cancel="false"
             :is-full-page="true"
             :background-color="'#fff'"
             :color="'#1a77f3'"/>

  <template v-if="result">
    <section data-jsc="tabs" v-if="hasTab">
      <div class="header p-0 card-info sticky-header overflow-inherit">
        <div class="tab item" v-for="(tab, index) in result" :class="[index === 0 ? 'active' : '']">
          <span class="title">{{ tab.title }}</span>
        </div>
      </div>
      <div class="tab-content" v-for="(tab, index) in result" :class="[index === 0 ? 'active' : '']">
        <component :is="tab.type" :data="tab.data"></component>
      </div>
    </section>
    <component v-else :is="result.type" :data="result.data"></component>
  </template>

</template>

<script>
import list from "./components/list.vue";
import table from "./components/table.vue";
import chart from "./components/chart.vue";
import card from "./components/card.vue";
import banner from "./components/banner.vue";
import Loading from "vue-loading-overlay";

export default {
  name: 'widget',
  components: {
    'v-loading': Loading,
    'chart': chart,
    'table': table,
    'card': card,
    'banner': banner,
    'list': list,
  },
  props: {
    type: String,
    url: String
  },
  data: function () {
    return {
      hasTab: false,
      result: null,
      isLoading: true
    };
  },
  async mounted() {
    const response = await axios.get(this.url)
    if (response.status === 200) {
      let result = response.data.data;
      this.hasTab = result.has_tab;
      if (this.hasTab) {
        this.result = result.tabs;
      } else {
        this.result = result;
      }
    }
    this.isLoading = false;
  },
}
</script>

<style scoped>

</style>