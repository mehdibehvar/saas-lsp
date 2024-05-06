@extends('layouts.base')
@section('title', 'پرداخت ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['پرداخت ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-10 d-flex align-items-center">
                    @include('Component::search-box', ['parent_class' => ' position-relative','input_class' => ''])
                </div>
            </div>
            <div class="content">
                @foreach($payments as $payment)
                    @relativeInclude('partials._payment-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $payments->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection
