<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col md">درگاه</div>
        </div>
        <div class="list-col sm">شناسه پرداخت</div>
        <div class="list-col md">مبلغ</div>
        <div class="list-col md">وضعیت</div>
        <div class="list-col sm">IP</div>
    </div>
</div>
@foreach($payments->sortByDesc('created_at') as $payment)
    <div class="list-row">
        <div class="content">
            <div class="scrollable">
                <div class="list-col md fs-14">{{ $payment->gateway->name_fa ?? '_' }}</div>
            </div>
            <div class="list-col sm fs-14">{{ $payment->ref_id ?? '_' }}</div>
            <div class="list-col md fs-13">{{ number_format($payment->amount) }} تومان</div>
            <div class="list-col md fs-13">
                <span class="{{ $payment->status->toClass() }}">{{ $payment->status->toPersian() }}</span>
                {{ nice_date($payment->verified_at, 'H:i Y-m-d') }}
            </div>
            <div class="list-col sm fs-14">{{ $payment->ip }}</div>
        </div>
    </div>
@endforeach
