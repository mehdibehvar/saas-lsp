import ApexCharts from "apexcharts";
import {fa_local} from "../configs/apexcharts";
import {generateDayWiseTimeSeries} from "../configs/apexcharts";
/////crm crm_myPursuit_statistics chart
const dailyPursuitData = JSON.parse(document.getElementById('chartCrmDailyPursuit')
    .dataset.json);
let chartCrmDailyPursuit_options = {
    series: [{
        name: 'فروش',
        type: 'column',
        data: dailyPursuitData.sales,
    }, {
        name: 'تعداد خرید',
        type: 'line',
        data: dailyPursuitData.buyNumber,
    }],
    chart: {
        height: 350,
        type: 'line',
        fontFamily: 'iransansxv',
        locales: [fa_local],
        defaultLocale: 'fa',
        toolbar: {
            show: true,
        },
        zoom: {
            enabled: true
        },
    },
    stroke: {
        width: [0, 4]
    },
    title: {
        // text: ''
    },
    dataLabels: {
        enabled: true,
        enabledOnSeries: [1]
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
                    return ": "+ val + " عدد "
                }
            }
        ]
    },
    legend: {
        show: true,
        showForSingleSeries: false,
        showForNullSeries: true,
        showForZeroSeries: true,
        position: 'bottom',
        horizontalAlign: 'center',
        floating: false,
        fontSize: '14px',
        fontFamily: 'iransansxv, Arial',
        fontWeight: 400,
        formatter: undefined,
        inverseOrder: false,
        width: undefined,
        height: undefined,
        display: 'flex',
        flexDirection: 'row-reverse',
        tooltipHoverFormatter: undefined,
        customLegendItems: [],
        offsetX: 0,
        offsetY: 0,
        labels: {
            colors: undefined,
            useSeriesColors: false
        },
        markers: {
            width: 12,
            height: 12,
            strokeWidth: 0,
            strokeColor: '#fff',
            fillColors: undefined,
            radius: 12,
            customHTML: undefined,
            onClick: undefined,
            offsetX: 5,
            offsetY: 0
        },
        itemMargin: {
            horizontal: 5,
            vertical: 8
        },
        onItemClick: {
            toggleDataSeries: true
        },
        onItemHover: {
            highlightDataSeries: true
        },
    },
    labels: dailyPursuitData.date,
xaxis: {
    type: 'string'
},
yaxis: [{
    title: {
        // text: 'Website Blog',
    },

}, {
    opposite: true,
    title: {
        // text: 'Social Media'
    }
}]
};
let chartCrmDailyPursuit = new ApexCharts(document.querySelector("#chartCrmDailyPursuit"), chartCrmDailyPursuit_options);
chartCrmDailyPursuit.render();

//////crm time activity chart
const crmActivityData = JSON.parse(document.getElementById('chartCrmTimeActivity').dataset.json);
let chartCrmTimeActivity_options = {
    colors: ["#2679d5", "#d9b42d", "#05e293"],
    chart: {
        type: 'scatter',
        height: 350,
        fontFamily: 'iransansxv',
        locales: [fa_local],
        defaultLocale: 'fa',
        zoom: {
            enabled: true,
            type: "xy"
        },
        toolbar: {
            show: true
        }
    },
    series: [{
        name: 'فعالیت',
        data: crmActivityData.timeActivity,
    },
    ],
    xaxis: {
        type: "string",
        categories: crmActivityData.date,
        tickAmount: 12,
        tickPlacement: 'between',
},
yaxis: {
    show: true,
        showAlways: true,
        showForNullSeries: true,
        tickAmount: 8,
        max: 24,
        min: 0,
        labels: {
        show: true,
            align: 'right',
            offsetX: -14,
            offsetY: 2,
            rotate: 0,

    },
},
tooltip: {
    y: [
        {
            formatter: function (val) {
                return ": "+ val + " ساعت"
            }
        }
        ,
        {
            formatter: function (val) {
                return ": "+ val + " ساعت"
            }
        }
    ],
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
}
};
var chartCrmTimeActivity = new ApexCharts(document.querySelector("#chartCrmTimeActivity"), chartCrmTimeActivity_options);
chartCrmTimeActivity.render();

////mentor scatter dateTime chart
const mentorTimeActivityData=JSON.parse(document.getElementById("chartMentorTimeActivity").dataset.json);
let chartMentorTimeActivity_options = {
    colors: ["#2679d5", "#d9b42d", "#05e293", "#a492e0"],
    chart: {
        type: 'scatter',
        height: 350,
        fontFamily: 'iransansxv',
        locales: [fa_local],
        defaultLocale: 'fa',
        zoom: {
            enabled: true,
            type: "xy"
        },
        toolbar: {
            show: true
        }
    },
    series: [{
        name: 'xp',
        data: mentorTimeActivityData.xpData,
    },
        {
            name: 'ip',
            data: mentorTimeActivityData.ipData,
        },
        {
            name: 'لایک',
            data: mentorTimeActivityData.likesData
        },
        {
            name: 'پاسخ',
            data: mentorTimeActivityData.answersData
        },

    ],
    xaxis: {
        type: "category",
        categories: crmActivityData.date,
tickAmount: 8,
    tickPlacement: 'between',
},
yaxis: {
    show: true,
        showAlways: true,
        showForNullSeries: true,
        tickAmount: 8,
        max: 24,
        min: 0,
        labels: {
        show: true,
            align: 'right',
            offsetX: -14,
            offsetY: 2,
            rotate: 0,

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
}
};
var chartMentorTimeActivity = new ApexCharts(document.querySelector("#chartMentorTimeActivity"), chartMentorTimeActivity_options);
chartMentorTimeActivity.render();

//////teacher monthly mixed_charts_line////
const teacherMonthlySaleData=JSON.parse(document.getElementById('chartTeacherMonthlySale').dataset.json)
let chartTeacherMonthlySale_options = {
    series: [{
        name: 'فروش ماه',
        type: 'column',
        data: [44, 50, 41, 67, 22, 41, 20, 35, 75, 32, 25, 16]
    }, {
        name: 'تعداد دانشجو',
        type: 'line',
        data: [123, 142, 15, 127, 143, 202, 117, 131, 122, 70, 112, 106]
    }],
    chart: {
        height: 350,
        type: 'line',
        fontFamily: 'iransansxv',
        locales: [fa_local],
        defaultLocale: 'fa',
        toolbar: {
            show: true,
        },
        zoom: {
            enabled: true
        },
    },
    stroke: {
        width: [0, 4]
    },
    title: {
        // text: ''
    },
    dataLabels: {
        enabled: true,
        enabledOnSeries: [1]
    },
    legend: {
        show: true,
        showForSingleSeries: false,
        showForNullSeries: true,
        showForZeroSeries: true,
        position: 'bottom',
        horizontalAlign: 'center',
        floating: false,
        fontSize: '14px',
        fontFamily: 'iransansxv, Arial',
        fontWeight: 400,
        formatter: undefined,
        inverseOrder: false,
        width: undefined,
        height: undefined,
        display: 'flex',
        flexDirection: 'row-reverse',
        tooltipHoverFormatter: undefined,
        customLegendItems: [],
        offsetX: 0,
        offsetY: 0,
        labels: {
            colors: undefined,
            useSeriesColors: false
        },
        markers: {
            width: 12,
            height: 12,
            strokeWidth: 0,
            strokeColor: '#fff',
            fillColors: undefined,
            radius: 12,
            customHTML: undefined,
            onClick: undefined,
            offsetX: 5,
            offsetY: 0
        },
        itemMargin: {
            horizontal: 5,
            vertical: 8
        },
        onItemClick: {
            toggleDataSeries: true
        },
        onItemHover: {
            highlightDataSeries: true
        },
    },
    labels: dailyPursuitData.date,
xaxis: {
    type: 'string'
},
yaxis: [{
    title: {
        // text: 'Website Blog',
    },

}, {
    opposite: true,
    title: {
        // text: 'Social Media'
    }
}]
};
let chartTeacherMonthlySale = new ApexCharts(document.querySelector("#chartTeacherMonthlySale"), chartTeacherMonthlySale_options);
chartTeacherMonthlySale.render();

///////teacher courses sale chart
const teacherCoursesSaleData=JSON.parse(document.getElementById('chartTeacherCourseSale').dataset.json)
const chartData = [{
    name: 'java',
    data: 3000000
},
    {
        name: 'php',
        data: 2000000
    },
    {
        name: 'Go',
        data: 1000000
    },
    {
        name: 'python',
        data: 13000000
    },
    {
        name: 'C++',
        data: 5000000
    },
    {
        name: 'laravel',
        data: 4000000
    },
    {
        name: 'javascript',
        data: 5000000
    },
];

let chartTeacherCourseSale_options = {
    labels: chartData.map(item => item.name),
    series: chartData.map(item => item.data),

    chart: {
        type: 'pie',
        locales: [fa_local],
        defaultLocale: 'fa',
        fontFamily: 'iransansx-fanum',
        height: 350,
        stacked: true,
        toolbar: {
            show: true
        },
        zoom: {
            enabled: true
        },
    },
    stroke: {
        colors: ['#fff']
    },
    fill: {
        opacity: 0.8
    },

    legend: {
        show: true,
        showForSingleSeries: false,
        showForNullSeries: true,
        showForZeroSeries: true,
        position: 'right',
        horizontalAlign: 'center',
        floating: false,
        fontSize: '14px',
        fontFamily: 'Helvetica, Arial',
        fontWeight: 400,
        formatter: undefined,
        inverseOrder: false,
        width: undefined,
        height: undefined,
        display: 'flex',
        flexDirection: 'row-reverse',
        tooltipHoverFormatter: undefined,
        customLegendItems: [],
        offsetX: 0,
        offsetY: 0,
        labels: {
            colors: undefined,
            useSeriesColors: false,
            fontFamily: 'iransansx-fanum'
        },
        markers: {
            width: 12,
            height: 12,
            strokeWidth: 0,
            strokeColor: '#fff',
            fillColors: undefined,
            radius: 12,
            customHTML: '',
            onClick: undefined,
            offsetX: 5,
            offsetY: 0
        },
        itemMargin: {
            horizontal: 5,
            vertical: 0
        },
        onItemClick: {
            toggleDataSeries: true
        },
        onItemHover: {
            highlightDataSeries: true
        },
    },
};
let chartTeacherCourseSale = new ApexCharts(document.querySelector("#chartTeacherCourseSale"), chartTeacherCourseSale_options);
chartTeacherCourseSale.render();
