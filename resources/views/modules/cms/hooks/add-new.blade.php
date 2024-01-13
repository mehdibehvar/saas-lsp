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
                    <div class="item py-0 me-auto padding-s">
                        <button type="submit" class="btn-success sm">
                            <i class="si-diskette d-none d-sm-flex"></i>
                            ذخیره
                        </button>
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
                            <label class="my-3 fw-700"> توضیحات کوتاه </label>
                            <textarea class="text-editor" name="short_description"
                                      placeholder="توضیحات کوتاه قلاب را وارد کنید">{{ old('short_description') ?? '' }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="lg text-secondary-60 fw-700">
                                <i class="si-alert-circle-r"></i>
                                شما می‌توانید ۲۰۰ کاراکتر بنویسید، این توضیحات در شورتکد مربوط به قلاب‌ها نمایش داده می‌شود.
                            </label>
                        </div>
                        <div class="col-12">
                            <label class="my-3 fw-700"> توضیحات قلاب </label>
                            <textarea class="editor" name="description"
                                      placeholder="توضیحات قلاب را وارد کنید">{{ old('note') ?? '' }}</textarea>
                        </div>

                        <div class="col-sm-6">
                            <div class="input-group">
                                <label>دسته‌بندی اصلی</label>
                                <select name="main_category" class="select2">
                                    <option value="">انتخاب کنید</option>
                                    @foreach($transformer['categories'] as $category)
                                        <option value="{{ $category->id }}">{{ $category->name_fa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-group">
                                <label>دسته‌بندی</label>
                                <select name="categories[]" class="select2" multiple>
                                    @foreach($transformer['categories'] as $category)
                                        <option value="{{ $category->id }}">{{ $category->name_fa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="input-group">
                                <label>برچسب ها</label>
                                <select name="tags[]" class="select2" multiple>
                                    @foreach($transformer['tags'] as $tag)
                                        <option value="{{ $tag->id }}">{{ $tag->name_fa }}</option>
                                    @endforeach
                                </select>
                            </div>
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
                <section class="simple ps-2 py-2 gap-4">
                    <label class="title flex-shrink-0">
                        وضعیت
                    </label>
                    <select class="sm" name="status">
                        @foreach($transformer['statuses'] as $status)
                            <option value="{{ $status->value }}">{{ $status->toPersian() }}</option>
                        @endforeach
                    </select>
                </section>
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
                        <input type="checkbox" class="switch me-2" name="login_required">
                    </label>
                </section>

                <section class="collapse">
                    <div class="header">
                        <span class="title">نوع دریافت فایل</span>
                    </div>
                    <div class="content padding-x padding-bottom">
                        <div class="row gap-2">
                            @foreach($transformer['hook-download-type'] as $type)
                                <label class="col-12">
                                    <input type="radio" name="hook_download_type"
                                           {{ $type->checkedInHtmlTag() ? 'checked' : '' }}
                                           value="{{ $type->value }}">
                                    {{ $type->toPersian() }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                </section>
                <section class="collapse">
                    <div class="header">
                        <span class="title">فیلدهای مورد نیاز</span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                              onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content padding-x padding-bottom">
                        @relativeInclude('partials._fields')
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
                            <label>
                                <input class="hide" type="radio" name="persona_ids">
                                <span class="fw-700">هیچکدام</span>
                            </label>
                            @foreach($transformer['personas'] as $persona)
                                <label data-tooltip="{{ $persona->description }}">
                                    <input class="hide" type="radio" name="persona_ids"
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
