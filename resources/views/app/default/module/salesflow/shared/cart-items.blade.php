<div class="list-row" style="background: var(--list-row-bg-hover-active);">
    <div class="content">
        <div class="scrollable">نام محصول</div>
        <div class="list-col md">کدتخفیف</div>
        <div class="list-col md">تعداد</div>
        <div class="list-col md">قیمت آیتم</div>
    </div>
</div>
@foreach($items as $item)
    <div class="list-row" style="background: var(--list-row-bg-hover-active);">
        <div class="content">
            <div class="scrollable">
                {{ $item->entity->title ?? 'نامشخص' }}
            </div>
            <div class="list-col md">{{ $item->coupon->label ?? '_' }}</div>
            <div class="list-col md">{{ $item->quantity }}</div>
            <div class="list-col md">{{ number_format($item->price) }} تومان</div>
        </div>
    </div>
@endforeach
