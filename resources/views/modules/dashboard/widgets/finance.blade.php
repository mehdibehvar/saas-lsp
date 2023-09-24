<section data-jsc="tabs">
    <div class="header p-0 card-info sticky-header overflow-inherit">
        <div class="tab item active">
            <span class="title">گردش مالی</span>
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
            <div id="turnover"></div>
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
