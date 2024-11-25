@extends('layouts.base')
@section('title', 'افزودن بنر')
@php
    $unique_id = create_unique_id();
@endphp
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
                action="{{ safe_route('marketing.banner.create') }}" data-after-success="refresh">
                @csrf
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                <input type="hidden" name="backurl" value="">
                <div class="row justify-content-center pt-2 pt-sm-4 pt-lg-5">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <div class="input">
                                    <input type="text" name="title">
                                    <label>عنوان</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input ltr">
                                    <input type="text" name="slug">
                                    <label>slug</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <div class="input sm">
                                    <input type="text" class="ltr" name="url">
                                    <label>لینک بنر</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <v-uploader :simple-uploader="true" :has-preview="true" unique-id="{{ $unique_id }}"
                                    thumb-class="full-width" uploader-text="آپلود عکس" collection-name="image">
                                    >
                                </v-uploader>
                                <input type="hidden" name="unique_id" value="{{ $unique_id }}">
                                {{--                                <label class="btn sm w-100 position-relative" for="file-banner"> --}}
                                {{--                                    <i class="si-image-upload-r"></i> --}}
                                {{--                                    انتخاب تصویر --}}
                                {{--                                    <input type="file" name="image" id="file-banner" class="d-none"> --}}
                                {{--                                </label> --}}
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <div class="input sm">
                                    <input type="text" class="ltr" name="height">
                                    <label>اتفاع به پیکسل</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="input sm">
                                    <input type="text" class="ltr" name="width">
                                    <label>عرض به پیکسل</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <div class="input sm">
                                    <input type="text" class="datepicker ltr" name="starts_at">
                                    <label>تاریخ شروع نمایش</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="input sm">
                                    <input type="text" class="datepicker ltr" name="ends_at">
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
                                    <input type="hidden" name="is_active" value="0" checked="checked">
                                    <input class="switch" type="checkbox" name="is_active" value="1" checked="checked">
                                    فعال
                                </label>
                            </div>
                        </div>
                        <div class="row mb-3 mt-5 align-items-center">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn-primary px-5">ایجاد بنر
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

    @include('Script::date-picker')
@endsection
