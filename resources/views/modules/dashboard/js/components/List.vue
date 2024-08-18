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

    <div id="container-pagination">
      <div id="pagination">
        <span
          @click="getData(data.prev_page)"
          v-if="data.prev_page"
          class="blocks cursor-pointer"
          data-tooltip="قبلی"
          >&laquo;</span
        >
        <span
          @click="getData(data.next_page)"
          v-if="data.next_page"
          class="blocks cursor-pointer"
          data-tooltip="بعدی"
          >&raquo;</span
        >
      </div>
    </div>
  </div>
</template>

<script>
import Image from './lists/ListImage.vue';
import Text from './lists/ListText.vue';
import TitleSubtitle from './lists/ListTitleSubtitle.vue';
import Button from './lists/ListButton.vue';
import Score from './lists/ListScore.vue';
import Icon from './lists/ListIcon.vue';

export default {
  name: 'List',
  components: {
    Image,
    Text,
    TitleSubtitle,
    Button,
    Score,
    Icon,
  },
  props: {
    data: Object,
    index: Number,
  },
  updated() {
    $('.fa-number').each(function (index, elm) {
      $(elm).text(toFaNumber($(elm).text()));
    });
  },
  methods: {
    async getData(url) {
      if (!url) {
        return;
      }
      this.$emit('update-data', url, this.index);
    },
  },
};
</script>

<style scoped>
#container-pagination {
  padding: 20px 0;
}

#pagination {
  display: flex;
  justify-content: center;
}

.blocks {
  width: 40px;
  line-height: 40px;
  text-align: center;
  border: 1px solid #dddddd;
  display: inline-block;
  text-decoration: none;
  color: black;
}

.blocks:hover {
  background-color: #dddddd;
}
</style>
