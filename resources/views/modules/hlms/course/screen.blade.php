@extends('layouts.base')
@section('title', 'جزییات دوره')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('hlms.course.list') => 'دوره ها', 'جزییات دوره '.$course->name_fa])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-file-plus"></i>
                    <div class="text">
                        <span class="title">جزییات</span>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-2 col-2 me-auto px-3">
                    <a class="btn-success sm w-100" href="#" data-jsc="modal#createModule">
                        <i class="si-plus-r"></i>
                        <span>افزودن ماژول</span>
                    </a>
                </div>
            </div>
            <div class="content">
                <div class="padding-x">
                    @foreach($course->modules as $module)
                        @include('modules.hlms.module.partials._module-item')
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
    <div class="modal stable lg" id="createModule">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @include('modules.hlms.module.partials._module-form', ['module' => null])
            </div>
        </div>
    </div>
@endsection
@section('footer')
    @include('Script::ckeditor')
    <style>
        .ck-editor__editable {
            min-height: 250px;
        }
    </style>
@endsection
