<template>
  <form method="get" class="row d-flex justify-content-between py-4">
    <template v-for="item in data">
      <div
        class="col-lg-3 col-sm-2 col-4 d-md-flex filter-content"
        v-if="item.type === 'select'"
      >
        <select class="sm" :name="item.name" onchange="this.form.submit()">
          <option value="">{{ item.placeholder }}</option>
          <option
            v-for="option in item.options"
            :value="option[item.valueKey]"
            :selected="Number(option[item.valueKey]) === Number(getDefault(item.name))"
          >
            {{ option[item.textKey] }}
          </option>
        </select>
      </div>
      <div
        class="col-lg-4 col-3 search-box-parent sm"
        v-if="item.type === 'input'"
      >
        <div class="input-group sm search-box start">
          <button class="close-btn btn sm si-cross-r"></button>
          <input
            class="sm"
            type="text"
            :name="item.name"
            :placeholder="item.placeholder"
            :value="getDefault(item.name)"
          />
          <button class="search-btn sm si-search-r"></button>
        </div>
      </div>
    </template>
  </form>
</template>

<script>
export default {
  name: 'Filter',
  props: {
    data: Array,
  },
  methods: {
    getDefault(key) {
      const searchParams = new URLSearchParams(window.location.search);

      if (searchParams.has(key)) {
        return searchParams.get(key);
      }
    },
  },
};
</script>

<style scoped></style>
