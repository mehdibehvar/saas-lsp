@extends('layouts.base')
@php($title = request()->routeIs('core.persona.edit') ? 'ویرایش' : 'افزودن')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('core.persona.list') => 'پرسونا', $title])
    @endcomponent
@endsection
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
            <form class="content" enctype="multipart/form-data" method="post" data-after-success="refresh"
                  data-jsc="ajax-form"
                  action="{{ isset($persona) ? route('core.persona.update', $persona->id) : route('core.persona.store') }}">
                @csrf
                <input type="hidden" name="backurl" value="{{ route('core.persona.list') }}">

                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-12">
                        <div class="row mt-2 mb-3 align-items-center">
                            <div class="col-12">
                                <div class="input">
                                    <input type="text" name="name" value="{{ $persona->name ?? '' }}">
                                    <label>عنوان پرسونا</label>
                                </div>
                            </div>
                            @isset($persona)
                                <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                                <input type="hidden" name="entity_type" value="persona">
                                <input type="hidden" name="entity_id" value="{{ $persona->id }}">
                                <div class="col-12">
                                    <div class="input-group">
                                        <label>{!! isset($persona->image) ? '<img style="height:60%" src="'.Storage::url($persona->image).'" alt="'.$persona->name.'" />' : 'تصویر' !!}</label>
                                        <label class="btn primary full position-relative" for="file-image">
                                            <i class="si-user-circle"></i>انتخاب تصویر پروفایل <span
                                                    class="d-none d-sm-inline-flex"> پرسونا</span>
                                            <input type="file" name="image" id="file-image" class="d-none">
                                        </label>
                                    </div>
                                </div>
                            @endisset
                            <div class="col-12 mt-xxl-4">
                                <textarea name="description" class="mini-editor" data-et="" data-ei=""
                                          placeholder=" در حداکثر صد کلمه شخصیت این پرسونا را تعریف کنید">{!! $persona->description ?? '' !!}</textarea>
                            </div>
                            <div class="col-sm-8">
                                <label>
                                    <input class="switch" type="checkbox"
                                           name="is_active" {{ isset($persona) && $persona->is_active ? 'checked="checked"' : '' }}>
                                    وضعیت فعال
                                </label>
                            </div>
                            <div class="col-sm-4">
                                <button type="submit" class="btn-primary w-100">ایجاد پرسونا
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
    @include('Script::ckeditor-mini')
@endsection
