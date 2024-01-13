@extends('layouts.base')
@section('title', 'گزارشات')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['گزارشات'])
    @endcomponent
@endsection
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
            <div class="content padding">
                <div class="row pt-0 pt-md-4 pb-4">
                    <div class="col-xl-7 col-lg-6 pe-0 pe-md-5">
                        <div class="list-row py-2">
                            <div class="content">
                                <span class="status bg-success-50"></span>
                                <div class="scrollable">
                                    <div class="list-col">
                                        <span class="title fw-700">امروز ( ۱مرداد )</span>
                                    </div>

                                    <div class="list-col sm">
                                        <span class="title"><?= PERSIAN_NUMBER(rand(40, 100)) . ' کاربر' ?></span>
                                    </div>
                                    <div class="list-col sm">
                                        <span class="title"><?= PERSIAN_NUMBER(rand(20, 40)) . ' ثبت‌نام' ?></span>
                                    </div>
                                    <div class="list-col md">
                                        <span class="title"><?= FAKER('price') . ' تومان فروش' ?></span>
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
                                        <span class="title"><?= PERSIAN_NUMBER(rand(40, 100)) . ' کاربر' ?></span>
                                    </div>
                                    <div class="list-col sm">
                                        <span class="title"><?= PERSIAN_NUMBER(rand(20, 40)) . ' ثبت‌نام' ?></span>
                                    </div>
                                    <div class="list-col md">
                                        <span class="title"><?= FAKER('price') . ' تومان فروش' ?></span>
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
                                        <span class="title"><?= PERSIAN_NUMBER(rand(600, 1000)) . ' کاربر' ?></span>
                                    </div>
                                    <div class="list-col sm">
                                        <span class="title"><?= PERSIAN_NUMBER(rand(50, 200)) . ' ثبت‌نام' ?></span>
                                    </div>
                                    <div class="list-col md">
                                        <span class="title"><?= FAKER('price') . ' تومان فروش' ?></span>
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
                                        <span class="title"><?= PERSIAN_NUMBER(rand(2000, 3000)) . ' کاربر' ?></span>
                                    </div>
                                    <div class="list-col sm">
                                        <span class="title"><?= PERSIAN_NUMBER(rand(500, 800)) . ' ثبت‌نام' ?></span>
                                    </div>
                                    <div class="list-col md">
                                        <span class="title"><?= FAKER('price') . ' تومان فروش' ?></span>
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
                                        <span class="title"><?= PERSIAN_NUMBER(rand(30000, 40000)) . ' کاربر' ?></span>
                                    </div>
                                    <div class="list-col sm">
                                        <span class="title"><?= PERSIAN_NUMBER(rand(10000, 20000)) . ' ثبت‌نام' ?></span>
                                    </div>
                                    <div class="list-col md">
                                        <span class="title"><?= FAKER('price') . ' تومان فروش' ?></span>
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
                                        <span class="title"><?= PERSIAN_NUMBER(rand(400000, 500000)) . ' کاربر' ?></span>
                                    </div>
                                    <div class="list-col sm">
                                        <span class="title"><?= PERSIAN_NUMBER(rand(200000, 350000)) . ' ثبت‌نام' ?></span>
                                    </div>
                                    <div class="list-col md me-auto">
                                        <span class="title"><?= FAKER('price') . ' تومان فروش' ?></span>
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
                    <div class="col-12 py-5 mt-5">
                        <div class="row">
                            <div class="col-xl-2 col-md-3 col-sm-4">
                                <select name="" id="" class="select2">
                                    <option></option>
                                    <?php for ($i = 1;
                                               $i <= 4;
                                               $i++): ?>
                                    <option value="{{ $i }}"><?= FAKER('course') ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-xl-4 col-md-5 col-sm-8">
                                <div class="row gap-0">
                                    <div class="col-4 col-xxl-3">
                                        <label class="btn sm w-100 justify-content-start">
                                            <input type="radio" name="" value="">
                                            روزانه
                                        </label>
                                    </div>
                                    <div class="col-4 col-xxl-3">
                                        <label class="btn sm w-100 justify-content-start">
                                            <input type="radio" name="" value="">
                                            ماهانه
                                        </label>
                                    </div>
                                    <div class="col-4 col-xxl-3">
                                        <label class="btn sm w-100 justify-content-start">
                                            <input type="radio" name="" value="">
                                            سالانه
                                        </label>
                                    </div>
                                </div>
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
                    <div class="col-12">
                        <div id="marketing-report-chart"></div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::date-picker')
  <script src="{{ Vite::asset('resources/assets/js/charts/marketing-report-chart.js')}}" type="module"></script>
@endsection
