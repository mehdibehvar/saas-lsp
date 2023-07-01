<form method="POST" action="{{ $coupon ? route('salesflow.coupon.update', $coupon->id) : route('salesflow.coupon.store') }}" class="row"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="label">کدتخفیف</label>
            <input type="text" name="label" id="label"
                   value="{{ $coupon->label ?? \App\Modules\SalesFlow\Cart\Entities\Coupon::newLabel() }}">
        </div>
    </div>

    @if(! $coupon)
        <div class="col-lg-4 col-md-6 col-12">
            <div class="input-group">
                <label for="type">نوع</label>
                <select name="type" id="type" class="select2">
                    <option></option>
                    @foreach(\App\Modules\SalesFlow\Cart\Enums\CouponType::cases() as $type)
                        <option
                            {{ $coupon && $coupon->type == $type ? 'selected' : '' }} value="{{ $type->value }}">{{ $type->toPersian() }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    @else
        <input type="hidden" name="type" value="{{ $coupon->type }}">
    @endif

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="value">درصد یا مبلغ</label>
            <input type="number" name="value" id="value" value="{{ $coupon->value ?? '' }}">
        </div>
    </div>

    @if(! $coupon)
        <div class="col-12">
            <div class="input-group">
                <label for="applicable_users">فقط برای کاربران خاص</label>
                <select name="applicable_users[]" multiple id="applicable_users" class="select2">
                    <option></option>
                    @foreach($users as $user)
                        <option {{ isset($coupon->applicable_users) && in_array($user['id'], $coupon->applicable_users) ? 'selected' : '' }}
                                value="{{ $user['id'] }}">{{ $user['display_name'].' - '.$user['email'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-12">
            <div class="input-group">
                <label for="applicable_products">فقط برای محصولات خاص</label>
                <select name="applicable_entities[lms_products][]" multiple id="applicable_products" class="select2">
                    <option></option>
                    @foreach($products as $id => $title)
                        <option {{ isset($coupon->applicable_entities['lms_products']) && in_array($id, $coupon->applicable_entities['lms_products']) ? 'selected' : '' }}
                                value="{{ $id }}">{{ $title }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-12">
            <div class="input-group">
                <label for="must_have_products">فقط برای کاربران دارنده این محصولات</label>
                <select name="must_have_entities[lms_products][]" multiple id="must_have_products" class="select2">
                    <option></option>
                    @foreach($products as $id => $title)
                        <option {{ isset($coupon->must_have_entities['lms_products']) && in_array($id, $coupon->must_have_entities['lms_products']) ? 'selected' : '' }}
                                value="{{ $id }}">{{ $title }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    @endif

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="capacity">تعداد قابل استفاده</label>
            <input type="number" name="capacity" id="capacity" value="{{ $coupon->capacity ?? '' }}">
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
            <label for="expires_at">انقضا</label>
            <input type="text" name="expires_at" id="expires_at" class="datepicker-end"
                   value="{{ $coupon?->expires_at?->format('Y-m-d') }}">
        </div>
    </div>

    <div class="col-12 {{ ! $coupon ? 'mb-5 mt-4' : '' }}">
        <div class="row d-flex align-items-center">
            <div class="col-sm-8">
                <label>
                    <input class="switch" type="checkbox" name="apply_separately_to_all">
                    روی هر محصول در سبد خرید جداگانه اعمال شود
                </label>
            </div>
            <div class="col-4 d-flex">
                <button type="submit" class="btn-primary px-5 me-auto">ذخیره</button>
            </div>
        </div>
    </div>
    @if(! $coupon)
        <div class="mb-5"></div>
    @endif
</form>
