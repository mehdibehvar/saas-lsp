@extends('app.default.layout.base')
@section('title', 'مدیریت ماژول'))
@section('content')
    <div class="dash-content p-stable">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <a class="item active">
                    <i class="icon si-align-justify-2-r"></i>
                    <div class="text">
                        <span class="title">لیست ماژول‌ها</span>
                    </div>
                </a>
                <a class="item">
                    <i class="icon si-plus-square"></i>
                    <div class="text">
                        <span class="title">ایجاد ماژول</span>
                    </div>
                </a>
                <a class="item">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">داده ماژول</span>
                    </div>
                </a>
            </div>
            <div class="content tab-content padding active">
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        <div class="list-row head">
                            <div class="content align-items-center">
                                <div class="list-col">
                                    <span class="title">نام ماژول</span>
                                </div>
                                <div class="list-col flex-grow-1">
                                    <span class="title">توضیح</span>
                                </div>
                                <div class="list-col sm align-items-end ps-2 ms-0 ltr">
                                    <span class="title">نوع ماژول</span>
                                </div>
                                <div class="list-col xs align-items-end ps-2 ms-0 ltr">
                                    <span class="title">وضعیت</span>
                                </div>
                            </div>
                        </div>
                        @foreach($modules as $module)
                            @relativeInclude('partials._module-item', ['module' => $module])
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="content tab-content padding">

            </div>
            <div class="content tab-content padding">
                <div class="line-separator first text-primary">اکسپورت ماژول</div>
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
                                    {{ $module->name_fa }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-12 ltr">
                            <button type="submit" class="btn-primary px-5">اکسپورت ماژول ها</button>
                        </div>
                    </div>
                    <div class="ajax-response mt-4"></div>
                </form>
                <div class="line-separator text-primary">ایمپورت ماژول</div>
                <form class="ajax-form" method="post" action="{{ route('platform.setting.import') }}"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="my-3 mt-5 row align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">ایمپورت ماژول</label>
                        </div>
                        <div class="col-lg-3">
                            <label class="btn sm w-100" for="import">
                                <i class="si-file-upload"></i>
                                قرار دادن فایل json ماژول
                                <input type="file" name="import" id="import" class="d-none">
                            </label>
                        </div>
                    </div>
                    <div class="my-3 mt-5 row align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">آپدیت ماژول تکراری</label>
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
                            <button type="submit" class="btn-success px-5">ایپمورت ماژول ها</button>
                        </div>
                    </div>
                    <div class="ajax-response mt-4"></div>
                </form>
                <div class="line-separator text-primary">حذف ماژول</div>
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
                                           value="{{ $module->name_en }}">
                                    {{ $module->name_fa }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-12 ltr">
                            <button type="submit" class="btn-danger px-5">حذف ماژول ها</button>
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

