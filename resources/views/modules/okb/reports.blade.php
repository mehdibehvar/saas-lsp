@extends('layouts.base')
@section('title', 'گزارشات')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['گزارش تایپک های پایگاه دانش'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            <section>
                <div class="header pt-0 pe-0 card-info sticky-header d-flex align-items-center ps-3">
                    <div class="item active">
                        <i class="icon si-file-agreement"></i>
                        <div class="text">
                            <span class="title">گزارشات</span>
                        </div>
                    </div>
                    <div class="me-auto">
                        <form method="get" action="" class="row">
                            <div class="col-5">
                                <input type="text" name="start" class="datepicker sm" placeholder="تاریخ شروع"
                                       value="{{ isset($range['start']) ? $range['start']->format('Y-m-d') : null }}">
                            </div>
                            <div class="col-5">
                                <input type="text" name="end" class="datepicker sm" placeholder="تاریخ پایان"
                                       value="{{ isset($range['end']) ? $range['end']->format('Y-m-d') : null }}">
                            </div>
                            <div class="col-2">
                                <button class="btn-primary sm w-100 si-refresh-ccw-r"></button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="content padding">
                    <div class="row pt-0 pt-md-4">
                        <div class="col-xl-8 col-lg-12 pe-0 pe-md-5">
                            @if($range && isset($range['start']) && isset($range['end']))
                                <div class="list-row py-2">
                                    <div class="content">
                                        <span class="status bg-danger"></span>
                                        <div class="scrollable">
                                            <div class="list-col">
                                                <span class="title fw-700">بازه زمانی</span>
                                            </div>
                                            @foreach($stats->get('custom') as $name_fa => $count)
                                                <div class="list-col sm">
                                                    <span class="title">{{ $count }} <span
                                                                class="fs-12">{{ $name_fa }}</span></span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <div class="list-row py-2">
                                <div class="content">
                                    <span class="status bg-success-50"></span>
                                    <div class="scrollable">
                                        <div class="list-col">
                                            <span class="title fw-700">امروز ( {{ nice_date(now(), '%B %d') }} )</span>
                                        </div>
                                        @foreach($stats->get('today') as $name_fa => $count)
                                            <div class="list-col sm">
                                                <span class="title">{{ $count }} <span
                                                            class="fs-12">{{ $name_fa }}</span></span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="list-row py-2">
                                <div class="content">
                                    <span class="status bg-warning-50"></span>
                                    <div class="scrollable">
                                        <div class="list-col">
                                            <span class="title fw-700">دیروز ( {{ nice_date(now()->subDay(), '%B %d') }} )</span>
                                        </div>
                                        @foreach($stats->get('yesterday') as $name_fa => $count)
                                            <div class="list-col sm">
                                                <span class="title">{{ $count }} <span
                                                            class="fs-12">{{ $name_fa }}</span></span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="list-row py-2">
                                <div class="content">
                                    <span class="status bg-danger-50"></span>
                                    <div class="scrollable">
                                        <div class="list-col">
                                            <span class="title fw-700">۷ روز اخیر</span>
                                        </div>
                                        @foreach($stats->get('lastSevenDays') as $name_fa => $count)
                                            <div class="list-col sm">
                                                <span class="title">{{ $count }} <span
                                                            class="fs-12">{{ $name_fa }}</span></span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="list-row py-2">
                                <div class="content">
                                    <span class="status bg-primary-50"></span>
                                    <div class="scrollable">
                                        <div class="list-col">
                                            <span class="title fw-700">ما اخیر - {{ nice_date(now(), '%B') }}</span>
                                        </div>
                                        @foreach($stats->get('lastMonth') as $name_fa => $count)
                                            <div class="list-col sm">
                                                <span class="title">{{ $count }} <span
                                                            class="fs-12">{{ $name_fa }}</span></span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="list-row py-2">
                                <div class="content">
                                    <span class="status" style="background: #bf95e2"></span>
                                    <div class="scrollable">
                                        <div class="list-col">
                                            <span class="title fw-700">سال جاری</span>
                                        </div>
                                        @foreach($stats->get('year') as $name_fa => $count)
                                            <div class="list-col sm">
                                                <span class="title">{{ $count }} <span
                                                            class="fs-12">{{ $name_fa }}</span></span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="list-row py-2">
                                <div class="content">
                                    <span class="status" style="background: #b9b7ce"></span>
                                    <div class="scrollable">
                                        <div class="list-col">
                                            <span class="title fw-700">آمار کلی</span>
                                        </div>
                                        @foreach($stats->get('total') as $name_fa => $count)
                                            <div class="list-col sm">
                                                <span class="title">{{ $count }} <span
                                                            class="fs-12">{{ $name_fa }}</span></span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-12 pt-4 px-2 px-md-5">
                            <div class="row">
                                @if(isset($range['start']) && isset($range['end']))
                                    <div class="col-12">
                                        از {{ $range['start']->format('Y-m-d') }}
                                        تا {{ $range['end']->format('Y-m-d') }}
                                    </div>
                                @endif
                                <div class="col-xl-12 col-lg-6 col-md-8 col-12 mx-auto">
                                    <canvas id="pieChart" width="400" height="400"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section data-jsc="tabs">
                <div class="header p-0 card-info sticky-header">
                    <a href="#" class="item active">
                        <i class="icon si-user-square"></i>
                        <div class="text">
                            <span class="title">فعال‌ترین کاربران</span>
                        </div>
                    </a>
                    <a href="#" class="item">
                        <i class="icon si-heart"></i>
                        <div class="text">
                            <span class="title">پرلایک‌ترین تاپیک‌ها</span>
                        </div>
                    </a>
                    <a href="#" class="item">
                        <i class="icon si-users"></i>
                        <div class="text">
                            <span class="title">پربازدیدترین تاپیک‌ها</span>
                        </div>
                    </a>
                    <a href="#" class="item">
                        <i class="icon si-comment-text"></i>
                        <div class="text">
                            <span class="title">بیشترین پاسخ‌</span>
                        </div>
                    </a>
                </div>
                @relativeInclude('report-partials.most-active-users')
                @relativeInclude('report-partials.most-liked-topics')
                @relativeInclude('report-partials.most-visited-topics')
                @relativeInclude('report-partials.most-replies-topics')
            </section>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::date-picker')
    @include('Script::chartjs')
    <script>
        new Chart(document.getElementById("pieChart"), {
            type: 'pie',
            data: {
                labels: {!! json_encode(array_values($chart->get('names')), JSON_NUMERIC_CHECK) !!},
                datasets: [{
                    label: '# of Tomatoes',
                    data: {!! json_encode(array_values($chart->get('data')), JSON_NUMERIC_CHECK) !!},
                    backgroundColor: {!! json_encode(array_values($chart->get('backgroundColors')), JSON_NUMERIC_CHECK) !!}
                }]
            },
            options: {
                plugins: {
                    legend: {
                        labels: {
                            font: {
                                family: "'iransansxv', tahoma",
                                size: 15
                            },
                            boxHeight: 15,
                            boxWidth: 15,
                            padding: 14
                        },
                        position: 'top'
                    },
                    tooltip: {
                        pointStyle: "circle",
                        borderRadius: 20,
                        caretSize: 0,
                        cornerRadius: 12,
                        padding: {
                            top: 15,
                            bottom: 15,
                            left: 20,
                            right: 20,
                        },
                        rtl: true,
                        titleFont: {
                            family: "'iransansxv', tahoma",
                            size: 17
                        },
                        bodyFont: {
                            family: "'iransansxv', tahoma",
                            size: 15
                        }
                    }
                }
            }
        });
    </script>
@endsection
