<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <small
                    class="subtitle">{{$product->category?->name_fa}}</small>
                <span class="title">{{$product->title_fa}} | {{$product->title_en}}</span>
            </div>
        </div>
        <a target="_blank" href="{{ route('shop.product.edit', $product->id) }}"
           class="row-icon btn-circle sm si-edit-3"></a>
<!--        <a target="_blank" href="{{ route('shop.product.delete', $product->id) }}" class="row-icon btn-circle sm si-trash-2"></a>-->
    </div>
</div>
