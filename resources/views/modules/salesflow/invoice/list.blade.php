@extends('layouts.base')
@section('title', 'فاکتور ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['فاکتور ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header d-flex justify-content-between" style="overflow:unset;">
                <div class="d-flex">
                <a href="{{ safe_route('salesflow.invoice.list', ['tab' => 'waiting']) }}"
                   class="item {{ request('tab') === 'waiting' ? 'active' : '' }}">
                        <div class="d-flex gap-2">
                            <span class="title">در انتظار تایید</span>
                            <div class="xs badge-primary bg-primary-40 rounded" style="width: 24px;height:24px">
                                {{ $data->waiting }}
                            </div>
                        </div>
                    </a>
                    <a href="{{ safe_route('salesflow.invoice.list', ['tab' => 'today']) }}"
                       class="item {{ request('tab') === 'today' ? 'active' : '' }}">
                        <div class="d-flex gap-2">
                            <span class="title">امروز</span>
                            <div class="xs badge-primary bg-primary-40 rounded" style="width: 24px;height:24px">
                                {{ $data->today }}
                            </div>
                        </div>
                    </a>
                    <a href="{{ safe_route('salesflow.invoice.list', ['tab' => 'delayed']) }}"
                       class="item {{ request('tab') === 'delayed' ? 'active' : '' }}">
                        <div class="d-flex gap-2">
                            <span class="title">عقب افتاده</span>
                            <div class="xs badge-primary bg-primary-40 rounded" style="width: 24px;height:24px">
                                {{ $data->delayed }}
                            </div>
                        </div>
                    </a>
                    <a href="{{ safe_route('salesflow.invoice.list', ['tab' => 'new']) }}"
                       class="item {{ request('tab') === 'new' ? 'active' : '' }}">
                        <div class="d-flex gap-2">
                            <span class="title">جدید</span>
                            <div class="xs badge-primary bg-primary-40 rounded" style="width: 24px;height:24px">
                                {{ $data->new }}
                            </div>
                        </div>
                    </a>
                    <a href="{{ safe_route('salesflow.invoice.list', ['tab' => 'all']) }}"
                       class="item {{ request('tab') === 'all' ? 'active' : '' }}">
                        <div class="d-flex gap-2">
                            <span class="title">همه</span>
                            <div class="xs badge-primary bg-primary-40 rounded" style="width: 24px;height:24px">
                                {{ $data->all }}
                            </div>
                        </div>
                    </a>
                </div>
                <div class="d-flex gap-3 mx-4 align-items-center">
                    @include('Component::search-box', ['parent_class' => 'text-start','input_class' => ''])

                    <a href="/" class="btn-success sm me-auto" data-jsc="modal#modal-new-invoice">
                        <span class="d-none d-sm-inline position-relative end-neg-4">پیش فاکتور</span>
                        <i class="si-plus-r icon"></i>
                    </a>
                </div>
            </div>

            <div class="content padding-x">
                @foreach($data->result as $invoice)
                    @relativeInclude('partials._invoice-item')
                @endforeach

                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $data->result->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @relativeInclude('partials._modal-new-invoice')
@endsection
@section('footer')
    <script type="module">

    </script>
@endsection
