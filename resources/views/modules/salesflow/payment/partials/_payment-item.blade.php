<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <x-user-info :user="$payment->cart->user"></x-user-info>
        </div>
        <div class="list-col sm fs-14">{{ $payment->gateway->name_fa ?? '_' }}</div>
        <div class="list-col sm fs-14 fa-number">{{ $payment->ref_id ?? '_' }}</div>
        <div class="list-col sm fs-13 fa-number">{{ number_format($payment->amount) }} تومان</div>
        <div class="list-col sm fs-13">
            <span class="{{ $payment->status->toClass() }}">{{ $payment->status->toPersian() }}</span>
            <span class="small">{{ nice_date($payment->verified_at, 'H:i Y-m-d') }}</span>
        </div>
        <div class="list-col sm fs-14 fa-number">{{ $payment->ip }}</div>
        <div class="d-flex align-items-center">
            <span data-jsc="footer.footinfo" class="row-icon btn-circle sm si-info"></span>
        </div>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3">
            @include('modules.salesflow.shared.cart-items', ['items' => $payment->cart->items, 'payment' => $payment])
            @if($payment->documents->count() > 0)
                <div class="alert mt-3 fa-number">
                    {{ $payment->document_record_count }} رکورد برای سند این پرداخت ثبت شده است.
                </div>
            @elseif($payment->amount > 0 && $payment->status->isPaid())
                <div class="alert bg-warning mt-3 d-flex">
                    <span>سندی برای این پرداخت ثبت نشده است.</span>
                    <form action="{{ route('accounting.document.manualRegistration', $payment->id) }}"
                          method="post" data-jsc="ajax-form" data-after-success="refresh" class="me-auto">
                        @csrf
                        <button type="submit" class="btn-danger sm">ثبت سند</button>
                    </form>
                </div>
            @endif

            @if($payment->status->isPaid() && $payment->gateway->isSnapPay())
                <div class="mt-3">
                    <button class="btn-danger" type="button" data-jsc="ajax-request" data-after-success="refresh" data-confirm="1"
                            data-ajax='{"route":"{{ safe_route('salesflow.payment.cancelSnapPay', ['payment' => $payment->id]) }}"}'>
                        لغو پرداخت اقساطی
                    </button>
                </div>
            @endif

        </div>
    </div>
</div>
