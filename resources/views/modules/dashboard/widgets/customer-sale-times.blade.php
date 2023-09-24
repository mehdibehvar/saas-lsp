<section data-jsc="tabs">
    <div class="header p-0 card-info sticky-header overflow-inherit">
        <div class="tab item active">
            <span class="title">زمان خرید مشتری</span>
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
            <div id="customer_purchase_time"></div>
        </div>
    </div>
    <div class="tab-content padding-bottom">
        <div class="table-responsive">
            <table class="text-center hover-focus header-sm">
                <thead>
                <tr>
                    <th class="text-end">کاربر</th>
                    <th>فروش</th>
                    <th>نرخ تبدیل</th>
                    <th>پیگیری</th>
                    <th>تسک</th>
                    <th>موفق</th>
                    <th>ناموفق</th>
                    <th>باز</th>
                    <th>میانگین فروش</th>
                    <th>میانگین پیگیری</th>
                    <th class="text-start">میانگین زمان تبدیل</th>
                </tr>
                </thead>
                <tbody>
                @for($i=0;$i<=5;$i++)
                    <tr>
                        <td class="text-end">{{ FAKER('full_name') }}</td>
                        <td>{{ FAKER('price') }}</td>
                        <td>{{ to_persian(rand(1,100) / 10).'٪' }}</td>
                        <td>{{ to_persian(rand(1,1000)) }}</td>
                        <td>{{ to_persian(rand(1,500)) }}</td>
                        <td>{{ to_persian(rand(1,100)) }}</td>
                        <td>{{ to_persian(rand(1,500)) }}</td>
                        <td>{{ to_persian(0) }}</td>
                        <td>{{ FAKER('price') }}</td>
                        <td>{{ to_persian(rand(1,100) / 10) }}</td>
                        <td class="text-start">{{ to_persian(rand(1,1000) / 10).' ساعت' }}</td>
                    </tr>
                @endfor
                </tbody>
            </table>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        var customer_purchase_time_options = {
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
                    name: 'دوره آموزشی ویدیویی',
                    color: "#269ffb",
                    data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                        min: 0,
                        max: {{ rand(0,24) }}
                    })
                },
                {
                    name: 'دوره آموزشی هاروارد',
                    color: "#26e7a5",
                    data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                        min: 0,
                        max: {{ rand(0,24) }}
                    })
                },
                {
                    name: 'محصول فروشگاهی',
                    color: "#FEB019",
                    data: generateDayWiseTimeSeries(new Date("2023-05-31").getTime(), 90, {
                        min: 0,
                        max: {{ rand(0,24) }}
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
        var customer_purchase_time = new ApexCharts(document.querySelector("#customer_purchase_time"), customer_purchase_time_options);
        customer_purchase_time.render();
    </script>
@endpush
