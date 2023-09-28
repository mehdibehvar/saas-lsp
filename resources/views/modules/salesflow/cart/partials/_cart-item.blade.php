<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ asset('img/demo/avatar').'/'.FAKER('avatar') }}"
                 alt="{{ $cart->user->display_name }}">
            <div class="list-col">
                <span class="title">{{ $cart->user->display_name }}</span>
                <small class="subtitle">{{ $cart->user->mobile ?? $cart->user->email }}</small>
            </div>
            <div class="separator si-receipt d-none d-lg-flex"></div>
            <div class="list-col lg">
                <span class="title">
                    @if($cart->items->count() >= 2)
                        {{ $cart->items->count() }} آیتم
                    @else
                        {{ $cart->items->first()->entity->title ?? 'نامشخص' }}
                    @endif
                </span>
                <small class="subtitle">
                    @if($cart->total_price != $cart->final_price)
                        <del>{{ number_format($cart->total_price) }} تومان</del>
                    @endif
                    <span>{{ number_format($cart->final_price) }} تومان</span>
                </small>
            </div>
            <div class="list-col-md">
                <span class="text-primary" title="">{{ $cart->coupon->label ?? '' }}</span>
            </div>
        </div>
        <span class="title d-none d-xl-flex fs-14 {{ $cart->status->toClass() }}">{{ $cart->status->toPersian() }}</span>
{{--        <a href="{{ route('salesflow.payment.request', $cart->id) }}" class="row-icon btn-circle sm si-book-open"></a>--}}
        @if($cart->payments->count() > 0)
            <span data-jsc="footer.payments" class="row-icon btn-circle sm si-credit-card"></span>
        @endif
        <span data-jsc="footer.items" class="row-icon btn-circle sm si-info"></span>
        <form action="{{ route('salesflow.cart.addItem', $cart->id) }}" method="post" data-jsc="ajax-form"
              data-after-success="refresh">
            @csrf
            <button class="row-icon btn-circle sm si-plus-circle"></button>
        </form>
    </div>
    <div class="footer items" style="display: none;">
        <div class="mt-3">
            @include('modules.salesflow.shared.cart-items', ['items' => $cart->items])
        </div>
    </div>
    @if($cart->payments->count() > 0)
        <div class="footer payments" style="display: none;">
            <div class="mt-3">
                @include('modules.salesflow.shared.cart-payments', ['payments' => $cart->payments])
            </div>
        </div>
    @endif
</div>
