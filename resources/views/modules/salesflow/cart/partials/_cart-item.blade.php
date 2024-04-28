@php($item = $cart->items->first())
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <x-user-info :user="$cart->user"></x-user-info>
            @if($cart->hidden)
                <span class="badge badge-secondary-light sm d-none d-lg-flex">مخفی</span>
                <span class="separator"></span>
            @else
                <div class="separator si-receipt d-none d-lg-flex"></div>
            @endif
            <div class="list-col lg">
                <span class="title">
                    @if($cart->items->count() >= 2)
                        {{ $cart->items->count() }} آیتم
                    @else
                        {{$item->entity_title}}
                    @endif
                </span>
                <small class="subtitle">
                    @if($cart->total_price != $cart->final_price)
                        <del class="fa-number">{{ number_format($cart->total_price) }} تومان</del>
                    @endif
                    <span class="fa-number">{{ number_format($cart->final_price) }} تومان</span>
                </small>
            </div>
            <div class="list-col-md">
                <span class="text-primary" title="">{{ $cart->coupon->label ?? '' }}</span>
            </div>
        </div>
        <span class="title d-none d-xl-block text-center">
            <span class="fs-14 d-block {{ $cart->status->toClass() }}">{{ $cart->status->toPersian() }}</span>
            <span class="fs-12 text-secondary-50"
                  data-tooltip="{{ nice_remaining_time($cart->created_at) }}">
                {{ nice_date($cart->created_at, '%d %B Y h:i') }}
            </span>
        </span>
        {{--        <a href="{{ safe_route('salesflow.payment.request', $cart->id) }}" class="row-icon btn-circle sm si-book-open"></a>--}}
        @if($item->entity_type === 'shop_products')
            <a href="{{ safe_route('shop.order.list', ['s' => $cart->user->email]) }}"
           class="row-icon btn-circle sm si-video-library" data-tooltip="تمام محصولات خریداری شده کاربر"
           target="_blank"></a>
        @elseif($item->entity_type === 'lms_products')
            <a href="{{ safe_route('lms.enrollment.list', ['s' => $cart->user->email]) }}"
           class="row-icon btn-circle sm si-video-library" data-tooltip="تمام دوره‌های خریداری شده کاربر"
           target="_blank"></a>
        @else
            <a href="{{ safe_route('lms.enrollment.list', ['s' => $cart->user->email]) }}"
           class="row-icon btn-circle sm si-video-library" data-tooltip="تمام دوره‌های خریداری شده کاربر"
           target="_blank"></a>
        @endif
        <span {{ $cart->payments->count() > 0 ? 'data-jsc=footer.payments' : '' }}
              class="row-icon btn-circle sm si-credit-card {{ $cart->payments->count() == 0 ? 'text-secondary-30' : '' }}"
              data-tooltip="جزئیات درگاه"></span>
        <span data-jsc="footer.items" class="row-icon btn-circle sm si-info" data-tooltip="جزئیات سفارش"></span>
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
