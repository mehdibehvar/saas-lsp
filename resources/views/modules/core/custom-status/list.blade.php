@extends('layouts.base')
@section('title', 'وضعیت های سفارشی')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['وضعیت های سفارشی'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="#"
                   class="item">
                    <i class="icon si-stack"></i>
                    <div class="text">
                        <span class="title">وضعیت های سفارشی</span>
                    </div>
                </a>
                @include('Component::search-box', ['parent_class' => 'item py-0 me-auto','input_class' => 'start'])
                <div class="col-lg-1 col-sm-1 col-1 px-2">
                    <a class="btn-success sm" href="#" data-jsc="modal#createTerm">افزودن</a>
                </div>
            </div>
            <div class="content tab-content active">
                <div class="padding-x">
                    @forelse($customStatuses as $customStatus)
                        @relativeInclude('partials._custom-status-item', compact('customStatus'))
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
                <span>افزودن</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials._custom-status-form', ['customStatus' => null])
            </div>
        </div>
    </div>
@endsection
