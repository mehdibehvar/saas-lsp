@extends('app.default.layout.base')
@section('title', 'مدیریت تنظیمات')
@section('content')
    <div class="dash-content p-stable">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <a class="item active">
                    <i class="icon si-plus-square"></i>
                    <div class="text">
                        <span class="title">ایجاد تنظیمات</span>
                    </div>
                </a>
                <a class="item">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">اکسپورت/ایمپورت تنظیمات</span>
                    </div>
                </a>
            </div>
            <div class="content tab-content padding active">
                <form class="ajax-form" method="post" action="{{ route('platform.setting.store') }}"
                      data-jsc="ajax-form" data-after-success="refresh">
                    @csrf

                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">انتخاب ماژول</label>
                        </div>
                        <div class="col-sm-4">
                            <select name="module">
                                <option value="">انتخاب ماژول</option>
                                @foreach($modules->where('parent_id',null) as $module)
                                    <option value="{{ $module->slug }}">{{ $module->name_fa }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">انتخاب ساب ماژول</label>
                        </div>
                        <div class="col-sm-4">
                            <select name="sub_module">
                                <option value="">انتخاب ساب ماژول</option>
                                @foreach($modules->where('parent_id','!=',null) as $module)
                                    <option value="{{ $module->slug }}">{{ $module->name_fa }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">عنوان</label>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="text" name="title" value="">
                                <label>عنوان را وارد کنید</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">انتخاب نوع ورودی</label>
                        </div>
                        <div class="col-sm-4">
                            <select name="type">
                                <option>نوع ورودی فرم را وارد کنید</option>
                                @foreach($settingTypes as $type)
                                    <option
                                        value="{{ $type->value }}">{{ $type->toPersian() . ' : ' . $type->value }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">کلید</label>
                            <span>حتما انگلیسی و بدون فاصله</span>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input class="ltr" type="text" name="key" value="">
                                <label>کلید را وارد کنید</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">مقدار</label>
                            <span>حتما انگلیسی و بدون فاصله</span>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input class="ltr" type="text" name="value" value="">
                                <label>مقدار را وارد کنید</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">گزینه ها</label>
                            <span class="d-block">به این شکل <small> (کلید en بدون فاصله)</small></span>
                            <span class="text-success">
                                en1:fa1<br>
                                en2:fa2
                            </span>
                        </div>
                        <div class="col-sm-4">
                            <div class="input textarea">
                                <textarea class="ltr" name="options" id="" cols="30" rows="4"></textarea>
                                <label>گزینه ها را وارد کنید</label>
                            </div>
                        </div>
                    </div>
                    <div class="my-3 row align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">توضیحات</label>
                        </div>
                        <div class="col-lg-4">
                            <div class="input textarea">
                                <textarea name="description" id="" cols="30" rows="4"></textarea>
                                <label>توضیحات را وارد کنید</label>
                            </div>
                        </div>
                    </div>
                    <div class="my-3 mb-4 row align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">وضعیت</label>
                        </div>
                        <div class="col-sm-8">
                            <label class="ms-3">
                                <input type="hidden" name="hidden" value="0" checked="checked">
                                <input class="switch" type="checkbox" name="hidden"
                                       value="1">
                                مخفی بودن
                            </label>
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-12">
                            <button type="submit" class="btn-primary px-5">ذخیره و ارسال</button>
                        </div>
                    </div>
                    <div class="ajax-response mt-4"></div>
                </form>
            </div>
            <div class="content tab-content padding">
                <div class="line-separator first text-primary">اکسپورت داده</div>
                <form class="ajax-form" method="post" action="{{ route('platform.setting.export') }}">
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
                                    {{ $module->type->toPersian() . ' : ' .  $module->name_fa }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-12 ltr">
                            <button type="submit" class="btn-primary px-5">اکسپورت داده ها</button>
                        </div>
                    </div>
                    <div class="ajax-response mt-4"></div>
                </form>
                <div class="line-separator text-primary">ایمپورت داده</div>
                <form class="ajax-form" method="post" action="{{ route('platform.setting.import') }}"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="my-3 mt-5 row align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">ایمپورت تنظیمات</label>
                        </div>
                        <div class="col-lg-3">
                            <label class="btn sm w-100" for="import">
                                <i class="si-file-upload"></i>
                                قرار دادن فایل json تنظیمات
                                <input type="file" name="import" id="import" class="d-none">
                            </label>
                        </div>
                    </div>
                    <div class="my-3 mt-5 row align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">آپدیت تنظیمات تکراری</label>
                            <span>بازنویسی رکوردهای از قبل ثبت شده</span>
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
                        <div class="col-12 ltr">
                            <button type="submit" class="btn-success px-5">ایپمورت داده ها</button>
                        </div>
                    </div>
                    <div class="ajax-response mt-4"></div>
                </form>
                <div class="line-separator text-primary">حذف داده</div>
                <form class="ajax-form" method="post" action="{{ route('platform.setting.flush') }}"
                      data-jsc="ajax-form" data-after-success="refresh">
                    @csrf
                    <div class="row mb-5 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">انتخاب ماژول</label>
                        </div>
                        <div class="col-sm-8">
                            @foreach($modules as $module)
                                <label class="ms-3">
                                    <input type="checkbox" name="modules[]"
                                           value="{{ $module->name_en }}">
                                    {{ $module->type->toPersian() . ' : ' .  $module->name_fa }}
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

