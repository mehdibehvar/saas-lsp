@extends('layouts.base')
@php($title = request()->routeIs('core.persona.edit') ? 'ویرایش' : 'افزودن')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.persona.list') => 'پرسونا', $title])
    @endcomponent
@endsection
<?php
$unique_id = create_unique_id();
?>
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">{{ isset($persona) ? 'ویرایش ' . $persona->name : 'افزودن پرسونا' }}</span>
                    </div>
                </div>
            </div>
            <form class="content" enctype="multipart/form-data" method="post" data-after-success="refresh" data-jsc="ajax-form"
                action="{{ isset($persona) ? safe_route('core.persona.update', $persona->id) : safe_route('core.persona.store') }}">
                @csrf
                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                <input type="hidden" name="backurl" value="{{ safe_route('core.persona.list') }}">

                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-12">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-lg-4 col-12">
                                <div class="input-group">
                                    <label>عنوان پرسونا</label>
                                    <input type="text" name="name" value="{{ $persona->name ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-4 col-12">
                                <div class="input-group">
                                    <label>عنوان عمومی</label>
                                    <input type="text" name="public_name" value="{{ $persona->public_name ?? '' }}"
                                        placeholder="نام نمایش عمومی را وارد نمایید">
                                </div>
                            </div>
                            <div class="col-lg-4 col-12">
                                <div id="app">
<<<<<<< HEAD
                                    @if(isset($persona))
                                        <v-uploader
                                            :simple-uploader="true"
                                            :has-drop-zone="false"
                                            uploader-text="آپلود تصویر"
                                            entity-type="core_personas"
                                            entity-id="{{ $persona->id }}"
                                            collection-name="image"
                                        >
                                        </v-uploader>
                                    @else
                                        <v-uploader
                                            :simple-uploader="true"
                                            uploader-text="آپلود تصویر"
                                            unique-id="{{ $unique_id }}"
                                            collection-name="image"
                                        >
                                        </v-uploader>
                                        <input type="hidden" name="unique_id" value="{{ $unique_id }}">
                                    @endif
=======
                                    <v-uploader :simple-uploader="true" :has-drop-zone="false" uploader-text="آپلود تصویر"
                                        entity-type="core_personas" entity-id="{{ $persona->id }}">
                                    </v-uploader>
>>>>>>> 0367e83bc (media-library added)
                                </div>
                            </div>
                            <div class="col-12 mt-xxl-4">
                                <textarea name="description" placeholder=" در حداکثر صد کلمه شخصیت این پرسونا را تعریف کنید">{!! $persona->description ?? '' !!}</textarea>
                            </div>
                            <div class="col-sm-8">
                                <label>
                                    <input class="switch" type="checkbox" name="is_active"
                                        {{ isset($persona) && $persona->is_active ? 'checked="checked"' : '' }}>
                                    وضعیت فعال
                                </label>
                            </div>
                            <div class="col-sm-4">
                                <button type="submit" class="btn-primary w-100">ذخیره پرسونا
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
@endsection
