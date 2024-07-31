@extends('layouts.base')
@php
    $title = request()->is('*/edit') ? 'ویرایش کارمند' : 'افزودن کارمند';
@endphp
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [
            safe_route('hr.employees.list') => 'کارکنان',
            $title,
            ])
        @endcomponent
    @endsection
@section('content')
    @php
        $unique_id = create_unique_id();
    @endphp
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-user-plus"></i>
                    <div class="text">
                        <span class="title">{{ $title }}</span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form" enctype="multipart/form-data" method="post"
                action="{{ safe_route('hr.employees.create-or-update') }}" data-jsc="ajax-form" data-after-success="refresh">
                @csrf
                <input type="hidden" name="employee_id" value="{{ $employee['id'] ?? '' }}">
                <div class="row padding-x pt-lg-5 pt-4 justify-content-center">
                    <div class="col-lg-9">
                        <div class="row mb-3 align-items-center">
                            <div class="line-separator mt-0">اطلاعات فردی</div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    @if (request()->is('*/edit'))
                                        <select name="user_id" class="select2-template" data-template="users"
                                            data-ajax_url="{{ safe_route('core.user.getForSelect') }}">
                                            <option value="{{ $employee['user']->id }}" selected>
                                                {{ $employee['user']->real_name }} - {{ $employee['user']->email }}</option>
                                        </select>
                                    @else
                                        <label>انتخاب کاربر</label>
                                        <select name="user_id" class="select2-template" data-template="users"
                                            data-ajax_url="{{ safe_route('core.user.getForSelect') }}"></select>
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
                                        <option value="female" {{ $employee['gender'] == 'female' ? 'selected' : '' }}>زن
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
                                        @foreach ($employee['statuses'] as $name => $persianName)
                                            <option {{ $employee['status']?->value == $name ? 'selected' : '' }}
                                                value="{{ $name }}">{{ $persianName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="input textarea">
                                    <label>آدرس</label>
                                    <textarea type="text" name="address" rows="1">{{ $employee['address'] }}</textarea>
                                </div>
                            </div>
                            <div class="col-12" id="app">
                                @if (request()->is('*/edit'))
                                    <v-uploader
                                        :simple-uploader="true"
                                        entity-type="{{ $employee['user']->getMorphClass() }}"
                                        entity-id="{{  $employee['user']->id}}"
                                        collection-name="avatar"
                                        uploader-text="تصویر پرسنلی">
                                    </v-uploader>
                                @else
                                    <v-uploader
                                        :simple-uploader="true"
                                        :has-drop-zone="false"
                                        unique-id="{{ $unique_id }}"
                                        uploader-text="تصویر پرسنلی"
                                        collection-name="avatar"
                                    >
                                    </v-uploader>
                                    <input type="hidden" name="unique_id" value="{{ $unique_id }}">
                                @endif
                            </div>
                            <div class="line-separator">اطلاعات حقوقی</div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>تیم</label>
                                    <select name="team_id" id="" class="select2">
                                        <option value="">انتخاب کن ...</option>
                                        @foreach ($employee['teams'] as $team)
                                            <option
                                                {{ in_array($employee['team_id'], $teams?->pluck('id')->toArray()) ? 'selected' : '' }}
                                                value="{{ $team->id }}">{{ $team->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>پوزیشن شغلی</label>
                                    <select name="position_id" id="position" class="select2">
                                        <option value="">انتخاب کن ...</option>
                                        @foreach ($employee['positions'] as $position)
                                            <option {{ $employee['position_id'] == $position->id ? 'selected' : '' }}
                                                value="{{ $position->id }}">{{ $position->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>پوزیشن های دیگر</label>
                                    <select name="other_positions[]" id="other_positions" class="select2" multiple>
                                        <option value="">انتخاب کن ...</option>
                                        @foreach ($employee['positions'] as $position)
                                            <option
                                                {{ in_array($position->id, $employee['other_positions'] ?? []) ? 'selected' : '' }}
                                                value="{{ $position->id }}">{{ $position->name_fa }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>حقوق</label>
                                    <input type="text" name="salary" value="{{ $employee['salary'] }}"
                                        class="ltr">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>نوع قرارداد</label>
                                    <select name="contract_type" id="" class="select2">
                                        <option value="">انتخاب کن ...</option>
                                        @foreach ($employee['contract_types'] as $name => $persianName)
                                            <option {{ $employee['contract_type']?->value == $name ? 'selected' : '' }}
                                                value="{{ $name }}">{{ $persianName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>سرپرست</label>
                                    <select name="supervisor" id="employees_list" class="select2-standard"
                                        data-ajax_url="{{ safe_route('hr.employees.getForSelect') }}">
                                        <option value="{{ $employee['supervisor_employee_id'] }}">
                                            {{ $employee['supervisor']?->full_name ?? '' }}</option>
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
                                        <div id="canvas"></div>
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
    <script src={{ Vite::asset('resources/assets/js/charts/hr-employees-chart.js') }} type="module"></script>
    @include('Script::date-picker')
@endsection
