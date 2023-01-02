@extends('app.default.layout.base')
@section('title', 'افزودن/ویرایش کارمند')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-user-plus"></i>
                    <div class="text">
                        <span class="title">افزودن/ویرایش کارمند</span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form" enctype="multipart/form-data" method="post" action="">
                @csrf
                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-lg-9">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="line-separator first">اطلاعات فردی</div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>انتخاب کاربر</label>
                                    <select name="user_id" id="" class="select-js-user_id">
                                        <option value="">انتخاب کن ...</option>
                                        @for($i=0;$i<10;$i++)
                                            <option value="{{ rand(1,100000) }}">{{ FAKER('full_name') }}</option>
                                            @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>نام نمایشی</label>
                                    <input type="text" name="fullname" value="">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>موبایل</label>
                                    <input type="text" name="infos['mobile']" value="" class="ltr">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>جنسیت</label>
                                    <select name="sex" id="" class="select-js-sex">
                                        <option value="male">مرد</option>
                                        <option value="female">زن</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="input textarea">
                                    <label>آدرس</label>
                                    <textarea type="text" name="infos['address']" rows="1"></textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group">
                                    <label>تصویر پرسنلی</label>
                                    <label class="btn primary full" for="file-image">
                                        <i class="si-user-circle"></i>انتخاب تصویر
                                        <input type="file" name="image" id="file-image" class="d-none">
                                    </label>
                                </div>
                            </div>
                            <div class="line-separator">اطلاعات حقوقی</div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>دپارتمان</label>
                                    <select name="department_id" id="" class="select-js-department_id">
                                        <option value="">انتخاب کن ...</option>
                                        @for($i=0;$i<10;$i++)
                                            <option value="{{ rand(1,100000) }}">{{ FAKER('employees_position_fa') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>پوزیشن شغلی</label>
                                    <select name="position_id" id="" class="select-js-position_id">
                                        <option value="">انتخاب کن ...</option>
                                        @for($i=0;$i<10;$i++)
                                            <option value="{{ rand(1,100000) }}">{{ FAKER('employees_position_fa') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>حقوق</label>
                                    <input type="text" name="salary" value="" class="ltr">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>نوع قرارداد</label>
                                    <select name="contract_type" id="" class="select-js-contract_type">
                                        <option value="">انتخاب کن ...</option>
                                        <option value="1">قرارداد رسمی</option>
                                        <option value="2">قرارداد موقت</option>
                                        <option value="3">فریلنسر</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>سرپرست</label>
                                    <select name="supervisor" id="" class="select-js-supervisor">
                                        <option value="">انتخاب کن ...</option>
                                        @for($i=0;$i<10;$i++)
                                            <option value="{{ rand(1,100000) }}">{{ FAKER('full_name') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input textarea">
                                    <textarea name="description"></textarea>
                                    <label>توضیحات ...</label>
                                </div>
                            </div>
                            <div class="line-separator">محاسبه میزان شایستگی</div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-lg-7">
                                        <div class="row">
                                            @for($i=1;$i<=20;$i++)
                                                <div class="col-12">
                                                    <span class="question fw-700 fs-20">{{ PERSIAN_NUMBER($i).') '.FAKER('competency_question') }}</span>
                                                    <div class="col-12 mt-3 mb-4 pb-3">
                                                        <label class="ms-4 fs-18">
                                                            <input type="radio" name="" value="">
                                                            خیلی بد
                                                        </label>
                                                        <label class="ms-4 mb-2 fs-18">
                                                            <input type="radio" name="" value="">
                                                            بد
                                                        </label>
                                                        <label class="ms-4 mb-2 fs-18">
                                                            <input type="radio" name="" value="">
                                                            خوب
                                                        </label>
                                                        <label class="ms-4 mb-2 fs-18">
                                                            <input type="radio" name="" value="">
                                                            عالی
                                                        </label>
                                                    </div>
                                                </div>
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <canvas class="sticky-top" id="canvas" style="height: 400px; top: 170px"></canvas>
                                    </div>
                                </div>
                            </div>


                            <div class="col-sm-3 me-auto mt-4">
                                <button type="submit" class="btn-primary w-100">
                                    ذخیره
                                    <i class="si-arrow-left-r"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-user_id').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('.select-js-sex').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('.select-js-department_id').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('.select-js-position_id').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('.select-js-contract_type').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('.select-js-supervisor').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
    </script>
    @include('AppScript::chartjs')
    <script>
        var ctx = $("#canvas");
        var data = {
            labels: ["مدیریت", "تخصص", "شخصیت", "مهارت"],
            datasets: [
                {
                    label: "شایستگی کارمند",
                    backgroundColor: "rgba(252,161,32,.5)",
                    pointBackgroundColor: "#FCA120",
                    data: [66, 90, 100, 79],
                },
                {
                    label: "شایستگی پایه",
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
