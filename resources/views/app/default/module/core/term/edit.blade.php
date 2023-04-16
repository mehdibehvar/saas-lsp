@extends('app.default.layout.base')
@section('title', $term->name_fa . 'ویرایش ')
@section('content')
    <div class="dash-content p-stable">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <a class="item active">
                    <i class="icon si-align-justify-2-r"></i>
                    <div class="text">
                        <span class="title">ویرایش {{ $term->name_fa }}</span>
                    </div>
                </a>
            </div>
            <div class="content tab-content padding active">
                <form class="ajax-form" method="post"
                      action="{{ route('core.term.update', $term->id) }}"
                      data-jsc="ajax-form">
                    @csrf
                    <input type="hidden" name="type" value="{{ $term->type }}">
                    <input type="hidden" name="id" value="{{ $term->id }}">
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">نام فارسی</label>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="text" name="name_fa" value="{{ $term?->name_fa }}">
                                <label>نام فارسی را وارد کنید</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">نام انگلیسی</label>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="text" name="name_en" class="ltr" value="{{ $term?->name_en }}">
                                <label>نام انگلیسی را وارد کنید</label>
                            </div>

                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">اسلاگ</label>
                        </div>
                        <div class="col-sm-4">
                            <div class="input">
                                <input type="text" name="slug" class="ltr" value="{{ $term?->slug }}">
                                <label>اسلاگ را وارد کنید</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">انتخاب والد</label>
                        </div>
                        <div class="col-sm-4">
                            <select name="parent_id">
                                <option value="" @if(is_null($term->parent_id)) selected="selected" @endif>بدون والد
                                </option>
                                @foreach($terms as $parentTerm)
                                    <option value="{{ $parentTerm->id }}"
                                            @if($term->parent_id == $parentTerm->id) selected="selected" @endif>{{ $parentTerm->name_fa }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mb-4 align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">انتخاب ماژول</label>
                        </div>
                        <div class="col-sm-4">
                            <select name="module">
                                <option value="" @if(is_null($term->module)) selected="selected" @endif>انتخاب کنید
                                </option>
                                @foreach($modules as $module)
                                    <option value="{{ $module->value }}"
                                            @if($module->value == $term->module->value) selected="selected" @endif>{{ $module->toPersian() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="my-3 mb-4 row align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">توضیحات</label>
                        </div>
                        <div class="col-lg-4">
                            <div class="input textarea">
                                <textarea name="content" id="" cols="30"
                                          rows="4">{{ $term?->content }}</textarea>
                                <label>توضیحات را وارد کنید</label>
                            </div>
                        </div>
                    </div>
                    <div class="my-3 mb-4 row align-items-center">
                        <div class="col-sm-4">
                            <label class="fs-20 fw-500 d-block">تکنولوژی هست؟</label>
                        </div>
                        <div class="col-sm-8">
                            <label class="ms-3">
                                <input type="hidden" name="is_tech" value="0" checked="checked">
                                <input class="switch" type="checkbox" name="is_tech"
                                       value="1" @if($term?->is_active == '1') checked="checked" @endif()>
                                فعال و غیرفعال
                            </label>
                        </div>
                    </div>
                    <div class="row my-3 align-items-center">
                        <div class="col-12">
                            <button type="submit" class="btn-primary px-5">بروزرسانی</button>
                        </div>
                    </div>
                    <div class="ajax-response mt-4"></div>
                </form>
            </div>
        </section>
    </div>
@endsection
