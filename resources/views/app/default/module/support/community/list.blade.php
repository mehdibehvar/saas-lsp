@extends('app.default.layout.base')
@section('title', 'جامعه ها')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['جامعه ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
                <div class="col-lg-2 col-sm-2 col-2 me-auto">
                    <a class="btn-success sm w-100" href="#" data-jsc="modal#createCommunity">افزودن</a>
                </div>
            </div>
            <div class="content">
                <div class="padding-x">
                    @if($communities->count() > 0)
                        @foreach($communities as $community)
                            @relativeInclude('partials._community-item')
                        @endforeach
                    @else
                        آیتمی یافت نشد!
                    @endif
                </div>
            </div>
        </section>
    </div>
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
