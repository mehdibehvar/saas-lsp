@extends('layouts.base')
@section('title', 'وصول مطالبات')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['وصول مطالبات'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
{{--            <div class="header row">--}}
{{--                <div class="col-2">--}}
{{--                    <form action="{{ safe_route('salesflow.cart.list') }}" data-jsc="submit-onChange">--}}
{{--                        <select name="status" id="status" class="sm">--}}
{{--                            <option value="">فیلتر وضعیت</option>--}}
{{--                            @foreach(\App\Modules\SalesFlow\Cart\Enums\CartStatus::cases() as $case)--}}
{{--                                <option value="{{ $case->value }}"--}}
{{--                                    {{ request('status') == $case->value ? 'selected' : '' }}>{{ $case->toPersian() }}</option>--}}
{{--                            @endforeach--}}
{{--                        </select>--}}
{{--                    </form>--}}
{{--                </div>--}}
{{--                <div class="col-7 d-flex align-items-center">--}}
{{--                    @include('Component::search-box', ['parent_class' => 'ms-3 position-relative','input_class' => ''])--}}
{{--                </div>--}}
{{--            </div>--}}
            <div class="content">
                @foreach($invoices as $invoice)
                    @relativeInclude('partials._invoice-item')
                @endforeach
{{--                <div class="row row-fix-m">--}}
{{--                    <div class="col-12 pt-4">--}}
{{--                        {{ $carts->appends(request()->all())->links('Component::pagination') }}--}}
{{--                    </div>--}}
{{--                </div>--}}
            </div>
        </section>
    </div>
@endsection
