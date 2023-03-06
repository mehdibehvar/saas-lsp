@extends('app.default.layout.base')
@section('title', 'سفارش ها')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['سفارش ها'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-2">
                    <form action="{{ route('salesflow.cart.list') }}" data-jsc="submit-onChange" class="ms-3">
                        <select name="status" id="status" class="sm">
                            <option value="">فیلتر وضعیت</option>
                            @foreach(\App\Modules\SalesFlow\Cart\Enums\CartStatus::cases() as $case)
                                <option value="{{ $case->value }}"
                                    {{ request('status') == $case->value ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="col-7 d-flex align-items-center">
                    @include('AppComponent::search-box', ['parent_class' => 'ms-3 position-relative','input_class' => ''])
                </div>
                <div class="col-3 filter-content">
                </div>
            </div>
            <div class="content">
                @foreach($carts as $cart)
                    @relativeInclude('partials._cart-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $carts->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
