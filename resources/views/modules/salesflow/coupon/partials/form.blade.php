<form method="POST"
      action="{{ $coupon ? safe_route('salesflow.coupon.update', $coupon->id) : safe_route('salesflow.coupon.store') }}"
      class="row" data-jsc="ajax-form" data-after-success="refresh">
    @csrf

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="label">
                <span>کدتخفیف</span>
                <i class="si-refresh-cw-r me-auto reload-coupon-code" style="cursor: pointer"></i>
            </label>
            <input type="text" name="label" id="label" class="ltr"
                   value="{{ $coupon->label ?? new_label() }}">
        </div>
    </div>

    @if(!$coupon)
        <div class="col-lg-4 col-md-6 col-12">
            <div class="input-group">
                <label for="type">نوع</label>
                <select name="type" id="type" class="select2">
                    @foreach($types as $type)
                        <option {{ (!$coupon && $type->isDefault()) || $coupon?->type == $type ? 'selected' : '' }}
                                value="{{ $type->value }}">{{ $type->toPersian() }}</option>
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

    @if(!$coupon)
        <div class="col-12">
            <div class="input-group">
                <label for="applicable_users">فقط برای کاربران خاص</label>
                <select name="applicable_users[]" multiple id="applicable_users"
                        class="select2-template" data-template="users"
                        data-ajax_url="{{ safe_route('core.user.getForSelect') }}"></select>
            </div>
        </div>
        <div class="col-12">
            <div class="input-group">
                <label for="applicable_products">فقط برای این محصولات</label>
                <select name="applicable_entities[]" multiple id="applicable_products"
                        data-ajax_url="{{ safe_route('getAvailableForPurchase') }}" class="select2-standard"></select>
            </div>
        </div>
        <div class="col-12">
            <div class="input-group">
                <label for="must_have_products">فقط برای کاربران دارنده این محصولات</label>
                <select name="must_have_entities[]" multiple id="must_have_products"
                        data-ajax_url="{{ safe_route('getAvailableForPurchase') }}" class="select2-standard"></select>
            </div>
        </div>
    @endif

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="capacity">تعداد قابل استفاده</label>
            <input type="number" name="capacity" id="capacity" value="{{ $coupon->capacity ?? 1 }}">
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="min_cart_price">حداقل مبلغ سفارش</label>
            <input type="number" name="min_cart_price" id="min_cart_price" value="{{ $coupon->min_cart_price ?? 0 }}">
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="expires_at">انقضا</label>
            <input type="text" name="expires_at" id="expires_at" class="datepicker-end"
                   value="{{ $coupon?->expires_at?->format('Y-m-d') ?? now()->addDays(3)->format('Y-m-d') }}">
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="limit_per_user">ظرفیت برای هر کاربر</label>
            <input type="number" name="limit_per_user" id="limit_per_user" value="{{ $coupon->limit_per_user ?? 1 }}">
        </div>
    </div>

    <div class="col-12 {{ !$coupon ? 'mb-5 mt-4' : '' }}">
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
    @if(!$coupon)
        <div class="mb-5"></div>
    @endif
</form>
