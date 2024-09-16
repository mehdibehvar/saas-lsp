<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="info position-relative">
                <span class="{{ $unit->type->toClass() }} position-absolute" style="right: -5px; bottom: -10px">
                    <i class="{{ $unit->type->toIcon() }} py-2 py-md-0"></i>
                 </span>
                <span class="title"><img src="{{ get_media_url($unit->icon) }}" alt="{{ $unit->name_fa }}"></span>
            </div>
            <div class="list-col full">
                <span class="title md">{{ $unit->name_fa }}</span>
                <small class="subtitle">{{ $unit->name_en }}</small>
            </div>
        </div>
        <div class="list-col sm fs-13 {{ $unit->is_active ? 'text-success' : 'text-danger' }}">{{ $unit->is_active ? 'فعال' : 'غیرفعال' }}</div>
        <div class="list-col sm fs-13">{{ $unit->is_buyable ? 'قابل خرید' : 'غیرقابل خرید' }}</div>
        <div class="list-col sm fs-13">{{ $unit->is_cashable ? 'قابل نقد کردن' : 'غیرقابل نقد کردن' }}</div>
        <span class="subtitle d-none d-lg-flex">
            <span class="text-primary">{{ number_format($unit->price) }}</span> <span class="fs-12">تومان</span>
        </span>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-info" data-jsc="footer.footinfo"></span>
            <a href="{{ safe_route('gamification.unitAssignmentCondition.list', $unit->id) }}" class="row-icon btn-circle sm si-processor"></a>
            <a href="{{ safe_route('gamification.unit.edit', $unit->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
        </div>
    </div>
    <div class="footer footinfo" style="display: none;">
        <div class="mt-3">
            <h4 class="w-100 mb-2">{{ $unit->payload['title'] ?? '' }}</h4>
            <p>{!! $unit->payload['description'] ?? '' !!}</p>
        </div>
    </div>
</div>
