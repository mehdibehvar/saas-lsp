<section>
    <div class="header card-info p-0">
        <div class="item active">
            <div class="text">
                <span class="title">فروش تجمیعی</span>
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
            <div id="aggregate_sales_statistics"></div>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        var aggregate_sales_statistics_options = {
            series: [{
                name: 'فروشگاه',
                color: '#008ffb',
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(10,100) }}
                })
            }, {
                name: 'دوره‌ آموزشی ویدیویی',
                color: '#00e396',
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(10,100) }}
                })
            }, {
                name: 'دوره‌ آموزشی هاروارد',
                color: '#feb019',
                data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 14, {
                    min: 0,
                    max: {{ rand(10,100) }}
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
    </script>
@endpush
