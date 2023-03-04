@extends('app.default.layout.base')
@section('title', 'مدیریت ماژول')
@section('content')
    <div class="dash-content p-stable">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <a class="item active">
                    <i class="icon si-align-justify-2-r"></i>
                    <div class="text">
                        <span class="title">ویرایش ماژول‌</span>
                    </div>
                </a>
            </div>
            <div class="content tab-content padding active">
                <form class="ajax-form" method="post"
                      action="{{ route('platform.module.update',['module' => $module->id]) }}"
                      data-jsc="ajax-form">
                    @csrf
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">اسلاگ</label>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="text" name="slug" class="ltr" value="{{ $module->slug }}">
                                <label>اسلاگ ماژول را وارد کنید</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">نام انگلیسی</label>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="text" name="name_en" class="ltr" value="{{ $module->name_en }}">
                                <label>نام انگلیسی ماژول را وارد کنید</label>
                            </div>

                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">نام فارسی</label>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="text" name="name_fa" value="{{ $module->name_fa }}">
                                <label>نام فارسی ماژول را وارد کنید</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">کلاس آیکون</label>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="text" name="icon_class" class="ltr" value="{{ $module->icon_class }}">
                                <label>کلاس آیکون ماژول را وارد کنید</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">نیم اسپیس</label>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="text" name="namespace" class="ltr" value="{{ $module->namespace }}">
                                <label>نیسم اسپیس را وارد کنید</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">اسم روت</label>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <select class="ltr select-js-route-names" name="route_name">
                                    <option value="">روت را انتخاب کنید</option>
                                    @foreach($routeNames as $routeName => $methods)
                                        <option value="{{ $routeName }}"
                                                @if($module->route_name == $routeName) selected="selected" @endif>{{{ $routeName . ' -> ' . $methods }}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="my-3 mb-4 row align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">توضیحات</label>
                        </div>
                        <div class="col-lg-4">
                            <div class="input textarea">
                                <textarea name="description" id="" cols="30"
                                          rows="4">{{ $module->description }}</textarea>
                                <label>توضیحات ماژول را وارد کنید</label>
                            </div>
                        </div>
                    </div>
                    <div class="my-3 mb-4 row align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">وضعیت</label>
                        </div>
                        <div class="col-sm-8">
                            <label class="ms-3">
                                <input type="hidden" name="is_active" value="0" checked="checked">
                                <input class="switch" type="checkbox" name="is_active"
                                       value="1" @if($module->is_active == '1') checked="checked" @endif()>
                                فعال و غیرفعال
                            </label>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block"> ماژول پدر</label>
                        </div>
                        <div class="col-sm-4">
                            <select name="parent_id">
                                <option value="0" @if(is_null($module->parent_id)) selected="selected" @endif>بدون پدر
                                </option>
                                @foreach($modules->where('parent_id',null)->where('id','!=',$module->id) as $parentModule)
                                    <option value="{{ $parentModule->id }}"
                                            @if($module->id == $parentModule->id) selected="selected" @endif>{{ $parentModule->name_fa }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="my-3 mt-5 row align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">ترتیب</label>
                        </div>
                        <div class="col-sm-2">
                            <div class="input">
                                <input type="number" name="order" value="{{ $module->order }}">
                                <label>ترتیب را وارد نمایید</label>
                            </div>
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-12">
                            <button type="submit" class="btn-primary px-5">بروزرسانی ماژول</button>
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
    <script>
        $('.select-js-route-names').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
            maxSelection: 1
        });
    </script>
@endsection

