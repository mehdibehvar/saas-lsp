@extends('layouts.base')
@section('title', 'فایل منیجر')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['فایل منیجر'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">مدیا</span>
                    </div>
                </div>
                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
            </div>
            <div class="content tab-content active">
                {{--                <div class="row row-fix-m pb-2 pb-sm-4">--}}
                {{--                    <div class="col-7 d-flex d-md-none me-auto ltr">--}}
                {{--                        <button class="btn-circle sm si-filter-2 filter-btn"></button>--}}
                {{--                    </div>--}}
                {{--                    <div class="col-xxl-2 col-lg-3 col-md-3 col-sm-3 col-6 d-none d-md-flex filter-content">--}}
                {{--                        <select class="sm">--}}
                {{--                            <option value="all">همهٔ موارد رسانه‌ای</option>--}}
                {{--                            <option value="image">تصویرها</option>--}}
                {{--                            <option value="audio">صوت</option>--}}
                {{--                            <option value="video">ویدئو</option>--}}
                {{--                            <option value="">مستندات</option>--}}
                {{--                            <option value="">صفحه‌های گسترده</option>--}}
                {{--                            <option value="">بایگانی‌ها</option>--}}
                {{--                            <option value="unattached">پیوست‌نشده</option>--}}
                {{--                            <option value="mine">رسانه‌های من</option>--}}
                {{--                        </select>--}}
                {{--                    </div>--}}
                {{--                    <div class="col-xxl-2 col-lg-2 col-md-2 col-sm-3 col-6 d-none d-md-flex filter-content">--}}
                {{--                        <select class="sm">--}}
                {{--                            <option value="all">همهٔ تاریخ‌ها</option>--}}
                {{--                            <option value="0">ژوئن 2022</option>--}}
                {{--                            <option value="1">می 2022</option>--}}
                {{--                        </select>--}}
                {{--                    </div>--}}
                {{--                    <div class="col-xxl-2 col-lg-3 col-md-3 col-sm-3 col-6 d-none d-md-flex filter-content">--}}
                {{--                        <select class="sm" name="action">--}}
                {{--                            <option value="-1">کارهای دسته‌جمعی</option>--}}
                {{--                            <option value="delete">حذف برای همیشه</option>--}}
                {{--                        </select>--}}
                {{--                    </div>--}}
                {{--                    <div class="col-xxl-1 col-lg-2 col-md-2 col-sm-3 col-6 d-none d-md-flex filter-content">--}}
                {{--                        <button class="w-100 sm btn-outline-danger">صافی</button>--}}
                {{--                    </div>--}}
                {{--                    <div class="col-lg-4 me-auto d-none d-xxl-flex">--}}
                {{--                    </div>--}}
                {{--                </div>--}}
                @relativeInclude('partials._form-add-file')
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        <div class="list-row head">
                            <div class="content align-items-center">
                                <input type="checkbox" name="" class="ms-3 ms-sm-4">
                                <div class="list-col flex-grow-1">
                                    <span class="title">پرونده</span>
                                </div>
                                <img class="lg">
                                <div class="list-col md">
                                    <span class="title">انتخاب محصول</span>
                                </div>
                                <div class="list-col align-items-center sm">
                                    <span class="title">حجم</span>
                                </div>
                                <div class="list-col align-items-end">
                                    <span class="title">اطلاعات</span>
                                </div>
                            </div>
                        </div>
                        @foreach($attachments as $attachment)
                            @relativeInclude('partials._file-item')
                        @endforeach
                    </div>
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $attachments->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
