@extends('app.default.layout.base')
@section('title', 'موضوعات')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['موضوعات'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-lg-2 col-sm-2 col-2">
                    <a class="btn-success sm w-100" href="#" data-jsc="modal#createCommunity">افزودن</a>
                </div>
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
            </div>
            <div class="content">
                @foreach($communities as $community)
                    @relativeInclude('partials._community-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $communities->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')

@endsection
@section('modals')
    @include('AppComponent::action-modal')
    <div class="modal stable lg" id="createCommunity">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials._community-form', ['community' => null])
            </div>
        </div>
    </div>
@endsection
