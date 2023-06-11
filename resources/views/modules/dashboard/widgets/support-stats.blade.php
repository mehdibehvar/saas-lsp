<section>
    <div class="header card-info p-0">
        <div class="item active">
            <div class="text">
                <span class="title">تاپیک‌های پشتیبانی</span>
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
            <div id="support_thread_statistics"></div>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        var support_thread_statistics_options = {
            series: [{
                name: 'تاپیک',
                color: "#269ffb",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(0,100) }}
                })
            }, {
                name: 'کامنت',
                color: "#26e7a5",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(0,200) }}
                })
            }, {
                name: 'لایک',
                color: "#ff6077",
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(0,400) }}
                })
            }],
            chart: {
                locales: [fa_local],
                defaultLocale: 'fa',
                fontFamily: 'iransansx-fanum',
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
            fill: {
                opacity: 1
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "" + val
                    }
                }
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
        var support_thread_statistics = new ApexCharts(document.querySelector("#support_thread_statistics"), support_thread_statistics_options);
        support_thread_statistics.render();
    </script>
@endpush
