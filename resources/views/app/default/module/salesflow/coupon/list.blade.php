@extends('app.default.layout.base')
@section('title', 'کدهای تخفیف‌')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['کدهای تخفیف‌'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-10 d-flex align-items-center">
                    @foreach(\App\Modules\SalesFlow\Cart\Enums\CouponType::cases() as $type)
                        <a href="{{ route('salesflow.coupon.list', ['type' => $type->value]) }}"
                           class="btn-circle m-0 sm {{ $type->toIcon() }}" title="{{ $type->toPersian() }}"></a>
                    @endforeach
                    @include('AppComponent::search-box', ['parent_class' => ' position-relative','input_class' => ''])
                </div>
                <div class="col-2 ltr filter-content">
                    <a href="#" data-jsc="modal#createCoupon" class="btn-outline-secondary sm btn-success">
                        ایجاد کوپن جدید
                    </a>
                </div>
            </div>
            <div class="content">
                @foreach($coupons as $coupon)
                    @relativeInclude('partials._coupon-item')
                @endforeach
                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $coupons->appends(request()->all())->links('AppComponent::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('AppComponent::action-modal')
    <div class="modal stable lg" id="createCoupon">
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن کدتخفیف</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                @relativeInclude('partials.form', ['coupon' => null])
            </div>
        </div>
    </div>
@endsection

@section('footer')
    @include('AppScript::magic-suggest')
    @include('AppScript::date-picker')
    <script>
        $('.select-js').magicSuggest({
            placeholder: 'انتخاب کنید',
            cls: 'select-js w-100',
            single: true
        });
    </script>
@endsection
