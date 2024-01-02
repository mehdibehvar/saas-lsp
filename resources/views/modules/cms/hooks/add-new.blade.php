@extends('layouts.base')
@section('title', 'افزودن قلاب')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('cms.hook.list')=>'قلاب ها','افزودن قلاب'])
    @endcomponent
@endsection
@section('content')
    <form class="ajax-form dash-content p-0" data-jsc="ajax-form" method="post"
          action="{{ route('cms.hook.create') }}" data-after-success="refresh">
        @csrf
        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
        <input type="hidden" name="backurl" value="">
        <div class="dash-content p-stable flex-column flex-xl-row" style="margin-bottom: calc(var(--gutter) * 15)">
            <section class="parent min-h-fit">
                <div class="header p-0 card-info responsive-md">
                    <div class="item active">
                        <i class="icon si-anchor"></i>
                        <div class="text">
                            <span class="title">افزودن قلاب</span>
                        </div>
                    </div>
                </div>
                <div class="content padding-x">
                    <div class="row gy-2 gx-4">
                        <div class="col-12">
                            <div class="input-group">
                                <label>عنوان فارسی</label>
                                <input type="text" name="title_fa" placeholder="عنوان خوا را بنویسید...">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group ltr">
                                <label>english title</label>
                                <input type="text" name="title_en" placeholder="Write your title...">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group ltr">
                                <label>slug</label>
                                <input type="text" name="slug" placeholder="Write your slug...">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="my-3 fw-700"> توضیحات قلاب </label>
                            <textarea class="mini-editor" name="description"
                                      placeholder="توضیحات قلاب را وارد کنید">{{ old('note') ?? '' }}</textarea>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-group">
                                <label>وضعیت قلاب</label>
                                <select name="status">
                                    @foreach($hookStatus as $status)
                                        <option value="{{ $status->value }}">{{ $status->toPersian() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-group">
                                <label>دسته‌بندی اصلی</label>
                                <select name="main_category" class="select2">
                                    <option value="">انتخاب کنید</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name_fa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="input-group">
                                <label>دسته‌بندی</label>
                                <select name="categories[]" class="select2" multiple>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name_fa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="input-group">
                                <label>برچسب ها</label>
                                <select name="tags[]" class="select2" multiple>
                                    @foreach($tags as $tag)
                                        <option value="{{ $tag->id }}">{{ $tag->name_fa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12 d-flex flex-column">
                            <div class="line-separator mt-0 h-fit"></div>
                            <button type="submit" class="btn-success sm me-auto">
                                <i class="si-diskette"></i>
                                ذخیره
                            </button>
                        </div>
                    </div>
                </div>
            </section>
            <section class="parent radius sm min-h-fit full--xl">
                {{--            <section class="simple p-0">--}}
                {{--                <label class="title w-100 simple cursor-pointer"  for="file-file">--}}
                {{--                    انتخاب فایل قلاب--}}
                {{--                    <input type="file" name="file" id="file-file" class="d-none">--}}
                {{--                    <i class="si-folder-upload me-auto"></i>--}}
                {{--                </label>--}}
                {{--            </section>--}}
                {{--            <section class="simple p-0">--}}
                {{--                <label class="title w-100 simple cursor-pointer"  for="file-banner">--}}
                {{--                    انتخاب بنر--}}
                {{--                    <input type="file" name="banner" id="file-banner" class="d-none">--}}
                {{--                    <i class="si-image-upload me-auto"></i>--}}
                {{--                </label>--}}
                {{--            </section>--}}
                <section class="collapse">
                    <div class="header">
                        <span class="title">فایل قلاب</span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                              onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content padding-x padding-bottom">
                        <div class="row">
                            <div class="col-xxl-12 col-sm-4">
                                <label class="btn sm w-100 position-relative" for="file-file">
                                    <i class="si-folder-upload"></i>
                                    انتخاب فایل قلاب
                                    <input type="file" name="file" id="file-file" class="d-none">
                                </label>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="collapse">
                    <div class="header">
                        <span class="title">بنر قلاب</span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                              onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content padding-x padding-bottom">
                        <div class="row">
                            <div class="col-xxl-12 col-sm-4">
                                <label class="btn sm w-100 position-relative" for="file-banner">
                                    <i class="si-image-upload-r"></i>
                                    انتخاب بنر
                                    <input type="file" name="banner" id="file-banner" class="d-none">
                                </label>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="simple p-0">
                    <label class="title w-100 simple justify-content-between cursor-pointer">
                        نیاز به لاگین برای دانلود
                        <input type="hidden" class="switch me-2" name="" value="false">
                        <input type="checkbox" class="switch me-2" name="" value="true">
                    </label>
                </section>
                <section class="collapse">
                    <div class="header">
                        <span class="title">فیلدهای مورد نیاز</span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                              onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content padding-x padding-bottom">
                        <div class="row gap-2">
                            <div class="col-12">
                                <label class="w-100 cursor-pointer">
                                    <i class="si-user-circle-r"></i>
                                    <span class="ms-2 fw-700">نام</span>
                                    <input type="hidden" class="switch" name="" value="false">
                                    <input type="checkbox" class="switch me-auto" name="" value="true" checked>
                                </label>
                            </div>
                            <div class="col-12">
                                <label class="w-100 cursor-pointer border-bottom border-top border-light py-2">
                                    <i class="si-tablet-r"></i>
                                    <span class="ms-2 fw-700">موبایل</span>
                                    <input type="hidden" class="switch" name="" value="false">
                                    <input type="checkbox" class="switch me-auto" name="" value="true" checked>
                                </label>
                            </div>
                            <div class="col-12">
                                <label class="w-100 cursor-pointer">
                                    <i class="si-email-r"></i>
                                    <span class="ms-2 fw-700">ایمیل</span>
                                    <input type="hidden" class="switch" name="" value="false">
                                    <input type="checkbox" class="switch me-auto" name="" value="true" checked>
                                </label>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="collapse">
                    <div class="header">
                        <span class="title">پرسونا</span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                              onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content">
                        <div class="list hoverable-list p-xs t-sm scrollable">
                            @foreach($personas as $persona)
                                <label data-tooltip="{{ $persona->description }}">
                                    <input class="hide" type="checkbox" name="persona_ids[]"
                                           value="{{ $persona->id }}"
                                           @if(!empty(old('persona_ids')) && in_array($persona->id, old('persona_ids'))) checked="checked" @endif>
                                    <span class="fw-700">{{ $persona->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </section>
            </section>
        </div>
    </form>
@endsection
@section('footer')
    @include('Script::ckeditor')
    @include('Script::date-picker')
@endsection
