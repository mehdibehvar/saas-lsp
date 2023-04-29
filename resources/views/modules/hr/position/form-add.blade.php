@extends('layouts.base')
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
            <form class="content ajax-form" method="post"
                  action="{{ route('hr.position.create-or-update') }}"
                  data-jsc="ajax-form">
                @csrf
                <input type="hidden" name="position_id" value="{{ $position?->id }}">
                <div class="row padding-x pt-lg-5 pt-4 justify-content-center">
                    <div class="col-12">
                        <div class="row mb-3 align-items-center">
                            <div class="line-separator mt-0">اطلاعات پایه</div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>نام فارسی</label>
                                    <input type="text" name="name_fa" value="{{ $position->name_fa  ?? ''}}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group ltr">
                                    <label>Name latin</label>
                                    <input type="text" name="name_en" value="{{ $position->name_en  ?? '' }}">
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="input-group">
                                    <label>والد</label>
                                    <select name="parent_id" class="select-js-parent">
                                        @foreach($positions as $positionItem)
                                            <option
                                                    value="{{ $positionItem->id }}" {{ $position?->id == $positionItem->id ? 'selected' : '' }}>{{ $positionItem->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="input-group">
                                    <label>تیم</label>
                                    <select name="team" class="select-js-department">
                                        @foreach($teams as $team)
                                            <option
                                                    value="{{ $team->id }}" {{ $position?->team_id == $team->id ? 'selected' : '' }}>{{ $team->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="input-group">
                                    <label>آیکن</label>
                                    <select name="icon" class="select-js-icon">
                                        @for($i=0;$i<10;$i++)
                                            <option value="{{ rand(1,100000) }}">{{ FAKER('course_icon') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="input-group">
                                    <label>رنگ</label>
                                    <select name="color" class="select-js-color">
                                        @for($i=0;$i<10;$i++)
                                            <option class="" style="background: red"
                                                    value="{{ rand(1,100000) }}">{{ FAKER('color') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-3">
                                <div class="input-group">
                                    <label>نقش ها</label>
                                    <select name="roles" class="select-js-color">
                                        @foreach($roles as $role)
                                            <option class="" style="background: red"
                                                    value="{{ $role->id }}">{{ $role->name_en }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label>
                                    <input class="switch" type="checkbox"
                                           name="is_hiring" {{ $position?->is_hiring == 1 ? 'checked' : '' }}>
                                    در حال استخدام
                                </label>
                            </div>
                            <div class="line-separator">اطلاعات حقوقی</div>
                            <div class="col-sm-6 col-xl-4">
                                <div class="input-group">
                                    <label>حداقل حقوق (تومان)</label>
                                    <input type="number" name="min_salary" class="ltr"
                                           value="{{ $position?->min_salary }}">
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-4">
                                <div class="input-group">
                                    <label>حداکثر حقوق (تومان)</label>
                                    <input type="number" name="max_salary" class="ltr"
                                           value="{{ $position?->max_salary }}">
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-4">
                                <div class="input-group">
                                    <label>تعداد ساعت کاری</label>
                                    <input type="number" name="work_hours" class="ltr"
                                           value="{{ $position?->work_hours }}">
                                </div>
                            </div>
                            <div class="line-separator">مدل شایستگی (مهارت و ویژگی‌های مورد نیاز جایگاه شغلی)</div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-xxl-3 col-sm-6">
                                        <div class="card text-pattern primary h-100">
                                            <div class="header">
                                                <i class="si-briefcase"></i>
                                                مهارت‌های مدیریت
                                            </div>
                                            <div class="px-0">
                                                <ul class="list hoverable-list inline p-xs">
                                                    <li>
                                                        <span>مهارت مذاکره</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <span>مهارت فروش</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <span>مهارت برنامه‌نویسی</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <span>مهارت سئو</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="footer mt-auto">
                                                <div class="input-group">
                                                    <select class="select-js-competency">
                                                        <option value="#"></option>
                                                    </select>
                                                    <a href="#" class="btn fs-22 si-plus-r float-start"></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-3 col-sm-6">
                                        <div class="card text-pattern warning h-100">
                                            <div class="header">
                                                <i class="si-fire"></i>
                                                مهارت‌های سخت
                                            </div>
                                            <div class="px-0">
                                                <ul class="list hoverable-list inline p-xs">
                                                    <li>
                                                        <span>مهارت مذاکره</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <span>مهارت فروش</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <span>مهارت برنامه‌نویسی</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <span>مهارت سئو</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="footer mt-auto">
                                                <div class="input-group">
                                                    <select class="select-js-competency">
                                                        <option value="#"></option>
                                                    </select>
                                                    <a href="#" class="btn fs-22 si-plus-r float-start"></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-3 col-sm-6">
                                        <div class="card text-pattern purple h-100">
                                            <div class="header">
                                                <i class="si-star"></i>
                                                مهارت‌های نرم
                                            </div>
                                            <div class="px-0">
                                                <ul class="list hoverable-list inline p-xs">
                                                    <li>
                                                        <span>مهارت مذاکره</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <span>مهارت فروش</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <span>مهارت برنامه‌نویسی</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <span>مهارت سئو</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="footer mt-auto">
                                                <div class="input-group">
                                                    <select class="select-js-competency">
                                                        <option value="#"></option>
                                                    </select>
                                                    <a href="#" class="btn fs-22 si-plus-r float-start"></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-3 col-sm-6">
                                        <div class="card text-pattern success h-100">
                                            <div class="header">
                                                <i class="si-emotion-happy"></i>
                                                ویژگی‌های شخصیتی
                                            </div>
                                            <div class="px-0">
                                                <ul class="list hoverable-list inline p-xs">
                                                    <li>
                                                        <span>مهارت مذاکره</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <span>مهارت فروش</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <span>مهارت برنامه‌نویسی</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <span>مهارت سئو</span>
                                                        <div class="info">
                                                            <output
                                                                    class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                            <input type="range" min="1" max="100" style="width: 75px"
                                                                   value="0"
                                                                   oninput="this.previousElementSibling.value = this.value">
                                                            <i class="si-trash-r hoverable fs-18"></i>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="footer mt-auto">
                                                <div class="input-group">
                                                    <select class="select-js-competency">
                                                        <option value="#"></option>
                                                    </select>
                                                    <a href="#" class="btn fs-22 si-plus-r float-start"></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="line-separator">شرح وظایف</div>
                            <div class="col-12">
                                <div class="ajax-response"></div>
                            </div>
                            <div class="col-sm-3 col-lg-2 me-auto mt-4">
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
    @include('Script::magic-suggest')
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
        $('.select-js-competency').magicSuggest({
            placeholder: 'جستجوی شایستگی ...',
            cls: 'select-js w-100',
            allowFreeEntries: false,
            maxSelection: 1
        });
    </script>
    @include('Script::chartjs')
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
