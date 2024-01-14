@extends('layouts.base')
@section('title', 'ویرایش قلاب')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('cms.hook.list')=>'قلاب ها','ویرایش قلاب'])
    @endcomponent
@endsection
@section('content')
    <form class="ajax-form dash-content p-0" data-jsc="ajax-form" method="post"
          action="{{ route('cms.hook.update', $transformer['hook']->id) }}" data-after-success="refresh">
        @csrf
        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
        <input type="hidden" name="backurl" value="">
        <input type="hidden" name="id" value="{{ $transformer['hook']->id }}">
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
                        <a href="{{ $transformer['hook']->landingShortUrl->url }}" target="_blank" class="btn-primary sm">
                            <i class="si-laptop d-none d-sm-flex"></i>
                            <span class="d-none d-sm-flex ms-neg-4">نمایش </span> لندینگ
                        </a>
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
                                <input type="text" name="title_fa" value="{{ $transformer['hook']->title_fa }}"
                                       placeholder="عنوان خوا را بنویسید...">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group ltr">
                                <label>english title</label>
                                <input type="text" name="title_en" value="{{ $transformer['hook']->title_en }}"
                                       placeholder="Write your title...">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group ltr">
                                <label>slug</label>
                                <input type="text" name="slug" value="{{ $transformer['hook']->slug }}"
                                       placeholder="Write your slug...">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="my-3 fw-700"> توضیحات کوتاه </label>
                            <textarea class="text-editor" name="short_description"
                                      placeholder="توضیحات کوتاه قلاب را وارد کنید">{{ $transformer['hook']->short_description }}</textarea>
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
                                      data-ei="{{ $transformer['hook']->id }}"
                                      data-et="{{ $transformer['hook']->getMorphClass() }}"
                                      placeholder="توضیحات قلاب را وارد کنید">{{ $transformer['hook']->description }}</textarea>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-group">
                                <label>دسته‌بندی اصلی</label>
                                <select name="main_category" class="select2">
                                    <option value="">انتخاب کنید</option>
                                    @foreach($transformer['categories'] as $category)
                                        <option
                                            @if($category->id == $transformer['hook']->mainCategory?->id) selected="selected"
                                            @endif value="{{ $category->id }}">{{ $category->name_fa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-group">
                                <label>دسته‌بندی</label>
                                <select name="categories[]" class="select2" multiple>
                                    @foreach($transformer['categories'] as $category)
                                        <option
                                            @if(in_array($category->id, $transformer['hook']['term_ids'])) selected="selected"
                                            @endif value="{{ $category->id }}">{{ $category->name_fa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="input-group">
                                <label>برچسب ها</label>
                                <select name="tags[]" class="select2" multiple>
                                    @foreach($transformer['tags'] as $tag)
                                        <option
                                            @if(in_array($tag->id, $transformer['hook']['term_ids'])) selected="selected"
                                            @endif value="{{ $tag->id }}">{{ $tag->name_fa }}</option>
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
                {{--            </section>-پسوند فایل انتخاب شده اشتباه -}}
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
                            <option @if($status->value == $transformer['hook']->status->value) selected="selected"
                                    @endif value="{{ $status->value }}">{{ $status->toPersian() }}</option>
                        @endforeach
                    </select>
                </section>
                <section class="collapse {{ !empty($transformer['attachments']['file']) ? 'collapsed' : '' }}">
                    <div class="header flex-wrap">
                        <span class="title flex-grow-1">
                            فایل قلاب
                            @if(!empty($transformer['attachments']['file']))
                                <small class="subtitle me-1 text-secondary-40">(آپلود شده)</small>
                                <i class="si-check-circle-r text-success icon me-auto"></i>
                            @endif
                        </span>
                        <span class="btn-circle sm si-chevron-up-r collapse-btn transparent"
                              onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content padding-x padding-bottom">
                        <div class="row">
                            @if(!empty($transformer['attachments']['file']))
                                <div class="col-12">
                                    <a class="hoverable" target="_blank" href="{{ storage_url($transformer['attachments']['file']->url) }}" data-tooltip="دانلود فایل">
                                        <img class="w-100 border-radius-base" src="{{ Vite::asset('resources/assets/img/thumbnail-file.png') }}" alt="دانلود فایل">
                                    </a>
                                </div>
                            @endif
                            <div class="col-6">
                                <label class="btn sm w-100 position-relative" for="file-file">
                                    <i class="si-folder-upload"></i>
                                    انتخاب فایل
                                    <input type="file" name="file" id="file-file" class="d-none">
                                </label>
                            </div>
                            @if(!empty($transformer['attachments']['file']))
                                <div class="col-6">
                                    <a href="{{ storage_url($transformer['attachments']['file']->url) }}" target="_blank" class="btn btn-success sm w-100">
                                        <i class="si-folder-download"></i>
                                        دانلود فایل
                                    </a>
                                </div>
                            @endif
                            {{--                            <div class="col-12">--}}
                            {{--                                <img class="mt-2 border-radius-base w-100" src="{{ Vite::asset('resources/assets/img/demo/article/5.png') }}" alt="">--}}
                            {{--                            </div>--}}
                        </div>
                    </div>
                </section>
                <section class="collapse {{ !empty($transformer['attachments']['banner']) ? 'collapsed' : '' }}">
                    <div class="header">
                        <span class="title flex-grow-1">بنر قلاب
                            @if(!empty($transformer['attachments']['banner']))
                                <small class="subtitle me-1 text-secondary-40">(آپلود شده)</small>
                                <i class="si-check-circle-r text-success icon me-auto"></i>
                            @endif
                        </span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                              onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content padding-x padding-bottom">
                        <div class="row">
                            @if(!empty($transformer['attachments']['banner']))
                                <div class="col-12">
                                    <a class="hoverable" target="_blank" href="{{ storage_url($transformer['attachments']['banner']->url) }}" data-tooltip="دانلود بنر">
                                        <img class="w-100 border-radius-base" src="{{ storage_url($transformer['attachments']['banner']->url) }}" alt="دانلود بنر">
                                    </a>
                                </div>
                            @endif
                            <div class="col-6">
                                <label class="btn sm w-100 position-relative" for="file-banner">
                                    <i class="si-folder-upload"></i>
                                    انتخاب بنر
                                    <input type="file" name="banner" id="file-banner" class="d-none">
                                </label>
                            </div>
                            @if(!empty($transformer['attachments']['banner']))
                                <div class="col-6">
                                    <a href="{{ storage_url($transformer['attachments']['banner']->url) }}" target="_blank" class="btn btn-success sm w-100">
                                        <i class="si-folder-download"></i>
                                        دانلود بنر
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>
                <section class="simple p-0">
                    <label class="title w-100 simple justify-content-between cursor-pointer">
                        نیاز به لاگین برای دانلود
                        <input type="hidden" class="switch me-2" name="login_required">
                        <input type="checkbox" class="switch me-2" name="login_required" {{ $transformer['hook']->fields['conditions']['required_login'] ? 'checked' : '' }}>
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
                                           {{ $transformer['hook']->fields['conditions']['hook_download_type'] == $type->value ? 'checked' : '' }}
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
                <section class="collapse {{ !empty($transformer['hook']->persona_ids) ? 'collapsed' : '' }}">
                    <div class="header">
                        <span class="title">
                            پرسونا
                            @if(count($transformer['hook']->persona_ids) != 0)
                                <span
                                    class="badge-primary-light sm me-2 fa-number">{{ count($transformer['hook']->persona_ids) }} عدد</span>
                            @endif
                        </span>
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
                                           @if(in_array($persona->id, $transformer['hook']->persona_ids)) checked="checked" @endif>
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
