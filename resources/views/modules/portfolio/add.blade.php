@extends('layouts.base')
@section('title', 'افزودن پروژه')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.brand.list')=>'پروژه ها','افزودن پروژه'])
    @endcomponent
@endsection
@section('content')
@php
    $unique_id = create_unique_id();
@endphp
    <form class="ajax-form dash-content p-0" data-jsc="ajax-form" method="post"
          action="{{ safe_route('portfolio.api.admin.v3.portfolio.store') }}" data-after-success="refresh">
        @csrf
        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
        <input type="hidden" name="backurl" value="">
        <div  class="dash-content p-stable flex-column flex-xl-row" style="margin-bottom: calc(var(--gutter) * 15)">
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
                                <input type="text" class="ltr"  name="url" placeholder="لینک پروژه را وارد نمایید ...">
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="input-group">
                                <label>تاریخ شروع</label>
                                <input type="text" name="start_date" class="datepicker ltr" autocomplete="off">
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="input-group">
                                <label>تاریخ پایان</label>
                                <input type="text" name="end_date" class="datepicker ltr" autocomplete="off">
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="my-3 fw-700"> توضیحات پروژه </label>
                            <textarea class="editor" name="description"
                                      placeholder="توضیحات برند را وارد کنید">{{ old('description') ?? '' }}</textarea>
                        </div>

                        <div class="col-12">
                            <div class="input-group">
                                <label>دسته‌بندی اصلی</label>
                                <select name="main_category" class="select2">
                                    <option value="">انتخاب کنید</option>
                                    @foreach($transformer['categories']['all'] as $category)
                                        <option value="{{ $category->id }}">{{ $category->name_fa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="input-group">
                                <label>دسته‌بندی</label>
                                <select name="categories[]" class="select2" multiple>
                                    @foreach($transformer['categories']['all'] as $category)
                                        <option value="{{ $category->id }}">{{ $category->name_fa }}</option>
                                    @endforeach
                                </select>
                            </div>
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
                        <div class="col-sm-12">
                            <div class="input-group">
                                <label>ویژگی ها</label>
                                <select name="attributes[]" class="select2" multiple>
                                    @foreach($transformer['attributes']['all'] as $attribute)
                                        <option value="{{ $attribute->id }}">{{ $attribute->name_fa }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                </div>
            </section>
            <section class="parent radius sm min-h-fit full--xl" >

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

             <div id="app">
                <section class="collapse">
                    <div class="header">
                        <span class="title">عکس اصلی</span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                              onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content padding-x padding-bottom">
                        <div class="row">
                            <div class="col-xxl-12 col-sm-4">
                                <v-uploader
                                :simple-uploader="true"
                                :has-drop-zone="false"
                                :has-preview="true"
                                 unique-id="{{  $unique_id }}"
                                 thumb-class="full-width"
                                 uploader-text="عکس اصلی پروژه"
                                 collection-name="images">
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
                            <div class="col-xxl-12 col-sm-4">
                                <v-uploader
                                :simple-uploader="true"
                                :has-drop-zone="false"
                                :has-preview="true"
                                 unique-id="{{  $unique_id }}"
                                 thumb-class="full-width"
                                 uploader-text="ویدیوی اصلی پروژه"
                                 collection-name="videos">
                                 >
                               </v-uploader>
                               <input type="hidden" name="unique_id" value="{{  $unique_id }}">
                            </div>
                        </div>
                    </div>
                </section>
            </div>
                <section class="simple ps-2">
                    <label class="title flex-shrink-0 ">
                        درصد پیشرفت
                    </label>
                    <input type="number" name="progress_percent" max="100" min="0" value="0">
                </section>

            </section>
        </div>
    </form>
@endsection
@section('footer')
    @include('Script::ckeditor')
    @include('Script::date-picker')
@endsection
