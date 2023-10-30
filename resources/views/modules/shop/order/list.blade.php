@extends('layouts.base')
@section('title', 'سفارش ها')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['سفارش ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-2">
                    <form action="{{ route('shop.order.list') }}" data-jsc="submit-onChange">
                        <select name="payment_status" id="status" class="sm">
                            <option value="">فیلتر وضعیت</option>
                            @foreach(\App\Modules\Shop\Enums\OrderPaymentStatus::cases() as $case)
                                <option value="{{ $case->value }}"
                                        {{ request('payment_status') == $case->value ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="col-7 d-flex align-items-center">
                    @include('Component::search-box', ['parent_class' => 'ms-3 position-relative','input_class' => ''])
                </div>
            </div>
            <div class="content">
                @foreach($orders as $order)
                    @relativeInclude('partials._order-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $orders->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
