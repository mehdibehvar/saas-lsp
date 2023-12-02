import ApexCharts from "apexcharts";
import { fa_local } from "../configs/apexcharts";
import { generateDayWiseTimeSeries } from "../configs/apexcharts";


    var radar_chart_options = {
        series: [
    
            {
                name: "مدل شایستگی",
                data: [95, 77, 89, 100],
                color: 'rgba(18,115,235,.5)'
            },
            {
                name: "شایستگی کارمند",
                data: [66, 90, 100, 79],
                color: 'rgba(252,161,32,.5)'
            },
        ],
        chart: {
            height: 400,
            type: 'radar',
            dropShadow: {
                enabled: false,
                blur: 1,
                left: 1,
                top: 1
            },
            fontFamily: "'iransansxv', tahoma",
        },
        title: {
            text: ''
        },
        stroke: {
            width: 2
        },
        fill: {
            opacity: 0.5,
        },
        markers: {
            size: 5,
            colors: ['#1273EB', '#FCA120'],
            hover: {
                size: 10
            }
        },
        xaxis: {
            categories: ["مدیریت", "تخصص", "شخصیت", "مهارت"],
            labels: {
                style: {
                    fontSize: '14px',
                    color: '#00000',
                    fontFamily: "'iransansxv', tahoma",
                },
              
            },
       
        },
        yaxis: {
            show: true,
            tickAmount: 5,
            min: 0,
            max: 100,
        },
        legend: {
            show: true,
            position: 'top',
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
    
    var radar_chart = new ApexCharts(document.querySelector("#position-radar-chart"), radar_chart_options);
    radar_chart.render();

