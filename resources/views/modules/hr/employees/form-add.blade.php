@extends('layouts.base')
@php($title=request()->is('*/edit')?'ویرایش کارمند':'افزودن کارمند')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [
                route('hr.employees.list') => 'کارکنان',$title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-user-plus"></i>
                    <div class="text">
                        <span class="title">{{$title}}</span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form" enctype="multipart/form-data" method="post"
                  action="{{ route('hr.employees.create-or-update') }}" data-jsc="ajax-form">
                @csrf
                <input type="hidden" name="employee_id" value="{{ $employee['id'] ?? '' }}">
                <div class="row padding-x pt-lg-5 pt-4 justify-content-center">
                    <div class="col-lg-9">
                        <div class="row mb-3 align-items-center">
                            <div class="line-separator mt-0">اطلاعات فردی</div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    @if(request()->is('*/edit'))
                                        <select name="user_id">
                                            <option value="{{ $employee['user']->id }}" selected>{{ $employee['user']->real_name }} - {{ $employee['user']->email }}</option>
                                        </select>
                                    @else
                                        <label>انتخاب کاربر</label>
                                        <select name="user_id" id="users_list" class="select2">
                                        </select>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>نام نمایشی</label>
                                    <input type="text" name="full_name" value="{{ $employee['full_name'] }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>موبایل</label>
                                    <input type="text" name="mobile" value="{{ $employee['mobile'] }}" class="ltr">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>جنسیت</label>
                                    <select name="gender" id="" class="select2">
                                        <option value="male" {{ $employee['gender'] == 'male' ? 'selected' : '' }}>مرد
                                        </option>
                                        <option value="female" {{ $employee['gender'] == 'female' ? 'selected' : '' }} >
                                            زن
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>شروع همکاری</label>
                                    <input type="text" name="starts_at" value="{{ $employee['starts_at'] }}"
                                           class="datepicker ltr">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>پایان همکاری</label>
                                    <input type="text" name="ends_at" value="{{ $employee['ends_at'] }}"
                                           class="datepicker ltr">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>وضعیت</label>
                                    <select name="status" id="" class="select2">
                                        <option value="">انتخاب کن ...</option>
                                        @foreach($employee['statuses'] as $name => $persianName)
                                            <option value="{{ $name }}" {{ $employee['status']?->value == $name ? 'selected' : '' }}>{{ $persianName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="input textarea">
                                    <label>آدرس</label>
                                    <textarea type="text" name="address"
                                              rows="1">{{ $employee['address'] }}</textarea>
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
                                    <label>تیم</label>
                                    <select name="team_id" id="" class="select2">
                                        <option value="">انتخاب کن ...</option>
                                        @foreach($employee['teams'] as $team)
                                            <option
                                                value="{{ $team->id }}" {{ in_array($employee['team_id'], $teams?->pluck('id')->toArray()) }}>{{ $team->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>پوزیشن شغلی</label>
                                    <select name="position_id" id="position" class="select2">
                                        <option value="">انتخاب کن ...</option>
                                        @foreach($employee['positions'] as $position)
                                            <option
                                                value="{{ $position->id }}" {{ $employee['position_id'] == $position->id ? 'selected' : '' }}>{{ $position->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>پوزیشن های دیگر</label>
                                    <select name="other_positions[]" id="other_positions" class="select2" multiple>
                                        <option value="">انتخاب کن ...</option>
                                        @foreach($employee['positions'] as $position)
                                            <option
                                                value="{{ $position->id }}" {{ in_array($position->id, ($employee['other_positions'] ?? [])) ? 'selected' : '' }}>{{ $position->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>حقوق</label>
                                    <input type="text" name="salary" value="{{ $employee['salary'] }}" class="ltr">
                                </div>
                            </div>
                            <div class="col-sm-6"   >
                                <div class="input-group">
                                    <label>نوع قرارداد</label>
                                    <select name="contract_type" id="" class="select2">
                                        <option value="">انتخاب کن ...</option>
                                        @foreach($employee['contract_types'] as $name => $persianName)
                                            <option
                                                value="{{ $name }}" {{ $employee['contract_type']?->value == $name  ? 'selected' : '' }}>{{ $persianName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>سرپرست</label>
                                    <select name="supervisor" id="employees_list" class="select2">
                                        <option value="{{ $employee['supervisor_employee_id'] }}">{{ $employee['supervisor']?->full_name ?? '' }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input textarea">
                                    <textarea name="description">{{ $employee['description'] }}</textarea>
                                    <label>توضیحات ...</label>
                                </div>
                            </div>
                            <div class="col-sm-3 me-auto mt-4">
                                <button type="submit" class="btn-primary w-100">
                                    ذخیره
                                    <i class="si-arrow-left-r"></i>
                                </button>
                            </div>
                            <div class="line-separator">محاسبه میزان شایستگی</div>
                            <div class="col-12">
                                <div
                                    class="row justify-content-between align-items-lg-start align-items-center flex-column-reverse flex-lg-row">
                                    <div class="col-xl-5 col-lg-6">
                                        <div class="row">
                                            <div class="col-lg-12 col-sm-6">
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
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <span>مهارت فروش</span>
                                                                <div class="info">
                                                                    <output
                                                                        class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <span>مهارت برنامه‌نویسی</span>
                                                                <div class="info">
                                                                    <output
                                                                        class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <span>مهارت سئو</span>
                                                                <div class="info">
                                                                    <output
                                                                        class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 col-sm-6">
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
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <span>مهارت فروش</span>
                                                                <div class="info">
                                                                    <output
                                                                        class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <span>مهارت برنامه‌نویسی</span>
                                                                <div class="info">
                                                                    <output
                                                                        class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <span>مهارت سئو</span>
                                                                <div class="info">
                                                                    <output
                                                                        class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 col-sm-6">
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
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <span>مهارت فروش</span>
                                                                <div class="info">
                                                                    <output
                                                                        class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <span>مهارت برنامه‌نویسی</span>
                                                                <div class="info">
                                                                    <output
                                                                        class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <span>مهارت سئو</span>
                                                                <div class="info">
                                                                    <output
                                                                        class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 col-sm-6">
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
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <span>مهارت فروش</span>
                                                                <div class="info">
                                                                    <output
                                                                        class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <span>مهارت برنامه‌نویسی</span>
                                                                <div class="info">
                                                                    <output
                                                                        class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                            <li>
                                                                <span>مهارت سئو</span>
                                                                <div class="info">
                                                                    <output
                                                                        class="fw-700 fs-15">{{ $question->point ?? '-' }}</output>
                                                                    <input type="range" min="1" max="100"
                                                                           style="width: 75px" value="0"
                                                                           oninput="this.previousElementSibling.value = this.value">
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-sm-8">
                                        <canvas class="sticky-top" id="canvas"
                                                style="height: 400px; top: 170px"></canvas>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::select2')
    @include('Script::chartjs')
    <script type="module">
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

        $(document).ready(function () {
            $('#users_list').select2({
                ajax: {
                    url: '<?= route('api.users.list') ?>',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                            with_chapter: true,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.real_name + " - " + item.email,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            $('#employees_list').select2({
                ajax: {
                    url: '<?= route('hr.employees.getForSelect') ?>',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.full_name,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });
        });
    </script>
    @include('Script::date-picker')
@endsection
