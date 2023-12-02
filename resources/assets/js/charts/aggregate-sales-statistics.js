import ApexCharts from "apexcharts";
import {fa_local} from "../configs/apexcharts";
import {generateDayWiseTimeSeries} from "../configs/apexcharts";

var aggregate_sales_statistics_options = {
    series: [{
        name: 'فروشگاه',
        color: '#008ffb',
        data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
            min: 0,
            max: 1
})
}, {
    name: 'دوره‌ آموزشی ویدیویی',
        color: '#00e396',
        data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
        min: 0,
        max: 2
})
}, {
    name: 'دوره‌ آموزشی هاروارد',
        color: '#feb019',
        data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
        min: 0,
        max: 3
})
}],
chart: {
    locales: [fa_local],
        defaultLocale: 'fa',
        fontFamily: 'iransansx-fanum',
        type: 'bar',
        height: 350,
        stacked: true,
        toolbar: {
        show: true
    },
    zoom: {
        enabled: true
    }
},
plotOptions: {
    bar: {
        horizontal: false,
            dataLabels: {
            total: {
                enabled: true,
                    offsetX: 0,
                    offsetY: -10,
                    style: {
                    fontSize: '13px',
                        fontWeight: 900,
                        marginBottom: '20px',
                }
            }
        }
    },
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
};
var aggregate_sales_statistics = new ApexCharts(document.querySelector("#aggregate_sales_statistics"), aggregate_sales_statistics_options);
aggregate_sales_statistics.render();
