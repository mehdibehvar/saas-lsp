<div class="padding-x">
    <div class="list-row  sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col md d-flex">
                    <div class="title fw-700">
                        <span>
                            <div class="md">{{$product->title_fa}}</div>
                            <small class="subtitle">{{$product->title_en}}</small>
                        </span>
                    </div>
                </div>
                <i class="separator"></i>
                <div
                    class="list-col md fs-14 fw-700 text-secondary">
                    <span class="text-secondary-20">دسته بندی: </span>
                    {{ $product->category?->name_fa }}
                </div>
            </div>
            <div class="list-col align-items-end">
                @if($product->status === \App\Modules\Shop\Enums\ProductStatus::OnSale->value)
                    <span class="badge-success-light w-md-100 w-fit">
                    <span class="d-none d-md-inline">در حال فروش</span>
                </span>
                @elseif ($product->status === \App\Modules\Shop\Enums\ProductStatus::Draft->value)
                    <span class="badge-primary-light w-md-100 w-fit">
                    <span class="d-none d-md-inline">پیش نویس</span>
                </span>
                @else
                    <span class="badge-warning-light w-md-100 w-fit">
                    <span class="d-none d-md-inline">مخفی</span>
                </span>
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
