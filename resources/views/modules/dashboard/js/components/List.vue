<template>
  <div>
    <div class="list-row" v-for="(items, index) in data.list" :key="index">
      <div class="content">
        <template v-for="(item, i) in items">
          <component :is="resolveComponent(item.type)" :item="item" :length="items.length" />
          <div v-show="i + 1 !== items.length" class="separator"></div>
        </template>
      </div>
    </div>

    <Pagination
        v-if="data.perv_page || data.next_page"
        :perv-page="data.perv_page"
        :next-page="data.next_page"
        @update-data="updateData"/>
  </div>
</template>

<script>
import Pagination from './partials/Pagination.vue';
import {defineAsyncComponent} from "vue";

export default {
  name: 'List',
  components: {
    Pagination,
  },
  props: {
    data: Object,
    index: Number,
  },
  methods: {
    resolveComponent(type) {
      const components = {
        image: defineAsyncComponent(() => import('./lists/ListImage.vue')),
        text: defineAsyncComponent(() => import('./lists/ListText.vue')),
        'title-subtitle': defineAsyncComponent(() => import('./lists/ListTitleSubtitle.vue')),
        button: defineAsyncComponent(() => import('./lists/ListButton.vue')),
        score: defineAsyncComponent(() => import('./lists/ListScore.vue')),
        icon: defineAsyncComponent(() => import('./lists/ListIcon.vue')),
      };
      return components[type] || 'div';
    },
    async updateData(url) {
      if (!url) return;
      this.$emit('update-data', url, this.index);
    },
  },
};
</script>
