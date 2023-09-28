@extends('layouts.base')
@section('title', 'Charts')
@section('header')
@endsection
@section('content')
    <div class="dash-content">
        <section class="transparent">
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">Scatter – Datetime</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="scatter_datetime"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">stepline</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="stepline"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">line with data labels</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="line_with_data_labels"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">spline</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="spline"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">dumbbell chart options</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="dumbbell_chart"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">stacked columns</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="stacked_columns"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">column charts basic</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="column_charts_basic"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">column with markers</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="column_with_markers"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">Stacked bars 100</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="Stacked_bars_100"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">stacked bar</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="stacked_bar"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">bar with markers</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="bar_with_markers"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">mixed charts line column</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="mixed_charts_line_column"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">heatmap charts basic</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="heatmap_charts_basic"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">heatmap charts rounded</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="heatmap_charts_rounded"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">radial bar charts multiple</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="radial_bar_charts_multiple"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">radial bar charts custom angle circle</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="radial_bar_charts_custom_angle_circle"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">pie charts simple donut</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div class="row">
                        <div class="col-lg-5">
                            <div id="pie_charts_simple_donut"></div>
                        </div>
                    </div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">radar charts basic</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="radar_charts_basic"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">radar multiple series</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="radar_multiple_series"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">polar area charts basic</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div class="row">
                        <div class="col-lg-7">
                            <div id="polar_area_charts_basic"></div>
                        </div>
                    </div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">line charts missing null values</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="line_charts_missing_null_values"></div>
                </div>
            </section>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::apexcharts')
    <script>
        $(document).ready(function ($) {

            var scatter_datetime_options = {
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
            var scatter_datetime = new ApexCharts(document.querySelector("#scatter_datetime"), scatter_datetime_options);
            scatter_datetime.render();

            var stepline_options = {
                series: [{
                    data: [34, 44, 54, 21, 12, 43, 33, 23, 66, 66, 58]
                }],
                chart: {
                    type: 'line',
                    height: 350
                },
                stroke: {
                    curve: 'stepline',
                },
                dataLabels: {
                    enabled: false
                },
                title: {
                    text: 'Stepline Chart',
                    align: 'left'
                },
                markers: {
                    hover: {
                        sizeOffset: 4
                    }
                }
            };
            var stepline = new ApexCharts(document.querySelector("#stepline"), stepline_options);
            stepline.render();

            var line_with_data_labels_options = {
                series: [
                    {
                        name: "High - 2013",
                        data: [28, 29, 33, 36, 32, 32, 33]
                    },
                    {
                        name: "Low - 2013",
                        data: [12, 11, 14, 18, 17, 13, 13]
                    }
                ],
                chart: {
                    height: 350,
                    type: 'line',
                    dropShadow: {
                        enabled: true,
                        color: '#000',
                        top: 18,
                        left: 7,
                        blur: 10,
                        opacity: 0.2
                    },
                    toolbar: {
                        show: false
                    }
                },
                colors: ['#77B6EA', '#545454'],
                dataLabels: {
                    enabled: true,
                },
                stroke: {
                    curve: 'smooth'
                },
                title: {
                    text: 'Average High & Low Temperature',
                    align: 'left'
                },
                grid: {
                    borderColor: '#e7e7e7',
                    row: {
                        colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
                        opacity: 0.5
                    },
                },
                markers: {
                    size: 1
                },
                xaxis: {
                    categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                    title: {
                        text: 'Month'
                    }
                },
                yaxis: {
                    title: {
                        text: 'Temperature'
                    },
                    min: 5,
                    max: 40
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right',
                    floating: true,
                    offsetY: -25,
                    offsetX: -5
                }
            };
            var line_with_data_labels = new ApexCharts(document.querySelector("#line_with_data_labels"), line_with_data_labels_options);
            line_with_data_labels.render();

            var spline_options = {
                series: [{
                    name: 'series1',
                    data: [31, 40, 28, 51, 42, 109, 100]
                }, {
                    name: 'series2',
                    data: [11, 32, 45, 32, 34, 52, 41]
                }],
                chart: {
                    height: 350,
                    type: 'area'
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth'
                },
                xaxis: {
                    type: 'datetime',
                    categories: ["2018-09-19T00:00:00.000Z", "2018-09-19T01:30:00.000Z", "2018-09-19T02:30:00.000Z", "2018-09-19T03:30:00.000Z", "2018-09-19T04:30:00.000Z", "2018-09-19T05:30:00.000Z", "2018-09-19T06:30:00.000Z"]
                },
                tooltip: {
                    x: {
                        format: 'dd/MM/yy HH:mm'
                    },
                },
            };
            var spline = new ApexCharts(document.querySelector("#spline"), spline_options);
            spline.render();

            var stacked_columns_options = {
                series: [{
                    name: 'PRODUCT A',
                    data: [44, 55, 41, 67, 22, 43]
                }, {
                    name: 'PRODUCT B',
                    data: [13, 23, 20, 8, 13, 27]
                }, {
                    name: 'PRODUCT C',
                    data: [11, 17, 15, 15, 21, 14]
                }, {
                    name: 'PRODUCT D',
                    data: [21, 7, 25, 13, 22, 8]
                }],
                chart: {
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
                responsive: [{
                    breakpoint: 480,
                    options: {
                        legend: {
                            position: 'bottom',
                            offsetX: -10,
                            offsetY: 0
                        }
                    }
                }],
                plotOptions: {
                    bar: {
                        horizontal: false,
                        borderRadius: 10,
                        dataLabels: {
                            total: {
                                enabled: true,
                                style: {
                                    fontSize: '13px',
                                    fontWeight: 900
                                }
                            }
                        }
                    },
                },
                xaxis: {
                    type: 'datetime',
                    categories: ['01/01/2011 GMT', '01/02/2011 GMT', '01/03/2011 GMT', '01/04/2011 GMT',
                        '01/05/2011 GMT', '01/06/2011 GMT'
                    ],
                },
                legend: {
                    position: 'right',
                    offsetY: 40
                },
                fill: {
                    opacity: 1
                }
            };
            var stacked_columns = new ApexCharts(document.querySelector("#stacked_columns"), stacked_columns_options);
            stacked_columns.render();

            var column_charts_basic_options = {
                series: [{
                    name: 'Net Profit',
                    data: [44, 55, 57, 56, 61, 58, 63, 60, 66]
                }, {
                    name: 'Revenue',
                    data: [76, 85, 101, 98, 87, 105, 91, 114, 94]
                }, {
                    name: 'Free Cash Flow',
                    data: [35, 41, 36, 26, 45, 48, 52, 53, 41]
                }],
                chart: {
                    type: 'bar',
                    height: 350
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
                    categories: ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'],
                },
                yaxis: {
                    title: {
                        text: '$ (thousands)'
                    }
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return "$ " + val + " thousands"
                        }
                    }
                }
            };
            var column_charts_basic = new ApexCharts(document.querySelector("#column_charts_basic"), column_charts_basic_options);
            column_charts_basic.render();

            var column_with_markers_options = {
                series: [
                    {
                        name: 'Actual',
                        data: [
                            {
                                x: '2011',
                                y: 1292,
                                goals: [
                                    {
                                        name: 'Expected',
                                        value: 1400,
                                        strokeHeight: 5,
                                        strokeColor: '#775DD0'
                                    }
                                ]
                            },
                            {
                                x: '2012',
                                y: 4432,
                                goals: [
                                    {
                                        name: 'Expected',
                                        value: 5400,
                                        strokeHeight: 5,
                                        strokeColor: '#775DD0'
                                    }
                                ]
                            },
                            {
                                x: '2013',
                                y: 5423,
                                goals: [
                                    {
                                        name: 'Expected',
                                        value: 5200,
                                        strokeHeight: 5,
                                        strokeColor: '#775DD0'
                                    }
                                ]
                            },
                            {
                                x: '2014',
                                y: 6653,
                                goals: [
                                    {
                                        name: 'Expected',
                                        value: 6500,
                                        strokeHeight: 5,
                                        strokeColor: '#775DD0'
                                    }
                                ]
                            },
                            {
                                x: '2015',
                                y: 8133,
                                goals: [
                                    {
                                        name: 'Expected',
                                        value: 6600,
                                        strokeHeight: 13,
                                        strokeWidth: 0,
                                        strokeLineCap: 'round',
                                        strokeColor: '#775DD0'
                                    }
                                ]
                            },
                            {
                                x: '2016',
                                y: 7132,
                                goals: [
                                    {
                                        name: 'Expected',
                                        value: 7500,
                                        strokeHeight: 5,
                                        strokeColor: '#775DD0'
                                    }
                                ]
                            },
                            {
                                x: '2017',
                                y: 7332,
                                goals: [
                                    {
                                        name: 'Expected',
                                        value: 8700,
                                        strokeHeight: 5,
                                        strokeColor: '#775DD0'
                                    }
                                ]
                            },
                            {
                                x: '2018',
                                y: 6553,
                                goals: [
                                    {
                                        name: 'Expected',
                                        value: 7300,
                                        strokeHeight: 2,
                                        strokeDashArray: 2,
                                        strokeColor: '#775DD0'
                                    }
                                ]
                            }
                        ]
                    }
                ],
                chart: {
                    height: 350,
                    type: 'bar'
                },
                plotOptions: {
                    bar: {
                        columnWidth: '60%'
                    }
                },
                colors: ['#00E396'],
                dataLabels: {
                    enabled: false
                },
                legend: {
                    show: true,
                    showForSingleSeries: true,
                    customLegendItems: ['Actual', 'Expected'],
                    markers: {
                        fillColors: ['#00E396', '#775DD0']
                    }
                }
            };
            var column_with_markers = new ApexCharts(document.querySelector("#column_with_markers"), column_with_markers_options);
            column_with_markers.render();

            var Stacked_bars_100_options = {
                series: [{
                    name: 'Marine Sprite',
                    data: [44, 55, 41, 37, 22, 43, 21]
                }, {
                    name: 'Striking Calf',
                    data: [53, 32, 33, 52, 13, 43, 32]
                }, {
                    name: 'Tank Picture',
                    data: [12, 17, 11, 9, 15, 11, 20]
                }, {
                    name: 'Bucket Slope',
                    data: [9, 7, 5, 8, 6, 9, 4]
                }, {
                    name: 'Reborn Kid',
                    data: [25, 12, 19, 32, 25, 24, 10]
                }],
                chart: {
                    type: 'bar',
                    height: 350,
                    stacked: true,
                    stackType: '100%'
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                    },
                },
                stroke: {
                    width: 1,
                    colors: ['#fff']
                },
                title: {
                    text: '100% Stacked Bar'
                },
                xaxis: {
                    categories: [2008, 2009, 2010, 2011, 2012, 2013, 2014],
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + "K"
                        }
                    }
                },
                fill: {
                    opacity: 1

                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'left',
                    offsetX: 40
                }
            };
            var Stacked_bars_100 = new ApexCharts(document.querySelector("#Stacked_bars_100"), Stacked_bars_100_options);
            Stacked_bars_100.render();

            var stacked_bar_options = {
                series: [{
                    name: 'Marine Sprite',
                    data: [44, 55, 41, 37, 22, 43, 21]
                }, {
                    name: 'Striking Calf',
                    data: [53, 32, 33, 52, 13, 43, 32]
                }, {
                    name: 'Tank Picture',
                    data: [12, 17, 11, 9, 15, 11, 20]
                }, {
                    name: 'Bucket Slope',
                    data: [9, 7, 5, 8, 6, 9, 4]
                }, {
                    name: 'Reborn Kid',
                    data: [25, 12, 19, 32, 25, 24, 10]
                }],
                chart: {
                    type: 'bar',
                    height: 350,
                    stacked: true,
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                        dataLabels: {
                            total: {
                                enabled: true,
                                offsetX: 0,
                                style: {
                                    fontSize: '13px',
                                    fontWeight: 900
                                }
                            }
                        }
                    },
                },
                stroke: {
                    width: 1,
                    colors: ['#fff']
                },
                title: {
                    text: 'Fiction Books Sales'
                },
                xaxis: {
                    categories: [2008, 2009, 2010, 2011, 2012, 2013, 2014],
                    labels: {
                        formatter: function (val) {
                            return val + "K"
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: undefined
                    },
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + "K"
                        }
                    }
                },
                fill: {
                    opacity: 1
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'left',
                    offsetX: 40
                }
            };
            var stacked_bar = new ApexCharts(document.querySelector("#stacked_bar"), stacked_bar_options);
            stacked_bar.render();

            var bar_with_markers_options = {
                series: [
                    {
                        name: 'Actual',
                        data: [
                            {
                                x: '2011',
                                y: 12,
                                goals: [
                                    {
                                        name: 'Expected',
                                        value: 14,
                                        strokeWidth: 2,
                                        strokeDashArray: 2,
                                        strokeColor: '#775DD0'
                                    }
                                ]
                            },
                            {
                                x: '2012',
                                y: 44,
                                goals: [
                                    {
                                        name: 'Expected',
                                        value: 54,
                                        strokeWidth: 5,
                                        strokeHeight: 10,
                                        strokeColor: '#775DD0'
                                    }
                                ]
                            },
                            {
                                x: '2013',
                                y: 54,
                                goals: [
                                    {
                                        name: 'Expected',
                                        value: 52,
                                        strokeWidth: 10,
                                        strokeHeight: 0,
                                        strokeLineCap: 'round',
                                        strokeColor: '#775DD0'
                                    }
                                ]
                            },
                            {
                                x: '2014',
                                y: 66,
                                goals: [
                                    {
                                        name: 'Expected',
                                        value: 61,
                                        strokeWidth: 10,
                                        strokeHeight: 0,
                                        strokeLineCap: 'round',
                                        strokeColor: '#775DD0'
                                    }
                                ]
                            },
                            {
                                x: '2015',
                                y: 81,
                                goals: [
                                    {
                                        name: 'Expected',
                                        value: 66,
                                        strokeWidth: 10,
                                        strokeHeight: 0,
                                        strokeLineCap: 'round',
                                        strokeColor: '#775DD0'
                                    }
                                ]
                            },
                            {
                                x: '2016',
                                y: 67,
                                goals: [
                                    {
                                        name: 'Expected',
                                        value: 70,
                                        strokeWidth: 5,
                                        strokeHeight: 10,
                                        strokeColor: '#775DD0'
                                    }
                                ]
                            }
                        ]
                    }
                ],
                chart: {
                    height: 350,
                    type: 'bar'
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                    }
                },
                colors: ['#00E396'],
                dataLabels: {
                    formatter: function(val, opt) {
                        const goals =
                            opt.w.config.series[opt.seriesIndex].data[opt.dataPointIndex]
                                .goals

                        if (goals && goals.length) {
                            return `${val} / ${goals[0].value}`
                        }
                        return val
                    }
                },
                legend: {
                    show: true,
                    showForSingleSeries: true,
                    customLegendItems: ['Actual', 'Expected'],
                    markers: {
                        fillColors: ['#00E396', '#775DD0']
                    }
                }
            };
            var bar_with_markers = new ApexCharts(document.querySelector("#bar_with_markers"), bar_with_markers_options);
            bar_with_markers.render();

            var mixed_charts_line_column_options = {
                series: [{
                    name: 'Website Blog',
                    type: 'column',
                    data: [440, 505, 414, 671, 227, 413, 201, 352, 752, 320, 257, 160]
                }, {
                    name: 'Social Media',
                    type: 'line',
                    data: [23, 42, 35, 27, 43, 22, 17, 31, 22, 22, 12, 16]
                }],
                chart: {
                    height: 350,
                    type: 'line',
                },
                stroke: {
                    width: [0, 4]
                },
                title: {
                    text: 'Traffic Sources'
                },
                dataLabels: {
                    enabled: true,
                    enabledOnSeries: [1]
                },
                labels: ['01 Jan 2001', '02 Jan 2001', '03 Jan 2001', '04 Jan 2001', '05 Jan 2001', '06 Jan 2001', '07 Jan 2001', '08 Jan 2001', '09 Jan 2001', '10 Jan 2001', '11 Jan 2001', '12 Jan 2001'],
                xaxis: {
                    type: 'datetime'
                },
                yaxis: [{
                    title: {
                        text: 'Website Blog',
                    },

                }, {
                    opposite: true,
                    title: {
                        text: 'Social Media'
                    }
                }]
            };
            var mixed_charts_line_column = new ApexCharts(document.querySelector("#mixed_charts_line_column"), mixed_charts_line_column_options);
            mixed_charts_line_column.render();

            var heatmap_charts_basic_options = {
                series: [{
                    name: 'Metric1',
                    data: generateData(18, {
                        min: 0,
                        max: 90
                    })
                },
                    {
                        name: 'Metric2',
                        data: generateData(18, {
                            min: 0,
                            max: 90
                        })
                    },
                    {
                        name: 'Metric3',
                        data: generateData(18, {
                            min: 0,
                            max: 90
                        })
                    },
                    {
                        name: 'Metric4',
                        data: generateData(18, {
                            min: 0,
                            max: 90
                        })
                    },
                    {
                        name: 'Metric5',
                        data: generateData(18, {
                            min: 0,
                            max: 90
                        })
                    },
                    {
                        name: 'Metric6',
                        data: generateData(18, {
                            min: 0,
                            max: 90
                        })
                    },
                    {
                        name: 'Metric7',
                        data: generateData(18, {
                            min: 0,
                            max: 90
                        })
                    },
                    {
                        name: 'Metric8',
                        data: generateData(18, {
                            min: 0,
                            max: 90
                        })
                    },
                    {
                        name: 'Metric9',
                        data: generateData(18, {
                            min: 0,
                            max: 90
                        })
                    }
                ],
                chart: {
                    height: 350,
                    type: 'heatmap',
                },
                dataLabels: {
                    enabled: false
                },
                colors: ["#008FFB"],
                title: {
                    text: 'HeatMap Chart (Single color)'
                },
            };
            var heatmap_charts_basic = new ApexCharts(document.querySelector("#heatmap_charts_basic"), heatmap_charts_basic_options);
            heatmap_charts_basic.render();

            var heatmap_charts_rounded_options = {
                series: [{
                    name: 'Metric1',
                    data: generateData(60, {
                        min: 0,
                        max: 90
                    })
                },
                    {
                        name: 'Metric2',
                        data: generateData(60, {
                            min: 0,
                            max: 90
                        })
                    },
                    {
                        name: 'Metric3',
                        data: generateData(60, {
                            min: 0,
                            max: 90
                        })
                    },
                    {
                        name: 'Metric4',
                        data: generateData(60, {
                            min: 0,
                            max: 90
                        })
                    },
                    {
                        name: 'Metric5',
                        data: generateData(60, {
                            min: 0,
                            max: 90
                        })
                    },
                    {
                        name: 'Metric6',
                        data: generateData(60, {
                            min: 0,
                            max: 90
                        })
                    },
                    {
                        name: 'Metric7',
                        data: generateData(60, {
                            min: 0,
                            max: 90
                        })
                    },
                    {
                        name: 'Metric8',
                        data: generateData(60, {
                            min: 0,
                            max: 90
                        })
                    },
                    {
                        name: 'Metric8',
                        data: generateData(60, {
                            min: 0,
                            max: 90
                        })
                    }
                ],
                chart: {
                    height: 350,
                    type: 'heatmap',
                },
                stroke: {
                    width: 0
                },
                plotOptions: {
                    heatmap: {
                        radius: 30,
                        enableShades: false,
                        colorScale: {
                            ranges: [{
                                from: 0,
                                to: 50,
                                color: '#008FFB'
                            },
                                {
                                    from: 51,
                                    to: 100,
                                    color: '#00E396'
                                },
                            ],
                        },

                    }
                },
                dataLabels: {
                    enabled: true,
                    style: {
                        colors: ['#fff']
                    }
                },
                xaxis: {
                    type: 'category',
                },
                title: {
                    text: 'Rounded (Range without Shades)'
                },
            };
            var heatmap_charts_rounded = new ApexCharts(document.querySelector("#heatmap_charts_rounded"), heatmap_charts_rounded_options);
            heatmap_charts_rounded.render();

            var radial_bar_charts_multiple_options = {
                series: [44, 55, 67, 83],
                chart: {
                    height: 350,
                    type: 'radialBar',
                },
                plotOptions: {
                    radialBar: {
                        dataLabels: {
                            name: {
                                fontSize: '22px',
                            },
                            value: {
                                fontSize: '16px',
                            },
                            total: {
                                show: true,
                                label: 'Total',
                                formatter: function (w) {
                                    // By default this function returns the average of all series. The below is just an example to show the use of custom formatter function
                                    return 249
                                }
                            }
                        }
                    }
                },
                labels: ['Apples', 'Oranges', 'Bananas', 'Berries'],
            };
            var radial_bar_charts_multiple = new ApexCharts(document.querySelector("#radial_bar_charts_multiple"), radial_bar_charts_multiple_options);
            radial_bar_charts_multiple.render();

            var radial_bar_charts_custom_angle_circle_options = {
                series: [76, 67, 61, 90],
                chart: {
                    height: 390,
                    type: 'radialBar',
                },
                plotOptions: {
                    radialBar: {
                        offsetY: 0,
                        startAngle: 0,
                        endAngle: 270,
                        hollow: {
                            margin: 5,
                            size: '30%',
                            background: 'transparent',
                            image: undefined,
                        },
                        dataLabels: {
                            name: {
                                show: false,
                            },
                            value: {
                                show: false,
                            }
                        }
                    }
                },
                colors: ['#1ab7ea', '#0084ff', '#39539E', '#0077B5'],
                labels: ['Vimeo', 'Messenger', 'Facebook', 'LinkedIn'],
                legend: {
                    show: true,
                    floating: true,
                    fontSize: '16px',
                    position: 'left',
                    offsetX: 160,
                    offsetY: 15,
                    labels: {
                        useSeriesColors: true,
                    },
                    markers: {
                        size: 0
                    },
                    formatter: function(seriesName, opts) {
                        return seriesName + ":  " + opts.w.globals.series[opts.seriesIndex]
                    },
                    itemMargin: {
                        vertical: 3
                    }
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        legend: {
                            show: false
                        }
                    }
                }]
            };
            var radial_bar_charts_custom_angle_circle = new ApexCharts(document.querySelector("#radial_bar_charts_custom_angle_circle"), radial_bar_charts_custom_angle_circle_options);
            radial_bar_charts_custom_angle_circle.render();


            var pie_charts_simple_donut_options = {
                series: [44, 55, 41, 17, 15],
                chart: {
                    type: 'donut',
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 200
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            };
            var pie_charts_simple_donut = new ApexCharts(document.querySelector("#pie_charts_simple_donut"), pie_charts_simple_donut_options);
            pie_charts_simple_donut.render();

            var radar_charts_basic_options = {
                series: [{
                    name: 'Series 1',
                    data: [80, 50, 30, 40, 100, 20],
                }],
                chart: {
                    height: 350,
                    type: 'radar',
                },
                title: {
                    text: 'Basic Radar Chart'
                },
                xaxis: {
                    categories: ['January', 'February', 'March', 'April', 'May', 'June']
                }
            };
            var radar_charts_basic = new ApexCharts(document.querySelector("#radar_charts_basic"), radar_charts_basic_options);
            radar_charts_basic.render();

            var radar_multiple_series_options = {
                series: [{
                    name: 'Series 1',
                    data: [80, 50, 30, 40, 100, 20],
                }, {
                    name: 'Series 2',
                    data: [20, 30, 40, 80, 20, 80],
                }, {
                    name: 'Series 3',
                    data: [44, 76, 78, 13, 43, 10],
                }],
                chart: {
                    height: 350,
                    type: 'radar',
                    dropShadow: {
                        enabled: true,
                        blur: 1,
                        left: 1,
                        top: 1
                    }
                },
                title: {
                    text: 'Radar Chart - Multi Series'
                },
                stroke: {
                    width: 2
                },
                fill: {
                    opacity: 0.1
                },
                markers: {
                    size: 0
                },
                xaxis: {
                    categories: ['2011', '2012', '2013', '2014', '2015', '2016']
                }
            };
            var radar_multiple_series = new ApexCharts(document.querySelector("#radar_multiple_series"), radar_multiple_series_options);
            radar_multiple_series.render();

            var polar_area_charts_basic_options = {
                series: [14, 23, 21, 17, 15, 10, 12, 17, 21],
                chart: {
                    type: 'polarArea',
                },
                stroke: {
                    colors: ['#fff']
                },
                fill: {
                    opacity: 0.8
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 200
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            };
            var polar_area_charts_basic = new ApexCharts(document.querySelector("#polar_area_charts_basic"), polar_area_charts_basic_options);
            polar_area_charts_basic.render();

            var line_charts_missing_null_values_options = {
                series: [{
                    name: 'Peter',
                    data: [5, 5, 10, 8, 7, 5, 4, null, null, null, 10, 10, 7, 8, 6, 9]
                }, {
                    name: 'Johnny',
                    data: [10, 15, null, 12, null, 10, 12, 15, null, null, 12, null, 14, null, null, null]
                }, {
                    name: 'David',
                    data: [null, null, null, null, 3, 4, 1, 3, 4,  6,  7,  9, 5, null, null, null]
                }],
                chart: {
                    height: 350,
                    type: 'line',
                    zoom: {
                        enabled: false
                    },
                    animations: {
                        enabled: false
                    }
                },
                stroke: {
                    width: [5,5,4],
                    curve: 'straight'
                },
                labels: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16],
                title: {
                    text: 'Missing data (null values)'
                },
                xaxis: {
                },
            };
            var line_charts_missing_null_values = new ApexCharts(document.querySelector("#line_charts_missing_null_values"), line_charts_missing_null_values_options);
            line_charts_missing_null_values.render();




            //Functions
            function generateData(count, yrange) {
                var i = 0;
                var series = [];
                while (i < count) {
                    var x = (i + 1).toString();
                    var y =
                        Math.floor(Math.random() * (yrange.max - yrange.min + 1)) + yrange.min;

                    series.push({
                        x: x,
                        y: y
                    });
                    i++;
                }
                return series;
            }


        });
    </script>
@endsection
