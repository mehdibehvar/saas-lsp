
import ApexCharts from "apexcharts";
import {fa_local} from "../configs/apexcharts";
import {generateDayWiseTimeSeries} from "../configs/apexcharts";

$(function ($) {
    var chart_activity_opdtions = {
        // title: {
        //     text: 'بازه زمانی گزارش از تاریخ ثبت‌نام دانشجو می‌باشد',
        //     align: 'center',
        //     margin: 10,
        //     offsetX: 0,
        //     offsetY: 0,
        //     floating: false,
        //     style: {
        //         fontSize:  '14px',
        //         fontWeight:  'bold',
        //         fontFamily:  undefined,
        //         color:  '#263238'
        //     },
        // },
        colors: ["#2679d5", "#d9b42d", "#05e293", "#a492e0", "#ff5971"],
        chart: {
            fontFamily: 'var(--base-font-family)',
            type: 'scatter',
            height: 350,
            zoom: {
                enabled: false,
                type: "xy"
            },
            toolbar: {
                show: false
            }
        },
        series: [
            { name: 'صبح', data: [7, 8, 10, 7, 6,7, 8, 10, 7, 6, 7, 6] },
            { name: 'ظهر', data: [12,13,16,12,15,12,13,16,12,15,12,15,] },
            { name: 'عصر', data: [17,19,16,16,19,17,19,16,16,19,17,19 ] },
            { name: 'شب', data: [20,22,21,23,21,20,22,21,23,21,23,21] },
            { name: 'نیمه شب', data: [ 1,4,2,5,3,1,4,2,5,3,4,4] },
        ],
        xaxis: {
            type: "category",
            categories: [
                "فروردین",
                "اردیبهشت",
                "خرداد",
                "تیر",
                "مرداد",
                "شهریور",
                "مهر",
                "آبان",
                "آذر",
                "دی",
                "بهمن",
                "اسفند"
            ],
            tickAmount: 12,
            tickPlacement: 'between'
        },
        yaxis: {
            show: true,
            showAlways: true,
            showForNullSeries: true,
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
    var chart_actidvity = new ApexCharts(document.querySelector("#chart_dactivity"), chart_activity_opdtions);
    chart_actidvity.render();


    var chart_activity_options = {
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
                name: 'صبح',
                color: "#269ffb",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                    min: 0,
                    max:  Math.floor(Math.random()*25)
                })
            },
            {
                name: 'ظهر',
                color: "#FEB019",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                    min: 0,
                    max:  Math.floor(Math.random()*25)
                })
            },
            {
                name: 'عصر',
                color: "#26e7a5",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                    min: 0,
                    max:  Math.floor(Math.random()*25)
                })
            },
            {
                name: 'شب',
                color: "#a492e0",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                    min: 0,
                    max:  Math.floor(Math.random()*25)
                })
            },
            {
                name: 'نیمه شب',
                color: "#ff5971",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                    min: 0,
                    max:  Math.floor(Math.random()*25)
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
    var chart_activity = new ApexCharts(document.querySelector("#chart_activity"), chart_activity_options);
    chart_activity.render();
});
