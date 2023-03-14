@extends('app.default.layout.base')
@section('title', 'کارکنان')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-xl-3 col-lg-3 col-sm-1 col-2 text-start','input_class' => ''])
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
                            {{--@include('AppComponent::pagination')--}}
                        </div>
                    </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-course-header').magicSuggest({
            placeholder: 'دوره‌ها...',
            cls: 'select-js w-100 sm'
        });
        $('.select-js-subscription-header').magicSuggest({
            placeholder: 'نوع ثبت‌نام...',
            cls: 'select-js w-100 sm'
        });
        $('.select-js-certificate-user').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-certificate-course').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-chapter-user').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-chapter-index').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-refunds-user').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-refunds-course').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
    @include('AppScript::chartjs')
    <script>
        var ctx = $("#canvas");
        var data = {
            labels: ["مدیریت", "مهارت سخت", "مهارت نرم", "شخصیت"],
            datasets: [
                {
                    label: "شایستگی کارمند",
                    backgroundColor: "rgba(252,161,32,.5)",
                    pointBackgroundColor: "#FCA120",
                    data: [66, 90, 100, 79],
                },
                {
                    label: "مدل شایستگی",
                    backgroundColor: "rgba(18,115,235,.5)",
                    pointBackgroundColor: "#1273EB",
                    data: [95, 77, 89, 100]
                }
            ]
        };
        var options = {
            responsive: true,
            title: {
                display: true,
                fontColor: '#999',
                fontStyle: 'regular',
                fullWidth: false,
                text: 'CHART TITLE'
            },
            scales: {
                r: {
                    pointLabels: {
                        font: {
                            family: "'iransansxv', tahoma",
                            size: 16,
                            weight: 600
                        },
                        padding: 10
                    }
                },
                ticks: {
                    min: 0,
                    max: 100,
                    stepSize: 10,
                    display: false,
                    font: {
                        family: "'iransansxv', tahoma",
                        size: 14,
                        weight: 600
                    },
                }
            },
            plugins: {
                legend: {
                    labels: {
                        font: {
                            family: "'iransansxv', tahoma",
                            size: 14
                        },
                        boxHeight: 25,
                        boxWidth: 25,
                        padding: 20,
                    }
                }
            }
        };
        var myRadarChart = new Chart($("#canvas"), {
            type: 'radar',
            data: data,
            options: options
        });
    </script>
@endsection
