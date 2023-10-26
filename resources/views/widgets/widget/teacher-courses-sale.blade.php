<section data-jsc="tabs" id="widget__teacher-courses-sale">
    <div class="header p-0 card-info sticky-header overflow-inherit">
        <div class="tab item active">
            <span class="title">فروش دوره ها </span>
        </div>
        <div class="tab item ms-auto">
            <span class="title">لیست</span>
        </div>
        <span class="title text-secondary-50 fw-400 d-none d-sm-flex">۲۲۵ فروش تا امروز</span>
        @include('components.filter', ['inputName'=>'widget__teacher-courses-sal'])
    </div>
    <div class="padding tab-content active">
        <div id="chart_widget__teacher_courses_sale"></div>
    </div>
    <div class="tab-content padding-bottom">
        <div class="table-responsive">
            <table class="text-center hover-focus header-sm">
                <thead>
                    <tr>
                        <td class="text-end" style="width: 130px">دوره</td>
                        <td style="width: 130px">دانشجو</td>
                        <td style="width: 130px">ماه اخیر</td>
                        <td style="width: 130px">کل</td>
                    </tr>
                </thead>
                <tbody>
                    @for($i=0;$i<4;$i++) <tr>
                        <td class="text-end" style="width: 130px">{{Faker('course') }}</td>
                        <td style="width: 130px">{{ to_persian(rand(50,400)) }}</td>
                        <td style="width: 130px"> {{ to_persian(rand(10,100)) }} میلیون </td>
                        <td style="width: 130px"> {{ to_persian(rand(50,200)) }} میلیون</td>
                        </tr>
                        @endfor
                </tbody>
            </table>
        </div>
    </div>
</section>
@push('scripts')
<script>
    const chartData = [{
            name: 'java',
            data: 3000000
        },
        {
            name: 'php',
            data: 2000000
        },
        {
            name: 'Go',
            data: 1000000
        },
        {
            name: 'python',
            data: 13000000
        },
        {
            name: 'C++',
            data: 5000000
        },
        {
            name: 'laravel',
            data: 4000000
        },
        {
            name: 'javascript',
            data: 5000000
        },
    ];
    ////teacher courses sale chart/////
    let chart_widget__teacher_courses_sale_options = {
        labels: chartData.map(item => item.name),
        series: chartData.map(item => item.data),

        chart: {
            type: 'pie',
            locales: [fa_local],
            defaultLocale: 'fa',
            fontFamily: 'iransansx-fanum',
            height: 350,
            stacked: true,
            toolbar: {
                show: true
            },
            zoom: {
                enabled: true
            },
        },
        stroke: {
            colors: ['#fff']
        },
        fill: {
            opacity: 0.8
        },

        legend: {
            show: true,
            showForSingleSeries: false,
            showForNullSeries: true,
            showForZeroSeries: true,
            position: 'right',
            horizontalAlign: 'center',
            floating: false,
            fontSize: '14px',
            fontFamily: 'Helvetica, Arial',
            fontWeight: 400,
            formatter: undefined,
            inverseOrder: false,
            width: undefined,
            height: undefined,
            display: 'flex',
            flexDirection: 'row-reverse',
            tooltipHoverFormatter: undefined,
            customLegendItems: [],
            offsetX: 0,
            offsetY: 0,
            labels: {
                colors: undefined,
                useSeriesColors: false,
                fontFamily: 'iransansx-fanum'
            },
            markers: {
                width: 12,
                height: 12,
                strokeWidth: 0,
                strokeColor: '#fff',
                fillColors: undefined,
                radius: 12,
                customHTML: '',
                onClick: undefined,
                offsetX: 5,
                offsetY: 0
            },
            itemMargin: {
                horizontal: 5,
                vertical: 0
            },
            onItemClick: {
                toggleDataSeries: true
            },
            onItemHover: {
                highlightDataSeries: true
            },
        },
    };

    let chart_widget__teacher_courses_sale = new ApexCharts(document.querySelector("#chart_widget__teacher_courses_sale"), chart_widget__teacher_courses_sale_options);
    chart_widget__teacher_courses_sale.render();
</script>
@endpush()