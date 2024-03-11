@extends('layouts.base')
@section('title', 'ویرایش پروژه')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.brand.list') => 'پروژه ها', 'ویرایش پروژه'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            <form class="ajax-form row" data-jsc="ajax-form" method="post"
                action="{{ route('portfolio.portfolio.update', $transformer['portfolio']->id) }}"
                data-after-success="refresh">
                @csrf
                @method('PUT')
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                <input type="hidden" name="backurl" value="">

                <div class="col-12 col-xl-9">
                    <section class="parent min-h-fit">
                        <div class="header p-0 card-info responsive-md">
                            <div class="item active">
                                <i class="icon si-anchor"></i>
                                <div class="text">
                                    <span class="title">ویرایش پروژه</span>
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
                                        <label>نام</label>
                                        <input type="text" name="name" placeholder="نام پروژه را بنویسید ..."
                                            value="{{ $transformer['portfolio']->name }}">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="input-group">
                                        <label>لینک</label>
                                        <input type="text" name="url" class="ltr"
                                            placeholder="لینک پروژه را وارد نمایید ..."
                                            value="{{ $transformer['portfolio']->url }}">
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="input-group">
                                        <label>تاریخ شروع</label>
                                        <input type="text" name="start_date" class="datepicker ltr" autocomplete="off"
                                            value="{{ $transformer['portfolio']->start_date }}">
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="input-group">
                                        <label>تاریخ پایان</label>
                                        <input type="text" name="end_date" class="datepicker ltr" autocomplete="off"
                                            value="{{ $transformer['portfolio']->end_date }}">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="my-3 fw-700"> توضیحات پروژه </label>
                                    <textarea class="editor" name="description" placeholder="توضیحات برند را وارد کنید">{{ $transformer['portfolio']->description }}</textarea>
                                </div>

                                <div class="col-12">
                                    <div class="input-group">
                                        <label>دسته‌بندی اصلی</label>
                                        <select name="main_category" class="select2">
                                            <option value="">انتخاب کنید</option>
                                            @foreach ($transformer['categories']['all'] as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ in_array($category->id, $transformer['categories']['portfolio-categories-ids']) ? 'selected' : '' }}>
                                                    {{ $category->name_fa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="input-group">
                                        <label>دسته‌بندی</label>
                                        <select name="categories[]" class="select2" multiple>
                                            @foreach ($transformer['categories']['all'] as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ in_array($category->id, $transformer['categories']['portfolio-categories-ids']) ? 'selected' : '' }}>
                                                    {{ $category->name_fa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <div class="input-group">
                                        <label>برچسب ها</label>
                                        <select name="tags[]" class="select2" multiple>
                                            @foreach ($transformer['tags']['all'] as $tag)
                                                <option value="{{ $tag->id }}"
                                                    {{ in_array($tag->id, $transformer['tags']['portfolio-tags-ids']) ? 'selected' : '' }}>
                                                    {{ $tag->name_fa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="input-group">
                                        <label>ویژگی ها</label>
                                        <select name="attributes[]" class="select2" multiple>
                                            @foreach ($transformer['attributes']['all'] as $attribute)
                                                <option value="{{ $attribute->id }}"
                                                    {{ in_array($attribute->id, $transformer['attributes']['portfolio-attributes-ids']) ? 'selected' : '' }}>
                                                    {{ $attribute->name_fa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </section>
                </div>
                <div class="col-12 col-xl-3">
                    <section class="parent radius min-h-fit full--xl">
                        <section class="simple ps-2 py-2 gap-4">
                            <label class="title flex-shrink-0">
                                وضعیت
                            </label>
                            <select class="sm" name="status">
                                @foreach ($transformer['statuses'] as $status)
                                    <option value="{{ $status->value }}"
                                        {{ $status == $transformer['portfolio']->status ? 'selected' : '' }}>
                                        {{ $status->toPersian() }}</option>
                                @endforeach
                            </select>
                        </section>

                        <section class="simple ps-2 justify-content-between">
                            <label class="title flex-shrink-0">
                                برند
                            </label>
                            <select class="sm select2" name="brand_id">
                                @foreach ($transformer['brands'] as $brand)
                                    <option value="{{ $brand->id }}"
                                        {{ $brand->id == $transformer['portfolio']->brand_id ? 'selected' : '' }}>
                                        {{ $brand->name_fa }}</option>
                                @endforeach
                            </select>
                        </section>

                        <section class="collapse">
                            <div class="header">
                                <span class="title">عکس اصلی</span>
                                <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                                    onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                            </div>
                            <div class="content collapse-content padding-x padding-bottom">
                                <div class="row">
                                    <div class="col-12">
                                        <a class="hoverable" target="_blank"
                                            href="{{ storage_url($transformer['portfolio']->thumbnail_uri) }}"
                                            data-tooltip="دانلود فایل">
                                            <img class="w-100 border-radius-base"
                                                src="{{ storage_url($transformer['portfolio']->thumbnail_uri) }}"
                                                alt="دانلود فایل">
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <label class="btn sm w-100 position-relative" for="file-thumbnail">
                                            <i class="si-folder-upload"></i>
                                            انتخاب فایل
                                            <input type="file" name="thumbnail" id="file-thumbnail" class="d-none">
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <a href="{{ storage_url($transformer['portfolio']->thumbnail_uri) }}"
                                            target="_blank" class="btn btn-success sm w-100">
                                            <i class="si-folder-download"></i>
                                            دانلود فایل
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="collapse">
                            <div class="header">
                                <span class="title">ویدیوی اصلی</span>
                                <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                                    onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                            </div>
                            <div class="content collapse-content padding-x padding-bottom">
                                <div class="row">
                                    <div class="col-12">
                                        <label class="btn sm w-100 position-relative">
                                            <i class="si-play-circle"></i>
                                            انتخاب ویدیو
                                            <input type="file" name="video" id="file-video" class="d-none">
                                        </label>
                                    </div>
                                    @if (!empty($transformer['portfolio']->video_uri))
                                        <div class="col-12">
                                            <video controls class="w-100 border-radius-base"
                                                src="{{ storage_url($transformer['portfolio']->video_uri) }}"
                                                type="video/mp4"></video>
                                        </div>
                                    @endif
                                    <div class="col-12">
                                        @if (!empty($transformer['portfolio']->video_uri))
                                            <a class="btn-success w-100 sm" target="_blank"
                                                href="{{ storage_url($transformer['portfolio']->video_uri) }}">دانلود</a>
                                        @else
                                            <button type="button" class="btn btn-secondary w-100 sm" disabled>دانلود
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="simple ps-2">
                            <label class="title flex-shrink-0 ">
                                درصد پیشرفت
                            </label>
                            <input type="number" name="progress_percent" max="100" min="0"
                                value="{{ $transformer['portfolio']->progress_percent }}">
                        </section>
                    </section>
                </div>

            </form>

            <div class="row">
                <div class="col-12 col-xl-9">
                    <section style="margin-bottom: calc(var(--gutter) * 15)" data-jsc="tabs">
                        <div class="header p-0 card-info ">
                            <a class="item active">
                                <i class="icon si-image-check"></i>
                                <div class="text">
                                    <span class="title">گالری عکس و فیلم</span>
                                </div>
                            </a>
                        </div>

                        <div class="content padding-x tab-content active" data-jsc="tabs">
                            <form method="post" action="{{ route('') }}" data-jsc="ajax-form" data-after-success="replace"
                                data-target="#post-media-section">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="backurl" value="">
                                <input type="hidden" name="api_key"
                                    value="{{ generateStorageJWTToken(auth()->id()) }}">
                                <div class="input-group mt-2">
                                    <input type="text" name="title" placeholder="عنوان">
                                    <label class="bg-white cursor-pointer">
                                        نمایش در گالری
                                        <input type="hidden" class="switch me-2" name="is_gallery_item" value="false">
                                        <input type="checkbox" class="switch me-2" name="is_gallery_item"
                                            value="true">
                                    </label>
                                    <label class="btn sm position-relative">
                                        <i class="si-file-upload"></i>
                                        انتخاب فایل
                                        <input type="file" name="media" class="d-none">
                                    </label>
                                    <button type="submit" class="text-primary">آپلود</button>
                                </div>
                            </form>
                            <div id="post-media-section">
                                <div class="mt-4 overflow-x-scroll">
                                    <div class="list-row head">
                                        <div class="content align-items-center">
                                            <div class="list-col flex-grow-1">
                                                <span class="title">مدیا</span>
                                            </div>
                                            <div class="list-col align-items-center sm">
                                                <span class="title">حجم</span>
                                            </div>
                                            <div class="list-col align-items-end">
                                                <span class="title">اطلاعات</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="list-row type-text hover-action">
                                        <div class="content">
                                            {{-- @if ($attachment->fileIs(['pdf', 'zip', 'rar', 'mp4', 'mp3']))
                                                <img class="lg"
                                                    src="{{ config('attachment.defaults.' . $attachment->ext, config('attachment.defaults.default')) }}"
                                                    alt="">
                                            @else
                                                <img class="lg" src="{{ Storage::url($attachment->url) }}"
                                                    alt="">
                                            @endif --}}
                                            <img class="lg" src="{{ Vite::image('/demo/article/1.png') }}"
                                                alt="">
                                            <div class="list-col flex-grow-1">
                                                <span title="(۲۰ اسفند ۱۴۰۲)">عنوان عکس</span>
                                                <div class="options ha-show">
                                                    <a href="#" class="copy-text" data-value="">
                                                        <i class="si-copy-r"></i>
                                                        کپی
                                                    </a>
                                                    <a href="#">ویرایش</a>
                                                    <a class="text-danger-dark" data-jsc="modal#action-modal"
                                                        data-modal='{"action":"","backurl":"","header":"حذف فایل","message":"آیا قصد دارید این فایل را حذف کنید؟","btn":"حذف"}'
                                                        href="#">پاک کردن</a>
                                                    <a href="" target="_blank">نمایش</a>
                                                </div>
                                            </div>
                                            <div class="list-col sm align-items-center">
                                                <span class="subtitle">
                                                    @if ('size <= 1000000')
                                                        {{ ceil(5345 / 1000) }}KB
                                                    @else
                                                        {{ ceil(5645 / 1000000) }}MB
                                                    @endif
                                                    @if ('has-duration')
                                                        , 44 s
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="list-col align-items-end">
                                                <form action="" method="post" data-jsc="ajax-form">
                                                    @csrf
                                                    @method('PUT')
                                                    <label class="title cursor-pointer">
                                                        @if ('type=video or audio')
                                                            <input type="hidden" class="switch me-2" name="is_displayed"
                                                                value="false">
                                                            <input type="checkbox" class="switch me-2"
                                                                name="is_displayed" value="true"
                                                                @if (false) checked="checked" @endif>
                                                        @elseif('type=image')
                                                            <input type="hidden" class="switch me-2"
                                                                name="is_gallery_item" value="false">
                                                            <input type="checkbox" class="switch me-2"
                                                                name="is_gallery_item" value="true"
                                                                @if (false) checked="checked" @endif>
                                                        @else
                                                            ----
                                                        @endif
                                                    </label>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </section>
                </div>
            </div>

        </section>

    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection
@section('footer')
    @include('Script::ckeditor')
    @include('Script::date-picker')
@endsection
