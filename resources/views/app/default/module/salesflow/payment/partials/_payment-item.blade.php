<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ $payment->cart->user->display_name }}">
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
            @include('app.default.module.salesflow.shared.cart-items', ['items' => $payment->cart->items])
        </div>
    </div>
</div>
