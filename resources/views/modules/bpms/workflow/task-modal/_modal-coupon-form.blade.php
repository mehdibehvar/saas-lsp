<form method="POST" action="{{ route('salesflow.coupon.store') }}" class="row coupon-form d-none"
      data-jsc="ajax-form" data-after-success="closure" data-fn="reloadCurrentTask" data-tab="coupons">
    @csrf

    <input type="hidden" name="capacity" value="1">
    <input type="hidden" name="applicable_users[]" value="{{ $task->user?->id }}">
    <input type="hidden" name="source" value="task:{{ $task->id }}">

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="label">کدتخفیف</label>
            <input type="text" name="label" id="label"
                   value="{{ \App\Modules\SalesFlow\Cart\Entities\Coupon::newLabel() }}">
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="type">نوع</label>
            <select name="type" class="select2">
                @foreach(\App\Modules\SalesFlow\Cart\Enums\CouponType::cases() as $type)
                    <option value="{{ $type->value }}">{{ $type->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="value">درصد یا مبلغ</label>
            <input type="number" name="value">
        </div>
    </div>

    <div class="col-12">
        <div class="input-group">
            <label for="applicable_products">فقط برای محصولات خاص</label>
            <select name="applicable_entities[]" multiple class="applicable-products">
                @if($task->entity)
                    <option selected value="{{ $task->entity->getMorphClass() }},{{ $task->entity->id }}">{{ $task->getEntityTitle() }}</option>
                @endif
            </select>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="min_cart_price">حداقل مبلغ سفارش</label>
            <input type="number" name="min_cart_price">
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
        <div class="input-group">
            <label for="expires_at">انقضا</label>
            <input type="text" name="expires_at" class="datepicker-end ltr" value="{{ now()->addDays(3)->format('Y-m-d h:i:s') }}">
        </div>
    </div>

    <div class="col-12 d-flex">
        <button type="submit" class="btn-primary px-5 me-auto">ذخیره</button>
    </div>

    <div class="col-12">
        <div class="line-separator first p-0 mt-0"></div>
    </div>

</form>

<script>
    $(document).ready(function () {
        $('.applicable-products').select2({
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
    });
</script>
