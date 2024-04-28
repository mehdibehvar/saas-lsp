<form method="POST"
      action="{{ $coupon ? safe_route('salesflow.coupon.update', ['coupon' => $coupon->id]) : safe_route('bpms.workflow.followup.coupon', ['task' => $task->id]) }}"
      class="row coupon-form {{ !$coupon ? 'new' : '' }}" data-jsc="ajax-form" data-after-success="closure"
      data-fn="reloadCurrentTask" data-tab="coupons">
    @csrf

    <input type="hidden" name="limit_per_user" value="1">
    @if($task->user_id)
        <input type="hidden" name="applicable_users[]" value="{{ $task->user_id }}">
    @endif
    <input type="hidden" name="source" value="task:{{ $task->id }}">

    <div class="col-xxxl-4">
        <div class="input-group">
            <label class="d-flex">
                <span>کدتخفیف</span>
                <i class="si-refresh-cw-r me-auto reload-coupon-code" style="cursor: pointer"></i>
            </label>
            <input type="text" name="label" class="ltr" data-name="{{ $task->username }}"
                   value="{{ $coupon->label ?? new_label() }}">
        </div>
    </div>

    <div class="col-xxxl-4 col-xl-6 col-lg-12 col-md-6">
        <div class="input-group">
            <label for="type">نوع</label>
            <select name="type" class="select2">
                @foreach(\App\Modules\SalesFlow\Cart\Enums\CouponType::cases() as $type)
                    <option {{ (!$coupon && $type->isDefault()) || $coupon?->type == $type ? 'selected' : '' }}
                            value="{{ $type->value }}">{{ $type->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-xxxl-4 col-xl-6 col-lg-12 col-md-6">
        <div class="input-group">
            <label for="value">درصد یا مبلغ</label>
            <input type="number" name="value" class="ltr" value="{{ $coupon->value ?? '' }}">
        </div>
    </div>

    @if(!$coupon)
        <div class="col-12">
            <div class="input-group">
                <label for="applicable_products">فقط برای محصولات خاص</label>
                <select name="applicable_entities[]" multiple class="select2-standard"
                        data-ajax_url="{{ safe_route('getAvailableForPurchase') }}">
                    @if($task->entity)
                        <option selected
                                value="{{ $task->entity->getMorphClass() }},{{ $task->entity->id }}">{{ $task->getEntityTitle() }}</option>
                    @endif
                </select>
            </div>
        </div>
    @endif

    <div class="col-xl-4 col-md-6">
        <div class="input-group">
            <label for="capacity">تعداد قابل استفاده</label>
            <input type="number" name="capacity" id="capacity" value="{{ $coupon->capacity ?? 1 }}">
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="input-group">
            <label for="min_cart_price">حداقل مبلغ سفارش</label>
            <input type="number" name="min_cart_price" value="{{ $coupon->min_cart_price ?? 0 }}">
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="input-group">
            <label for="expires_at">انقضا</label>
            <input type="text" name="expires_at" class="datepicker-end ltr"
                   value="{{ $coupon->expires_at ?? now()->addDays(3)->format('Y-m-d H:i:s') }}">
        </div>
    </div>

    <div class="col-12 d-flex">
        <button type="submit" class="btn-primary px-5 me-auto">ذخیره</button>
    </div>

    <div class="col-12">
        <div class="line-separator first p-0 mt-0"></div>
    </div>

</form>
