<template>
  <apexchart
    :height="data.chart.height"
    :options="data"
    :series="data.series"
    v-if="data.chart && data.chart.height"
  ></apexchart>
</template>

<script>
import VueApexCharts from 'vue3-apexcharts';

export default {
  name: 'Chart',
  components: {
    apexchart: VueApexCharts,
  },
  props: {
    data: Object,
  },
};
</script>

<style>
.apexcharts-xaxis-label * {
  direction: ltr !important;
}

.apexcharts-xaxis-label {
  direction: rtl !important;
}

.apexcharts-yaxis,
.apexcharts-yaxis-texts-g {
  direction: ltr !important;
}

/*.apexcharts-yaxis-label * {*/
/*  direction: ltr !important;*/
/*}*/

/*.apexcharts-yaxis-label {*/
/*  direction: rtl !important;*/
/*}*/
.apexcharts-tooltip-series-group {
  text-align: right !important;
  justify-content: right !important;
}

.apexcharts-tooltip-marker {
  margin-right: 0 !important;
  margin-left: 10px !important;
}
.apexcharts-legend-marker{
  margin-right: 10px!important;
}
.apexcharts-tooltip-series-group.apexcharts-active,
.apexcharts-tooltip-series-group:last-child {
  padding-bottom: 0 !important;
}
</style>
