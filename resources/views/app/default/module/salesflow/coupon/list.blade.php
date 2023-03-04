@extends('app.default.layout.base')
@section('title', 'تاپیک‌های پشتیبانی')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', ['تاپیک‌های پشتیبانی'])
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
                    <a href="#" data-jsc="modal#createCoupon" class="si-plus-r btn-outline-secondary sm btn-circle"></a>
                </div>
            </div>
            <div class="content">
                @foreach($coupons as $coupon)
                    {{--                    @relativeInclude('partials._coupon-item')--}}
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
    <div class="modal stable lg" id="createCoupon">
        @csrf
        <div class="card">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن کدتخفیف</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                <form method="POST" action="{{ route('salesflow.coupon.store') }}" class="row" data-jsc="ajax-form">
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="input-group">
                            <label for="type">نوع</label>
                            <select name="type" id="type">
                                @foreach(\App\Modules\SalesFlow\Cart\Enums\CouponType::cases() as $type)
                                    <option
                                        {{ isset($coupon) && $coupon->type == $type ? 'selected' : '' }} value="{{ $type->value }}">{{ $type->toPersian() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="input-group">
                            <label for="code">کدتخفیف</label>
                            <input type="text" name="code" id="code"
                                   value="{{ $coupon->label ?? \App\Modules\SalesFlow\Cart\Entities\Coupon::newLabel() }}">
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="input-group">
                            <label for="value">درصد یا مبلغ</label>
                            <input type="number" name="value" id="value" value="{{ $coupon->value ?? '' }}">
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="input-group">
                            <label for="applicable_users">فقط برای کاربر خاص</label>
                            <select name="applicable_users" id="applicable_users" class="select-js">
                                @foreach($users as $user)
                                    <option {{ isset($coupon) && in_array($user['id'], $coupon->applicable_users) ? 'selected' : '' }}
                                            value="{{ $user['id'] }}">{{ $user['display_name'].' - '.$user['email'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="input-group">
                            <label for="available_count">تعداد قابل استفاده</label>
                            <input type="number" name="available_count" id="available_count" value="{{ $coupon->available_count ?? '' }}">
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="input-group">
                            <label for="min_cart_price">حداقل مبلغ سفارش</label>
                            <input type="number" name="min_cart_price" id="min_cart_price" value="{{ $coupon->min_cart_price ?? '' }}">
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="input-group">
                            <label for="expires_at">تاریخ انقضا</label>
                            <input type="text" name="expires_at" id="expires_at"
                                   value="{{ isset($coupon->expires_at) ? verta($coupon->expires_at)->format('Y-m-d') : '' }}">
                        </div>
                    </div>

                    <div class="col-12 mt-4 mb-5">
                        <button class="btn-primary px-5">ذخیره</button>
                    </div>
                    <div class="mb-5"></div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('footer')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js').magicSuggest({
            placeholder: 'انتخاب کنید',
            cls: 'select-js w-100',
            single: true
        });
    </script>
@endsection

