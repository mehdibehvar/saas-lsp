@extends('layouts.base')
@section('title', 'دسته بندی‌ها و برچسب‌ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['دسته بندی‌ها' ])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="{{ safe_route('core.term.list', ['type' => 'category', 'module' => request()->get('module'), 'menu' => request()->get('menu')]) }}"
                   class="item @if(request()->get('type') == 'category') active @endif">
                    <i class="icon si-share"></i>
                    <div class="text">
                        <span class="title">دسته بندی‌ها</span>
                    </div>
                </a>
                <a href="{{ safe_route('core.term.list', ['type' => 'tag', 'module' => request()->get('module'), 'menu' => request()->get('menu')]) }}"
                   class="item @if(request()->get('type') == 'tag') active @endif">
                    <i class="icon si-tag-2"></i>
                    <div class="text">
                        <span class="title">برچسب‌ها</span>
                    </div>
                </a>
                @php($modelMap = config('superType.model_map', []))
                @if(array_key_exists(request()->get('module'), $modelMap))
                    <a href="{{ safe_route('core.superTypes.list', ['et' => request()->get('et'), 'module' => request()->get('module'), 'menu' => request()->get('menu')]) }}"
                       class="item">
                        <i class="icon si-elements-5"></i>
                        <div class="text">
                            <span class="title">سوپرتایپ</span>
                        </div>
                    </a>
                @endif
                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
                <div class="col-lg-1 col-sm-1 col-1 px-2">
                    <a class="btn-success sm" href="#" data-jsc="modal#createTerm">افزودن</a>
                </div>
            </div>
            @relativeInclude('list-terms')
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
    <div class="modal stable lg" id="createTerm">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials._term-form', ['term' => null])
            </div>
        </div>
    </div>
@endsection
