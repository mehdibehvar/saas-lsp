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
        <form>
          <div class="d-flex flex-column gap-1">
            <div class="input-group sm">
              <label class="bg-transparent flex-grow-1 min-w-fit cursor-pointer">
                <input type="radio" name="period" value="day" v-model="period"> روزانه
              </label>
              <label class="bg-transparent flex-grow-1 min-w-fit cursor-pointer">
                <input type="radio" name="period" value="month" v-model="period"> ماهانه
              </label>
            </div>
            <input ref="startdatepicker" type="text" name="start_date" class="datepicker sm ltr text-center" placeholder="تاریخ شروع">
            <input ref="enddatepicker" type="text" name="end_date" class="datepicker sm ltr text-center" placeholder="تاریخ پایان">
            <button class="btn-primary sm w-100 mt-3" @click.stop.prevent="applyFilters">نمایش اطلاعات</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'FilterBox',
  data() {
    return {
      period: 'day',
    }
  },
  mounted() {
    // $(".datepicker").persianDatepicker({
    //   formatDate: "YYYY-0M-0D",
    //   cellWidth: 40,
    //   cellHeight: 40,
    //   fontSize: 16,
    //   showGregorianDate: 1
    // });
  },
  methods: {
    showFilterBox() {
      this.$refs.filterBox.classList.toggle('show')
    },
    applyFilters() {
      let filters = {}

      if (this.period) {
        Object.assign(filters, { period: this.period });
      }
      if (this.$refs.startdatepicker.attributes.hasOwnProperty('data-gdate')) {
        Object.assign(filters, { start_date: this.$refs.startdatepicker.attributes.getNamedItem('data-gdate').value });
      }
      if (this.$refs.enddatepicker.attributes.hasOwnProperty('data-gdate')) {
        Object.assign(filters, { end_date: this.$refs.enddatepicker.attributes.getNamedItem('data-gdate').value });
      }

      this.$emit('filters', filters)
    }
  }
}
</script>

<style scoped>

</style>