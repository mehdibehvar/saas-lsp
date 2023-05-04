@extends('layouts.base')
@section('title', 'آدرس')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['آدرس ها'])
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
                    @forelse($addresses as $address)
                        @relativeInclude('partials._address-item')
                    @empty
                        آیتمی یافت نشد!
                    @endforelse
                </div>
            </div>
            <div class="row row-fix-m">
                <div class="col-12 pt-4">
                    {{ $addresses->appends(request()->all())->links('Component::pagination') }}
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
                @relativeInclude('partials._address-form', ['address' => null])
            </div>
        </div>
    </div>
@endsection
