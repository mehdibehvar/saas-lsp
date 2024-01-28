<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ $order->user?->avatar_url }}"
                 alt="{{ $order->user->display_name }}">
            <div class="list-col">
                <span class="title">{{ $order->user->display_name }}</span>
                <small class="subtitle">{{ $order->user->mobile ?? $order->user->email }}</small>
            </div>
            <div class="separator si-receipt d-none d-lg-flex"></div>
            <div class="list-col lg">
                <span class="title">
                    @if($order->cart?->items->count() >= 2)
                        {{ $order->cart?->items->count() }} آیتم
                    @else
                        {{ $order->cart?->items->first()->entity->title ?? $order->cart?->items->first()->entity_title ?? 'نامشخص' }}
                    @endif
                </span>
                <small class="subtitle">
                    @if($order->cart?->total_price != $order->cart?->final_price)
                        <del>{{ number_format($order->cart?->total_price) }} تومان</del>
                    @endif
                    <span>{{ number_format($order->cart?->final_price) }} تومان</span>
                </small>
            </div>
            <div class="list-col-md">
                <span class="text-primary" title="">{{ $order->cart?->coupon->label ?? '' }}</span>
            </div>
        </div>
        <span class="title d-none d-xl-block text-center">
            <span class="title d-none d-xl-flex fs-14">
                <span class="title d-none d-xl-flex fs-14">
                    وضعیت پرداخت:
                </span>
                <span class="title d-none d-xl-flex fs-14 {{ $order->payment_status->toClass() }}">
                    {{ $order->payment_status->toPersian() }}
                </span>
            </span>
            <span class="title d-none d-xl-flex fs-14">
                <span class="title d-none d-xl-flex fs-14">
                    وضعیت سفارش:
                </span>
                <span class="title d-none d-xl-flex fs-14">
                    {{ $order->status->name_fa }}
                </span>
            </span>
            <span class="fs-12 text-secondary-50"
                  data-tooltip="{{ nice_remaining_time($order->cart?->created_at??'') }}">
                {{ nice_date($order->cart?->created_at, '%d %B Y h:i') }}
            </span>
        </span>
        <span data-jsc="footer.payments" class="row-icon btn-circle sm si-credit-card"
              data-tooltip="جزئیات پرداخت"></span>
        <span data-jsc="footer.items" class="row-icon btn-circle sm si-info" data-tooltip="جزییات سبد"></span>
        <span data-jsc="footer.edit" class="row-icon btn-circle sm si-edit-3" data-tooltip="ویرایش"></span>
    </div>
    <div class="footer items" style="display: none;">
        <div class="mt-3">
            @include('modules.salesflow.shared.cart-items', ['items' => $order->cart?->items??[]])
        </div>
    </div>
    <div class="footer payments" style="display: none;">
        <div class="mt-3">
            @include('modules.salesflow.shared.cart-payments', ['payments' => collect([$order->payment])])
        </div>
    </div>
    <div class="footer edit" style="display: none;">
        <div class="mt-3">
            @relativeInclude('_order-form',['order'=> $order])
        </div>
    </div>
</div>
