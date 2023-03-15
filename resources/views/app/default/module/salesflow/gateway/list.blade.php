@extends('app.default.layout.base')
@section('title', 'درگاه ها')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['درگاه ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-10 d-flex align-items-center">
                    @include('AppComponent::search-box', ['parent_class' => ' position-relative','input_class' => ''])
                </div>
                <div class="col-2 ltr filter-content">
                    <a href="#" data-jsc="modal#createGateway" class="btn-outline-secondary sm btn-success">
                        ایجاد درگاه جدید
                    </a>
                </div>
            </div>
            <div class="content">
                @foreach($gateways as $gateway)
                    @relativeInclude('partials._gateway-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $gateways->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('AppComponent::action-modal')
    <div class="modal stable lg" id="createGateway">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن درگاه</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials.form', ['gateway' => null])
            </div>
        </div>
    </div>
@endsection
