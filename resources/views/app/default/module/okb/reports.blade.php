@extends('app.default.layout.base')
@section('title', 'گزارشات')
@section('content')
    <div class="dash-content p-stable">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-agreement"></i>
                    <div class="text">
                        <span class="title">گزارشات</span>
                    </div>
                </div>
            </div>
            <div class="content">
                <div class="row pt-0 pt-md-4">
                    <div class="col-xl-7 col-lg-6 pe-0 pe-md-5">
                        <div class="list-row py-2">
                            <div class="content">
                                <span class="status bg-success-50"></span>
                                <div class="scrollable">
                                    <div class="list-col">
                                        <span class="title fw-700">امروز ( ۱مرداد )</span>
                                    </div>

                                    <div class="list-col sm">
                                        <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' کاربر' ?></span>
                                    </div>
                                    <div class="list-col sm">
                                        <span class="title"><?=PERSIAN_NUMBER(rand(20,40)).' ثبت‌نام' ?></span>
                                    </div>
                                    <div class="list-col md">
                                        <span class="title"><?=FAKER('price').' تومان فروش' ?></span>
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
                                        <span class="title"><?=PERSIAN_NUMBER(rand(40,100)).' کاربر' ?></span>
                                    </div>
                                    <div class="list-col sm">
                                        <span class="title"><?=PERSIAN_NUMBER(rand(20,40)).' ثبت‌نام' ?></span>
                                    </div>
                                    <div class="list-col md">
                                        <span class="title"><?=FAKER('price').' تومان فروش' ?></span>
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
                                        <span class="title"><?=PERSIAN_NUMBER(rand(600,1000)).' کاربر' ?></span>
                                    </div>
                                    <div class="list-col sm">
                                        <span class="title"><?=PERSIAN_NUMBER(rand(50,200)).' ثبت‌نام' ?></span>
                                    </div>
                                    <div class="list-col md">
                                        <span class="title"><?=FAKER('price').' تومان فروش' ?></span>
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
                                        <span class="title"><?=PERSIAN_NUMBER(rand(2000,3000)).' کاربر' ?></span>
                                    </div>
                                    <div class="list-col sm">
                                        <span class="title"><?=PERSIAN_NUMBER(rand(500,800)).' ثبت‌نام' ?></span>
                                    </div>
                                    <div class="list-col md">
                                        <span class="title"><?=FAKER('price').' تومان فروش' ?></span>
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
                                        <span class="title"><?=PERSIAN_NUMBER(rand(30000,40000)).' کاربر' ?></span>
                                    </div>
                                    <div class="list-col sm">
                                        <span class="title"><?=PERSIAN_NUMBER(rand(10000,20000)).' ثبت‌نام' ?></span>
                                    </div>
                                    <div class="list-col md">
                                        <span class="title"><?=FAKER('price').' تومان فروش' ?></span>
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
                                        <span class="title"><?=PERSIAN_NUMBER(rand(400000,500000)).' کاربر' ?></span>
                                    </div>
                                    <div class="list-col sm">
                                        <span class="title"><?=PERSIAN_NUMBER(rand(200000,350000)).' ثبت‌نام' ?></span>
                                    </div>
                                    <div class="list-col md me-auto">
                                        <span class="title"><?=FAKER('price').' تومان فروش' ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-6 pt-4 px-2 px-md-5">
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
                        <div class="funnel">
                            <div>
                                <span class="title">Attention</span>
                                <span class="subtitle">{{ PERSIAN_NUMBER(rand(1000,100000)).' کاربر' }}</span>
                                <a href="#" class="cta btn-circle sm si-arrow-top-right-r"></a>
                            </div>
                            <div>
                                <span class="title">Interest</span>
                                <span class="subtitle">{{ PERSIAN_NUMBER(rand(1000,100000)).' کاربر' }}</span>
                                <a href="#" class="cta btn-circle sm si-arrow-top-right-r"></a>
                            </div>
                            <div>
                                <span class="title">Desire</span>
                                <span class="subtitle">{{ PERSIAN_NUMBER(rand(1000,100000)).' کاربر' }}</span>
                                <a href="#" class="cta btn-circle sm si-arrow-top-right-r"></a>
                            </div>
                            <div>
                                <span class="title">Action</span>
                                <span class="subtitle">{{ PERSIAN_NUMBER(rand(1000,100000)).' کاربر' }}</span>
                                <a href="#" class="cta btn-circle sm si-arrow-top-right-r"></a>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-12 padding-x">
                        <div class="row pt-5 pb-4 mt-5 padding-x">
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
                        <div class="content flex-wrap">
                            <div class="list-col flex-grow-1">
                                <a href="#" class="title text-primary-dark truncate">
                                    <i class="si-chart-bar"></i>
                                    {{ FAKER('question') }}
                                </a>
                            </div>
                            <div class="list-col md">
                                <span class="title">{{ FAKER('full_name') }}</span>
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

                <div class="row">
                    <div class="col-12 padding-x">
                        <div class="row pt-5 pb-4 mt-5 padding-x">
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
                        <div class="content flex-wrap">
                            <div class="list-col flex-grow-1">
                                <a href="#" class="title text-primary-dark truncate">
                                    <i class="si-chart-bar"></i>
                                    {{ FAKER('question') }}
                                </a>
                            </div>
                            <div class="list-col md">
                                <span class="title">{{ FAKER('full_name') }}</span>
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

                <div class="row">
                    <div class="col-12 padding-x">
                        <div class="row pt-5 pb-4 mt-5 padding-x">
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
                        <div class="content flex-wrap">
                            <div class="list-col flex-grow-1">
                                <a href="#" class="title text-primary-dark truncate">
                                    <i class="si-chart-bar"></i>
                                    {{ FAKER('question') }}
                                </a>
                            </div>
                            <div class="list-col md">
                                <span class="title">{{ FAKER('full_name') }}</span>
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
    </script>
@endsection

