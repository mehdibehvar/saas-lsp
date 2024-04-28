@extends('layouts.base')
@section('title', 'ویرایش کلمات کلیدی')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('platform.icon.list') => 'آیکون ها', 'ویرایش کلمات کلیدی <i class="'.$icon->class.'"></i>'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">ویرایش کلمات کلیدی آیکون <i class="{{ $icon->class }}"></i></span>
                    </div>
                </div>
            </div>
            <form class="content" enctype="multipart/form-data" method="post" data-after-success="refresh"
                  data-jsc="ajax-form"
                  action="{{ safe_route('platform.icon.update', $icon->id) }}">
                @csrf
                <input type="hidden" name="backurl" value="{{ safe_route('platform.icon.list') }}">

                <div class="row padding-x pt-lg-5 justify-content-center">
                    <div class="col-12 text-center">
                        <i class="{{ $icon->class }} d-block fs-42"></i>
                        <span class="text-secondary-50 d-block fs-14 mt-2">{{ $icon->code }}</span>
                    </div>
                    <div class="col-12 mt-xxl-4">
                        <p class="mb-2">هر کلمه کلیدی را در یک سطر بنویسید:</p>
                        <textarea name="keywords" rows="8">{!! $icon->keywords ? implode("\n", $icon->keywords) : '' !!}</textarea>
                    </div>
                    <div class="col-12 mt-5">
                        <button type="submit" class="btn-primary px-5">ذخیره<i class="si-arrow-left-r"></i></button>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
