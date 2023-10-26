/////crm crm_myPursuit_statistics chart
const dateSample=[
    "۰۵ خرداد ۱۴۰۱",
    "۱۱ خرداد ۱۴۰۱",
    "۱۹ خرداد ۱۴۰۱",
    "۰۲ تیر ۱۴۰۱",
    "۱۵ تیر ۱۴۰۱",
    "۱۷ تیر ۱۴۰۱",
    "۳۱ تیر ۱۴۰۱",
    "۰۱ مرداد ۱۴۰۱",
    "۰۲ مرداد ۱۴۰۱",
    "۰۶ مرداد ۱۴۰۱",
    "۱۵ مرداد ۱۴۰۱",
    "۲۶ مرداد ۱۴۰۱",
]
const buyNum=[...Array(12).keys()].map(i=> Math.floor(Math.random() * (20)) + 1)
let chart_widget__crm_myPursuit_statistics_options = {
    series: [{
        name: 'فروش',
        type: 'column',
        data: [7.8, 5, 4.1, 6.7, 13, 4.1, 8.9, 10, 15, 12, 9.5, 4.7]
    }, {
        name: 'تعداد خرید',
        type: 'line',
        data: buyNum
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
                    return ": "+ val + " میلیون"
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
    labels: dateSample,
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
let chart_widget__crm_myPursuit_statistics = new ApexCharts(document.querySelector("#chart_widget__crm_myPursuit_statistics"), chart_widget__crm_myPursuit_statistics_options);
chart_widget__crm_myPursuit_statistics.render();

//////crm time activity chart
let chart_widget__crm_time_activity_options = {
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
        data: [7, 8, 10, 20, 6, 7, 18, 10, 7, 6, 7, 6]
    },
    ],
    xaxis: {
        type: "string",
        categories: dateSample,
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
var chart_widget__crm_time_activity = new ApexCharts(document.querySelector("#chart_widget__crm_time_activity"), chart_widget__crm_time_activity_options);
chart_widget__crm_time_activity.render();

////mentor scatter dateTime chart
let chart_widget__mentor_time_activity_options = {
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
        data: [7, 8, 10, 20, 6, 7, 18, 10, 7, 6, 7, 6]
    },
        {
            name: 'ip',
            data: [12, 20, 16, 12, 15, 12, 13, 16, 12, 15, 12, 15, ]
        },
        {
            name: 'لایک',
            data: [7, 19, 16, 16, 19, 17, 19, 16, 16, 19, 17, 19]
        },
        {
            name: 'پاسخ',
            data: [20, 22, 21, 18, 21, 20, 22, 21, 23, 21, 23, 21]
        },

    ],
    xaxis: {
        type: "category",
        categories: dateSample,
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
var chart_widget__mentor_time_activity = new ApexCharts(document.querySelector("#chart_widget__mentor_time_activity"), chart_widget__mentor_time_activity_options);
chart_widget__mentor_time_activity.render();

//////teacher monthly mixed_charts_line////
let chart_widget__teacher_monthly_sale_options = {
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
    labels: dateSample,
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
let chart_widget__teacher_monthly_sale = new ApexCharts(document.querySelector("#chart_widget__teacher_monthly_sale"), chart_widget__teacher_monthly_sale_options);
chart_widget__teacher_monthly_sale.render();
