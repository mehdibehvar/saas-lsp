<script>
export default {
  name: 'Pagination',
  props: {
    pervPage: String,
    nextPage: String,
    index: Number,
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

<template>
  <div id="container-pagination">
    <div id="pagination">
        <span
            @click="getData(this.pervPage)"
            v-if="pervPage"
            class="blocks cursor-pointer"
            data-tooltip="قبلی"
        >&laquo;</span
        >
      <span
          @click="getData(this.nextPage)"
          v-if="nextPage"
          class="blocks cursor-pointer"
          data-tooltip="بعدی"
      >&raquo;</span
      >
    </div>
  </div>
</template>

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