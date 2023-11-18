import ApexCharts from "apexcharts";
import {fa_local} from "../configs/apexcharts";
import {generateDayWiseTimeSeries} from "../configs/apexcharts";


var crm_follow_up_statistics_options = {

    series: [{
        name: 'کاربران',
        color: "#269ffb",
        data: generateDayWiseTimeSeries(new Date("2019-01-01").getTime(), 12, {
            min: 0,
            max: Math.floor(Math.random()*201)
        })
    }, {
        name: 'لیدها',
        color: "#26e7a5",
        data: generateDayWiseTimeSeries(new Date("2019-01-01").getTime(), 12, {
            min: 0,
            max: Math.floor(Math.random()*201)
        })
    }],
    chart: {
        locales: [fa_local],
        defaultLocale: 'fa',
        height: 350,
        type: 'area',
        fontFamily: 'iransansx-fanum',
    },
    dataLabels: {
        enabled: false
    },
    stroke: {
        curve: 'smooth'
    },
    xaxis: {
        type: 'datetime',
        min: new Date('2019-01-01').getTime(),
        labels: {
            datetimeFormatter: {
                year: 'yyyy',
                month: 'MMM \'yy',
                day: 'dd MMM',
                hour: 'HH:mm'
            }
        }
    },
    yaxis: {
        show: true,
        showAlways: true,
        showForNullSeries: true,
        labels: {
            show: true,
            align: 'right',
            offsetX: -20,
            offsetY: 2,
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
            vertical: 20
        },
        onItemClick: {
            toggleDataSeries: true
        },
        onItemHover: {
            highlightDataSeries: true
        },
    }
};
var crm_follow_up_statistics = new ApexCharts(document.querySelector("#crm_follow_up_statistics"), crm_follow_up_statistics_options);
crm_follow_up_statistics.render();

