<div class="list-row-simple bg-white m-0">
    <form method="POST"
          action="{{ $coupon ? safe_route('salesflow.coupon.update', $coupon->id) : safe_route('salesflow.coupon.store') }}"
          class="row"
          data-jsc="ajax-form" data-after-success="refresh">
        @csrf

        <div class="col-lg-4 col-md-6 col-12">
            <div class="input-group">
                <label for="label" class="w-max-content">کدتخفیف</label>
                <input type="text" name="label" id="label" class="ltr"
                       value="{{ $coupon->label ?? new_label() }}">
            </div>
        </div>

        @if(! $coupon)
            <div class="col-lg-4 col-md-6 col-12">
                <div class="input-group">
                    <label for="type" class="w-max-content">نوع</label>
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
                <label for="value" class="w-max-content">درصد یا مبلغ</label>
                <input type="number" name="value" id="value" class="ltr" value="{{ $coupon->value ?? '' }}">
            </div>
        </div>

        @if(! $coupon)
            <div class="col-12">
                <div class="input-group">
                    <label for="applicable_products" class="w-max-content">فقط برای محصولات خاص</label>
                    <select name="applicable_entities[lms_products][]" multiple id="applicable_products"
                            class="select2">
                        <option></option>
                        <option value="1">متخصص php</option>
                        <option value="2">متخصص js</option>
                    </select>
                </div>
            </div>
        @endif

        <div class="col-lg-4 col-md-6 col-12">
            <div class="input-group">
                <label for="capacity" class="w-max-content">تعداد قابل استفاده</label>
                <input type="number" name="capacity" id="capacity" class="ltr" value="{{ $coupon->capacity ?? '' }}">
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-12">
            <div class="input-group">
                <label for="min_cart_price" class="w-max-content">حداقل مبلغ سفارش</label>
                <input type="number" name="min_cart_price" id="min_cart_price" class="ltr"
                       value="{{ $coupon->min_cart_price ?? 0 }}">
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-12">
            <div class="input-group">
                <label for="expires_at" class="w-max-content">انقضا</label>
                <input type="text" name="expires_at" id="expires_at" class="datepicker-end ltr"
                       value="{{ $coupon?->expires_at?->format('Y-m-d') }}">
            </div>
        </div>

        <div class="col-12 {{ ! $coupon ? 'mt-4' : '' }}">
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
    </form>
</div>
