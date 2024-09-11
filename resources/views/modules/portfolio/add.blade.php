@extends('layouts.base')
@section('title', 'افزودن پروژه')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [safe_route('portfolio.list')=>'پروژه ها','افزودن پروژه'])
    @endcomponent
@endsection
@section('content')
    @php
        $unique_id = create_unique_id();
    @endphp
    <div class="dash-content p-stable" id="app">
        <section class="parent">
            <form class="ajax-form row" data-jsc="ajax-form" method="post"
                  action="{{ safe_route('portfolio.api.admin.v3.portfolio.store') }}" data-after-success="refresh">
                @csrf
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                <input type="hidden" name="backurl" value="{{safe_route('portfolio.list')}}">
                <div class="dash-content p-stable flex-column flex-xl-row"
                     style="margin-bottom: calc(var(--gutter) * 15)">
                    <section class="parent min-h-fit">
                        <div class="header p-0 card-info responsive-md">
                            <div class="item active">
                                <i class="icon si-anchor"></i>
                                <div class="text">
                                    <span class="title">افزودن پروژه</span>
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
                                        <input type="text" name="name" placeholder="نام پروژه را بنویسید ...">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="input-group">
                                        <label>لینک</label>
                                        <input type="text" class="ltr" name="url"
                                               placeholder="لینک پروژه را وارد نمایید ...">
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="input-group">
                                        <label>تاریخ شروع</label>
                                        <input type="text" name="start_date" class="datepicker  datepicker-start ltr"
                                               autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="input-group">
                                        <label>تاریخ پایان</label>
                                        <input type="text" name="end_date" class="datepicker  datepicker-end ltr"
                                               autocomplete="off">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="my-3 fw-700"> توضیحات پروژه </label>
                                    <textarea class="editor" name="description"
                                              placeholder="توضیحات برند را وارد کنید">{{ old('description') ?? '' }}</textarea>
                                </div>
                                <div class="col-sm-12">
                                    <div class="input-group">
                                        <label>برچسب ها</label>
                                        <select name="tags[]" class="select2" multiple>
                                            @foreach($transformer['tags']['all'] as $tag)
                                                <option value="{{ $tag->id }}">{{ $tag->name_fa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    @relativeInclude('partials._category',['category'=>$transformer['category']])
                                </div>
                                <div class="col-sm-12">
                                    @relativeInclude('partials._attribute')
                                </div>
                                <div class="col-12 mb-3">
                                    <v-uploader
                                        unique-id="{{  $unique_id }}"
                                        user-interface="gallery"
                                        :has-gallerylistrow="true"
                                        :file-num="20"
                                        collection-name="gallery"
                                        uploader-text="آپلود تصویر/ویدیو جدید" clear-media="0">
                                    </v-uploader>
                                </div>
                            </div>

                        </div>
                    </section>
                    <section class="parent radius sm min-h-fit full--xl">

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

                        <section class="simple ps-2 justify-content-between">
                            <label class="title flex-shrink-0">
                                برند
                            </label>
                            <select class="sm select2" name="brand_id">
                                @foreach($transformer['brands'] as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name_fa }}</option>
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
                                        <v-uploader
                                            :simple-uploader="true"
                                            :has-preview="true"
                                            unique-id="{{  $unique_id }}"
                                            thumb-class="full-width"
                                            uploader-text="عکس اصلی پروژه"
                                            collection-name="image">
                                            >
                                        </v-uploader>
                                        <input type="hidden" name="unique_id" value="{{  $unique_id }}">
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
                                        <v-uploader
                                            :simple-uploader="true"
                                            :has-preview="true"
                                            unique-id="{{  $unique_id }}"
                                            thumb-class="full-width"
                                            uploader-text="ویدیوی اصلی پروژه"
                                            collection-name="video">
                                            >
                                        </v-uploader>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="simple ps-2 d-block">
                            <label class="title w-full w-100">
                                درصد پیشرفت
                            </label>
                            <div class="d-flex w-full w-100">
                                <input type="range" min="1" max="100" name="progress_percent" value="0" class="p-0"
                                       oninput="this.previousElementSibling.value = this.value">
                            </div>
                        </section>

                    </section>
                </div>
            </form>
        </section>
        <v-confirmdialog></v-confirmdialog>
    </div>
@endsection
@section('footer')
    @include('Script::vue-template')
    @include('Script::date-picker')
    @include('Script::ckeditor')
    @include('Script::ziggy')
    <script src="{{ Vite::asset('resources/assets/js/pages/portfolio-project-form.js')}}" type="module"></script>
@endsection
