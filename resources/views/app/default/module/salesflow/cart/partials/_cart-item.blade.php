<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ $cart->user->display_name }}">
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
        <span class="title d-none d-xl-flex">{{ $cart->status->toPersian() }}</span>
        <a href="{{ route('salesflow.pay.request', $cart->id) }}" class="row-icon btn-circle sm si-book-open"></a>
        <a href="" class="row-icon btn-circle sm si-credit-card"></a>
        <span data-jsc="footer.footinfo" class="row-icon btn-circle sm si-info"></span>
        <form action="{{ route('salesflow.cart.addItem', $cart->id) }}" method="post" data-jsc="ajax-form" data-after-success="refresh">
            @csrf
            <button class="row-icon btn-circle sm si-plus-circle"></button>
        </form>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3">
            <div class="list-row">
                <div class="content">
                    <div class="scrollable">نام محصول</div>
                    <div class="list-col md">قیمت</div>
                    <div class="list-col md">تعداد</div>
                </div>
            </div>
            @foreach($cart->items as $item)
                <div class="list-row">
                    <div class="content">
                        <div class="scrollable">
                            {{ $item->entity->title ?? 'نامشخص' }}
                        </div>
                        <div class="list-col md">{{ number_format($item->price) }} تومان</div>
                        <div class="list-col md">{{ $item->quantity }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
