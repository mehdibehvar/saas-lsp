<template>
  <div>
    <div class="list-row" v-for="(items, index) in data.list" :key="index">
      <div class="content">
        <template v-for="(item,i) in items" :key="i">
          <template v-if="item.type === 'image'">
            <img class="avatar lg" :src="item.src" :alt="item.alt">
            <div class="separator"></div>
          </template>

          <template v-if="item.type === 'text'">
            <div class="list-col">
              <span class="title fa-number">{{ item.text }}</span>
            </div>
            <div class="separator"></div>
          </template>

          <template v-if="item.type === 'title-subtitle'">
            <div class="list-col">
              <span class="title fa-number">{{ item.title }}</span>
              <small class="subtitle fa-number">{{ item.subtitle }}</small>
            </div>
            <div class="separator"></div>
          </template>

          <i v-if="item.type === 'icon'" class="icon fs-30" :class="item.icon"
             :style="'color: var(--'+item.color+');'"></i>
        </template>
      </div>
    </div>

    <div id="container-pagination">
      <div id="pagination">
        <span @click="getData(data.prev_page)" :class="{'disabled': !data.prev_page}"
              class="blocks cursor-pointer" data-tooltip="قبلی">&laquo;</span>
        <span @click="getData(data.next_page)" :class="{'disabled': !data.next_page}"
              class="blocks cursor-pointer" data-tooltip="بعدی">&raquo;</span>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'List',
  props: {
    data: Object,
    index: Number
  },
  updated() {
    $('.fa-number').each(function (index, elm) {
      $(elm).text(toFaNumber($(elm).text()))
    });
  },
  methods: {
    async getData(url) {
      if (!url) {
        return
      }
      this.$emit('update-data', url, this.index)
    },
  }
}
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
  border: 1px solid #DDDDDD;
  display: inline-block;
  text-decoration: none;
  color: black;
}

.blocks:hover {
  background-color: #DDDDDD;
}

.blocks.disabled {
  cursor: not-allowed !important;
}
</style>