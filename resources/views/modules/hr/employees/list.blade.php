@extends('layouts.base')
@section('title', 'کارکنان')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['کارکنان'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])
                <div class="col-xl-2 col-lg-3 col-sm-4 col-5 me-auto d-none d-sm-inline filter-content">
                    <a href="{{ route('hr.employees.add') }}" class="btn-success sm w-100 float-start">
                        <i class="si-plus-r icon"></i>
                        افزودن کارمند
                    </a>
                </div>
            </div>
            <div class="content">
                @foreach($employees as $employee)
                    @relativeInclude('partials._employees-item')
                @endforeach

                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $employees->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
    @include('Script::apexcharts')
    <script>
        $(document).ready(function ($) {

            var radar_multiple_series_options = {
                series: [{
                    name: 'مدل شایستگی',
                    data: [80, 50, 30, 40],
                }, {
                    name: 'شایستگی کارمند',
                    data: [20, 30, 40, 80],
                }],
                chart: {
                    fontFamily: 'var(--base-font-family)',
                    height: 400,
                    type: 'radar',
                    toolbar: {
                        show: false,
                    },
                    dropShadow: {
                        enabled: true,
                        blur: 1,
                        left: 1,
                        top: 1
                    }
                },
                stroke: {
                    width: 2
                },
                fill: {
                    opacity: 0.1
                },
                xaxis: {
                    categories: ['مدیریت', 'مهارت سخت', 'مهارت نرم', 'شخصیت'],
                    tickPlacement: 'between',
                    position: 'left',
                    labels: {
                        show: true,
                        style: {
                            colors: ["var(--secondary)", "var(--secondary)", "var(--secondary)", "var(--secondary)"],
                            fontSize: "16px",
                            fontWeight: 700,
                            cssClass: 'apexcharts-radar-xaxis-label',
                        },
                    },
                },
                yaxis: {
                    min: 0,
                    max: 100,
                    opposite: true,
                    tickAmount: 5,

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
                    }
                },
            };
            var radar_multiple_series = new ApexCharts(document.querySelector("#radar_multiple_series"), radar_multiple_series_options);
            radar_multiple_series.render();
        });
    </script>
@endsection
