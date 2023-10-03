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
                {{ $item->entity->title ?? 'نامشخص' }}
            </div>
            <div class="list-col sm">{{ $item->coupon->label ?? '_' }}</div>
            <div class="list-col sm">{{ $item->quantity }}</div>
            <div class="list-col md">{{ number_format($item->price) }} تومان</div>
        </div>
    </div>
@endforeach
