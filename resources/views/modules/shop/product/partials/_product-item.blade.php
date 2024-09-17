<div class="padding-x">
    <div class="list-row  sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col md d-flex">
                    <div class="title fw-700 d-flex">
{{--                        <img src="{{$product->main_image == null ? setting("default_image_url"): $product?->main_image?->attachment?->full_url}}"--}}
{{--                             alt="">--}}
                        <img src="{{ get_media_url($product->main_image, get_default_media(\App\Core\Media\Enums\MediaDefaultReplacementEnum::SHOP_PRODUCT_IMAGE)) }}"
                             alt="">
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
                    <a target="_blank" class="text-primary"
                       href="{{safe_route('shop.order.list',['csi'=> ['start','middle'],"pids"=>$product->id])}}">{{ $product->cart_items_paid_count }}
                        فروش</a>
                </div>
            </div>
            <div class="list-col sm fs-14 fw-700 text-secondary">
                @if($product->variants()->sum('inventory') === 0)
                    <span class="sm badge-danger-light">
                    <span class="d-none d-md-inline">ناموجود</span>
                    </span>
                @else
                    <span>موجودی : {{$product->variants()->sum('inventory')}}</span>
                @endif
            </div>
            <div class="list-col align-items-end">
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
            </div>
            <a target="_blank" href="{{ safe_route('shop.product.edit', $product->id) }}"
               class="row-icon btn-circle sm si-edit-3"></a>
            <a href="" class="row-icon ha-show btn-circle sm si-trash" data-tooltip="حدف"
               data-jsc="modal#action-modal"
               data-modal='{"action":"{{ safe_route('shop.product.delete', $product->id) }}","header":"حذف محصول","message":"آیا قصد دارید این محصول را حذف کنید؟","btn":"حذف"}'>
            </a>
        </div>
    </div>
</div>
