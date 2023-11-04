<template>
  <div class="list-row" v-for="(items, index) in data">
    <div class="content">
      <template v-for="(item,index) in items">
        <img class="avatar lg" v-if="item.type === 'image'" :src="item.src" :alt="item.alt">

        <div class="list-col" v-if="item.type === 'text'">
          <span class="title">{{ item.text }}</span>
        </div>

        <div class="list-col" v-if="item.type === 'title-subtitle'">
          <span class="title">{{ item.title }}</span>
          <small class="subtitle">{{ item.subtitle }}</small>
        </div>

        <i v-if="item.type === 'icon'" class="icon fs-30" :class="item.icon"></i>
      </template>
      <!--      <div class="scrollable"></div>-->

    </div>
  </div>
</template>

<script>
export default {
  name: 'list',
  props: {
    data: Array
  },
}
</script>

<style scoped>

</style>