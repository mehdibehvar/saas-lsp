@extends('layouts.base')
@section('title', 'برند')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['برند ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <a href="{{ route('core.brand.add') }}" class="btn btn-success sm">
                    <i class="si-plus-r"></i>
                    افزودن برند
                </a>
                <div class="col-lg-2 col-sm-6 me-auto">
                    @include('Component::search-box', ['parent_class' => 'col-12','input_class' => ''])
                </div>
            </div>
            <div class="content">
                    @forelse($brands as $brand)
                        @relativeInclude('partials._brand-item')
                    @empty
                        <div class="padding-x">
                            آیتمی یافت نشد!
                        </div>
                    @endforelse
            </div>
            <div class="row row-fix-m">
                <div class="col-12 pt-4">
                    {{ $brands->appends(request()->all())->links('Component::pagination') }}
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
                @relativeInclude('partials._brand-form', ['brand' => null])
            </div>
        </div>
    </div>
@endsection
