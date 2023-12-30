<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ $coupon->creator->avatar_url }}" alt="{{ $coupon->creator->display_name }}">
            <div class="list-col">
                <span class="title">{{ $coupon->label }}</span>
                <small class="subtitle fs-13">
                    <span class="ltr fa-number">{{ $coupon->expires_at ? 'فعال تا ' . nice_date($coupon->expires_at) : 'دائمی' }}</span>
                </small>
            </div>
            @if($coupon->type->isAmount())
                <i class="si-cash-r fs-24"></i>
            @else
                <i class="si-procent-circle-r fs-24"></i>
            @endif
            <div class="separator me-3"></div>
        </div>
        <div class="list-col lg d-inline-block">
            <span class="subtitle fs-13 d-inline-block fa-number">مجموع فروش: {{ nice_price($coupon->total_paid_carts_price) }}</span>
            <span class="subtitle fs-13 d-inline-block fa-number">مجموع تخفیف های اعمال شده: {{ nice_price($coupon->totla_applied_discount_price) }}</span>
            <span class="subtitle fs-13 d-inline-block fa-number">تعداد خریدهای موفق: {{ to_persian($coupon->paid_carts_count)  }}</span>
        </div>
        <div class="list-col lg d-inline-block">
            <span class="subtitle fs-13 d-inline-block fa-number">(ظرفیت: {{ $coupon->capacity }})</span>
            @include('Component::progress-circle', ['class'=>'d-none d-sm-flex','percent' => ($coupon->available_count_percent)])
            <div class="d-block fs-14 fa-number">{!! $coupon->type->isAmount() ? number_format($coupon->value).' <span class="fs-13 subtitle d-inline-block">تومان</span>' : $coupon->value.'٪' !!}</div>
        </div>
        {{--        <div class="list-col md">test</div>--}}
        <div class="list-col xs d-inline-block fs-13 fw-600 {{ $coupon->isActive() ? 'text-success' : 'text-danger' }}">{{ $coupon->isActive() ? 'فعال' : 'غیرفعال' }}</div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form"></span>
            <span class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('salesflow.coupon.delete', $coupon->id) }}","header":"حذف کدتخفیف","message":"آیا قصد دارید این کدتخفیف را حذف کنید؟","btn":"حذف"}'></span>
        </div>
    </div>
    <div class="footer edit-form">
        <div class="mt-3">
            <h4 class="mb-3">ویرایش کدتخفیف</h4>
            @relativeInclude('form', ['coupon' => $coupon])
        </div>
    </div>
</div>
