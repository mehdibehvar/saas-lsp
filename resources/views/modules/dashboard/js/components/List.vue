<template>
  <div>
    <div class="list-row" v-for="(items, index) in data.list" :key="index">
      <div class="content">
        <template v-for="(item, i) in items">
          <component
            :is="item.type"
            :item="item"
            :length="items.length"
          ></component>
          <div v-show="i + 1 !== items.length" class="separator"></div>
        </template>
      </div>
    </div>

    <pagination :perv-page="data.perv_page" :next-page="data.next_page" @update-data="updateData"/>
  </div>
</template>

<script>
import Image from './lists/ListImage.vue';
import Text from './lists/ListText.vue';
import TitleSubtitle from './lists/ListTitleSubtitle.vue';
import Button from './lists/ListButton.vue';
import Score from './lists/ListScore.vue';
import Icon from './lists/ListIcon.vue';
import Pagination from './partials/Pagination.vue';

export default {
  name: 'List',
  components: {
    Image,
    Text,
    TitleSubtitle,
    Button,
    Score,
    Icon,
    Pagination,
  },
  props: {
    data: Object,
    index: Number,
  },
  methods: {
    async updateData(url) {
      if (!url) {
        return;
      }
      this.$emit('update-data', url, this.index);
    },
  },
};
</script>

<style scoped>

</style>
