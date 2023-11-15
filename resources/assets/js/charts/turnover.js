import ApexCharts from "apexcharts";
import {fa_local} from "../configs/apexcharts";
import {generateDayWiseTimeSeries} from "../configs/apexcharts";




var turnover_options = {
    series: [{
        name: 'درآمد',
        color: "#26e7a5",
        data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
            min: 0,
            max: Math.floor(Math.random()*201)
        })
    }, {
        name: 'هزینه',
        color: "#FF4560",
        data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
            min: 0,
            max: Math.floor(Math.random()*201)
        })
    }],
    chart: {
        locales: [fa_local],
        defaultLocale: 'fa',
        type: 'bar',
        height: 350,
        fontFamily: 'iransansx-fanum',
    },
    plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: '55%',
            endingShape: 'rounded'
        },
    },
    dataLabels: {
        enabled: false
    },
    stroke: {
        show: true,
        width: 2,
        colors: ['transparent']
    },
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
        labels: {
            show: true,
            align: 'right',
            offsetX: -20,
            offsetY: 2,
            rotate: 0,
        },
    },
    fill: {
        type: 'gradient',
        gradient: {
            shade: "light",
            type: "vertical",
            shadeIntensity: 0,
            opacityFrom: 1,
            opacityTo: 0.2,
            stops: [0, 100]
        }
    },
    tooltip: {
        y: [
            {
                formatter: function (val) {
                    return ": "+ val + " میلیون"
                }
            }
            ,
            {
                formatter: function (val) {
                    return ": "+ val + " میلیون"
                }
            }
        ]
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
var turnover = new ApexCharts(document.querySelector("#turnover"), turnover_options);
turnover.render();



