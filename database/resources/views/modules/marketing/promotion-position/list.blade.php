@extends('layouts.base')
@section('title', 'جایگاه های پروموشن')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['جایگاه های پروموشن'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="#"
                   class="item">
                    <i class="icon si-image-3"></i>
                    <div class="text">
                        <span class="title">جایگاه های پروموشن</span>
                    </div>
                </a>
                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
                <div class="col-lg-2 col-sm-1 col-1 px-2">
                    <a class="btn-success sm" href="#" data-jsc="modal#createTerm">افزودن جایگاه جدید</a>
                </div>
            </div>
            <div class="content tab-content active">
                <div class="padding-x">
                    @forelse($promotionPositions as $promotionPosition)
                        @relativeInclude('partials._promotion-position-item', compact('promotionPosition'))
                    @empty
                        آیتمی یافت نشد!
                    @endforelse
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
    <div class="modal stable lg" id="createTerm">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن جایگاه</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials._promotion-position-form', ['promotionPosition' => null])
            </div>
        </div>
    </div>
@endsection
