<section>
    <div class="header card-info p-0">
        <div class="item active">
            <div class="text">
                <span class="title">گردش مالی</span>
            </div>
        </div>
    </div>
    <div class="padding-x">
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
            <div id="turnover"></div>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        var turnover_options = {
            series: [{
                name: 'درآمد',
                color: "#26e7a5",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(0,200) }}
                })
            }, {
                name: 'هزینه',
                color: "#FF4560",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(0,200) }}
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
    </script>
@endpush
