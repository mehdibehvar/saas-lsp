import ApexCharts from "apexcharts";
import {fa_local} from "../configs/apexcharts";

const chartData = JSON.parse(document.getElementById('chart-small').dataset.json);
let optionsSmall = {
    series: [{
        name: 'کلیک',
        data: chartData.series
    }],
    chart: {
        locales: [fa_local],
        defaultLocale: 'fa',
        fontFamily: 'iransansx-fanum',
        id: 'ig',
        group: 'social',
        type: 'area',
        height: 350,
        width: '100%',
        stacked: true,
        toolbar: {
            show: true
        },
        zoom: {
            enabled: true
        }
    },
    dataLabels: {
        enabled: false
    },
    stroke: {
        curve: 'straight',
        width: 2.5
    },
    markers: {
        size: 5,
        strokeColor: "transparent",
        hover: {
            size: 9
        },
    },
    colors: ['#1273EB'],
    xaxis: {
        type: 'category',
        categories: chartData.categories,
        tickAmount: chartData.count,
        tickPlacement: 'between'
    },
    yaxis: {
        show: true,
        showAlways: true,
        showForNullSeries: true,
        labels: {
            formatter: function(val) {
                return val.toFixed(0);
            },
            show: true,
            align: 'right',
            offsetX: -5,
            offsetY: 0,
            rotate: 0,
        },
    },
    legend: {
        show: true,
        position: 'bottom',
        horizontalAlign: 'center',
        fontSize: '14px',
        markers: {
            width: 12,
            height: 12,
            strokeWidth: 0,
            strokeColor: '#fff',
            fillColors: undefined,
            radius: 12,
            offsetX: 8,
            offsetY: 0
        },
        itemMargin: {
            horizontal: 16,
            vertical: 14
        },
        onItemClick: {
            toggleDataSeries: true
        },
        onItemHover: {
            highlightDataSeries: true
        },
    },
    tooltip: {
        enabled: true,
        shared: true,
        followCursor: false,
        intersect: false,
        inverseOrder: false,
        style: {
            fontSize: '12px',
        },
    },
    grid: {
        xaxis: {
            lines: {
                show: false
            }
        },
        yaxis: {
            lines: {
                show: true,
            },
        },
    },
    direction: 'rtl'
};

(new ApexCharts(document.querySelector("#chart-small"), optionsSmall)).render();
