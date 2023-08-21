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
                <div class="row row-fix-m">
                    <form action="{{ route('salesflow.cart.store') }}" method="post" data-jsc="ajax-form"
                          data-after-success="refresh">
                        @csrf
                        <input type="hidden" name="product"
                               value="{{ \App\Modules\LMS\Product\Entities\Product::query()->inRandomOrder()->first()->id ?? null }}">
                        @if(rand(0,1))
                            <input type="hidden" name="coupon"
                                   value="{{ \App\Modules\SalesFlow\Cart\Entities\Coupon::query()->inRandomOrder()->first()->id ?? null }}">
                        @endif
                        <button class="btn-secondary sm">
                            <i class="si-plus-r"></i>
                            <span>سفارش جدید</span>
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
