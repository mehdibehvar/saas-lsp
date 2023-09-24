<section data-jsc="tabs">
    <div class="header p-0 card-info sticky-header overflow-inherit">
        <div class="tab item active">
            <span class="title">فروش تجمیعی</span>
        </div>
        <div class="tab item ms-auto">
            <span class="title">آمار</span>
        </div>
        <div class="tab ps-2 d-none d-md-flex">
            <span class="title text-secondary-50 fw-400">۲۲۵ فروش تا امروز</span>
        </div>
        <div class="sticky-action position-relative mx-3 bottom-end">
            <button class="action-btn btn-circle sm si-filter-2 shadow-none"></button>
            <div class="action-content card">
                <div class="card-info">
                    <div class="tab active">
                        <span class="title">فیلتر کردن نمودارها</span>
                    </div>
                </div>
                <div>
                    <div class="d-flex flex-column gap-1">
                        <div class="input-group sm">
                            <label class="bg-transparent flex-grow-1 min-w-fit cursor-pointer">
                                <input type="radio" name="order" value="day" checked> روزانه
                            </label>
                            <label class="bg-transparent flex-grow-1 min-w-fit cursor-pointer">
                                <input type="radio" name="order" value="day"> ماهانه
                            </label>
                        </div>
                        <input type="text" name="" class="datepicker sm ltr text-center" placeholder="تاریخ شروع">
                        <input type="text" name="" class="datepicker sm ltr text-center" placeholder="تاریخ پایان">
                        <button class="btn-primary sm w-100 mt-3">نمایش اطلاعات</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="padding-x tab-content active">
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
