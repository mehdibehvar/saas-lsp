@extends('layouts.base')
@section('title', 'لیست قلاب ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['قلاب ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <a href="{{ safe_route('cms.hook.add') }}" class="btn btn-success sm">
                    <i class="si-plus-r"></i>
                    افزودن قلاب
                </a>
                <div class="col-lg-2 col-sm-6 me-auto">
                    @include('Component::search-box', ['parent_class' => 'col-12','input_class' => ''])
                </div>
            </div>
            <div class="content">
                @foreach($hooks as $hook)
                    @relativeInclude('partials._hook-item', ['hook' => $hook])
                @endforeach
            </div>
            <div class="col-12">
                {{ $hooks->appends(request()->all())->links('Component::pagination') }}
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection

