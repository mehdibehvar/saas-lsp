@extends('app.default.layout.base')
@section('title', 'مدیریت داده تنظیمات'))
@section('content')
    <div class="dash-content p-stable">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">مدیریت داده تنظیمات</span>
                    </div>
                </div>
            </div>
            <div class="content padding">
                <div class="line-separator first text-primary">اکسپورت داده</div>
                <form class="ajax-form" method="post" action="{{ route('platform.setting.export') }}"
                      data-jsc="ajax-form"
                      data-after-success="replace"
                      data-target="#export">
                    @csrf
                    <div class="row mb-5 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">انتخاب ماژول</label>
                        </div>
                        <div class="col-sm-8">
                            @foreach($modules as $module)
                                <label class="ms-3">
                                    <input type="checkbox" name="modules[]"
                                           value="{{ $module->name_en }}" checked="checked">
                                    {{ $module->name_fa }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="my-3 mt-5 row align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">اکسپورت تنظیمات</label>
                        </div>
                        <div class="col-lg-8">
                            <div class="input textarea">
                                <textarea id="export" class="ltr" cols="30"
                                          rows="10">{{ $settings }}</textarea>
                                <label>بکاپ تنظیمات</label>
                            </div>
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-12">
                            <button type="submit" class="btn-primary px-5">بروزرسانی داده ها</button>
                        </div>
                    </div>
                    <div class="ajax-response mt-4"></div>
                </form>
                <div class="line-separator text-primary">ایمپورت داده</div>
                <form class="ajax-form" method="post" action="{{ route('platform.setting.import') }}">
                    @csrf
                    <div class="my-3 mt-5 row align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">ایمپورت تنظیمات</label>
                        </div>
                        <div class="col-lg-8">
                            <div class="input textarea">
                                <textarea class="ltr" name="import" id="" cols="30" rows="10"></textarea>
                                <label>ایمپورت تنظیمات</label>
                            </div>
                        </div>
                    </div>
                    <div class="my-3 mt-5 row align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">آپدیت تنظیمات تکراری</label>
                        </div>
                        <div class="col-sm-8">
                            <label class="ms-3">
                                <input type="hidden" name="update" value="false" checked="checked">
                                <input class="switch" type="checkbox" name="update"
                                       value="true">
                                فعال و غیرفعال
                            </label>
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-12">
                            <button type="submit" class="btn-primary px-5">ایپمورت داده ها</button>
                        </div>
                    </div>
                    <div class="ajax-response mt-4"></div>
                </form>
                <div class="line-separator text-primary">حذف داده</div>
                <form class="ajax-form" method="post" action="{{ route('platform.setting.delete') }}">
                    @csrf
                    <div class="row mb-5 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">انتخاب ماژول</label>
                        </div>
                        <div class="col-sm-8">
                            @foreach($modules as $module)
                                <label class="ms-3">
                                    <input type="checkbox" name="modules[]"
                                           value="{{ $module->name_en }}" checked="checked">
                                    {{ $module->name_fa }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-12 ltr">
                            <button type="submit" class="btn-danger px-5">حذف داده ها</button>
                        </div>
                    </div>
                    <div class="ajax-response mt-4"></div>
                </form>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::date-picker')
    @include('AppScript::magic-suggest')
@endsection

