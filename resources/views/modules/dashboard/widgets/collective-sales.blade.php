<section data-jsc="tabs">
    <div class="header p-0 card-info sticky-header">
        <div class="tab item active">
            <span class="title">فروش تجمیعی</span>
        </div>
        <div class="tab item ms-auto">
            <span class="title">آمار</span>
        </div>
        <div class="tab ps-2 d-none d-md-flex">
            <span class="title text-secondary-50 fw-400">۲۲۵ فروش تا امروز</span>
        </div>
        <div class="tab py-0">
            <button class="btn-circle sm si-filter-2 m-0" onclick="toggleClass(this, '#aggregate_sales_statistics_filter', 'd-none')"></button>
        </div>
    </div>
    <div class="padding-x tab-content active">
        <div class="col-12 pb-4 d-none" id="aggregate_sales_statistics_filter">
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
                <div class="col-md-2 col-sm-4 col-6">
                    <button class="btn-primary sm w-100">نمایش <span class="d-none d-sm-flex me-neg-3">اطلاعات</span></button>
                </div>
            </div>
        </div>
        <div class="col-12 pt-4">
            <p class="justify-content-center t-text w-100 mb-4 text-secondary-50 d-md-none">
                ۲۲۵ فروش تا امروز
            </p>
            <div id="aggregate_sales_statistics"></div>
        </div>
    </div>
    <div class="tab-content padding-bottom">
        <div class="table-responsive">
            <table class="text-center hover-focus header-sm">
                <thead>
                <tr>
                    <td class="text-end" style="width: 130px">total</td>
                    <td style="width: 130px">enrollments</td>
                    <td style="width: 130px">carts</td>
                    <td style="width: 130px">users</td>
                    <td style="width: 130px">leads</td>
                    <td class="text-start"> </td>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="text-end" style="width: 130px">{{ to_persian(rand(1,100)) }}</td>
                    <td style="width: 130px">{{ to_persian(rand(1,10)) }}</td>
                    <td style="width: 130px">{{ to_persian(rand(1,10)) }}</td>
                    <td style="width: 130px">{{ to_persian(rand(1,10)) }}</td>
                    <td style="width: 130px">{{ to_persian(0) }}</td>
                    <th class="text-start">
                        <span class="badge bg-secondary-5 rounded my-1 me-2 justify-content-start ltr" style="min-width: 220px"><b>Source: </b>jaryan</span>
                    </th>
                </tr>
                <tr>
                    <td class="text-end" style="width: 130px">{{ to_persian(rand(1,100)) }}</td>
                    <td style="width: 130px">{{ to_persian(rand(1,10)) }}</td>
                    <td style="width: 130px">{{ to_persian(rand(1,10)) }}</td>
                    <td style="width: 130px">{{ to_persian(rand(1,10)) }}</td>
                    <td style="width: 130px">{{ to_persian(0) }}</td>
                    <th class="text-start">
                        <span class="badge bg-secondary-5 rounded my-1 me-2 justify-content-start ltr" style="min-width: 220px"><b>Mediums: </b>tg-reach-post</span>
                    </th>
                </tr>
                <tr>
                    <td class="text-end" style="width: 130px">{{ to_persian(rand(1,100)) }}</td>
                    <td style="width: 130px">{{ to_persian(rand(1,10)) }}</td>
                    <td style="width: 130px">{{ to_persian(rand(1,10)) }}</td>
                    <td style="width: 130px">{{ to_persian(rand(1,10)) }}</td>
                    <td style="width: 130px">{{ to_persian(0) }}</td>
                    <th class="text-start">
                        <span class="badge bg-secondary-5 rounded my-1 me-2 justify-content-start ltr" style="min-width: 220px"><b>Referer: </b>jaryan</span>
                    </th>
                </tr>
                </tbody>
            </table>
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
