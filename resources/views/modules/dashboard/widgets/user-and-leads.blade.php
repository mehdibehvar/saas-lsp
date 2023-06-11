<section>
    <div class="header card-info p-0">
        <div class="item active">
            <div class="text">
                <span class="title">کاربران و لیدها</span>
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
            <div id="statistics_of_users_and_leads_d"></div>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        var statistics_of_users_and_leads_d_options = {
            series: [
                {
                    name: "کاربران",
                    color: "#269ffb",
                    data: generateDayWiseTimeSeries(new Date("2019-01-01").getTime(), 14, {
                        min: 0,
                        max: {{ rand(1,200) }}
                    })
                },
                {
                    name: "لیدها",
                    color: "#26e7a5",
                    data: generateDayWiseTimeSeries(new Date("2019-01-01").getTime(), 14, {
                        min: 0,
                        max: {{ rand(1,200) }}
                    })
                }
            ],
            chart: {
                locales: [fa_local],
                defaultLocale: 'fa',
                height: 350,
                type: 'line',
                fontFamily: 'iransansx-fanum',
            },
            dataLabels: {
                enabled: true,
            },
            stroke: {
                curve: 'smooth'
            },
            xaxis: {
                type: 'datetime',
                min: new Date('2019-01-01').getTime(),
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
        var statistics_of_users_and_leads_d = new ApexCharts(document.querySelector("#statistics_of_users_and_leads_d"), statistics_of_users_and_leads_d_options);
        statistics_of_users_and_leads_d.render();
    </script>
@endpush
