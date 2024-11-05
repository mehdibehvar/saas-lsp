@extends('layouts.base')
@section('title', 'افزودن بنر')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-anchor"></i>
                    <div class="text">
                        <span class="title">افزودن بنر</span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form" data-jsc="ajax-form" method="post"
                  action="{{ safe_route('marketing.banner.update', $banner->id) }}"
                  data-after-success="replace" data-target="#image-file">
                @csrf
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                <input type="hidden" name="id" value="{{ $banner->id }}">
                <div class="row justify-content-center pt-2 pt-sm-4 pt-lg-5">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <div class="input">
                                    <input type="text" name="title" value="{{ $banner->title }}">
                                    <label>عنوان</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input ltr">
                                    <input type="text" name="slug" value="{{ $banner->slug }}">
                                    <label>slug</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <div class="input sm">
                                    <input type="text" class="ltr" name="url" value="{{ $banner->url }}">
                                    <label>لینک بنر</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <v-uploader :simple-uploader="true"
                                            entity-type="{{ $banner->getMorphClass() }}"
                                            entity-id="{{ $banner->id }}" collection-name="image"
                                            uploader-text="آپلود تصویر">
                                </v-uploader>
                                {{--                                <label class="btn sm w-100 position-relative" for="file-banner">--}}
{{--                                    <i class="si-image-upload-r"></i>--}}
{{--                                    انتخاب تصویر--}}
{{--                                    <input type="file" name="image" id="file-banner" class="d-none">--}}
{{--                                </label>--}}
                            </div>
                            <div class="col-12" id="image-file">
                                <img width="690" src="{{ get_media_url($banner->main_image) }}">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <div class="input sm">
                                    <input type="text" class="ltr" name="height" value="{{ $banner->height }}">
                                    <label>اتفاع به پیکسل</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="input sm">
                                    <input type="text" class="ltr" name="width" value="{{ $banner->width }}">
                                    <label>عرض به پیکسل</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <div class="input sm">
                                    <input type="text" class="datepicker ltr" name="starts_at"
                                           value="{{ $banner->starts_at }}">
                                    <label>تاریخ شروع نمایش</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="input sm">
                                    <input type="text" class="datepicker ltr" name="ends_at"
                                           value="{{ $banner->ends_at }}">
                                    <label>تاریخ پایان نمایش</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <span class="title">وضعیت</span>
                            </div>
                            <div class="col-6">
                                <label class="ms-3">
                                    @if($banner->is_active)
                                        <input class="switch" type="checkbox" name="is_active" value="1"
                                               checked="checked">
                                    @else
                                        <input class="switch" type="checkbox" name="is_active" value="0">
                                    @endif
                                    فعال
                                </label>
                            </div>
                        </div>
                        <div class="row mb-3 mt-5 align-items-center">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn-primary px-5">ویرایش بنر
                                    <i class="si-arrow-left-r"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::ckeditor')
    @include('Script::date-picker')
@endsection
