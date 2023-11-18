@extends('layouts.base')
@section('title', 'کدهای تخفیف‌')
@section('breadcrumb')
    @component('Component::breadcrumbs')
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
                    @include('Component::search-box', ['parent_class' => ' position-relative','input_class' => ''])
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
                        {{ $coupons->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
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
    @include('Script::date-picker')
    <script type="module">
        $(document).ready(function () {
            $('#applicable_products, #must_have_products').select2({
                ajax: {
                    url: '{{ route('getAvailableForPurchase') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.table + ',' + item.id,
                                text: item.table_fa + ' > ' + item.title,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            $('#applicable_users').select2({
                ajax: {
                    url: '/api/v1/users',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.display_name,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            })
        });
    </script>
@endsection
