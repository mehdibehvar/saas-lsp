@extends('layouts.base')
@section('title', 'ویرایش پروژه')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [safe_route('portfolio.list') => 'پروژه ها', 'ویرایش پروژه'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable" id="app">
        <section class="parent">
            <form class="ajax-form row" data-jsc="ajax-form" method="post"
                  action="{{ safe_route('portfolio.api.admin.v3.portfolio.update', $transformer['portfolio']->id) }}"
                  data-after-success="refresh">
                @csrf
                @method('PUT')
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                <input type="hidden" name="backurl" value="{{safe_route('portfolio.list')}}">
                <input type="hidden" name="portfolio_id" value="{{$transformer['portfolio']->id}}">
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
                                    <textarea class="editor" name="description"
                                              data-et="{{ $transformer['portfolio']->getMorphClass() }}"
                                              data-ei="{{ $transformer['portfolio']->id }}"
                                              placeholder="توضیحات برند را وارد کنید">{!! $transformer['portfolio']->description !!}</textarea>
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
                                <div class="col-12">
                                    @relativeInclude('partials._category',['category'=>$transformer['category']])
                                </div>
                                <div class="col-sm-12">
                                    @relativeInclude('partials._attribute',['selectedIds'=>$transformer['attributes']['portfolio-attributes-ids']])
                                </div>
                                <div class="col-sm-12">
                                    <div>
                                        <span class="title">گالری تصاویر</span>
                                    </div>
                                    <v-uploader :has-upload-btn="true" row-status-text="نمایش" clear-media="0"
                                                :has-gallerylistrow="true"
                                                entity-type="{{ $transformer['portfolio']->getMorphClass() }}"
                                                collection-name="media"
                                                entity-id="{{ $transformer['portfolio']->id }}">
                                    </v-uploader>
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
                                        <v-uploader
                                            :simple-uploader="true"
                                            :show-download-btn="true"
                                            :has-preview="true"
                                            thumb-class="full-width"
                                            collection-name="image"
                                            clear-media="0"
                                            entity-type="{{ $transformer['portfolio']->getMorphClass() }}"
                                            entity-id="{{$transformer['portfolio']->id}}"
                                        >
                                        </v-uploader>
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
                                            :show-download-btn="true"
                                            :has-preview="true"
                                            entity-type="{{ $transformer['portfolio']->getMorphClass() }}"
                                            entity-id="{{$transformer['portfolio']->id}}"
                                            thumb-class="full-width"
                                            clear-media="0"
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
                                <input type="range" min="1" max="100" name="progress_percent" class="p-0"
                                       value="{{ $transformer['portfolio']->progress_percent }}"
                                       oninput="this.previousElementSibling.value = this.value">
                            </div>
                        </section>
                    </section>
                </div>
            </form>
        </section>
    </div>

@endsection
@section('modals')
    @include('Component::action-modal')
@endsection
@section('footer')
    @include('Script::vue-template')
    @include('Script::ckeditor')
    <script src="{{ Vite::asset('resources/assets/js/pages/portfolio-project-form.js')}}" type="module"></script>
    @include('Script::ziggy')
    @include('Script::date-picker')
@endsection
