@extends('app.default.layout.base')
@section('title', 'گزارشات')
@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item active">
                        <i class="icon si-file-agreement"></i>
                        <div class="text">
                            <span class="title">گزارشات</span>
                        </div>
                    </div>
                </div>
                <div class="content padding">
                    <div class="row pt-0 pt-md-4">
                        <div class="col-xl-8 col-lg-7 pe-0 pe-md-5">
                            <div class="list-row py-2">
                                <div class="content">
                                    <span class="status bg-success-50"></span>
                                    <div class="scrollable">
                                        <div class="list-col">
                                            <span class="title fw-700">امروز ( ۱مرداد )</span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' سوال متداول' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' دستورالعمل' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' تجربه' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' آموزش' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' ارزش' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' عمومی' ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="list-row py-2">
                                <div class="content">
                                    <span class="status bg-warning-50"></span>
                                    <div class="scrollable">
                                        <div class="list-col">
                                            <span class="title fw-700">دیروز ( ۳۱ تیر )</span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' سوال متداول' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' دستورالعمل' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' تجربه' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' آموزش' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' ارزش' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' عمومی' ?></span>
                                        </div>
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
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' سوال متداول' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' دستورالعمل' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' تجربه' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' آموزش' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' ارزش' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' عمومی' ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="list-row py-2">
                                <div class="content">
                                    <span class="status bg-primary-50"></span>
                                    <div class="scrollable">
                                        <div class="list-col">
                                            <span class="title fw-700">ما اخیر - تیرماه</span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' سوال متداول' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' دستورالعمل' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' تجربه' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' آموزش' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' ارزش' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' عمومی' ?></span>
                                        </div>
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
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' سوال متداول' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' دستورالعمل' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' تجربه' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' آموزش' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' ارزش' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' عمومی' ?></span>
                                        </div>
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
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' سوال متداول' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' دستورالعمل' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' تجربه' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' آموزش' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' ارزش' ?></span>
                                        </div>
                                        <div class="list-col sm">
                                            <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' عمومی' ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-5 pt-4 px-2 px-md-5">
                            <div class="row mb-4">
                                <div class="col-5">
                                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                                </div>
                                <div class="col-5">
                                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                                </div>
                                <div class="col-2">
                                    <button class="btn-primary sm w-100 si-refresh-ccw-r"></button>
                                </div>
                            </div>
                            <canvas id="pieChart" width="400" height="400"></canvas>
                        </div>
                    </div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <a href="#" class="item active">
                        <i class="icon si-user-square"></i>
                        <div class="text">
                            <span class="title">فعال‌ترین کاربران</span>
                        </div>
                    </a>
                    <a href="#" class="item">
                        <i class="icon si-chart-bar"></i>
                        <div class="text">
                            <span class="title">پرلایک‌ترین تاپیک‌ها</span>
                        </div>
                    </a>
                </div>
                <div class="content tab-content active">
                    <div class="row">
                        <div class="col-12 padding-x">
                            <div class="row mb-4 padding-x">
                                <div class="col-md-2 col-sm-4 col-6 me-auto">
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
                    </div>
                    <div class="list-row head">
                        <div class="content align-items-center">
                            <div class="list-col flex-grow-1">
                                <span class="title">کاربر</span>
                            </div>
                            <div class="list-col">
                                <span class="title">تاپیک</span>
                            </div>
                            <div class="list-col md">
                                <span class="title">لایک</span>
                            </div>
                            <div class="list-col">
                                <span class="title">امتیاز</span>
                            </div>
                        </div>
                    </div>
                    @for($i=0;$i<5;$i++)
                        <div class="list-row type-text">
                            <div class="content flex-wrap align-items-center">
                                <div class="list-col flex-grow-1">
                                    <a href="#" class="title text-primary-dark">
                                        <img class="avatar mt-0" src="{{ app_asset_url('img/demo/avatar/'.FAKER('avatar')) }}" alt="">
                                        {{ FAKER('full_name') }}
                                    </a>
                                </div>
                                <div class="list-col">
                                    <a href="#" class="title text-primary-dark">
                                        {{ PERSIAN_NUMBER(rand(1,100)).' تاپیک' }}
                                    </a>
                                </div>
                                <div class="list-col md">
                                        <span class="title">
                                            <span class="avatar-stack">
                                                @for($f=0;$f<rand(1,6);$f++)
                                                    <img class="mt-0" src="{{ app_asset_url('img/demo/avatar/'.FAKER('avatar')) }}" alt="">
                                                @endfor
                                                <span>{{ PERSIAN_NUMBER(rand(1,100000)) }}</span>
                                            </span>
                                        </span>
                                </div>
                                <div class="list-col">
                                    <span class="title">{{ PERSIAN_NUMBER(rand(1,100)).' امتیاز' }}</span>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
                <div class="content tab-content">
                    <div class="row">
                        <div class="col-12 padding-x">
                            <div class="row mb-4 padding-x">
                                <div class="col-md-2 col-sm-4 col-6 me-auto">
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
                    </div>
                    <div class="list-row head">
                        <div class="content align-items-center">
                            <div class="list-col flex-grow-1">
                                <span class="title">تاپیک</span>
                            </div>
                            <div class="list-col md">
                                <span class="title">نویسنده</span>
                            </div>
                            <div class="list-col">
                                <span class="title">لایک</span>
                            </div>
                            <div class="list-col">
                                <span class="title">تاریخ</span>
                            </div>
                        </div>
                    </div>
                    @for($i=0;$i<5;$i++)
                        <div class="list-row type-text">
                            <div class="content flex-wrap align-items-center">
                                <div class="list-col flex-grow-1">
                                    <a href="#" class="title text-primary-dark truncate">
                                        <i class="si-chart-bar"></i>
                                        {{ FAKER('question') }}
                                    </a>
                                </div>
                                <div class="list-col md">
                                    <a href="#" class="title text-primary-dark">
                                        <img class="mt-0 avatar" src="{{ app_asset_url('img/demo/avatar/'.FAKER('avatar')) }}" alt="{{ FAKER('full_name') }}">
                                        {{ FAKER('full_name') }}
                                    </a>
                                </div>
                                <div class="list-col">
                                        <span class="title">
                                            <span class="avatar-stack">
                                                @for($f=0;$f<rand(1,6);$f++)
                                                    <img class="mt-0" src="{{ app_asset_url('img/demo/avatar/'.FAKER('avatar')) }}" alt="">
                                                @endfor
                                                <span>{{ PERSIAN_NUMBER(rand(1,100)) }}</span>
                                            </span>
                                        </span>
                                </div>
                                <div class="list-col">
                                    <span class="title">{{ FAKER('date') }}</span>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </section>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::date-picker')
    @include('AppScript::magic-suggest')
    @include('AppScript::chartjs')
    <script>
        var delayed;
        new Chart(document.getElementById("myChart"), {
            type: 'bar',
            data: {
                labels: ["مرداد","شهریور","مهر", "آبان", "آذر", "دی"],
                datasets: [
                    {
                        label: "تعداد فروش",
                        backgroundColor: "#1273EB",
                        data: [133,221,783,2478,554,578]
                        //borderSkipped: false,
                        //if enable top comment give you 4 corners border radius,

                    }, {
                        label: "مبلغ فروش",
                        backgroundColor: "#838C95",
                        data: [408,547,675,734,211,2456]
                        //borderSkipped: false,
                        //if enable top comment give you 4 corners border radius
                    },
                ]
            },
            options: {
                animation: {
                    onComplete: () => {
                        delayed = true;
                    },
                    delay: (context) => {
                        let delay = 0;
                        if (context.type === 'data' && context.mode === 'default' && !delayed) {
                            delay = context.dataIndex * 300 + context.datasetIndex * 100;
                        }
                        return delay;
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            font: {
                                family: "'iransansxv', tahoma",
                                size: 16
                            },
                            boxHeight: 25,
                            boxWidth: 25,
                            padding: 40
                        },
                        position:'bottom'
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
                },
                scales: {
                    y: {
                        ticks: {
                            font: {
                                size: 13,
                                weight: 500
                            }
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 16,
                                family: "'iransansxv', tahoma",
                                lineHeight: 3
                            }
                        }
                    },
                },
                responsive: true,
                maintainAspectRatio: false
            }
        });

        new Chart(document.getElementById("pieChart"), {
            type: 'pie',
            data: {
                labels: ['سوال متداول', 'دستورالعمل', 'تجربه', 'آموزش', 'ارزش', 'عمومی'],
                datasets: [{
                    label: '# of Tomatoes',
                    data: [11, 19, 30, 5, 15, 25],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.5)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(75,91,192,0.2)',
                        'rgba(180,75,192,0.2)'
                    ]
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
                        position:'top'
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
