@extends('layouts.base')
@section('title', 'داشبورد مدیریت')
@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard'=>true])
        @slot('items', ['داشبورد مدیریت'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            <section class="transparent">
                <div class="card-info grid row row-fix mb-2 mb-sm-0">
                    <div class="col-xl-3 col-6">
                        <div class="item lg active"
                             style="--color-active: var(--primary)">
                            <i class="icon si-video-queue"></i>
                            <div class="text">
                                <span class="title"><?= PERSIAN_NUMBER(rand(1, 6)) . ' دوره' ?></span>
                                <span class="subtitle d-none d-md-flex">ثبت نام شده</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-6">
                        <div class="item lg active"
                             style="--color-active: var(--warning)">
                            <i class="icon si-comment-2-question"></i>
                            <div class="text">
                                <span class="title"><?= PERSIAN_NUMBER(rand(1, 6)) . ' سوال' ?></span>
                                <span class="subtitle d-none d-md-flex">پرسیده شده</span>
                            </div>
                            <div class="overlay">فعالیت بیشتر شما در بخش پرسش و پاسخ و تعامل بیشتر
                                با منتور ها و دانشجویان دوره، به روند یادگیری شما کمک ویژه می کند.
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-6">
                        <a href="#" class="item lg active"
                           style="--color-active: var(--success)">
                            <i class="icon si-comment-2-text"></i>
                            <div class="text">
                                <span class="title"><?= PERSIAN_NUMBER(rand(1, 6)) . ' نظر' ?></span>
                                <span class="subtitle d-none d-md-flex">مطرح‌شده</span>
                            </div>
                            <div class="overlay">حتما بعد از مشاهده جلسات دوره نظر خودتون رو در مورد اون جلسه با بقیه
                                به اشتراک بگذارید
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-6">
                        <div class="item lg active"
                             style="--color-active: var(--danger)">
                            <i class="icon si-heart"></i>
                            <div class="text">
                                <span class="title"><?= PERSIAN_NUMBER(rand(1, 5000)) . ' روز' ?></span>
                                <span class="subtitle d-none d-md-flex">با سون لرن</span>
                            </div>
                            <div class="overlay">۳۴۱۶ روز پیش شما به جمع سون لرنی ها پیوستید، از همراهی تون متشکریم
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section>
                <div class="header card-info p-0">
                    <a class="item active">
                        <i class="icon si-comments"></i>
                        <div class="text">
                            <span class="title">وضعیت تاپیک های شما</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-shopping-bag"></i>
                        <div class="text">
                            <span class="title">فروش دوره‌ها</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-chart-line"></i>
                        <div class="text">
                            <span class="title">فروش کلی</span>
                        </div>
                    </a>
                </div>
                <div class="content padding pt-0">
                    <div class="row">
                        <div class="col-12 pb-5">
                            <div class="row">
                                <div class="col-xl-2 col-md-3 col-sm-4">
                                    <select name="" id="" class="select2 sm">
                                        <?php for ($i = 1;
                                                   $i <= 4;
                                                   $i++): ?>
                                        <option value="{{ $i }}"><?= FAKER('course') ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-xl-4 col-md-5 col-sm-8">
                                    <label class="btn sm">
                                        <input type="radio" name="" value="">
                                        روزانه
                                    </label>
                                    <label class="btn sm">
                                        <input type="radio" name="" value="">
                                        ماهانه
                                    </label>
                                    <label class="btn sm">
                                        <input type="radio" name="" value="">
                                        سالانه
                                    </label>
                                </div>
                                <div class="col-md-2 col-sm-4 col-6">
                                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ شروع">
                                </div>
                                <div class="col-md-2 col-sm-4 col-6">
                                    <input type="text" name="" class="datepicker sm" placeholder="تاریخ پایان">
                                </div>
                                <div class="col-md-2 col-sm-4 me-auto">
                                    <button class="btn-primary sm w-100">نمایش اطلاعات</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 pb-5">
                            <canvas id="myChart"></canvas>
                        </div>
                        <div class="col-12">
                            <canvas id="myChart2" style="height: 400px"></canvas>
                        </div>
                        <div class="col-12">
                            <canvas id="myChart3" style="height: 400px"></canvas>
                        </div>
                    </div>
                </div>
            </section>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::date-picker')
    @include('Script::chartjs')
    <script>
        var delayed;
        new Chart(document.getElementById("myChart"), {
            type: 'doughnut',
            data: {
                labels: @json($charts['pie']['labels']?? []),
                datasets: [
                    {
                        backgroundColor: @json($charts['pie']['colors']?? []),
                        data: @json($charts['pie']['data']?? [])
                    }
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
                                size: 13
                            },
                            boxHeight: 25,
                            boxWidth: 25,
                            padding: 20,
                        },
                        position: 'bottom'
                    },
                    tooltip: {
                        caretSize: 0,
                        cornerRadius: 12,
                        bodySpacing: 100,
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
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
    <script>


        var delayed;
        new Chart(document.getElementById("myChart2"), {
            type: 'bar',
            data: {
                labels: @json($charts['bar']['labels']?? []),
                datasets: [
                    {
                        label: "تعداد فروش",
                        // backgroundColor: "#1273EB",
                        backgroundColor: @json($charts['bar']['colors']?? []),
                        data: @json($charts['bar']['data']?? [])
                        //borderSkipped: false,
                        //if enable top comment give you 4 corners border radius,

                    }, {
                        label: "مبلغ فروش",
                        backgroundColor: "#838C95",
                        data: @json($charts['bar']['data']?? [])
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
                        position: 'bottom'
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
    <script>
        var data = @json($charts['scatter']['data'] ?? [])
            /* var data = [{
                 x: 5,
                 y: 4
             }, {
                 x: 2,
                 y: 14
             },
                 {
                     x: 4,
                     y: 12
                 },
                 {
                     x: 2,
                     y: 10
                 },
                 {
                     x: 3,
                     y: 4
                 },
                 {
                     x: 3,
                     y: 5
                 },
                 {
                     x: 3,
                     y: 8
                 },
                 {
                     x: 6,
                     y: 12

                 }];*/
            new Chart(document.getElementById('myChart3'), {
                type: 'scatter',
                data: {
                    datasets: [{
                        label: 'فروش', // Name the series
                        data: data, // Specify the data values array
                        borderColor: '#1273EB', // Add custom color border
                        backgroundColor: '#1273EB', // Add custom color background (Points and Fill)
                    }]
                },
                options: {
                    interaction: {
                        intersect: false,
                        mode: 'nearest'
                    },
                    responsive: true,
                    plugins: {
                        legend: {
                            labels: {
                                font: {
                                    family: "'iransansxv', tahoma",
                                    size: 14
                                },
                                boxHeight: 10,
                                boxWidth: 10,
                                padding: 15
                            },
                            position: 'top'
                        },
                        tooltip: {
                            callbacks: {
                                footer: function (tooltipItems) {
                                    let text = '';
                                    tooltipItems.forEach(function (tooltipItem) {
                                        text = tooltipItem.raw.t;
                                    });
                                    return text;
                                },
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
                        },
                        title: {
                            display: true,
                            text: 'عنوان جدول',
                            font: {
                                family: "'iransansxv', tahoma",
                                size: 16
                            }
                        }
                    }
                }
            });
    </script>
@endsection
