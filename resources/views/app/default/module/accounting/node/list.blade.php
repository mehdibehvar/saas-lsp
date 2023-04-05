@extends('app.default.layout.base')
@section('title', 'درختواره حساب‌ها')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['درختواره حساب‌ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-10 d-flex align-items-center">
                    @include('AppComponent::search-box', ['parent_class' => ' position-relative','input_class' => ''])
                </div>
            </div>
            <div class="content">
                @foreach($nodes as $node)
                    @relativeInclude('partials._node-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $nodes->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('AppComponent::action-modal')
    <div class="modal stable lg" id="createNode">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials.form', ['node' => null])
            </div>
        </div>
    </div>
@endsection
