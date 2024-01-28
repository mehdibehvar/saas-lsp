<div class="list-row">
    <div class="content">
        <div class="scrollable">نام محصول</div>
        <div class="list-col sm">کدتخفیف</div>
        <div class="list-col sm">تعداد</div>
        <div class="list-col md">قیمت آیتم</div>
    </div>
</div>
@foreach($items as $item)
    <div class="list-row">
        <div class="content">
            <div class="scrollable">
                {{ $item->entity->title ?? ($item->entity->name_fa ?? ( $item->entity_title ?? ($item->entity->title_fa ?? 'نامشخص'))) }}
            </div>
            <div class="list-col sm">{{ $item->coupon->label ?? '_' }}</div>
            <div class="list-col sm fa-number">{{ $item->quantity }}</div>
            <div class="list-col md fa-number">{{ number_format($item->final_price) }} تومان</div>
        </div>
    </div>
@endforeach
