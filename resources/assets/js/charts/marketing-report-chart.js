import ApexCharts from "apexcharts";
import { fa_local } from "../configs/apexcharts";
import { generateDayWiseTimeSeries } from "../configs/apexcharts";

var marketing_report_chart_options = {
    series: [{
        name: "تعداد فروش",
        color: "#1273EB",
        data: [133, 221, 783, 2478, 554, 578]
    }, {
        name: "مبلغ فروش",
        color: "#838C95",
        data: [408, 547, 675, 734, 211, 2456]
    }],
    chart: {
        type: 'bar',
        height: 400,
        fontSize: '15px',
        fontFamily: 'iransansxv',
        fontWeight: 700

    },
    plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: '77%',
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
        categories: ["مرداد", "شهریور", "مهر", "آبان", "آذر", "دی"],
    },
    yaxis: {
        title: {
            text: ''
        }
    },
    fill: {
        opacity: 1
    },
    tooltip: {
        y: [
            {
                formatter: function (val) {
                    return val + "عدد"
                }
            },
            {
                formatter: function (val) {
                    return val + "میلیون ریال"
                }
            }
        ]
    },
    legend: {
        show: true,
        position: 'bottom',
        fontSize: '15px',
        fontFamily: 'iransansxv',
        fontWeight: 500,
        markers: {
            width: 16,
            height: 16,
            strokeWidth: 0,
            strokeColor: '#fff',
            fillColors: undefined,
            radius: 0,
            offsetX: 8,
            offsetY: 0,

        
        },
    }
};
var marketing_report_chart = new ApexCharts(document.querySelector("#marketing-report-chart"), marketing_report_chart_options);
marketing_report_chart.render();



