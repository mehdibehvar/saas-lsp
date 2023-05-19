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
                        <span class="title">مدیریت محتوای دوره {{ $course->name_fa }}</span>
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
                <div class="padding-x" id="course-content">
                    @relativeInclude('partials._course-content')
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal-replace', ['target' => '#course-content'])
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
    <style>
        tool-tip {
            background-color: #424242;
            color: #fff;
            border-radius: 4px;
            line-height: 24px;
            height: 24px;
            white-space: nowrap;
            padding: 0 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            pointer-events: none;
            transform-origin: center;
        }
    </style>
@endsection
