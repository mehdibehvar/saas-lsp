<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ $payment->cart->user?->avatar_url }}"
                 alt="{{ $payment->cart->user->display_name }}">
            <div class="list-col">
                <span class="title">{{ $payment->cart->user->display_name }}</span>
                <small class="subtitle">{{ $payment->cart->user->mobile ?? $payment->cart->user->email }}</small>
            </div>
        </div>
        <div class="list-col sm fs-14">{{ $payment->gateway->name_fa ?? '_' }}</div>
        <div class="list-col sm fs-14">{{ $payment->ref_id ?? '_' }}</div>
        <div class="list-col sm fs-13">{{ number_format($payment->amount) }} تومان</div>
        <div class="list-col sm fs-13 {{ $payment->status->toClass() }}">{{ $payment->status->toPersian() }}</div>
        <div class="list-col sm fs-14">{{ $payment->ip }}</div>
        <div class="d-flex align-items-center">
            <span data-jsc="footer.footinfo" class="row-icon btn-circle sm si-info"></span>
        </div>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3">
            @include('modules.salesflow.shared.cart-items', ['items' => $payment->cart->items])
            @if($payment->documents->count() > 0)
                <div class="alert mt-3 fa-number">{{ $payment->documentRecordCount() }} رکورد برای سند این پرداخت ثبت شده
                    است.
                </div>
            @else
                <div class="alert bg-warning mt-3 d-flex">
                    <span>سندی برای این پرداخت ثبت نشده است.</span>
                    <form action="{{ route('accounting.document.manualRegistration', $payment->id) }}"
                          method="post" data-jsc="ajax-form" data-after-success="refresh" class="me-auto">
                        @csrf
                        <button type="submit" class="btn-danger sm">ثبت سند</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
