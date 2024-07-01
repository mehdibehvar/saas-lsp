<div class="list-row">
    <div class="content">
        <div class="scrollable">نام محصول</div>
        <div class="list-col sm">کدتخفیف</div>
        <div class="list-col sm">تعداد</div>
        <div class="list-col md">قیمت آیتم</div>
        @if(isset($payment) && $payment->status->isPaid() && $payment->gateway->isSnapPay() && $items->count() > 1)
            <div class="d-flex align-items-center" style="opacity: 0">
                <i class="si-trash"></i>
            </div>
        @endisset
    </div>
</div>

@foreach($items as $item)
    <div class="list-row">
        <div class="content">
            <div class="scrollable">{{ $item->entity_title }}</div>
            <div class="list-col sm">{{ $item->coupon->label ?? '_' }}</div>
            <div class="list-col sm fa-number">{{ $item->quantity }}</div>
            <div class="list-col md fa-number">{{ number_format($item->final_price) }} تومان</div>
            @if(isset($payment) && $payment->status->isPaid() && $payment->gateway->isSnapPay() && $items->count() > 1)
                <div class="d-flex align-items-center">
                    <i class="si-trash cursor-pointer text-danger" data-tooltip="مرجوع کردن محصول {{ $item->entity_title }}"
                       data-jsc="ajax-request" data-after-success="refresh" data-confirm="1"
                       data-ajax='{"route":"{{ route('salesflow.payment.updateSnapPay', ['payment' => $payment->id, 'cart_item' => $item->id]) }}"}'></i>
                </div>
            @endif
        </div>
    </div>
@endforeach
