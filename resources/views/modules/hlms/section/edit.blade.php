@extends('layouts.base')
@section('title', 'ویرایش')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('hlms.course.screen', $course->id) => 'جزییات دوره '.$course->name_fa, 'ویرایش محتوا '.$module->name_fa])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">{{ 'ویرایش محتوا '.$module->name_fa }}</span>
                    </div>
                </div>
            </div>
            <div class="content padding-x mt-3 row align-items-center">
                <div class="col-lg-11 col-12">
                    <div class="row">
                        @relativeInclude('partials._section-form')
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::ckeditor')
@endsection
