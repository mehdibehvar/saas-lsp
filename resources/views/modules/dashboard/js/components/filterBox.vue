<template>
  <div class="sticky-action position-relative mx-3 bottom-end" ref="filterBox">
    <button class="action-btn btn-circle sm si-filter-2 shadow-none" @click="showFilterBox"></button>
    <div class="action-content card show">
      <div class="card-info">
        <div class="tab active">
          <span class="title">فیلتر کردن نمودارها</span>
        </div>
      </div>
      <div>
        <div class="d-flex flex-column gap-1">
          <div class="input-group sm">
            <label class="bg-transparent flex-grow-1 min-w-fit cursor-pointer">
              <input type="radio" name="order" value="day" v-model="period"> روزانه
            </label>
            <label class="bg-transparent flex-grow-1 min-w-fit cursor-pointer">
              <input type="radio" name="order" value="month" v-model="period"> ماهانه
            </label>
          </div>
          <input type="text" name="" class="datepicker sm ltr text-center" placeholder="تاریخ شروع">
          <input type="text" name="" class="datepicker sm ltr text-center" placeholder="تاریخ پایان">
          <button class="btn-primary sm w-100 mt-3">نمایش اطلاعات</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'FilterBox',
  data() {
    return {
      isShow: false,
      period: 'day'
    }
  },
  watch: {
    period: function (period) {
      this.$emit('filters', {period: period})
    }
  },
  methods: {
    showFilterBox() {
      this.$refs.filterBox.classList.toggle('show')
    }
  }
}
</script>

<style scoped>

</style>