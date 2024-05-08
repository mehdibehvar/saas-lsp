<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <x-user-info :user="$payment->cart->user"></x-user-info>
        </div>
        <div class="list-col sm fs-14">{{ $payment->gateway->name_fa ?? '_' }}</div>
        <div class="list-col sm fs-14 fa-number">{{ $payment->ref_id ?? '_' }}</div>
        <div class="list-col sm fs-13 fa-number">{{ number_format($payment->amount) }} تومان</div>
        <div class="list-col sm fs-13 {{ $payment->status->toClass() }}">{{ $payment->status->toPersian() }}</div>
        <div class="list-col sm fs-14 fa-number">{{ $payment->ip }}</div>
        <div class="d-flex align-items-center">
            <span data-jsc="footer.footinfo" class="row-icon btn-circle sm si-info"></span>
        </div>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3">
            @include('modules.salesflow.shared.cart-items', ['items' => $payment->cart->items])
            @if($payment->documents->count() > 0)
                <div class="alert mt-3 fa-number">
                    {{ $payment->documentRecordCount() }} رکورد برای سند این پرداخت ثبت شده است.
                </div>
            @elseif($payment->amount > 0 && $payment->status->isPaid())
                <div class="alert bg-warning mt-3 d-flex">
                    <span>سندی برای این پرداخت ثبت نشده است.</span>
                    <form action="{{ safe_route('accounting.document.manualRegistration', $payment->id) }}"
                          method="post" data-jsc="ajax-form" data-after-success="refresh" class="me-auto">
                        @csrf
                        <button type="submit" class="btn-danger sm">ثبت سند</button>
                    </form>
                </div>
            @endif

            @if($payment->gateway->isSnapPay())
                <div class="mt-3">
                    <form action="{{ safe_route('salesflow.payment.updateSnapPay', ['payment' => $payment->id]) }}"
                          data-jsc="ajax-form" data-after-success="refresh"
                          method="post" class="row">
                        @csrf
                        <input type="hidden" name="backurl" value="{{ safe_route('salesflow.payment.list') }}">

                        <div class="col-12 col-md-6">
                            <div class="input-group">
                                <label for="amount">
                                    <span>مبلغ (حداکثر مبلغ مجاز {{ number_format($payment->amount - 1) }} تومان می باشد.)</span>
                                </label>
                                <input type="text" name="amount" id="amount" class="ltr">
                            </div>
                        </div>

                        <div class="col-12">
                            <button class="btn-primary">بروزرسانی پرداخت اقساطی</button>
                            <button class="btn-danger" type="button" data-jsc="ajax-request" data-after-success="refresh"
                                    data-ajax='{"route":"{{ safe_route('salesflow.payment.cancelSnapPay', ['payment' => $payment->id]) }}"}'>لغو پرداخت اقساطی</button>
                        </div>
                    </form>
                </div>
            @endif

        </div>
    </div>
</div>
