@extends('app.default.layout.base')
@section('title', 'افزودن/ویرایش پوزیشن‌ شغلی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-briefcase"></i>
                    <div class="text">
                        <span class="title">افزودن/ویرایش پوزیشن‌ شغلی</span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form" enctype="multipart/form-data" method="post" action="">
                @csrf
                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="line-separator first">اطلاعات پایه</div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>نام</label>
                                    <input type="text" name="name_fa">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group ltr">
                                    <label>Name</label>
                                    <input type="text" name="name_fa">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>والد</label>
                                    <select name="parent" class="select-js-parent">
                                        @for($i=0;$i<10;$i++)
                                            <option value="{{ rand(1,100000) }}">{{ FAKER('employees_position_fa') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>دپارتمان</label>
                                    <select name="department" class="select-js-department">
                                        @for($i=0;$i<10;$i++)
                                            <option value="{{ rand(1,100000) }}">{{ FAKER('employees_position_fa') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label class="min-w-fit">آیکن</label>
                                    <select name="meta['icon']" class="select-js-icon">
                                        @for($i=0;$i<10;$i++)
                                            <option value="{{ rand(1,100000) }}">{{ FAKER('course_icon') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label class="min-w-fit">رنگ</label>
                                    <select name="meta['color']" class="select-js-color">
                                        @for($i=0;$i<10;$i++)
                                            <option class="" style="background: red" value="{{ rand(1,100000) }}">{{ FAKER('color') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="line-separator">اطلاعات حقوقی</div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>حداقل حقوق (تومان)</label>
                                    <input type="number" name="meta['min_salary']" class="ltr">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>حداکثر حقوق (تومان)</label>
                                    <input type="number" name="meta['max_salary']" class="ltr">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>تعداد ساعت کاری</label>
                                    <input type="number" name="meta['working_hours']" class="ltr">
                                </div>
                            </div>
                            <div class="line-separator">مدل شایستگی</div>
                            <div class="col-12">
                                <div class="row justify-content-between">
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="card text-pattern primary h-100">
                                                    <div class="header">
                                                        <i class="si-star"></i>
                                                        دوره‌های تکنیکال
                                                    </div>
                                                    <div class="px-2">
                                                        <div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">کلیدهای میانبر</span>
                                                                </div>
                                                            </div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">گریدبندی بر اساس Layout و Square</span>
                                                                </div>
                                                            </div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">متخصص ASP.NET</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">ماسک کردن (Mask)</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">کامپوننت ها ، Character Style ها و تب Assets</span>
                                                                </div>
                                                            </div>
                                                            <div class="accordion expanded">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">الفبای برنامه نویسی</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">خروجی گرفتن (Exporting)</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">آشنایی با وایرفریم ، انواع آن و ابزارهای مورد نیاز</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">خروجی گرفتن (Exporting)</span>
                                                                </div>
                                                            </div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">متخصص مهندسی داده و بیگ دیتا</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">پلاگین ها و معرفی آنها (Plugins)</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">معرفی و آشنایی Wireframe</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="footer d-inline mt-auto">
                                                        <div class="row">
                                                            <div class="col-xl-9 col-10">
                                                                <div class="ms-ctn form-control select-js w-100" style="" id=""><span class="ms-helper " style="display: none;"></span><div class="ms-sel-ctn"><input type="text" class="" placeholder="متن خود را وارد کنید" style="width: 188.7px;"><div style="display: none;"></div></div><div class="ms-trigger"><div class="ms-trigger-ico"></div></div></div>
                                                            </div>
                                                            <div class="col-xl-3 col-2">
                                                                <a href="#" class="btn si-plus-r w-100"></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="card text-pattern warning h-100">
                                                    <div class="header">
                                                        <i class="si-flag-2"></i>
                                                        مهارت نرم
                                                    </div>
                                                    <div class="px-2">
                                                        <div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">طراحی همزمان و ارسال نظر (Multiplayer &amp; Commenting)</span>
                                                                </div>
                                                            </div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">کامپوننت ها ، Character Style ها و تب Assets</span>
                                                                </div>
                                                            </div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">متخصص علم داده</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">قوانین تجربه کاربری - گشتالت (UX Principles Gestalt)</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">آشنایی با وایرفریم ، انواع آن و ابزارهای مورد نیاز</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">چیدمان و طرح بندی (Layout)</span>
                                                                </div>
                                                            </div>
                                                            <div class="accordion expanded">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">متخصص فلاتر</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">آشنایی با پروتوتایپ و انواع آن - قسمت دوم</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">طراحی بر اساس Grid و Layout</span>
                                                                </div>
                                                            </div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">متخصص UI</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">خروجی گرفتن (Exporting)</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">گریدبندی بر اساس Layout و Square</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">پروتوتایپ در Adobe XD - قسمت اول</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="footer d-inline mt-auto">
                                                        <div class="row">
                                                            <div class="col-xl-9 col-10">
                                                                <div class="ms-ctn form-control select-js w-100" style="" id=""><span class="ms-helper " style="display: none;"></span><div class="ms-sel-ctn"><input type="text" class="" placeholder="متن خود را وارد کنید" style="width: 188.7px;"><div style="display: none;"></div></div><div class="ms-trigger"><div class="ms-trigger-ico"></div></div></div>
                                                            </div>
                                                            <div class="col-xl-3 col-2">
                                                                <a href="#" class="btn si-plus-r w-100"></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="card text-pattern purple h-100">
                                                    <div class="header">
                                                        <i class="si-thumbs-up"></i>
                                                        دوره‌های کاربردی
                                                    </div>
                                                    <div class="px-2">
                                                        <div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">قوانین تجربه کاربری - گشتالت (UX Principles Gestalt)</span>
                                                                </div>
                                                            </div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">خروجی گرفتن (Exporting)</span>
                                                                </div>
                                                            </div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">متخصص طراحی وب</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">گردش کاربر (Userflow)</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">طراحی بر اساس Grid و Layout</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">چیدمان و طرح بندی (Layout)</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="footer d-inline mt-auto">
                                                        <div class="row">
                                                            <div class="col-xl-9 col-10">
                                                                <div class="ms-ctn form-control select-js w-100" style="" id=""><span class="ms-helper " style="display: none;"></span><div class="ms-sel-ctn"><input type="text" class="" placeholder="متن خود را وارد کنید" style="width: 188.7px;"><div style="display: none;"></div></div><div class="ms-trigger"><div class="ms-trigger-ico"></div></div></div>
                                                            </div>
                                                            <div class="col-xl-3 col-2">
                                                                <a href="#" class="btn si-plus-r w-100"></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="card text-pattern primary h-100">
                                                    <div class="header">
                                                        <i class="si-star"></i>
                                                        دوره‌های تکنیکال
                                                    </div>
                                                    <div class="px-2">
                                                        <div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">کلیدهای میانبر</span>
                                                                </div>
                                                            </div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">گریدبندی بر اساس Layout و Square</span>
                                                                </div>
                                                            </div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">متخصص ASP.NET</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">ماسک کردن (Mask)</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">کامپوننت ها ، Character Style ها و تب Assets</span>
                                                                </div>
                                                            </div>
                                                            <div class="accordion expanded">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">الفبای برنامه نویسی</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">خروجی گرفتن (Exporting)</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">آشنایی با وایرفریم ، انواع آن و ابزارهای مورد نیاز</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">خروجی گرفتن (Exporting)</span>
                                                                </div>
                                                            </div>
                                                            <div class="accordion">
                                                                <div class="label">
                                                                    <i class="icon hoverable si-arrows-move-2-r"></i>
                                                                    <span class="truncate fw-700">متخصص مهندسی داده و بیگ دیتا</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">پلاگین ها و معرفی آنها (Plugins)</span>
                                                                </div>
                                                                <div class="px-3 mb-0">
                                                                    <i class="icon hoverable si-align-right-r"></i>
                                                                    <span class="truncate">معرفی و آشنایی Wireframe</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="footer d-inline mt-auto">
                                                        <div class="row">
                                                            <div class="col-xl-9 col-10">
                                                                <div class="ms-ctn form-control select-js w-100" style="" id=""><span class="ms-helper " style="display: none;"></span><div class="ms-sel-ctn"><input type="text" class="" placeholder="متن خود را وارد کنید" style="width: 188.7px;"><div style="display: none;"></div></div><div class="ms-trigger"><div class="ms-trigger-ico"></div></div></div>
                                                            </div>
                                                            <div class="col-xl-3 col-2">
                                                                <a href="#" class="btn si-plus-r w-100"></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-5">
                                        <canvas class="sticky-top" id="canvas" style="height: 400px; top: 170px"></canvas>
                                    </div>
                                </div>
                            </div>

                            <div class="line-separator">شرح وظایف</div>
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
        $('.select-js-parent').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
            allowFreeEntries: false,
            maxSelection: 1
        });
        $('.select-js-department').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
            allowFreeEntries: false,
            maxSelection: 1
        });
        $('.select-js-icon').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
            allowFreeEntries: false,
            maxSelection: 1
        });
        $('.select-js-color').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
            allowFreeEntries: false,
            maxSelection: 1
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
