@extends('layouts.base')
@section('title', 'سوپرتایپ')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['سوپرتایپ'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                @if(!is_null(\App\Core\Term\Enums\TermModule::tryFrom(request()->get('module'))))
                    <a href="{{ safe_route('core.term.list', ['type' => 'category', 'module' => request()->get('module'), 'menu' => request()->get('menu')]) }}"
                       class="item">
                        <i class="icon si-share"></i>
                        <div class="text">
                            <span class="title">دسته بندی‌ها</span>
                        </div>
                    </a>
                    <a href="{{ safe_route('core.term.list', ['type' => 'tag', 'module' => request()->get('module'), 'menu' => request()->get('menu')]) }}"
                       class="item">
                        <i class="icon si-tag-2"></i>
                        <div class="text">
                            <span class="title">برچسب‌ها</span>
                        </div>
                    </a>
                @endif
                <a href="{{ safe_route('core.superTypes.list', ['et' => request()->get('module'), 'menu' => request()->get('menu')]) }}"
                   class="item active">
                    <i class="icon si-elements-5"></i>
                    <div class="text">
                        <span class="title">سوپرتایپ</span>
                    </div>
                </a>
                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
            </div>
            <div class="content">
                <div class="row row-fix-m pb-4 align-items-center">
                    <div class="col-lg-2 col-sm-3 col-6">
                        <a href="{{ safe_route('core.superTypes.add', request()->all()) }}"
                           class="btn-success sm w-100">
                            <i class="si-plus-r"></i>
                            افزودن
                        </a>
                    </div>
                    <div class="col-6 d-flex d-sm-none me-auto ltr">
                        <button class="btn-circle sm si-filter-2 filter-btn"></button>
                    </div>
                    <div class="col-xl-2 col-lg-3 col-sm-4 col-8 d-none d-sm-flex filter-content"></div>
                    <div class="col-lg-1 col-sm-2 col-4 d-none d-sm-flex filter-content"></div>
                    <div class="col-xl-7 col-lg-6 d-none d-lg-flex">
                        {{--@include('Component::mini-pagination')--}}
                    </div>
                </div>
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        @foreach($types as $type)
                            @relativeInclude('partials._type-item')
                        @endforeach
                    </div>
                </div>
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $types->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
@endsection
