<template>
  <apexchart :height="data.chart.height"
             :options="data"
             :series="data.series"
             v-if="data.chart && data.chart.height"></apexchart>
</template>

<script>
import VueApexCharts from "vue3-apexcharts";

export default {
  name: 'chart',
  components: {
    "apexchart": VueApexCharts
  },
  props: {
    data: Object
  },
}
</script>

<style scoped>

</style>