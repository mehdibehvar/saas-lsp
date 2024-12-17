{{--@php($item = $cart->items->first())--}}
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <x-user-info :user="$invoice->user"></x-user-info>
                <div class="separator"></div>
            <div class="list-col lg">
                <span class="title">
                    {{ $invoice->items_count }} آیتم
                </span>
                <small class="subtitle">
                    @if($invoice->total_price != $invoice->final_price)
                        <del class="fa-number">{{ number_format($invoice->total_price->main) }} تومان</del>
                    @endif
                    <span class="fa-number">{{ number_format($invoice->final_price->main) }} تومان</span>
                </small>
            </div>
            <div class="list-col-md">
                <span class="text-primary" title="">{{ $invoice->coupon->label ?? '' }}</span>
            </div>
        </div>
        <span class="title d-none d-xl-block text-center">
            <span class="fs-14 d-block {{ $invoice->status->to_class }}">{{ $invoice->status->to_persian }}</span>
            <span class="fs-12 text-secondary-50"
                  data-tooltip="{{ nice_remaining_time($invoice->created_at->main) }}">
                {{ $invoice->created_at->jalali->human }}
            </span>
        </span>

        <span data-jsc="footer.items" class="row-icon btn-circle sm si-info" data-tooltip="جزئیات"></span>
    </div>
{{--    <div class="footer items">--}}
{{--        <div class="mt-3">--}}
{{--            @include('modules.salesflow.shared.cart-items', ['items' => $invoice->items])--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    @if($cart->payments->count() > 0)--}}
{{--        <div class="footer payments" style="display: none;">--}}
{{--            <div class="mt-3">--}}
{{--                @include('modules.salesflow.shared.cart-payments', ['payments' => $cart->payments])--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    @endif--}}
</div>
