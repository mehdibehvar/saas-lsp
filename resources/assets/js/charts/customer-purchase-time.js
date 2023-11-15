import ApexCharts from "apexcharts";
import {fa_local} from "../configs/apexcharts";
import {generateDayWiseTimeSeries} from "../configs/apexcharts";


var customer_purchase_time_options = {
    chart: {
        locales: [fa_local],
        defaultLocale: 'fa',
        fontFamily: 'iransansx-fanum',
        type: 'scatter',
        height: 550,
        zoom: {
            enabled: false,
            type: "xy"
        },
        toolbar: {
            show: false
        }
    },
    series: [
        {
            name: 'دوره آموزشی ویدیویی',
            color: "#269ffb",
            data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                min: 0,
                max: Math.floor(Math.random()*201)
            })
        },
        {
            name: 'دوره آموزشی هاروارد',
            color: "#26e7a5",
            data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                min: 0,
                max: Math.floor(Math.random()*201)
            })
        },
        {
            name: 'محصول فروشگاهی',
            color: "#FEB019",
            data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                min: 0,
                max: Math.floor(Math.random()*201)
            })
        },
    ],
    xaxis: {
        type: 'datetime',
        min: new Date('2023-05-31').getTime(),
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
        tickAmount: 24,
        min: 0,
        max: 24,
        labels: {
            show: true,
            align: 'center',
            offsetX: -14,
            offsetY: 2,
            rotate: 0,
        },
    },
    grid: {
        xaxis: {
            lines: {
                show: true
            }
        },
        yaxis: {
            lines: {
                show: true,
            },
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
    markers: {
        size: 6,
        strokeColors: '#fff',
        strokeWidth: 2,
        strokeOpacity: 0.9,
        strokeDashArray: 0,
        fillOpacity: 1,
        shape: "circle",
        radius: 3,
        showNullDataPoints: true,
        hover: {
            size: 15
        }
    }
};
var customer_purchase_time = new ApexCharts(document.querySelector("#customer_purchase_time"), customer_purchase_time_options);
customer_purchase_time.render();


