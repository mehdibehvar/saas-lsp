<div class="padding-x">
    <div class="list-row  sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col md d-flex">
                    <div class="title fw-700 d-flex">
                        <img src="{{$product?->main_image?->attachment?->full_url}}" alt="">
                        <span>
                            <div class="md">{{$product->title_fa}}</div>
                            <small class="subtitle">{{$product->category?->name_fa}}</small>
                        </span>
                    </div>
                </div>
                <i class="separator"></i>
                <div
                    class="list-col md fs-14 fw-700 text-secondary">
                    @if ($product->variants()->min('price_percent') == $product->variants()->max('price_percent'))
                        <span class="text-secondary-50">
                        {{number_format($product->variants()->min('price_percent'))}} تومان</span>
                    @else
                        <span class="text-secondary-50">
                        {{number_format($product->variants()->min('price_percent'))}} تومان تا {{number_format($product->variants()->max('price_percent'))}} تومان</span>
                    @endif
                    {{ $product->cart_items_paid_count }} فروش
                </div>
            </div>
            <div class="list-col align-items-end">
                @if($product->variants()->sum('inventory') === 0)
                    <span class="sm badge-danger-light">
                    <span class="d-none d-md-inline">ناموجود</span>
                    </span>
                @else
                    @if($product->status === \App\Modules\Shop\Enums\ProductStatus::OnSale->value)
                        <span class="sm badge-success-light">
                    <span class="d-none d-md-inline">در حال فروش</span>
                </span>
                    @elseif ($product->status === \App\Modules\Shop\Enums\ProductStatus::Draft->value)
                        <span class="sm badge-primary-light">
                    <span class="d-none d-md-inline">پیش نویس</span>
                </span>
                    @else
                        <span class="sm badge-warning-light">
                    <span class="d-none d-md-inline">مخفی</span>
                </span>
                    @endif
                @endif

            </div>
            <a target="_blank" href="{{ route('shop.product.edit', $product->id) }}"
               class="row-icon btn-circle sm si-edit-3"></a>
            <a href="" class="row-icon ha-show btn-circle sm si-trash" data-tooltip="حدف"
               data-jsc="modal#action-modal"
               data-modal='{"action":"{{ route('shop.product.delete', $product->id) }}","header":"حذف محصول","message":"آیا قصد دارید این محصول را حذف کنید؟","btn":"حذف"}'>
            </a>
        </div>
    </div>
</div>
