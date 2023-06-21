@extends('layouts.base')
@section('title', 'حساب های بانکی')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['حساب های بانکی'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('Component::search-box', ['parent_class' => 'col-lg-3 col-sm-1 col-2 position-relative','input_class' => ''])
                <div class="col-lg-2 col-sm-2 col-2 me-auto">
                    <a class="btn-success sm w-100" href="#" data-jsc="modal#createCommunity">افزودن</a>
                </div>
            </div>
            <div class="content">
                <div class="padding-x">
                    @forelse($accounts as $account)
                        @relativeInclude('partials._account-item')
                    @empty
                        آیتمی یافت نشد!
                    @endforelse
                </div>
            </div>
            <div class="row row-fix-m">
                <div class="col-12 pt-4">
                    {{ $accounts->appends(request()->all())->links('Component::pagination') }}
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
    <div class="modal stable lg" id="createCommunity">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials._account-form', ['account' => null])
            </div>
        </div>
    </div>
@endsection
