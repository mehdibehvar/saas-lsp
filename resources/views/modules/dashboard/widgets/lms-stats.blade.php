<section data-jsc="tabs">
    <div class="header card-info p-0">
        <a class="item active">
            <div class="text">
                <span class="title">ثبت نام سیستم آموزشی ویدیویی</span>
            </div>
        </a>
        <a class="item">
            <div class="text">
                <span class="title">ثبت نام سیستم آموزشی هاروارد</span>
            </div>
        </a>
    </div>
    <div class="padding tab-content active">
        <div class="col-12 pb-5">
            <div class="row justify-content-end">
                <div class="col-md-2 col-sm-4 col-6">
                    <select class="sm" name="">
                        <option value="">روزانه</option>
                        <option value="">ماهانه</option>
                        <option value="">سالانه</option>
                    </select>
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                </div>
                <div class="col-md-2 col-sm-4">
                    <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div id="system_registration_statistics"></div>
        </div>
    </div>
    <div class="padding tab-content">
        <div class="col-12 pb-5">
            <div class="row justify-content-end">
                <div class="col-md-2 col-sm-4 col-6">
                    <select class="sm" name="">
                        <option value="">روزانه</option>
                        <option value="">ماهانه</option>
                        <option value="">سالانه</option>
                    </select>
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                </div>
                <div class="col-md-2 col-sm-4 col-6">
                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                </div>
                <div class="col-md-2 col-sm-4">
                    <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div id="system_registration_statistics_harvard"></div>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        var system_registration_statistics_options = {
            series: [{
                name: 'فروش',
                color: "#269ffb",
                type: 'column',
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(50,200) }}
                })
            }, {
                name: 'ثبت نام',
                color: "#FEB019",
                type: 'line',
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(10,70) }}
                })
            }],
            chart: {
                locales: [fa_local],
                defaultLocale: 'fa',
                height: 350,
                type: 'line',
                fontFamily: 'iransansx-fanum',
            },
            stroke: {
                width: [0, 4],
                // curve: 'smooth'
            },
            dataLabels: {
                enabled: true,
                enabledOnSeries: [1]
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'dark',
                    gradientFromColors: ['#269ffb'],
                    gradientToColors: ['#26e7a5'],
                    shadeIntensity: 1,
                    type: 'vertical',
                    opacityFrom: 1,
                    opacityTo: 1,
                    stops: [0, 100, 100, 100]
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
            yaxis: [
                {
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
                {
                    show: true,
                    showAlways: true,
                    showForNullSeries: true,
                    labels: {
                        show: true,
                        align: 'left',
                        offsetX: -20,
                        offsetY: 2,
                        rotate: 0,
                    },
                    opposite: true,
                }
            ],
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
                            return ": "+ val + " نفر"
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
        var system_registration_statistics = new ApexCharts(document.querySelector("#system_registration_statistics"), system_registration_statistics_options);
        system_registration_statistics.render();

        var system_registration_statistics_harvard_options = {
            series: [{
                name: 'فروش',
                color: "#269ffb",
                type: 'column',
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(50,200) }}
                })
            }, {
                name: 'ثبت نام',
                color: "#FEB019",
                type: 'line',
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(50,200) }}
                })
            }],
            chart: {
                locales: [fa_local],
                defaultLocale: 'fa',
                height: 350,
                type: 'line',
                fontFamily: 'iransansx-fanum',
            },
            stroke: {
                width: [0, 4],
                curve: 'smooth'
            },
            dataLabels: {
                enabled: true,
                enabledOnSeries: [1]
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'dark',
                    gradientFromColors: ['#269ffb'],
                    gradientToColors: ['#26e7a5'],
                    shadeIntensity: 1,
                    type: 'vertical',
                    opacityFrom: 1,
                    opacityTo: 1,
                    stops: [0, 100, 100, 100]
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
            yaxis: [
                {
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
                {
                    show: true,
                    showAlways: true,
                    showForNullSeries: true,
                    labels: {
                        show: true,
                        align: 'left',
                        offsetX: -20,
                        offsetY: 2,
                        rotate: 0,
                    },
                    opposite: true,
                }
            ],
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
                            return ": "+ val + " نفر"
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
        var system_registration_statistics_harvard = new ApexCharts(document.querySelector("#system_registration_statistics_harvard"), system_registration_statistics_harvard_options);
        system_registration_statistics_harvard.render();
    </script>
@endpush
