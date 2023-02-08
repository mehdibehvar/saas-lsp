<a href="{{ route('gamification.unit.edit', $unit->id) }}" class="list-row">
    <div class="content">
        {{--<div class="status bg-danger-70"></div>--}}
        <div class="scrollable">
            <div class="info position-relative">
                <span class="{{ $unit->type->toClass() }} position-absolute" style="left: 0; top: 0">
                    <i class="{{ $unit->type->toIcon() }} py-2 py-md-0"></i>
                 </span>
                <span class="title">{!! $unit->icon_code !!}</span>
            </div>
            <div class="list-col full">
                <span class="title md">{{ $unit->name_fa }}</span>
                <small class="subtitle">{{ $unit->name_en }}</small>
            </div>
        </div>
        <div class="list-col sm">{{ $unit->totalUsedUnits() }}</div>
        <div class="list-col sm">{{ $unit->is_buyable ? 'قابل خرید' : 'غیرقابل خرید' }}</div>
        <span class="subtitle d-none d-lg-flex">{{ number_format($unit->price) }}</span>
        <div class="list-col ltr md-fit">

        </div>
    </div>
</a>
